<?php
function handleCustomerLedger($action, $input) {
    global $pdo;

    if ($action === 'get') {
        $cid = intval($_GET['customer_id'] ?? 0);
        if (!$cid) json([]);
        $stmt = $pdo->prepare("SELECT * FROM customer_ledger WHERE customer_id = ? ORDER BY entry_date ASC, id ASC");
        $stmt->execute([$cid]);
        json($stmt->fetchAll());
    }
}
