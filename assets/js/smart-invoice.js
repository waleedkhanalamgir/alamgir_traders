// ══════════════════════════════════════════════════
//  SMART INVOICE — EXCEL PARSER
// ══════════════════════════════════════════════════
function parseExcelDate(raw) {
    if (!raw) return '';
    const s = String(raw).trim();
    const num = parseFloat(s.replace(/,/g, ''));
    if (!isNaN(num) && num > 40000 && num < 60000) {
        const d = new Date((num - 25569) * 86400000);
        return String(d.getDate()).padStart(2,'0') + '/' + String(d.getMonth()+1).padStart(2,'0') + '/' + d.getFullYear();
    }
    if (s.includes('/') || s.includes('-')) return s;
    return '';
}

function cleanNum(s) {
    if (!s) return 0;
    s = String(s);
    if (s.startsWith('=')) return 0;
    const n = parseFloat(s.replace(/[^0-9.\-]/g, ''));
    return isNaN(n) ? 0 : n;
}

function parseExcelData(text) {
    if (!text || !text.trim()) return [];
    const lines = text.trim().split('\n');
    const invoices = [];
    let cur = null;

    for (let i = 0; i < lines.length; i++) {
        const cols = lines[i].split('\t').map(c => c.trim());
        if (cols.length < 2 || cols.every(c => !c)) continue;

        const dateRaw = cols[0] || '';
        const particulars = cols[1] || '';
        const folio = (cols[2] || '').replace(/,/g, '').trim();
        const qty = cols[3] || '';
        const rate = cols[4] || '';
        const bill = cols[5] || '';
        const dr = cols[6] || '';
        const cr = cols[7] || '';

        const parsedDate = parseExcelDate(dateRaw);
        const isDCHeader = /^DC-\d+$/i.test(folio);
        const isDiscount = /discount/i.test(particulars);
        const hasQty = qty && !isNaN(parseFloat(String(qty).replace(/,/g, '')));
        const isBalance = /balance\s+as\s+on/i.test(particulars);
        const isPayment = /online|cash|fund\s+trf|cheque|chq|deposit/i.test(particulars) && !isDCHeader && !hasQty;

        if (isBalance || isPayment) continue;

        if (isDCHeader && !hasQty) {
            const today = new Date();
            const defaultDate = String(today.getDate()).padStart(2,'0') + '/' + String(today.getMonth()+1).padStart(2,'0') + '/' + today.getFullYear();
            cur = { dc: folio, customer: particulars, date: parsedDate || defaultDate, items: [], discounts: [] };
            invoices.push(cur);
        } else if (isDiscount && cur) {
            const m = particulars.match(/(\d+)%/);
            const pct = m ? parseInt(m[1]) : 0;
            let amt = cleanNum(cr) || cleanNum(dr);
            cur.discounts.push({ text: particulars, percentage: pct, amount: amt });
        } else if (cur && hasQty) {
            const qn = cleanNum(qty);
            const rn = cleanNum(rate);
            let bn = cleanNum(bill);
            if (!bn) bn = qn * rn;
            cur.items.push({ name: particulars, folio, qty: qn, rate: rn, ari_rate: rn, selling_rate: rn, bill: bn, drTotal: cleanNum(dr) });
        }
    }
    return invoices;
}

// ═══ PASTE → TABLE ═══
function parseAndShow() {
    const text = document.getElementById('paste-input').value;
    App.parsedInvoices = parseExcelData(text);
    if (!App.parsedInvoices.length) { toast('No invoices found! Check pasted data.', 'error'); return; }
    renderDCTable();
    document.getElementById('paste-screen').style.display = 'none';
    document.getElementById('dc-table-screen').style.display = 'block';
    document.getElementById('invoice-screen').style.display = 'none';
}

function backToPaste() {
    document.getElementById('paste-screen').style.display = 'block';
    document.getElementById('dc-table-screen').style.display = 'none';
    document.getElementById('invoice-screen').style.display = 'none';
}

function backToTable() {
    if (App.currentInvoiceIdx !== null && App.currentInvoice) {
        App.parsedInvoices[App.currentInvoiceIdx].clientDiscount = App.currentInvoice.clientDiscount;
    }
    document.getElementById('paste-screen').style.display = 'none';
    document.getElementById('dc-table-screen').style.display = 'block';
    document.getElementById('invoice-screen').style.display = 'none';
    renderDCTable();
}

