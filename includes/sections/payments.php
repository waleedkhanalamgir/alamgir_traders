<div id="sec-payments" class="section">
    <!-- Customer Payment -->
    <div class="card">
        <div class="card-title">Add Customer Payment</div>
        <div class="card-subtitle">When a customer pays you</div>
        <div class="form-row">
            <div class="form-group"><label>Customer</label><select id="pay-customer" class="form-control"></select></div>
            <div class="form-group"><label>Amount</label><input id="pay-amount" type="number" class="form-control" placeholder="0"></div>
            <div class="form-group"><label>Date</label><input id="pay-date" type="date" class="form-control"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Method</label>
                <select id="pay-method" class="form-control"><option>Cash</option><option>Online</option><option>Cheque</option><option>Bank Transfer</option></select>
            </div>
            <div class="form-group"><label>Notes</label><input id="pay-notes" class="form-control" placeholder="Optional notes"></div>
            <div class="form-group" style="display:flex;align-items:flex-end;"><button class="btn btn-success" onclick="saveCPay()"><i class="ri-check-line"></i> Save</button></div>
        </div>
    </div>
    <div class="card" style="padding:0;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);"><b>Customer Payments History</b></div>
        <div class="table-wrap"><table>
            <thead><tr><th>Date</th><th>Customer</th><th class="text-right">Amount</th><th>Method</th><th>Notes</th><th></th></tr></thead>
            <tbody id="cpay-tbody"></tbody>
        </table></div>
    </div>

    <!-- ARI Payment -->
    <div class="card" style="margin-top:20px;">
        <div class="card-title">Add Payment to ARI</div>
        <div class="card-subtitle">When you pay ARI (Anwer Rashid Industries)</div>
        <div class="form-row">
            <div class="form-group"><label>Amount</label><input id="apay-amount" type="number" class="form-control" placeholder="0"></div>
            <div class="form-group"><label>Date</label><input id="apay-date" type="date" class="form-control"></div>
            <div class="form-group"><label>Method</label>
                <select id="apay-method" class="form-control"><option>Cash</option><option>Online</option><option>Cheque</option><option>Bank Transfer</option></select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Notes</label><input id="apay-notes" class="form-control" placeholder="Optional"></div>
            <div class="form-group" style="display:flex;align-items:flex-end;"><button class="btn btn-success" onclick="saveAPay()"><i class="ri-check-line"></i> Save</button></div>
        </div>
    </div>

    <!-- ARI Receive -->
    <div class="card">
        <div class="card-title">Receive Payment from ARI</div>
        <div class="card-subtitle">When ARI pays you (refund, return, etc.)</div>
        <div class="form-row">
            <div class="form-group"><label>Amount</label><input id="apay-in-amount" type="number" class="form-control" placeholder="0"></div>
            <div class="form-group"><label>Date</label><input id="apay-in-date" type="date" class="form-control"></div>
            <div class="form-group"><label>Method</label>
                <select id="apay-in-method" class="form-control"><option>Cash</option><option>Online</option><option>Cheque</option><option>Bank Transfer</option></select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Notes</label><input id="apay-in-notes" class="form-control" placeholder="Optional"></div>
            <div class="form-group" style="display:flex;align-items:flex-end;"><button class="btn btn-primary" onclick="saveAPayIn()"><i class="ri-check-line"></i> Save</button></div>
        </div>
    </div>
    <div class="card" style="padding:0;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);"><b>ARI Payments History</b></div>
        <div class="table-wrap"><table>
            <thead><tr><th>Date</th><th class="text-right">Amount</th><th>Method</th><th>Notes</th><th></th></tr></thead>
            <tbody id="apay-tbody"></tbody>
        </table></div>
    </div>
</div>
