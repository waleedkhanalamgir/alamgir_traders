<?php
function handleSmartInvoice($action, $input) {
    global $pdo;

    if ($action === 'check_dc') {
        $dc = $input['dc_number'] ?? '';
        $customerName = trim($input['customer_name'] ?? '');
        $stmt = $pdo->prepare("SELECT d.id, d.status FROM dispatches d JOIN customers c ON d.customer_id = c.id WHERE d.dc_number = ? AND c.name = ?");
        $stmt->execute([$dc, $customerName]);
        $row = $stmt->fetch();
        if ($row) {
            json(['exists' => true, 'dispatch_id' => $row['id'], 'status' => $row['status']]);
        } else {
            json(['exists' => false]);
        }
    }

    if ($action === 'save') {
        $dc = $input['dc_number'] ?? '';
        $customerName = trim($input['customer_name'] ?? '');
        $date = $input['date'] ?? date('Y-m-d');
        $items = $input['items'] ?? [];
        $discounts = $input['discounts'] ?? [];
        $sellingPrices = $input['selling_prices'] ?? [];

        if (!$dc || !$customerName || empty($items)) {
            json(['error' => 'Missing required fields: dc_number, customer_name, items']);
        }

        // 1. CHECK DC + CUSTOMER DUPLICATE
        $stmt = $pdo->prepare("SELECT d.id FROM dispatches d JOIN customers c ON d.customer_id = c.id WHERE d.dc_number = ? AND c.name = ?");
        $stmt->execute([$dc, $customerName]);
        if ($stmt->fetch()) {
            json(['error' => "DC $dc for customer $customerName already exists! Invoice already saved.", 'duplicate' => true]);
        }

        // Convert date format dd/mm/yyyy to yyyy-mm-dd
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $date, $m)) {
            $day = (int)$m[1];
            $month = (int)$m[2];
            $year = (int)$m[3];
            if (checkdate($month, $day, $year)) {
                $date = $m[3] . '-' . str_pad($m[2],2,'0',STR_PAD_LEFT) . '-' . str_pad($m[1],2,'0',STR_PAD_LEFT);
            } else {
                $date = '';
            }
        }
        // If date is empty or invalid, default to today
        if (!$date || $date === '0000-00-00' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = date('Y-m-d');
        }

        $pdo->beginTransaction();
        try {
            // 2. FIND OR CREATE CUSTOMER
            $stmt = $pdo->prepare("SELECT id FROM customers WHERE name = ?");
            $stmt->execute([$customerName]);
            $cust = $stmt->fetch();
            if ($cust) {
                $customerId = $cust['id'];
            } else {
                $stmt = $pdo->prepare("INSERT INTO customers (name, city) VALUES (?, '')");
                $stmt->execute([$customerName]);
                $customerId = $pdo->lastInsertId();
            }

            // 3. CALCULATE TOTALS
            $ariTotal = 0;
            $sellingTotal = 0;
            $processedItems = [];

            foreach ($items as $i => $item) {
                $name = trim($item['name'] ?? '');
                $qty = floatval($item['qty'] ?? 0);
                $ariRate = floatval($item['ari_rate'] ?? $item['rate'] ?? 0);
                $sellingRate = floatval($item['selling_rate'] ?? $sellingPrices[$i] ?? $ariRate);

                if (!$name || $qty <= 0) continue;

                // Find or create product
                $stmt = $pdo->prepare("SELECT id, selling_price FROM products WHERE name = ?");
                $stmt->execute([$name]);
                $prod = $stmt->fetch();
                if ($prod) {
                    $productId = $prod['id'];
                    if ($sellingRate == $ariRate && $prod['selling_price'] > 0) {
                        $sellingRate = $prod['selling_price'];
                    }
                    $pdo->prepare("UPDATE products SET purchase_price = ? WHERE id = ? AND purchase_price != ?")->execute([$ariRate, $productId, $ariRate]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO products (name, purchase_price, selling_price) VALUES (?, ?, ?)");
                    $stmt->execute([$name, $ariRate, $ariRate]);
                    $productId = $pdo->lastInsertId();
                }

                $ariTotal += $qty * $ariRate;
                $sellingTotal += $qty * $sellingRate;
                $processedItems[] = [
                    'product_id' => $productId,
                    'product_name' => $name,
                    'qty' => $qty,
                    'ari_rate' => $ariRate,
                    'selling_rate' => $sellingRate
                ];
            }

            // 4. CALCULATE ARI DISCOUNT
            $totalDiscountAmt = 0;
            $discountText = '';
            $discountPct = 0;
            foreach ($discounts as $d) {
                $pct = floatval($d['percentage'] ?? 0);
                $amt = floatval($d['amount'] ?? 0);
                if ($amt > 0) {
                    $totalDiscountAmt += $amt;
                } elseif ($pct > 0) {
                    $totalDiscountAmt += $ariTotal * $pct / 100;
                }
                $discountPct = $pct;
                $discountText = $d['text'] ?? ($pct . '% Discount');
            }

            // 5. CALCULATE CLIENT DISCOUNT
            $custDiscountAmt = 0;
            $custDiscountType = $input['client_discount_type'] ?? 'percentage';
            $custDiscountValue = floatval($input['client_discount_value'] ?? 0);
            if ($custDiscountType === 'fixed' && $custDiscountValue > 0) {
                $custDiscountAmt = $custDiscountValue;
            } elseif ($custDiscountType === 'percentage' && $custDiscountValue > 0) {
                $custDiscountAmt = $sellingTotal * $custDiscountValue / 100;
            }

            $netSellingTotal = $sellingTotal - $custDiscountAmt;

            // 6. CREATE DISPATCH
            $stmt = $pdo->prepare("INSERT INTO dispatches
                (dc_number, customer_id, dispatch_date, status, ari_total, selling_total, discount_text, discount_percentage, discount_amount, client_discount_type, client_discount_value, client_discount_amount)
                VALUES (?, ?, ?, 'invoiced', ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$dc, $customerId, $date, $ariTotal, $netSellingTotal, $discountText, $discountPct, $totalDiscountAmt, $custDiscountType, $custDiscountValue, $custDiscountAmt]);
            $dispatchId = $pdo->lastInsertId();

            // 7. CREATE DISPATCH ITEMS
            $stmtItem = $pdo->prepare("INSERT INTO dispatch_items
                (dispatch_id, product_id, product_name, qty, ari_rate, selling_rate) VALUES (?,?,?,?,?,?)");
            foreach ($processedItems as $pi) {
                $stmtItem->execute([$dispatchId, $pi['product_id'], $pi['product_name'], $pi['qty'], $pi['ari_rate'], $pi['selling_rate']]);
            }

            // 8. CUSTOMER LEDGER — Invoice DR (customer owes you)
            $ledgerDesc = "Invoice $dc";
            if ($custDiscountAmt > 0) {
                $ledgerDesc .= " (Discount: Rs. " . number_format($custDiscountAmt, 0) . ")";
            }
            $stmt = $pdo->prepare("INSERT INTO customer_ledger
                (customer_id, entry_date, description, dr_amount, cr_amount, ref_type, ref_id) VALUES (?,?,?,?,0,'invoice',?)");
            $stmt->execute([$customerId, $date, $ledgerDesc, $netSellingTotal, $dispatchId]);

            // 9. ARI LEDGER — Goods received CR (you owe ARI)
            $stmt = $pdo->prepare("INSERT INTO ari_ledger
                (entry_date, description, dr_amount, cr_amount, ref_type, ref_id) VALUES (?,?,0,?,'dispatch',?)");
            $stmt->execute([$date, "Goods Received $dc - $customerName", $ariTotal, $dispatchId]);

            // ARI Discount DR (reduces what you owe)
            if ($totalDiscountAmt > 0) {
                $stmt = $pdo->prepare("INSERT INTO ari_ledger
                    (entry_date, description, dr_amount, cr_amount, ref_type, ref_id) VALUES (?,?,?,0,'ari_discount',?)");
                $stmt->execute([$date, "$discountText on $dc", $totalDiscountAmt, $dispatchId]);
            }

            $pdo->commit();
            json([
                'success' => true,
                'dispatch_id' => $dispatchId,
                'customer_id' => $customerId,
                'message' => "Invoice $dc saved! Customer: $customerName, ARI Total: Rs. " . number_format($ariTotal, 0) . ", Net Selling: Rs. " . number_format($netSellingTotal, 0)
            ]);

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    if ($action === 'delete') {
        $id = intval($input['id'] ?? 0);
        if (!$id) json(['error' => 'Missing dispatch id']);

        $pdo->beginTransaction();
        try {
            $pdo->prepare("DELETE FROM customer_ledger WHERE ref_type = 'invoice' AND ref_id = ?")->execute([$id]);
            $pdo->prepare("DELETE FROM ari_ledger WHERE ref_type IN ('dispatch','ari_discount') AND ref_id = ?")->execute([$id]);
            $pdo->prepare("DELETE FROM dispatches WHERE id = ?")->execute([$id]);
            $pdo->commit();
            json(['success' => true]);
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