function renderDCTable() {
    document.getElementById('dc-count').textContent = App.parsedInvoices.length + ' invoice(s) detected';
    const tbody = document.getElementById('dc-tbody');
    tbody.innerHTML = App.parsedInvoices.map((inv, idx) => {
        const gross = inv.items.reduce((s, it) => s + it.bill, 0);
        const cd = inv.clientDiscount || { type: 'percentage', value: 0 };
        const clientDisc = cd.type === 'fixed' ? cd.value : (gross * cd.value / 100);
        return `<tr onclick="openInvoice(${idx})">
            <td style="color:var(--text3);font-weight:600;">${idx + 1}</td>
            <td><span class="badge badge-dc">${inv.dc}</span></td>
            <td style="font-weight:700;">${inv.customer}</td>
            <td style="color:var(--text2);">${inv.date}</td>
            <td class="text-right">${inv.items.length}</td>
            <td class="text-right" style="font-weight:600;">${fmtPKR(gross)}</td>
            <td class="text-right" style="color:var(--danger);font-weight:600;">${clientDisc > 0 ? fmtPKR(clientDisc) : '—'}</td>
            <td class="text-right" style="font-weight:700;color:var(--success);">${fmtPKR(gross - clientDisc)}</td>
            <td><button class="btn btn-primary btn-sm" onclick="event.stopPropagation();openInvoice(${idx})">
                <i class="ri-file-text-line"></i> Invoice</button></td>
        </tr>`;
    }).join('');
}

// ═══ INVOICE VIEW ═══
function openInvoice(idx) {
    App.currentInvoiceIdx = idx;
    App.currentInvoice = JSON.parse(JSON.stringify(App.parsedInvoices[idx]));
    renderInvoice();
    document.getElementById('paste-screen').style.display = 'none';
    document.getElementById('dc-table-screen').style.display = 'none';
    document.getElementById('invoice-screen').style.display = 'block';
    window.scrollTo(0, 0);
}

