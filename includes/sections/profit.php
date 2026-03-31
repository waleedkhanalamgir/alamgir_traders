<div id="sec-profit" class="section">
    <div class="card">
        <div class="card-title">Profit Report</div>
        <div class="card-subtitle">Profit = Selling - (ARI Cost - ARI Discount) - Expenses + Commission</div>
        <div class="form-row" style="align-items:flex-end;max-width:400px;">
            <div class="form-group"><label>Period</label><select id="profit-month" class="form-control"><option value="all">All Time</option></select></div>
            <div class="form-group"><button class="btn btn-primary" onclick="loadProfit()"><i class="ri-search-line"></i> Calculate</button></div>
        </div>
    </div>
    <div id="profit-content"></div>
</div>
