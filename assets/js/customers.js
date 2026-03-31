// ══════════════════════════════════════════════════
//  CUSTOMERS — List, Search, Detail, Ledger, Payment
// ══════════════════════════════════════════════════

// Selected customer for detail view
App.selectedCustomerId = null;
App.custPayDirection = 'in'; // 'in' = receive, 'out' = give

async function loadCustomers() {
    App.customers = await api('api/data.php?entity=customers&action=list');
    if (App.customers.error) { App.customers = []; return; }
    renderCustomerList(App.customers);
    // Fill dropdowns in other sections
    const sel = document.getElementById('pay-customer');
    if (sel) sel.innerHTML = '<option value="">Select Customer</option>' + App.customers.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
    const sel2 = document.getElementById('ledger-customer');
    if (sel2) sel2.innerHTML = '<option value="">Select Customer</option>' + App.customers.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
}

function renderCustomerList(list) {
    document.getElementById('customers-tbody').innerHTML = list.map(c => {
        const bal = parseFloat(c.balance) || 0;
        const balColor = bal > 0 ? 'var(--danger)' : bal < 0 ? 'var(--success)' : 'var(--text3)';
        const balLabel = bal > 0 ? 'DR' : bal < 0 ? 'CR' : '';
        return `<tr style="cursor:pointer;" onclick="openCustomerDetail(${c.id})">
            <td style="font-weight:700;">${c.name}</td>
            <td>${c.phone || '—'}</td>
            <td>${c.city || '—'}</td>
            <td class="text-right" style="font-weight:700;color:${balColor};">${fmtPKR(Math.abs(bal))} ${balLabel}</td>
            <td>
                <button class="btn btn-outline btn-sm" onclick="event.stopPropagation();editCustomer(${c.id})">Edit</button>
                <button class="btn btn-danger btn-sm" onclick="event.stopPropagation();deleteCustomer(${c.id})">Del</button>
            </td>
        </tr>`;
    }).join('');
    if (!list.length) {
        document.getElementById('customers-tbody').innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--text3);padding:24px;">No customers found</td></tr>';
    }
}

function filterCustomers() {
    const q = document.getElementById('cust-search').value.toLowerCase().trim();
    if (!q) { renderCustomerList(App.customers); return; }
    const filtered = App.customers.filter(c =>
        c.name.toLowerCase().includes(q) ||
        (c.phone || '').toLowerCase().includes(q) ||
        (c.city || '').toLowerCase().includes(q)
    );
    renderCustomerList(filtered);
}

// ═══ CUSTOMER DETAIL VIEW ═══
async function openCustomerDetail(id) {
    App.selectedCustomerId = id;
    const c = App.customers.find(x => x.id == id);
    if (!c) return;

    // Switch views
    document.getElementById('cust-list-view').style.display = 'none';
    document.getElementById('cust-detail-view').style.display = 'block';
    document.getElementById('cust-pay-form').style.display = 'none';

    // Fill header
    document.getElementById('cust-detail-name').textContent = c.name;
    document.getElementById('cust-detail-info').textContent = [c.phone, c.city].filter(Boolean).join(' • ') || 'No contact info';

    // Balance card
    const bal = parseFloat(c.balance) || 0;
    const balClass = bal > 0 ? 'dr' : 'cr';
    const balText = bal > 0 ? 'DR — Customer owes you' : bal < 0 ? 'CR — You owe customer' : 'Settled';
    document.getElementById('cust-detail-balance').innerHTML = `
        <div class="ledger-balance ${balClass}" style="font-size:18px;padding:16px 24px;">
            ${fmtPKR(Math.abs(bal))} <span style="font-size:13px;font-weight:500;opacity:0.8;">${balText}</span>
        </div>`;

    // Load ledger
    const data = await api('api/data.php?entity=customer_ledger&action=get&customer_id=' + id);
    let runBal = 0;
    const rows = (data.error ? [] : data);
    document.getElementById('cust-detail-entries').textContent = rows.length + ' entries';
    document.getElementById('cust-ledger-tbody').innerHTML = rows.map(e => {
        runBal += (parseFloat(e.dr_amount) || 0) - (parseFloat(e.cr_amount) || 0);
        const isInvoice = e.ref_type === 'invoice' && e.ref_id;
        const actions = isInvoice ? `
            <div style="display:flex;gap:4px;justify-content:center;flex-wrap:wrap;">
                <button class="btn btn-outline btn-sm" onclick="ledgerViewInvoice(${e.ref_id})" title="View Invoice"><i class="ri-file-text-line"></i></button>
                <button class="btn btn-outline btn-sm" onclick="ledgerPrintInvoice(${e.ref_id})" title="Print"><i class="ri-printer-line"></i></button>
                <button class="btn btn-outline btn-sm" onclick="ledgerShareWhatsApp(${e.ref_id})" title="Share on WhatsApp"><i class="ri-whatsapp-line"></i></button>
                <button class="btn btn-danger btn-sm" onclick="ledgerDeleteInvoice(${e.ref_id})" title="Delete"><i class="ri-delete-bin-line"></i></button>
            </div>` : '';
        return `<tr>
            <td>${e.entry_date}</td>
            <td>${isInvoice ? '<i class="ri-file-text-fill" style="color:var(--primary);margin-right:4px;" title="Invoice"></i>' : ''}${e.description}</td>
            <td class="text-right" style="color:var(--danger);font-weight:600;">${e.dr_amount > 0 ? fmt(e.dr_amount) : ''}</td>
            <td class="text-right" style="color:var(--success);font-weight:600;">${e.cr_amount > 0 ? fmt(e.cr_amount) : ''}</td>
            <td class="text-right" style="font-weight:700;">${fmt(Math.abs(runBal))} ${runBal > 0 ? 'DR' : runBal < 0 ? 'CR' : ''}</td>
            <td style="text-align:center;">${actions}</td>
        </tr>`;
    }).join('');
    if (!rows.length) {
        document.getElementById('cust-ledger-tbody').innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--text3);padding:24px;">No ledger entries yet</td></tr>';
    }
}