function renderInvoice() {
    const inv = App.currentInvoice;
    const gross = inv.items.reduce((s, it) => s + (it.qty * (it.selling_rate ?? it.rate)), 0);

    // Client discount (for the customer invoice)
    if (!inv.clientDiscount) inv.clientDiscount = { type: 'percentage', value: 0 };
    const cd = inv.clientDiscount;
    const clientDiscAmt = cd.type === 'fixed' ? cd.value : (gross * cd.value / 100);
    const net = gross - clientDiscAmt;

    document.getElementById('invoice-content').innerHTML = `
        <div class="invoice-header-bar">
            <div>
                <input id="inv-co" class="editable" value="ALAMGIR TRADERS" style="font-size:22px;font-weight:800;border-bottom:none;">
                <input class="editable" value="Lahore, Pakistan" style="font-size:12px;color:var(--text3);border-bottom:none;margin-top:4px;">
            </div>
            <div style="text-align:right;"><div style="font-size:20px;font-weight:800;color:var(--primary);letter-spacing:3px;">INVOICE</div></div>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:24px;gap:20px;flex-wrap:wrap;">
            <div style="flex:1;min-width:200px;">
                <div style="font-size:10px;color:var(--text3);font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Bill To</div>
                <input id="inv-cust" class="editable" value="${inv.customer}" style="font-size:16px;font-weight:700;" onchange="App.currentInvoice.customer=this.value">
            </div>
            <div style="text-align:right;">
                <div style="font-size:10px;color:var(--text3);font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Invoice Details</div>
                <div style="font-size:13px;line-height:2;">DC #: <input id="inv-dc" class="editable" value="${inv.dc}" style="font-weight:700;width:120px;text-align:right;font-family:Consolas,monospace;" onchange="App.currentInvoice.dc=this.value"></div>
                <div style="font-size:13px;line-height:2;">Date: <input id="inv-date" class="editable" value="${inv.date}" style="width:120px;text-align:right;" onchange="App.currentInvoice.date=this.value"></div>
            </div>
        </div>
        <table class="invoice-table">
            <thead><tr><th style="width:40px;">#</th><th>Product</th><th class="text-right" style="width:80px;">Qty</th><th class="text-right" style="width:100px;">Rate</th><th class="text-right" style="width:120px;">Amount</th><th class="no-print" style="width:36px;"></th></tr></thead>
            <tbody>
                ${inv.items.map((it, i) => {
                    const sr = it.selling_rate ?? it.rate;
                    return `<tr>
                    <td style="color:var(--text3);">${i + 1}</td>
                    <td><input class="editable" value="${it.name}" onchange="updItem(${i},'name',this.value)" style="font-weight:600;"></td>
                    <td><input type="number" class="editable editable-sm" value="${it.qty}" onchange="updItem(${i},'qty',this.value)"></td>
                    <td><input type="number" class="editable editable-sm" value="${sr}" onchange="updItem(${i},'selling_rate',this.value)"></td>
                    <td class="text-right" style="font-weight:600;">${fmt(it.qty * sr)}</td>
                    <td class="no-print"><button onclick="rmItem(${i})" style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:16px;">✕</button></td>
                </tr>`}).join('')}
            </tbody>
        </table>
        <div style="border-top:2px solid var(--border);padding-top:16px;margin-top:12px;text-align:right;font-size:14px;">
            <div style="line-height:2.2;"><span style="color:var(--text2);">Gross Total: </span><b style="display:inline-block;width:130px;">${fmtPKR(gross)}</b></div>
            <div class="no-print" style="line-height:2.2;display:flex;justify-content:flex-end;align-items:center;gap:6px;">
                <span style="color:var(--text2);">Client Discount: </span>
                <select id="inv-disc-type" onchange="updClientDisc()" style="padding:4px 6px;border:1px solid var(--border);border-radius:6px;font-size:13px;font-family:inherit;">
                    <option value="percentage" ${cd.type === 'percentage' ? 'selected' : ''}>%</option>
                    <option value="fixed" ${cd.type === 'fixed' ? 'selected' : ''}>Rs</option>
                </select>
                <input type="number" id="inv-disc-value" value="${cd.value || ''}" placeholder="0" onchange="updClientDisc()" style="width:80px;padding:4px 8px;border:1px solid var(--border);border-radius:6px;font-size:13px;text-align:right;font-family:inherit;">
                ${clientDiscAmt > 0 ? `<b style="color:var(--danger);display:inline-block;width:130px;">- ${fmtPKR(clientDiscAmt)}</b>` : ''}
            </div>
            ${clientDiscAmt > 0 ? `<div class="print-only" style="color:var(--danger);line-height:2.2;">Discount${cd.type === 'percentage' ? ' (' + cd.value + '%)' : ''}: <b style="display:inline-block;width:130px;">- ${fmtPKR(clientDiscAmt)}</b></div>` : ''}
            <div style="border-top:3px double var(--text);margin-top:8px;padding-top:8px;font-size:18px;font-weight:800;color:var(--success);">
                Net Total: <span style="display:inline-block;width:150px;">${fmtPKR(net)}</span>
            </div>
        </div>
        <div style="display:flex;justify-content:space-between;margin-top:48px;">
            <div style="text-align:center;border-top:1px solid var(--text);width:180px;padding-top:8px;font-size:12px;color:var(--text2);">Received By</div>
            <div style="text-align:center;border-top:1px solid var(--text);width:180px;padding-top:8px;font-size:12px;color:var(--text2);">Authorized Signature</div>
        </div>`;
}

function updItem(i, f, v) {
    if (f === 'qty') { App.currentInvoice.items[i].qty = parseFloat(v) || 0; }
    else if (f === 'selling_rate') { App.currentInvoice.items[i].selling_rate = parseFloat(v) || 0; }
    else App.currentInvoice.items[i][f] = v;
    const it = App.currentInvoice.items[i];
    it.bill = it.qty * (it.selling_rate ?? it.rate);
    renderInvoice();
}
function updDisc(i, f, v) {
    if (f === 'percentage') { App.currentInvoice.discounts[i].percentage = parseFloat(v) || 0; App.currentInvoice.discounts[i].amount = 0; }
    else App.currentInvoice.discounts[i][f] = v;
    renderInvoice();
}
function updClientDisc() {
    const type = document.getElementById('inv-disc-type').value;
    const value = parseFloat(document.getElementById('inv-disc-value').value) || 0;
    App.currentInvoice.clientDiscount = { type, value };
    renderInvoice();
}
function rmItem(i) { App.currentInvoice.items.splice(i, 1); renderInvoice(); }
function addItemRow() {
    App.currentInvoice.items.push({ name: '', folio: '', qty: 0, rate: 0, ari_rate: 0, selling_rate: 0, bill: 0 });
    renderInvoice();
}

