<div class="modal-overlay" id="product-modal">
    <div class="modal">
        <div class="modal-header"><h3 id="product-modal-title">Add Product</h3><button class="modal-close" onclick="this.closest('.modal-overlay').classList.remove('show')">&times;</button></div>
        <div class="modal-body">
            <input type="hidden" id="prod-id">
            <div class="form-group"><label>Product Name</label><input id="prod-name" class="form-control" placeholder="e.g. 20 X 2.125 TR-1 - BR"></div>
            <div class="form-row">
                <div class="form-group"><label>Purchase Price (ARI)</label><input id="prod-pp" type="number" class="form-control" placeholder="0"></div>
                <div class="form-group"><label>Selling Price</label><input id="prod-sp" type="number" class="form-control" placeholder="0"></div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="this.closest('.modal-overlay').classList.remove('show')">Cancel</button>
            <button class="btn btn-primary" onclick="saveProduct()">Save</button>
        </div>
    </div>
</div>
