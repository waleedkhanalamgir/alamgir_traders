<?php
function handleDispatches($action, $input) {
    global $pdo;

    if ($action === 'list') {
        $rows = $pdo->query("SELECT d.*, c.name as customer_name, c.city as customer_city,
            (SELECT SUM(qty) FROM dispatch_items WHERE dispatch_id = d.id) as total_qty
            FROM dispatches d JOIN customers c ON d.customer_id = c.id
            ORDER BY d.dispatch_date DESC, d.id DESC")->fetchAll();
        json($rows);
    }
    if ($action === 'items') {
        $id = intval($_GET['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT * FROM dispatch_items WHERE dispatch_id = ?");
        $stmt->execute([$id]);
        json($stmt->fetchAll());
    }
    if ($action === 'get_items') {
        $id = intval($_GET['id'] ?? $input['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT * FROM dispatch_items WHERE dispatch_id = ?");
        $stmt->execute([$id]);
        json($stmt->fetchAll());
    }
    if ($action === 'get_full') {
        $id = intval($_GET['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT d.*, c.name as customer_name, c.phone as customer_phone, c.city as customer_city FROM dispatches d JOIN customers c ON d.customer_id = c.id WHERE d.id = ?");
        $stmt->execute([$id]);
        $dispatch = $stmt->fetch();
        if (!$dispatch) json(['error' => 'Not found']);
        $stmt2 = $pdo->prepare("SELECT * FROM dispatch_items WHERE dispatch_id = ?");
        $stmt2->execute([$id]);
        $dispatch['items'] = $stmt2->fetchAll();
        json($dispatch);
    }
    if ($action === 'delete') {
        $id = intval($input['id'] ?? 0);
        $pdo->beginTransaction();
        try {
            $pdo->prepare("DELETE FROM customer_ledger WHERE ref_type='invoice' AND ref_id=?")->execute([$id]);
            $pdo->prepare("DELETE FROM ari_ledger WHERE ref_type IN ('dispatch','ari_discount') AND ref_id=?")->execute([$id]);
            $pdo->prepare("DELETE FROM dispatches WHERE id=?")->execute([$id]);
            $pdo->commit();
            json(['success' => true]);
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
