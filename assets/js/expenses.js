// ══════════════════════════════════════════════════
//  EXPENSES
// ══════════════════════════════════════════════════
async function loadExpenses() {
    const data = await api('api/data.php?entity=expenses&action=list');
    document.getElementById('expenses-tbody').innerHTML = (data.error ? [] : data).map(e => `<tr>
        <td>${e.expense_date}</td><td>${e.description}</td>
        <td class="text-right" style="font-weight:700;">${fmtPKR(e.amount)}</td>
        <td><button class="btn btn-danger btn-sm" onclick="delExpense(${e.id})">Del</button></td>
    </tr>`).join('');
    loadCommissions();
}
async function saveExpense() {
    const r = await api('api/data.php', {
        entity: 'expenses', action: 'save',
        description: document.getElementById('exp-desc').value,
        amount: document.getElementById('exp-amt').value,
        expense_date: document.getElementById('exp-date').value
    });
    if (r.error) { toast(r.error, 'error'); return; }
    toast('Saved!', 'success'); loadExpenses();
    document.getElementById('exp-desc').value = ''; document.getElementById('exp-amt').value = '';
}
async function delExpense(id) {
    if (!confirm('Delete?')) return;
    await api('api/data.php', { entity: 'expenses', action: 'delete', id });
    toast('Deleted', 'success'); loadExpenses();
}

// ══════════════════════════════════════════════════
//  COMMISSIONS
// ══════════════════════════════════════════════════
async function loadCommissions() {
    const data = await api('api/data.php?entity=commissions&action=list');
    document.getElementById('comm-tbody').innerHTML = (data.error ? [] : data).map(c => `<tr>
        <td>${c.commission_date}</td><td>${c.description}</td>
        <td class="text-right" style="font-weight:700;color:var(--success);">${fmtPKR(c.amount)}</td>
        <td><button class="btn btn-danger btn-sm" onclick="delCommission(${c.id})">Del</button></td>
    </tr>`).join('');
}
async function saveCommission() {
    const r = await api('api/data.php', {
        entity: 'commissions', action: 'save',
        description: document.getElementById('comm-desc').value,
        amount: document.getElementById('comm-amt').value,
        commission_date: document.getElementById('comm-date').value
    });
    if (r.error) { toast(r.error, 'error'); return; }
    toast('Commission saved!', 'success'); loadCommissions();
    document.getElementById('comm-desc').value = ''; document.getElementById('comm-amt').value = '';
}
async function delCommission(id) {
    if (!confirm('Delete?')) return;
    await api('api/data.php', { entity: 'commissions', action: 'delete', id });
    toast('Deleted', 'success'); loadCommissions();
}