function backToCustomerList() {
    document.getElementById('cust-list-view').style.display = 'block';
    document.getElementById('cust-detail-view').style.display = 'none';
    App.selectedCustomerId = null;
}

// ═══ QUICK PAYMENT ═══
function openCustPayment(direction) {
    App.custPayDirection = direction;
    const form = document.getElementById('cust-pay-form');
    form.style.display = 'block';
    form.style.borderLeftColor = direction === 'in' ? 'var(--success)' : 'var(--danger)';
    document.getElementById('cust-pay-title').textContent = direction === 'in' ? 'Receive Payment from Customer' : 'Give Payment to Customer';
    document.getElementById('cust-pay-btn').className = direction === 'in' ? 'btn btn-success' : 'btn btn-danger';
    document.getElementById('cust-pay-amt').value = '';
    document.getElementById('cust-pay-date').value = new Date().toISOString().slice(0, 10);
    document.getElementById('cust-pay-notes').value = '';
    document.getElementById('cust-pay-amt').focus();
}

function closeCustPayForm() {
    document.getElementById('cust-pay-form').style.display = 'none';
}

async function saveCustPayment() {
    const amt = parseFloat(document.getElementById('cust-pay-amt').value);
    if (!amt || amt <= 0) { toast('Enter a valid amount', 'error'); return; }

    const date = document.getElementById('cust-pay-date').value;
    const method = document.getElementById('cust-pay-method').value;
    const notes = document.getElementById('cust-pay-notes').value;
    const cid = App.selectedCustomerId;

    if (App.custPayDirection === 'in') {
        // Receive payment — CR in customer ledger (customer paid you)
        const r = await api('api/data.php', {
            entity: 'customer_payments', action: 'save',
            customer_id: cid, amount: amt, payment_date: date, method: method, notes: notes
        });
        if (r.error) { toast(r.error, 'error'); return; }
        toast('Payment received! Rs. ' + fmt(amt), 'success');
    } else {
        // Give payment — DR in customer ledger (you gave money to customer)
        const r = await api('api/data.php', {
            entity: 'customer_payments', action: 'save_debit',
            customer_id: cid, amount: amt, payment_date: date, method: method, notes: notes
        });
        if (r.error) { toast(r.error, 'error'); return; }
        toast('Payment given! Rs. ' + fmt(amt), 'success');
    }

    closeCustPayForm();
    // Reload customer data and re-open detail
    await loadCustomers();
    openCustomerDetail(cid);
}

// ═══ CUSTOMER CRUD ═══
function openCustomerModal() {
    document.getElementById('cust-id').value = '';
    document.getElementById('cust-name').value = '';
    document.getElementById('cust-phone').value = '';
    document.getElementById('cust-city').value = '';
    document.getElementById('customer-modal-title').textContent = 'Add Customer';
    document.getElementById('customer-modal').classList.add('show');
}
function editCustomer(id) {
    const c = App.customers.find(x => x.id == id);
    if (!c) return;
    document.getElementById('cust-id').value = c.id;
    document.getElementById('cust-name').value = c.name;
    document.getElementById('cust-phone').value = c.phone;
    document.getElementById('cust-city').value = c.city;
    document.getElementById('customer-modal-title').textContent = 'Edit Customer';
    document.getElementById('customer-modal').classList.add('show');
}
async function saveCustomer() {
    const r = await api('api/data.php', {
        entity: 'customers', action: 'save',
        id: document.getElementById('cust-id').value,
        name: document.getElementById('cust-name').value,
        phone: document.getElementById('cust-phone').value,
        city: document.getElementById('cust-city').value
    });
    if (r.error) { toast(r.error, 'error'); return; }
    document.getElementById('customer-modal').classList.remove('show');
    toast('Customer saved!', 'success');
    await loadCustomers();
    // If we were in detail view, refresh it
    if (App.selectedCustomerId) openCustomerDetail(App.selectedCustomerId);
}
async function deleteCustomer(id) {
    if (!confirm('Delete this customer and all related data?')) return;
    await api('api/data.php', { entity: 'customers', action: 'delete', id });
    toast('Deleted', 'success');
    backToCustomerList();
    loadCustomers();
}
