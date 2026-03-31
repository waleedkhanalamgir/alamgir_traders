// ══════════════════════════════════
//  GLOBAL STATE
// ══════════════════════════════════
const App = {
    customers: [],
    products: [],
    dispatches: [],
    parsedInvoices: [],
    currentInvoice: null,
    currentInvoiceIdx: null
};

// ══════════════════════════════════
//  API HELPER
// ══════════════════════════════════
async function api(url, data) {
    try {
        const opts = data ? {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        } : {};
        const r = await fetch(url, opts);
        return await r.json();
    } catch (e) {
        console.error('API Error:', e);
        return { error: e.message };
    }
}

// ══════════════════════════════════
//  UTILITY
// ══════════════════════════════════
function fmt(n) {
    if (!n && n !== 0) return '0';
    return new Intl.NumberFormat('en-PK', { minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(n);
}
function fmtPKR(n) { return 'Rs. ' + fmt(n); }

function toast(msg, type) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.className = 'toast show ' + (type || '');
    setTimeout(() => t.className = 'toast', 3000);
}

function showSection(name) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.getElementById('sec-' + name).classList.add('active');
    document.querySelectorAll('.sidebar-nav a').forEach(a => a.classList.remove('active'));
    const link = document.querySelector(`[data-sec="${name}"]`);
    if (link) link.classList.add('active');
    document.querySelector('.topbar h1').textContent = link ? link.textContent.trim() : '';
    document.querySelector('.sidebar').classList.remove('open');
    window.scrollTo(0, 0);
    // Load data for section
    if (name === 'customers') loadCustomers();
    if (name === 'products') loadProducts();
    if (name === 'dispatches') loadDispatches();
    if (name === 'payments') loadPayments();
    if (name === 'customer-ledger') loadCustomerLedger();
    if (name === 'ari-ledger') loadAriLedger();
    if (name === 'expenses') loadExpenses();
    if (name === 'dashboard') loadDashboard();
    if (name === 'profit') loadProfit();
}

function toggleMenu() { document.querySelector('.sidebar').classList.toggle('open'); }

// ═══ INIT ═══
document.getElementById('paste-input')?.addEventListener('input', function () {
    document.getElementById('btn-parse').disabled = !this.value.trim();
});
