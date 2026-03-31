<?php
function handleProfit($action) {
    global $pdo;

    if ($action === 'report') {
        $month = $_GET['month'] ?? '';
        $isAll = (!$month || $month === 'all');

        // Available months for dropdown
        $availMonths = $pdo->query("SELECT DISTINCT DATE_FORMAT(dispatch_date, '%Y-%m') as m
            FROM dispatches WHERE status='invoiced' AND dispatch_date != '0000-00-00'
            ORDER BY m DESC")->fetchAll(PDO::FETCH_COLUMN);

        // Invoices
        if ($isAll) {
            $stmt = $pdo->query("SELECT d.*, c.name as customer_name,
                (SELECT SUM(qty) FROM dispatch_items WHERE dispatch_id = d.id) as total_qty
                FROM dispatches d JOIN customers c ON d.customer_id = c.id
                WHERE d.status = 'invoiced'
                ORDER BY d.dispatch_date");
        } else {
            $stmt = $pdo->prepare("SELECT d.*, c.name as customer_name,
                (SELECT SUM(qty) FROM dispatch_items WHERE dispatch_id = d.id) as total_qty
                FROM dispatches d JOIN customers c ON d.customer_id = c.id
                WHERE d.status = 'invoiced' AND DATE_FORMAT(d.dispatch_date, '%Y-%m') = ?
                ORDER BY d.dispatch_date");
            $stmt->execute([$month]);
        }
        $invoices = $stmt->fetchAll();

        $totalSelling = 0; $totalAri = 0; $totalDiscount = 0; $totalClientDiscount = 0;
        foreach ($invoices as $inv) {
            $totalSelling += $inv['selling_total'];
            $totalAri += $inv['ari_total'];
            $totalDiscount += $inv['discount_amount'];
            $totalClientDiscount += $inv['client_discount_amount'] ?? 0;
        }

        $actualAriCost = $totalAri - $totalDiscount;
        $productMargin = $totalSelling - $actualAriCost;

        // Expenses & Commission
        if ($isAll) {
            $freight = $pdo->query("SELECT COALESCE(SUM(amount),0) as total FROM expenses")->fetch()['total'];
            $commission = $pdo->query("SELECT COALESCE(SUM(amount),0) as total FROM commissions")->fetch()['total'];
        } else {
            $stmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) as total FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = ?");
            $stmt->execute([$month]);
            $freight = $stmt->fetch()['total'];
            $stmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) as total FROM commissions WHERE DATE_FORMAT(commission_date, '%Y-%m') = ?");
            $stmt->execute([$month]);
            $commission = $stmt->fetch()['total'];
        }

        $netProfit = $productMargin - $freight + $commission;

        json([
            'month' => $isAll ? 'all' : $month,
            'available_months' => $availMonths,
            'invoices' => $invoices,
            'total_selling' => $totalSelling,
            'total_ari' => $totalAri,
            'total_discount' => $totalDiscount,
            'total_client_discount' => $totalClientDiscount,
            'actual_ari_cost' => $actualAriCost,
            'product_margin' => $productMargin,
            'commission' => $commission,
            'freight' => $freight,
            'net_profit' => $netProfit
        ]);
    }
}
