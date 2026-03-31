<?php
function handleCustomers($action, $input) {
    global $pdo;

    if ($action === 'list') {
        $rows = $pdo->query("SELECT c.*,
            COALESCE((SELECT SUM(dr_amount) - SUM(cr_amount) FROM customer_ledger WHERE customer_id = c.id), 0) as balance
            FROM customers c ORDER BY c.name")->fetchAll();
        json($rows);
    }
    if ($action === 'save') {
        $id = intval($input['id'] ?? 0);
        $name = trim($input['name'] ?? '');
        $phone = trim($input['phone'] ?? '');
        $city = trim($input['city'] ?? '');
        if (!$name) json(['error' => 'Name required']);

        if ($id > 0) {
            $pdo->prepare("UPDATE customers SET name=?, phone=?, city=? WHERE id=?")->execute([$name, $phone, $city, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO customers (name, phone, city) VALUES (?,?,?) ON DUPLICATE KEY UPDATE phone=VALUES(phone), city=VALUES(city)");
            $stmt->execute([$name, $phone, $city]);
            $id = $pdo->lastInsertId();
        }
        json(['success' => true, 'id' => $id]);
    }
    if ($action === 'delete') {
        $id = intval($input['id'] ?? 0);
        $pdo->prepare("DELETE FROM customers WHERE id=?")->execute([$id]);
        json(['success' => true]);
    }
}
