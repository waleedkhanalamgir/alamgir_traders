<div id="sec-customers" class="section">

    <!-- TOP: Search + Add -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:12px;flex-wrap:wrap;">
        <div style="flex:1;min-width:200px;position:relative;">
            <i class="ri-search-line" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text3);"></i>
            <input id="cust-search" class="form-control" placeholder="Search customers..." oninput="filterCustomers()" style="padding-left:36px;">
        </div>
        <button class="btn btn-primary btn-sm" onclick="openCustomerModal()"><i class="ri-add-line"></i> Add Customer</button>
    </div>

    <!-- CUSTOMER LIST -->
    <div id="cust-list-view">
        <div class="card" style="padding:0;overflow:hidden;">
            <div class="table-wrap"><table>
                <thead><tr><th>Name</th><th>Phone</th><th>City</th><th class="text-right">Balance</th><th>Actions</th></tr></thead>
                <tbody id="customers-tbody"></tbody>
            </table></div>
        </div>
    </div>

    <!-- CUSTOMER DETAIL (hidden by default) -->
    <div id="cust-detail-view" style="display:none;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
            <div>
                <button class="btn btn-outline btn-sm" onclick="backToCustomerList()"><i class="ri-arrow-left-line"></i> All Customers</button>
                <h2 id="cust-detail-name" style="font-size:20px;font-weight:800;margin-top:8px;"></h2>
                <div id="cust-detail-info" style="font-size:13px;color:var(--text2);"></div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button class="btn btn-success btn-sm" onclick="openCustPayment('in')"><i class="ri-add-line"></i> Receive Payment</button>
                <button class="btn btn-danger btn-sm" onclick="openCustPayment('out')"><i class="ri-subtract-line"></i> Give Payment</button>
                <button class="btn btn-outline btn-sm" onclick="editCustomer(App.selectedCustomerId)"><i class="ri-pencil-line"></i> Edit</button>
            </div>
        </div>

        <!-- Balance Card -->
        <div id="cust-detail-balance" style="margin-bottom:16px;"></div>

        <!-- Quick Payment Form (hidden by default) -->
        <div id="cust-pay-form" class="card" style="display:none;border-left:4px solid var(--primary);margin-bottom:16px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <div class="card-title" id="cust-pay-title">Receive Payment</div>
                <button onclick="closeCustPayForm()" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--text3);">&times;</button>
            </div>
            <div class="form-row" style="align-items:flex-end;">
                <div class="form-group"><label>Amount</label><input id="cust-pay-amt" type="number" class="form-control" placeholder="0"></div>
                <div class="form-group"><label>Date</label><input id="cust-pay-date" type="date" class="form-control"></div>
                <div class="form-group"><label>Method</label>
                    <select id="cust-pay-method" class="form-control"><option>Cash</option><option>Online</option><option>Cheque</option><option>Bank Transfer</option></select>
                </div>
                <div class="form-group"><label>Notes</label><input id="cust-pay-notes" class="form-control" placeholder="Optional"></div>
                <div class="form-group"><button class="btn btn-primary" id="cust-pay-btn" onclick="saveCustPayment()"><i class="ri-check-line"></i> Save</button></div>
            </div>
        </div>

        <!-- Ledger Table -->
        <div class="card" style="padding:0;overflow:hidden;">
            <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                <b>Ledger</b>
                <span id="cust-detail-entries" style="font-size:12px;color:var(--text3);"></span>
            </div>
            <div class="table-wrap"><table>
                <thead><tr><th>Date</th><th>Description</th><th class="text-right">Debit (DR)</th><th class="text-right">Credit (CR)</th><th class="text-right">Balance</th><th style="text-align:center;">Actions</th></tr></thead>
                <tbody id="cust-ledger-tbody"></tbody>
            </table></div>
        </div>
    </div>

</div>
