<div class="modal-overlay" id="customer-modal">
    <div class="modal">
        <div class="modal-header"><h3 id="customer-modal-title">Add Customer</h3><button class="modal-close" onclick="this.closest('.modal-overlay').classList.remove('show')">&times;</button></div>
        <div class="modal-body">
            <input type="hidden" id="cust-id">
            <div class="form-group"><label>Name</label><input id="cust-name" class="form-control" placeholder="Customer name"></div>
            <div class="form-row">
                <div class="form-group"><label>Phone</label><input id="cust-phone" class="form-control" placeholder="Phone number"></div>
                <div class="form-group"><label>City</label><input id="cust-city" class="form-control" placeholder="City"></div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="this.closest('.modal-overlay').classList.remove('show')">Cancel</button>
            <button class="btn btn-primary" onclick="saveCustomer()">Save</button>
        </div>
    </div>
</div>
