<div id="sec-expenses" class="section">
    <div class="card">
        <div class="card-title">Add Expense</div>
        <div class="form-row" style="align-items:flex-end;">
            <div class="form-group"><label>Description</label><input id="exp-desc" class="form-control" placeholder="Freight / Transport"></div>
            <div class="form-group"><label>Amount</label><input id="exp-amt" type="number" class="form-control" placeholder="0"></div>
            <div class="form-group"><label>Date</label><input id="exp-date" type="date" class="form-control"></div>
            <div class="form-group"><button class="btn btn-success" onclick="saveExpense()"><i class="ri-check-line"></i> Save</button></div>
        </div>
    </div>
    <div class="card" style="padding:0;overflow:hidden;">
        <div class="table-wrap"><table>
            <thead><tr><th>Date</th><th>Description</th><th class="text-right">Amount</th><th></th></tr></thead>
            <tbody id="expenses-tbody"></tbody>
        </table></div>
    </div>

    <!-- Commission -->
    <div class="card" style="margin-top:20px;">
        <div class="card-title">Add Commission</div>
        <div class="card-subtitle">Commission you earned (added to profit)</div>
        <div class="form-row" style="align-items:flex-end;">
            <div class="form-group"><label>Description</label><input id="comm-desc" class="form-control" placeholder="3% commission on collection"></div>
            <div class="form-group"><label>Amount</label><input id="comm-amt" type="number" class="form-control" placeholder="0"></div>
            <div class="form-group"><label>Date</label><input id="comm-date" type="date" class="form-control"></div>
            <div class="form-group"><button class="btn btn-success" onclick="saveCommission()"><i class="ri-check-line"></i> Save</button></div>
        </div>
    </div>
    <div class="card" style="padding:0;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);"><b>Commission History</b></div>
        <div class="table-wrap"><table>
            <thead><tr><th>Date</th><th>Description</th><th class="text-right">Amount</th><th></th></tr></thead>
            <tbody id="comm-tbody"></tbody>
        </table></div>
    </div>
</div>
