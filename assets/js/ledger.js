// ══════════════════════════════════════════════════
//  CUSTOMER LEDGER
// ══════════════════════════════════════════════════
async function loadCustomerLedger() {
    await loadCustomers();
}
async function fetchLedger() {
    const cid = document.getElementById('ledger-customer').value;
    if (!cid) { toast('Select a customer', 'error'); return; }
    const data = await api('api/data.php?entity=customer_ledger&action=get&customer_id=' + cid);
    let balance = 0;
    document.getElementById('ledger-tbody').innerHTML = (data.error ? [] : data).map(e => {
        balance += (e.dr_amount || 0) - (e.cr_amount || 0);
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
            <td class="text-right" style="font-weight:700;">${fmt(Math.abs(balance))} ${balance > 0 ? 'DR' : balance < 0 ? 'CR' : ''}</td>
            <td style="text-align:center;">${actions}</td>
        </tr>`;
    }).join('');
    const cls = balance > 0 ? 'dr' : 'cr';
    document.getElementById('ledger-balance').innerHTML = `<div class="ledger-balance ${cls}">${fmtPKR(Math.abs(balance))} ${balance > 0 ? 'DR (You will get)' : 'CR (You will give)'}</div>`;
}

// ═══ LEDGER INVOICE ACTIONS ═══
function buildLedgerInvoiceHTML(d) {
    const items = d.items || [];
    const gross = items.reduce((s, it) => s + (it.qty * it.selling_rate), 0);
    const discAmt = parseFloat(d.client_discount_amount) || 0;
    const net = parseFloat(d.selling_total) || (gross - discAmt);
    const discLabel = d.client_discount_type === 'percentage' ? `Discount (${d.client_discount_value}%)` : 'Discount';
    return `
        <div class="invoice-header-bar">
            <div><div style="font-size:22px;font-weight:800;">ALAMGIR TRADERS</div><div style="font-size:12px;color:var(--text3);margin-top:4px;">Lahore, Pakistan</div></div>
            <div style="text-align:right;"><div style="font-size:20px;font-weight:800;color:var(--primary);letter-spacing:3px;">INVOICE</div></div>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:24px;gap:20px;flex-wrap:wrap;">
            <div style="flex:1;min-width:200px;">
                <div style="font-size:10px;color:var(--text3);font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Bill To</div>
                <div style="font-size:16px;font-weight:700;">${d.customer_name}</div>
                ${d.customer_phone ? `<div style="font-size:13px;color:var(--text2);">${d.customer_phone}</div>` : ''}
                ${d.customer_city ? `<div style="font-size:13px;color:var(--text2);">${d.customer_city}</div>` : ''}
            </div>
            <div style="text-align:right;">
                <div style="font-size:10px;color:var(--text3);font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Invoice Details</div>
                <div style="font-size:13px;line-height:2;">DC #: <b style="font-family:Consolas,monospace;">${d.dc_number}</b></div>
                <div style="font-size:13px;line-height:2;">Date: ${d.dispatch_date}</div>
            </div>
        </div>
        <table class="invoice-table">
            <thead><tr><th style="width:40px;">#</th><th>Product</th><th class="text-right" style="width:80px;">Qty</th><th class="text-right" style="width:100px;">Rate</th><th class="text-right" style="width:120px;">Amount</th></tr></thead>
            <tbody>${items.map((it, i) => `<tr><td style="color:var(--text3);">${i + 1}</td><td style="font-weight:600;">${it.product_name}</td><td class="text-right">${it.qty}</td><td class="text-right">${fmt(it.selling_rate)}</td><td class="text-right" style="font-weight:600;">${fmt(it.qty * it.selling_rate)}</td></tr>`).join('')}</tbody>
        </table>
        <div style="border-top:2px solid var(--border);padding-top:16px;margin-top:12px;text-align:right;font-size:14px;">
            <div style="line-height:2.2;"><span style="color:var(--text2);">Gross Total: </span><b style="display:inline-block;width:130px;">${fmtPKR(gross)}</b></div>
            ${discAmt > 0 ? `<div style="line-height:2.2;color:var(--danger);">${discLabel}: <b style="display:inline-block;width:130px;">- ${fmtPKR(discAmt)}</b></div>` : ''}
            <div style="border-top:3px double var(--text);margin-top:8px;padding-top:8px;font-size:18px;font-weight:800;color:var(--success);">Net Total: <span style="display:inline-block;width:150px;">${fmtPKR(net)}</span></div>
        </div>
        <div style="display:flex;justify-content:space-between;margin-top:48px;">
            <div style="text-align:center;border-top:1px solid var(--text);width:180px;padding-top:8px;font-size:12px;color:var(--text2);">Received By</div>
            <div style="text-align:center;border-top:1px solid var(--text);width:180px;padding-top:8px;font-size:12px;color:var(--text2);">Authorized Signature</div>
        </div>`;
}

async function ledgerViewInvoice(dispatchId) {
    const d = await api('api/data.php?entity=dispatches&action=get_full&id=' + dispatchId);
    if (d.error) { toast('Could not load invoice', 'error'); return; }
    document.getElementById('generic-modal-title').textContent = 'Invoice ' + d.dc_number;
    document.getElementById('generic-modal-body').innerHTML = buildLedgerInvoiceHTML(d);
    document.getElementById('generic-modal').classList.add('show');
}

async function ledgerPrintInvoice(dispatchId) {
    const d = await api('api/data.php?entity=dispatches&action=get_full&id=' + dispatchId);
    if (d.error) { toast('Could not load invoice', 'error'); return; }
    const html = buildLedgerInvoiceHTML(d);
    const win = window.open('', '_blank');
    win.document.write(`<html><head><title>Invoice ${d.dc_number}</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:'DM Sans',sans-serif;padding:30px;color:#0f172a}table{width:100%;border-collapse:collapse}th{background:#0f172a;color:#fff;padding:10px 12px;font-size:11px;font-weight:700;text-transform:uppercase;text-align:left}td{padding:8px 12px;border-bottom:1px solid #f1f5f9;font-size:13px}.text-right{text-align:right}@media print{@page{size:A4;margin:15mm}}</style></head><body>${html}</body></html>`);
    win.document.close();
    setTimeout(() => win.print(), 400);
}

async function ledgerShareWhatsApp(dispatchId) {
    const d = await api('api/data.php?entity=dispatches&action=get_full&id=' + dispatchId);
    if (d.error) { toast('Could not load invoice', 'error'); return; }
    // Clean phone number: remove spaces, dashes, brackets — keep + and digits
    const phone = (d.customer_phone || '').replace(/[^+\d]/g, '');
    if (!phone) { toast('No WhatsApp number for this customer. Add phone number first.', 'error'); return; }
    toast('Generating image...');
    // Render invoice in a hidden container for html2canvas
    const container = document.createElement('div');
    container.style.cssText = 'position:fixed;left:-9999px;top:0;width:800px;background:#fff;padding:30px;font-family:DM Sans,sans-serif;color:#0f172a;';
    container.innerHTML = buildLedgerInvoiceHTML(d);
    document.body.appendChild(container);
    try {
        const canvas = await html2canvas(container, { scale: 2, backgroundColor: '#fff', useCORS: true, logging: false });
        document.body.removeChild(container);
        const blob = await new Promise(r => canvas.toBlob(r, 'image/png'));
        const file = new File([blob], 'invoice-' + d.dc_number + '.png', { type: 'image/png' });
        const msg = encodeURIComponent(`*ALAMGIR TRADERS*\nInvoice: ${d.dc_number}\nCustomer: ${d.customer_name}\nDate: ${d.dispatch_date}\nAmount: Rs. ${d.selling_total}`);
        if (navigator.canShare && navigator.canShare({ files: [file] })) {
            await navigator.share({ title: 'Invoice ' + d.dc_number, files: [file] });
        } else {
            // Download image then open WhatsApp chat directly with customer's number
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a'); a.href = url; a.download = file.name; a.click();
            window.open('https://wa.me/' + phone + '?text=' + msg, '_blank');
            toast('Image downloaded — attach in WhatsApp chat');
        }
    } catch (e) {
        document.body.removeChild(container);
        toast('Error: ' + e.message, 'error');
    }
}

async function ledgerDeleteInvoice(dispatchId) {
    if (!confirm('Delete this invoice? Ledger entries will also be removed.')) return;
    const result = await api('api/data.php', { entity: 'smart_invoice', action: 'delete', id: dispatchId });
    if (result.error) { toast(result.error, 'error'); return; }
    toast('Invoice deleted', 'success');
    // Refresh whichever view is active
    if (App.selectedCustomerId) {
        await loadCustomers();
        openCustomerDetail(App.selectedCustomerId);
    } else {
        fetchLedger();
    }
}

// ══════════════════════════════════════════════════
//  ARI LEDGER
// ══════════════════════════════════════════════════
App.ariPayDirection = 'out';

function openAriPayForm(direction) {
    App.ariPayDirection = direction;
    const form = document.getElementById('ari-pay-form');
    form.style.display = 'block';
    form.style.borderLeftColor = direction === 'in' ? 'var(--success)' : 'var(--danger)';
    document.getElementById('ari-pay-title').textContent = direction === 'out' ? 'Pay to ARI' : 'Receive from ARI';
    document.getElementById('ari-pay-btn').className = direction === 'out' ? 'btn btn-danger' : 'btn btn-success';
    document.getElementById('ari-pay-amt').value = '';
    document.getElementById('ari-pay-date').value = new Date().toISOString().slice(0, 10);
    document.getElementById('ari-pay-notes').value = '';
    document.getElementById('ari-pay-amt').focus();
}

function closeAriPayForm() {
    document.getElementById('ari-pay-form').style.display = 'none';
}

async function saveAriLedgerPayment() {
    const amt = parseFloat(document.getElementById('ari-pay-amt').value);
    if (!amt || amt <= 0) { toast('Enter a valid amount', 'error'); return; }
    const date = document.getElementById('ari-pay-date').value;
    const method = document.getElementById('ari-pay-method').value;
    const notes = document.getElementById('ari-pay-notes').value;
    const action = App.ariPayDirection === 'out' ? 'save' : 'save_credit';

    const r = await api('api/data.php', {
        entity: 'ari_payments', action,
        amount: amt, payment_date: date, method, notes
    });
    if (r.error) { toast(r.error, 'error'); return; }
    toast(App.ariPayDirection === 'out' ? 'Payment to ARI saved!' : 'Payment from ARI received!', 'success');
    closeAriPayForm();
    loadAriLedger();
}

async function loadAriLedger() {
    const from = document.getElementById('ari-from')?.value || '';
    const to = document.getElementById('ari-to')?.value || '';
    const data = await api('api/data.php?entity=ari_ledger&action=get&from=' + from + '&to=' + to);
    let balance = 0;
    document.getElementById('ari-ledger-tbody').innerHTML = (data.error ? [] : data).map(e => {
        balance += (e.cr_amount || 0) - (e.dr_amount || 0);
        return `<tr>
            <td>${e.entry_date}</td><td>${e.description}</td>
            <td class="text-right" style="color:var(--danger);font-weight:600;">${e.cr_amount > 0 ? fmt(e.cr_amount) : ''}</td>
            <td class="text-right" style="color:var(--success);font-weight:600;">${e.dr_amount > 0 ? fmt(e.dr_amount) : ''}</td>
            <td class="text-right" style="font-weight:700;">${fmt(Math.abs(balance))} ${balance > 0 ? 'CR' : balance < 0 ? 'DR' : ''}</td>
        </tr>`;
    }).join('');
    document.getElementById('ari-balance').innerHTML = `<div class="ledger-balance ${balance > 0 ? 'dr' : 'cr'}">${fmtPKR(Math.abs(balance))} ${balance > 0 ? '(You owe ARI)' : '(ARI owes you)'}</div>`;
}
