<div id="sec-customer-ledger" class="section">
    <div class="card">
        <div class="card-title">Customer Ledger</div>
        <div class="form-row" style="align-items:flex-end;">
            <div class="form-group"><label>Customer</label><select id="ledger-customer" class="form-control"></select></div>
            <div class="form-group"><button class="btn btn-primary" onclick="fetchLedger()"><i class="ri-search-line"></i> Show Ledger</button></div>
        </div>
        <div id="ledger-balance" style="margin:12px 0;"></div>
    </div>
    <div class="card" style="padding:0;overflow:hidden;">
        <div class="table-wrap"><table>
            <thead><tr><th>Date</th><th>Description</th><th class="text-right">Debit (DR)</th><th class="text-right">Credit (CR)</th><th class="text-right">Balance</th><th style="text-align:center;">Actions</th></tr></thead>
            <tbody id="ledger-tbody"></tbody>
        </table></div>
    </div>
</div>
