<?php
function handleExpenses($action, $input) {
    global $pdo;

    if ($action === 'list') {
        json($pdo->query("SELECT * FROM expenses ORDER BY expense_date DESC")->fetchAll());
    }
    if ($action === 'save') {
        $id = intval($input['id'] ?? 0);
        $desc = trim($input['description'] ?? '');
        $amt = floatval($input['amount'] ?? 0);
        $date = $input['expense_date'] ?? date('Y-m-d');
        if (!$desc || !$amt) json(['error' => 'Description and amount required']);

        if ($id > 0) {
            $pdo->prepare("UPDATE expenses SET description=?, amount=?, expense_date=? WHERE id=?")->execute([$desc, $amt, $date, $id]);
        } else {
            $pdo->prepare("INSERT INTO expenses (description, amount, expense_date) VALUES (?,?,?)")->execute([$desc, $amt, $date]);
        }
        json(['success' => true]);
    }
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM expenses WHERE id=?")->execute([intval($input['id'] ?? 0)]);
        json(['success' => true]);
    }
}
