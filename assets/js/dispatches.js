// ══════════════════════════════════════════════════
//  DISPATCHES
// ══════════════════════════════════════════════════
async function loadDispatches() {
    App.dispatches = await api('api/data.php?entity=dispatches&action=list');
    if (App.dispatches.error) { App.dispatches = []; return; }
    document.getElementById('dispatches-tbody').innerHTML = App.dispatches.map(d => {
        const disc = d.discount_amount > 0 ? `<br><small style="color:var(--success)">-${fmtPKR(d.discount_amount)} disc</small>` : '';
        return `<tr>
        <td><span class="badge badge-dc">${d.dc_number}</span></td>
        <td>${d.dispatch_date}</td>
        <td style="font-weight:600;">${d.customer_name}</td>
        <td>${d.customer_city || '—'}</td>
        <td class="text-right">${d.total_qty || 0}</td>
        <td class="text-right">${fmtPKR(d.ari_total)}${disc}</td>
        <td class="text-right" style="font-weight:700;color:var(--success);">${fmtPKR(d.selling_total)}</td>
        <td><span class="badge badge-${d.status}">${d.status}</span></td>
        <td>
            <button class="btn btn-outline btn-sm" onclick="viewDispatchItems(${d.id})">View</button>
            <button class="btn btn-danger btn-sm" onclick="deleteDispatch(${d.id})">Del</button>
        </td>
    </tr>`}).join('');
}
async function viewDispatchItems(id) {
    const items = await api('api/data.php?entity=dispatches&action=get_items&id=' + id);
    const d = App.dispatches.find(x => x.id == id);
    let html = `<h4 style="margin-bottom:12px;">${d.dc_number} — ${d.customer_name}</h4><table><thead><tr><th>Product</th><th class="text-right">Qty</th><th class="text-right">ARI Rate</th><th class="text-right">Selling Rate</th><th class="text-right">Amount</th></tr></thead><tbody>`;
    let total = 0;
    (items || []).forEach(it => { const a = it.qty * it.selling_rate; total += a; html += `<tr><td>${it.product_name}</td><td class="text-right">${it.qty}</td><td class="text-right">${fmt(it.ari_rate)}</td><td class="text-right">${fmt(it.selling_rate)}</td><td class="text-right">${fmt(a)}</td></tr>`; });
    html += `</tbody></table><div style="text-align:right;margin-top:12px;font-size:16px;font-weight:800;">Total: ${fmtPKR(total)}</div>`;
    document.getElementById('generic-modal-title').textContent = 'Dispatch Items';
    document.getElementById('generic-modal-body').innerHTML = html;
    document.getElementById('generic-modal').classList.add('show');
}
async function deleteDispatch(id) {
    if (!confirm('Delete this dispatch? Ledger entries will also be removed.')) return;
    await api('api/data.php', { entity: 'smart_invoice', action: 'delete', id });
    toast('Deleted', 'success'); loadDispatches();
}
