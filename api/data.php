<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

$entity = $_GET['entity'] ?? $_POST['entity'] ?? '';
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// For POST with JSON body
$input = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true);
    if ($input) {
        $entity = $input['entity'] ?? $entity;
        $action = $input['action'] ?? $action;
    }
}

function json($data) { echo json_encode($data); exit; }

// Load handler files
$handlers = [
    'smart_invoice', 'customers', 'products', 'dispatches',
    'customer_payments', 'ari_payments', 'expenses', 'commissions',
    'customer_ledger', 'ari_ledger', 'dashboard', 'profit'
];
foreach ($handlers as $h) {
    require_once __DIR__ . "/handlers/$h.php";
}

try {
    switch ($entity) {
        case 'smart_invoice': handleSmartInvoice($action, $input); break;
        case 'customers': handleCustomers($action, $input); break;
        case 'products': handleProducts($action, $input); break;
        case 'dispatches': handleDispatches($action, $input); break;
        case 'customer_payments': handleCustomerPayments($action, $input); break;
        case 'ari_payments': handleAriPayments($action, $input); break;
        case 'expenses': handleExpenses($action, $input); break;
        case 'commissions': handleCommissions($action, $input); break;
        case 'customer_ledger': handleCustomerLedger($action, $input); break;
        case 'ari_ledger': handleAriLedger($action, $input); break;
        case 'dashboard': handleDashboard($action); break;
        case 'profit': handleProfit($action); break;
        default: json(['error' => 'Unknown entity']); break;
    }
} catch (Exception $e) {
    json(['error' => $e->getMessage()]);
}
