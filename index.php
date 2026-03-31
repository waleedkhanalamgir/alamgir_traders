<?php include 'includes/head.php'; ?>
<body>

<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/topbar.php'; ?>

<?php
// Page Sections
include 'includes/sections/smart-invoice.php';
include 'includes/sections/dashboard.php';
include 'includes/sections/customers.php';
include 'includes/sections/products.php';
include 'includes/sections/dispatches.php';
include 'includes/sections/payments.php';
include 'includes/sections/customer-ledger.php';
include 'includes/sections/ari-ledger.php';
include 'includes/sections/expenses.php';
include 'includes/sections/profit.php';
?>

    </div><!-- /container -->
</div><!-- /main -->

<?php
// Modals
include 'includes/modals/customer-modal.php';
include 'includes/modals/product-modal.php';
include 'includes/modals/generic-modal.php';
?>

<?php include 'includes/scripts.php'; ?>

</body>
</html>
