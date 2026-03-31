<?php
function handleProducts($action, $input) {
    global $pdo;

    if ($action === 'list') {
        json($pdo->query("SELECT * FROM products ORDER BY name")->fetchAll());
    }
    if ($action === 'save') {
        $id = intval($input['id'] ?? 0);
        $name = trim($input['name'] ?? '');
        $pp = floatval($input['purchase_price'] ?? 0);
        $sp = floatval($input['selling_price'] ?? 0);
        if (!$name) json(['error' => 'Name required']);

        if ($id > 0) {
            $pdo->prepare("UPDATE products SET name=?, purchase_price=?, selling_price=? WHERE id=?")->execute([$name, $pp, $sp, $id]);
        } else {
            $pdo->prepare("INSERT INTO products (name, purchase_price, selling_price) VALUES (?,?,?) ON DUPLICATE KEY UPDATE purchase_price=VALUES(purchase_price), selling_price=VALUES(selling_price)")->execute([$name, $pp, $sp]);
            $id = $pdo->lastInsertId();
        }
        json(['success' => true, 'id' => $id]);
    }
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM products WHERE id=?")->execute([intval($input['id'] ?? 0)]);
        json(['success' => true]);
    }
}