// ═══ SAVE TO DATABASE ═══
async function saveInvoiceToDB() {
    const inv = App.currentInvoice;
    const dc = document.getElementById('inv-dc').value.trim();
    const customer = document.getElementById('inv-cust').value.trim();
    const date = document.getElementById('inv-date').value.trim();

    if (!dc || !customer || !inv.items.length) { toast('Fill DC, Customer, and at least 1 item', 'error'); return; }

    const check = await api('api/data.php?entity=smart_invoice&action=check_dc', { dc_number: dc, customer_name: customer });
    if (check.exists) {
        toast('DC ' + dc + ' for this customer already exists! Cannot save duplicate.', 'error');
        return;
    }

    const cd = inv.clientDiscount || { type: 'percentage', value: 0 };
    const result = await api('api/data.php', {
        entity: 'smart_invoice',
        action: 'save',
        dc_number: dc,
        customer_name: customer,
        date: date,
        items: inv.items.map(it => ({ name: it.name, qty: it.qty, ari_rate: it.ari_rate ?? it.rate, selling_rate: it.selling_rate ?? it.rate })),
        discounts: inv.discounts,
        client_discount_type: cd.type,
        client_discount_value: cd.value
    });

    if (result.error) {
        toast(result.error, 'error');
    } else if (result.success) {
        toast(result.message, 'success');
        if (App.currentInvoiceIdx !== null) {
            App.parsedInvoices[App.currentInvoiceIdx]._saved = true;
        }
    }
}

// ═══ PRINT ═══
function printInvoice() {
    const el = document.getElementById('invoice-content');
    const win = window.open('', '_blank');
    win.document.write(`<html><head><title>Invoice</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:'DM Sans',sans-serif;padding:30px;color:#0f172a}table{width:100%;border-collapse:collapse}th{background:#0f172a;color:#fff;padding:10px 12px;font-size:11px;font-weight:700;text-transform:uppercase;text-align:left}td{padding:8px 12px;border-bottom:1px solid #f1f5f9;font-size:13px}.text-right{text-align:right}input{border:none;background:transparent;font-family:inherit;font-size:inherit;color:inherit;font-weight:inherit;padding:0;width:100%;outline:none}.no-print{display:none!important}.print-only{display:block!important}@media print{@page{size:A4;margin:15mm}}</style></head><body>${el.innerHTML}</body></html>`);
    win.document.close();
    setTimeout(() => win.print(), 400);
}

// ═══ WHATSAPP ═══
async function shareWhatsApp() {
    const el = document.getElementById('invoice-content');
    toast('Generating image...');
    try {
        el.querySelectorAll('.no-print').forEach(e => e.style.display = 'none');
        el.querySelectorAll('.print-only').forEach(e => e.style.display = 'block');
        const canvas = await html2canvas(el, { scale: 2, backgroundColor: '#fff', useCORS: true, logging: false });
        el.querySelectorAll('.no-print').forEach(e => e.style.display = '');
        el.querySelectorAll('.print-only').forEach(e => e.style.display = '');
        const blob = await new Promise(r => canvas.toBlob(r, 'image/png'));
        const file = new File([blob], 'invoice-' + App.currentInvoice.dc + '.png', { type: 'image/png' });
        if (navigator.canShare && navigator.canShare({ files: [file] })) {
            await navigator.share({ title: 'Invoice ' + App.currentInvoice.dc, files: [file] });
        } else {
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a'); a.href = url; a.download = file.name; a.click();
            const msg = encodeURIComponent(`*ALAMGIR TRADERS*\nInvoice: ${App.currentInvoice.dc}\nCustomer: ${App.currentInvoice.customer}\nDate: ${App.currentInvoice.date}`);
            window.open('https://wa.me/?text=' + msg, '_blank');
            toast('Image downloaded — attach in WhatsApp');
        }
    } catch (e) { toast('Error: ' + e.message, 'error'); }
}
