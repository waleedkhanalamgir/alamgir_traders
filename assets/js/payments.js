// ══════════════════════════════════════════════════
//  PAYMENTS
// ══════════════════════════════════════════════════
async function loadPayments() {
    await loadCustomers();
    const cp = await api('api/data.php?entity=customer_payments&action=list');
    document.getElementById('cpay-tbody').innerHTML = (cp.error ? [] : cp).map(p => `<tr>
        <td>${p.payment_date}</td><td style="font-weight:600;">${p.customer_name}</td>
        <td class="text-right" style="font-weight:700;">${fmtPKR(p.amount)}</td>
        <td>${p.method}</td><td>${p.notes || '—'}</td>
        <td><button class="btn btn-danger btn-sm" onclick="delCPay(${p.id})">Del</button></td>
    </tr>`).join('');

    const ap = await api('api/data.php?entity=ari_payments&action=list');
    document.getElementById('apay-tbody').innerHTML = (ap.error ? [] : ap).map(p => `<tr>
        <td>${p.payment_date}</td>
        <td class="text-right" style="font-weight:700;">${fmtPKR(p.amount)}</td>
        <td>${p.method}</td><td>${p.notes || '—'}</td>
        <td><button class="btn btn-danger btn-sm" onclick="delAPay(${p.id})">Del</button></td>
    </tr>`).join('');
}
async function saveCPay() {
    const r = await api('api/data.php', {
        entity: 'customer_payments', action: 'save',
        customer_id: document.getElementById('pay-customer').value,
        amount: document.getElementById('pay-amount').value,
        payment_date: document.getElementById('pay-date').value,
        method: document.getElementById('pay-method').value,
        notes: document.getElementById('pay-notes').value
    });
    if (r.error) { toast(r.error, 'error'); return; }
    toast('Payment saved!', 'success'); loadPayments();
    document.getElementById('pay-amount').value = '';
    document.getElementById('pay-notes').value = '';
}
async function delCPay(id) {
    if (!confirm('Delete?')) return;
    await api('api/data.php', { entity: 'customer_payments', action: 'delete', id });
    toast('Deleted', 'success'); loadPayments();
}
async function saveAPay() {
    const r = await api('api/data.php', {
        entity: 'ari_payments', action: 'save',
        amount: document.getElementById('apay-amount').value,
        payment_date: document.getElementById('apay-date').value,
        method: document.getElementById('apay-method').value,
        notes: document.getElementById('apay-notes').value
    });
    if (r.error) { toast(r.error, 'error'); return; }
    toast('Payment saved!', 'success'); loadPayments();
    document.getElementById('apay-amount').value = '';
    document.getElementById('apay-notes').value = '';
}
async function saveAPayIn() {
    const r = await api('api/data.php', {
        entity: 'ari_payments', action: 'save_credit',
        amount: document.getElementById('apay-in-amount').value,
        payment_date: document.getElementById('apay-in-date').value,
        method: document.getElementById('apay-in-method').value,
        notes: document.getElementById('apay-in-notes').value
    });
    if (r.error) { toast(r.error, 'error'); return; }
    toast('Payment received from ARI!', 'success'); loadPayments();
    document.getElementById('apay-in-amount').value = '';
    document.getElementById('apay-in-notes').value = '';
}
async function delAPay(id) {
    if (!confirm('Delete?')) return;
    await api('api/data.php', { entity: 'ari_payments', action: 'delete', id });
    toast('Deleted', 'success'); loadPayments();
}
