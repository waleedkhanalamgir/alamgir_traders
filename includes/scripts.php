<!-- Toast -->
<div id="toast" class="toast"></div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="assets/js/app.js"></script>
<script src="assets/js/smart-invoice.js"></script>
<script src="assets/js/customers.js"></script>
<script src="assets/js/products.js"></script>
<script src="assets/js/dispatches.js"></script>
<script src="assets/js/payments.js"></script>
<script src="assets/js/ledger.js"></script>
<script src="assets/js/expenses.js"></script>
<script src="assets/js/dashboard.js"></script>
<script src="assets/js/profit.js"></script>
<script>
// Set default dates
document.getElementById('pay-date').value = new Date().toISOString().slice(0,10);
document.getElementById('apay-date').value = new Date().toISOString().slice(0,10);
document.getElementById('exp-date').value = new Date().toISOString().slice(0,10);
document.getElementById('comm-date').value = new Date().toISOString().slice(0,10);
if (document.getElementById('apay-in-date')) document.getElementById('apay-in-date').value = new Date().toISOString().slice(0,10);
</script>
