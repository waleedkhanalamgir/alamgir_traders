<?php
function handleDashboard($action) {
    global $pdo;

    if ($action === 'stats') {
        $stats = [];
        $stats['total_customers'] = $pdo->query("SELECT COUNT(*) as c FROM customers")->fetch()['c'];
        $stats['total_dispatches'] = $pdo->query("SELECT COUNT(*) as c FROM dispatches")->fetch()['c'];
        $stats['total_invoiced'] = $pdo->query("SELECT COUNT(*) as c FROM dispatches WHERE status='invoiced'")->fetch()['c'];
        $stats['total_products'] = $pdo->query("SELECT COUNT(*) as c FROM products")->fetch()['c'];

        $ari = $pdo->query("SELECT COALESCE(SUM(cr_amount),0) as cr, COALESCE(SUM(dr_amount),0) as dr FROM ari_ledger")->fetch();
        $stats['ari_balance'] = $ari['cr'] - $ari['dr'];

        $cust = $pdo->query("SELECT COALESCE(SUM(dr_amount),0) as dr, COALESCE(SUM(cr_amount),0) as cr FROM customer_ledger")->fetch();
        $stats['customer_receivables'] = $cust['dr'] - $cust['cr'];

        $stats['total_selling'] = $pdo->query("SELECT COALESCE(SUM(selling_total),0) as t FROM dispatches WHERE status='invoiced'")->fetch()['t'];
        $stats['total_ari_purchases'] = $pdo->query("SELECT COALESCE(SUM(ari_total),0) as t FROM dispatches")->fetch()['t'];

        $stats['monthly'] = $pdo->query("SELECT
            DATE_FORMAT(dispatch_date, '%Y-%m') as month,
            SUM(ari_total) as ari_total,
            SUM(selling_total) as selling_total,
            COUNT(*) as dispatches
            FROM dispatches WHERE status='invoiced'
            GROUP BY DATE_FORMAT(dispatch_date, '%Y-%m')
            ORDER BY month DESC LIMIT 6")->fetchAll();

        $stats['top_customers'] = $pdo->query("SELECT c.name, c.city,
            COUNT(d.id) as invoices,
            SUM(d.selling_total) as total_sales
            FROM customers c JOIN dispatches d ON c.id = d.customer_id
            WHERE d.status = 'invoiced'
            GROUP BY c.id ORDER BY total_sales DESC LIMIT 10")->fetchAll();

        $stats['top_products'] = $pdo->query("SELECT product_name,
            SUM(qty) as total_qty,
            SUM(qty * selling_rate) as total_sales
            FROM dispatch_items di JOIN dispatches d ON di.dispatch_id = d.id
            WHERE d.status = 'invoiced'
            GROUP BY product_name ORDER BY total_sales DESC LIMIT 10")->fetchAll();

        json($stats);
    }
}
