<?php
function handleAriPayments($action, $input) {
    global $pdo;

    if ($action === 'list') {
        json($pdo->query("SELECT * FROM ari_payments ORDER BY payment_date DESC")->fetchAll());
    }
    if ($action === 'save') {
        $id = intval($input['id'] ?? 0);
        $amt = floatval($input['amount'] ?? 0);
        $date = $input['payment_date'] ?? date('Y-m-d');
        $method = $input['method'] ?? 'Cash';
        $notes = $input['notes'] ?? '';
        if (!$amt) json(['error' => 'Amount required']);

        if ($id > 0) {
            $pdo->prepare("UPDATE ari_payments SET amount=?, payment_date=?, method=?, notes=? WHERE id=?")->execute([$amt, $date, $method, $notes, $id]);
            $pdo->prepare("UPDATE ari_ledger SET entry_date=?, dr_amount=?, description=? WHERE ref_type='ari_payment' AND ref_id=?")->execute([$date, $amt, "Payment to ARI ($method) $notes", $id]);
        } else {
            $pdo->prepare("INSERT INTO ari_payments (amount, payment_date, method, notes) VALUES (?,?,?,?)")->execute([$amt, $date, $method, $notes]);
            $payId = $pdo->lastInsertId();
            $pdo->prepare("INSERT INTO ari_ledger (entry_date, description, dr_amount, cr_amount, ref_type, ref_id) VALUES (?,?,?,0,'ari_payment',?)")->execute([$date, "Payment to ARI ($method) $notes", $amt, $payId]);
        }
        json(['success' => true]);
    }
    if ($action === 'save_credit') {
        $amt = floatval($input['amount'] ?? 0);
        $date = $input['payment_date'] ?? date('Y-m-d');
        $method = $input['method'] ?? 'Cash';
        $notes = $input['notes'] ?? '';
        if (!$amt) json(['error' => 'Amount required']);

        $pdo->prepare("INSERT INTO ari_payments (amount, payment_date, method, notes) VALUES (?,?,?,?)")->execute([$amt, $date, $method, "RECEIVED: $notes"]);
        $payId = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO ari_ledger (entry_date, description, dr_amount, cr_amount, ref_type, ref_id) VALUES (?,?,0,?,'ari_payment_in',?)")->execute([$date, "Received from ARI ($method) $notes", $amt, $payId]);
        json(['success' => true]);
    }
    if ($action === 'delete') {
        $id = intval($input['id'] ?? 0);
        $pdo->prepare("DELETE FROM ari_ledger WHERE ref_type IN ('ari_payment','ari_payment_in') AND ref_id=?")->execute([$id]);
        $pdo->prepare("DELETE FROM ari_payments WHERE id=?")->execute([$id]);
        json(['success' => true]);
    }
}
