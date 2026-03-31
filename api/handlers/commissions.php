<?php
function handleCommissions($action, $input) {
    global $pdo;

    if ($action === 'list') {
        json($pdo->query("SELECT * FROM commissions ORDER BY commission_date DESC")->fetchAll());
    }
    if ($action === 'save') {
        $id = intval($input['id'] ?? 0);
        $desc = trim($input['description'] ?? '');
        $amt = floatval($input['amount'] ?? 0);
        $date = $input['commission_date'] ?? date('Y-m-d');
        if (!$desc || !$amt) json(['error' => 'Description and amount required']);

        if ($id > 0) {
            $pdo->prepare("UPDATE commissions SET description=?, amount=?, commission_date=? WHERE id=?")->execute([$desc, $amt, $date, $id]);
        } else {
            $pdo->prepare("INSERT INTO commissions (description, amount, commission_date) VALUES (?,?,?)")->execute([$desc, $amt, $date]);
        }
        json(['success' => true]);
    }
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM commissions WHERE id=?")->execute([intval($input['id'] ?? 0)]);
        json(['success' => true]);
    }
}
