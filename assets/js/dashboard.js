// ══════════════════════════════════════════════════
//  DASHBOARD
// ══════════════════════════════════════════════════
async function loadDashboard() {
    const s = await api('api/data.php?entity=dashboard&action=stats');
    if (s.error) return;
    document.getElementById('dash-content').innerHTML = `
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-label">Total Customers</div><div class="stat-value">${s.total_customers}</div></div>
        <div class="stat-card"><div class="stat-label">Total Dispatches</div><div class="stat-value">${s.total_dispatches}</div></div>
        <div class="stat-card"><div class="stat-label">Total Products</div><div class="stat-value">${s.total_products}</div></div>
        <div class="stat-card"><div class="stat-label">Total Sales</div><div class="stat-value success">${fmtPKR(s.total_selling)}</div></div>
        <div class="stat-card"><div class="stat-label">Customer Receivables</div><div class="stat-value danger">${fmtPKR(s.customer_receivables)}</div></div>
        <div class="stat-card"><div class="stat-label">ARI Balance (You Owe)</div><div class="stat-value danger">${fmtPKR(s.ari_balance)}</div></div>
    </div>
    <div class="card"><div class="card-title">Top 10 Customers</div><div class="table-wrap"><table><thead><tr><th>Customer</th><th>City</th><th class="text-right">Invoices</th><th class="text-right">Total Sales</th></tr></thead><tbody>
        ${(s.top_customers || []).map(c => `<tr><td style="font-weight:600;">${c.name}</td><td>${c.city || '—'}</td><td class="text-right">${c.invoices}</td><td class="text-right" style="font-weight:700;">${fmtPKR(c.total_sales)}</td></tr>`).join('')}
    </tbody></table></div></div>
    <div class="card"><div class="card-title">Top 10 Products</div><div class="table-wrap"><table><thead><tr><th>Product</th><th class="text-right">Total Qty</th><th class="text-right">Total Sales</th></tr></thead><tbody>
        ${(s.top_products || []).map(p => `<tr><td style="font-weight:600;">${p.product_name}</td><td class="text-right">${fmt(p.total_qty)}</td><td class="text-right" style="font-weight:700;">${fmtPKR(p.total_sales)}</td></tr>`).join('')}
    </tbody></table></div></div>`;
}
