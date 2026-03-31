// ══════════════════════════════════════════════════
//  PROFIT
// ══════════════════════════════════════════════════
async function loadProfit() {
    const month = document.getElementById('profit-month')?.value || 'all';
    const d = await api('api/data.php?entity=profit&action=report&month=' + month);
    if (d.error) { document.getElementById('profit-content').innerHTML = `<div class="card" style="color:var(--danger);">Error loading report: ${d.error}</div>`; return; }

    // Populate month dropdown with available months
    const sel = document.getElementById('profit-month');
    if (sel && d.available_months) {
        const curVal = sel.value;
        sel.innerHTML = '<option value="all">All Time</option>' +
            d.available_months.map(m => `<option value="${m}" ${m === curVal ? 'selected' : ''}>${m}</option>`).join('');
        sel.value = curVal || 'all';
    }

    const periodLabel = d.month === 'all' ? 'All Time' : d.month;
    document.getElementById('profit-content').innerHTML = `
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-label">Selling Total</div><div class="stat-value">${fmtPKR(d.total_selling)}</div></div>
        <div class="stat-card"><div class="stat-label">ARI Gross</div><div class="stat-value">${fmtPKR(d.total_ari)}</div></div>
        <div class="stat-card"><div class="stat-label">ARI Discount</div><div class="stat-value success">${fmtPKR(d.total_discount)}</div></div>
        <div class="stat-card"><div class="stat-label">Actual ARI Cost</div><div class="stat-value">${fmtPKR(d.actual_ari_cost)}</div></div>
        ${d.total_client_discount > 0 ? `<div class="stat-card"><div class="stat-label">Client Discount Given</div><div class="stat-value danger">${fmtPKR(d.total_client_discount)}</div></div>` : ''}
        <div class="stat-card"><div class="stat-label">Product Margin</div><div class="stat-value ${d.product_margin >= 0 ? 'success' : 'danger'}">${fmtPKR(d.product_margin)}</div></div>
        <div class="stat-card"><div class="stat-label">Commission</div><div class="stat-value success">${fmtPKR(d.commission)}</div></div>
        <div class="stat-card"><div class="stat-label">Freight/Expenses</div><div class="stat-value danger">${fmtPKR(d.freight)}</div></div>
        <div class="stat-card" style="border:2px solid ${d.net_profit >= 0 ? 'var(--success)' : 'var(--danger)'}"><div class="stat-label">NET PROFIT</div><div class="stat-value ${d.net_profit >= 0 ? 'success' : 'danger'}" style="font-size:28px;">${fmtPKR(d.net_profit)}</div></div>
    </div>
    <div class="card"><div class="card-title">Invoices — ${periodLabel} (${d.invoices?.length || 0})</div><div class="table-wrap"><table><thead><tr><th>DC</th><th>Date</th><th>Customer</th><th class="text-right">ARI</th><th class="text-right">ARI Disc</th><th class="text-right">Selling</th></tr></thead><tbody>
        ${(d.invoices || []).map(i => `<tr><td><span class="badge badge-dc">${i.dc_number}</span></td><td>${i.dispatch_date}</td><td>${i.customer_name}</td><td class="text-right">${fmtPKR(i.ari_total)}</td><td class="text-right" style="color:var(--success);">${i.discount_amount > 0 ? fmtPKR(i.discount_amount) : '—'}</td><td class="text-right" style="font-weight:700;">${fmtPKR(i.selling_total)}</td></tr>`).join('')}
    </tbody></table></div></div>`;
}
