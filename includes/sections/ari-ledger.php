<div id="sec-ari-ledger" class="section">
    <div class="card">
        <div class="card-title">ARI (Anwer Rashid Industries) Ledger</div>
        <div class="form-row" style="align-items:flex-end;">
            <div class="form-group"><label>From</label><input id="ari-from" type="date" class="form-control"></div>
            <div class="form-group"><label>To</label><input id="ari-to" type="date" class="form-control"></div>
            <div class="form-group"><button class="btn btn-primary" onclick="loadAriLedger()"><i class="ri-search-line"></i> Filter</button></div>
        </div>
        <div id="ari-balance" style="margin:12px 0;"></div>
        <div style="display:flex;gap:8px;margin-top:8px;">
            <button class="btn btn-danger btn-sm" onclick="openAriPayForm('out')"><i class="ri-arrow-up-line"></i> Pay to ARI</button>
            <button class="btn btn-success btn-sm" onclick="openAriPayForm('in')"><i class="ri-arrow-down-line"></i> Receive from ARI</button>
        </div>
    </div>

    <!-- ARI Quick Payment Form -->
    <div id="ari-pay-form" class="card" style="display:none;border-left:4px solid var(--primary);margin-bottom:0;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <div class="card-title" id="ari-pay-title">Pay to ARI</div>
            <button onclick="closeAriPayForm()" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--text3);">&times;</button>
        </div>
        <div class="form-row" style="align-items:flex-end;">
            <div class="form-group"><label>Amount</label><input id="ari-pay-amt" type="number" class="form-control" placeholder="0"></div>
            <div class="form-group"><label>Date</label><input id="ari-pay-date" type="date" class="form-control"></div>
            <div class="form-group"><label>Method</label>
                <select id="ari-pay-method" class="form-control"><option>Cash</option><option>Online</option><option>Cheque</option><option>Bank Transfer</option></select>
            </div>
            <div class="form-group"><label>Notes</label><input id="ari-pay-notes" class="form-control" placeholder="Optional"></div>
            <div class="form-group"><button class="btn btn-primary" id="ari-pay-btn" onclick="saveAriLedgerPayment()"><i class="ri-check-line"></i> Save</button></div>
        </div>
    </div>

    <div class="card" style="padding:0;overflow:hidden;">
        <div class="table-wrap"><table>
            <thead><tr><th>Date</th><th>Description</th><th class="text-right">Goods (CR)</th><th class="text-right">Payments (DR)</th><th class="text-right">Balance</th></tr></thead>
            <tbody id="ari-ledger-tbody"></tbody>
        </table></div>
    </div>
</div>
