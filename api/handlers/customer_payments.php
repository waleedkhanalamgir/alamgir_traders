<?php
function handleCustomerPayments($action, $input) {
    global $pdo;

    if ($action === 'list') {
        $cid = intval($_GET['customer_id'] ?? 0);
        $q = "SELECT cp.*, c.name as customer_name FROM customer_payments cp JOIN customers c ON cp.customer_id = c.id";
        if ($cid) $q .= " WHERE cp.customer_id = $cid";
        $q .= " ORDER BY cp.payment_date DESC";
        json($pdo->query($q)->fetchAll());
    }
    if ($action === 'save') {
        $id = intval($input['id'] ?? 0);
        $cid = intval($input['customer_id'] ?? 0);
        $amt = floatval($input['amount'] ?? 0);
        $date = $input['payment_date'] ?? date('Y-m-d');
        $method = $input['method'] ?? 'Cash';
        $notes = $input['notes'] ?? '';
        if (!$cid || !$amt) json(['error' => 'Customer and amount required']);

        if ($id > 0) {
            $pdo->prepare("UPDATE customer_payments SET customer_id=?, amount=?, payment_date=?, method=?, notes=? WHERE id=?")->execute([$cid, $amt, $date, $method, $notes, $id]);
            $pdo->prepare("UPDATE customer_ledger SET customer_id=?, entry_date=?, cr_amount=?, description=? WHERE ref_type='payment' AND ref_id=?")->execute([$cid, $date, $amt, "Payment Received ($method) $notes", $id]);
        } else {
            $pdo->prepare("INSERT INTO customer_payments (customer_id, amount, payment_date, method, notes) VALUES (?,?,?,?,?)")->execute([$cid, $amt, $date, $method, $notes]);
            $payId = $pdo->lastInsertId();
            $pdo->prepare("INSERT INTO customer_ledger (customer_id, entry_date, description, dr_amount, cr_amount, ref_type, ref_id) VALUES (?,?,?,0,?,'payment',?)")->execute([$cid, $date, "Payment Received ($method) $notes", $amt, $payId]);
        }
        json(['success' => true]);
    }
    if ($action === 'save_debit') {
        // Give payment TO customer — DR entry (you gave money)
        $cid = intval($input['customer_id'] ?? 0);
        $amt = floatval($input['amount'] ?? 0);
        $date = $input['payment_date'] ?? date('Y-m-d');
        $method = $input['method'] ?? 'Cash';
        $notes = $input['notes'] ?? '';
        if (!$cid || !$amt) json(['error' => 'Customer and amount required']);

        $pdo->prepare("INSERT INTO customer_payments (customer_id, amount, payment_date, method, notes) VALUES (?,?,?,?,?)")->execute([$cid, $amt, $date, $method, 'GIVEN: ' . $notes]);
        $payId = $pdo->lastInsertId();
        // CR in ledger = reduces what customer owes (you gave them money)
        $pdo->prepare("INSERT INTO customer_ledger (customer_id, entry_date, description, dr_amount, cr_amount, ref_type, ref_id) VALUES (?,?,?,0,?,'payment',?)")->execute([$cid, $date, "Payment Given ($method) $notes", $amt, $payId]);
        json(['success' => true]);
    }
    if ($action === 'delete') {
        $id = intval($input['id'] ?? 0);
        $pdo->prepare("DELETE FROM customer_ledger WHERE ref_type='payment' AND ref_id=?")->execute([$id]);
        $pdo->prepare("DELETE FROM customer_payments WHERE id=?")->execute([$id]);
        json(['success' => true]);
    }
}
