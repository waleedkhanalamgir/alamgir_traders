<?php
function handleAriLedger($action, $input) {
    global $pdo;

    if ($action === 'get') {
        $dateFrom = $_GET['from'] ?? '';
        $dateTo = $_GET['to'] ?? '';
        $q = "SELECT * FROM ari_ledger WHERE 1=1";
        $params = [];
        if ($dateFrom) { $q .= " AND entry_date >= ?"; $params[] = $dateFrom; }
        if ($dateTo) { $q .= " AND entry_date <= ?"; $params[] = $dateTo; }
        $q .= " ORDER BY entry_date ASC, id ASC";
        $stmt = $pdo->prepare($q);
        $stmt->execute($params);
        json($stmt->fetchAll());
    }
    if ($action === 'summary') {
        $row = $pdo->query("SELECT
            COALESCE(SUM(cr_amount),0) as total_cr,
            COALESCE(SUM(dr_amount),0) as total_dr,
            COALESCE(SUM(cr_amount),0) - COALESCE(SUM(dr_amount),0) as balance
            FROM ari_ledger")->fetch();
        json($row);
    }
}
