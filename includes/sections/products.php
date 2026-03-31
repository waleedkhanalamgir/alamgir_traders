<div id="sec-products" class="section">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <div class="card-title">Products</div>
        <button class="btn btn-primary btn-sm" onclick="openProductModal()"><i class="ri-add-line"></i> Add Product</button>
    </div>
    <div class="card" style="padding:0;overflow:hidden;">
        <div class="table-wrap"><table>
            <thead><tr><th>Product Name</th><th class="text-right">Purchase Price</th><th class="text-right">Selling Price</th><th>Actions</th></tr></thead>
            <tbody id="products-tbody"></tbody>
        </table></div>
    </div>
</div>
