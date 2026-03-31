// ══════════════════════════════════════════════════
//  PRODUCTS CRUD
// ══════════════════════════════════════════════════
async function loadProducts() {
    App.products = await api('api/data.php?entity=products&action=list');
    if (App.products.error) { App.products = []; return; }
    document.getElementById('products-tbody').innerHTML = App.products.map(p => `<tr>
        <td style="font-weight:600;">${p.name}</td>
        <td class="text-right">${fmtPKR(p.purchase_price)}</td>
        <td class="text-right">${fmtPKR(p.selling_price)}</td>
        <td>
            <button class="btn btn-outline btn-sm" onclick="editProduct(${p.id})">Edit</button>
            <button class="btn btn-danger btn-sm" onclick="deleteProduct(${p.id})">Del</button>
        </td>
    </tr>`).join('');
}
function openProductModal() {
    document.getElementById('prod-id').value = '';
    document.getElementById('prod-name').value = '';
    document.getElementById('prod-pp').value = '';
    document.getElementById('prod-sp').value = '';
    document.getElementById('product-modal-title').textContent = 'Add Product';
    document.getElementById('product-modal').classList.add('show');
}
function editProduct(id) {
    const p = App.products.find(x => x.id == id);
    if (!p) return;
    document.getElementById('prod-id').value = p.id;
    document.getElementById('prod-name').value = p.name;
    document.getElementById('prod-pp').value = p.purchase_price;
    document.getElementById('prod-sp').value = p.selling_price;
    document.getElementById('product-modal-title').textContent = 'Edit Product';
    document.getElementById('product-modal').classList.add('show');
}
async function saveProduct() {
    const r = await api('api/data.php', {
        entity: 'products', action: 'save',
        id: document.getElementById('prod-id').value,
        name: document.getElementById('prod-name').value,
        purchase_price: document.getElementById('prod-pp').value,
        selling_price: document.getElementById('prod-sp').value
    });
    if (r.error) { toast(r.error, 'error'); return; }
    document.getElementById('product-modal').classList.remove('show');
    toast('Product saved!', 'success'); loadProducts();
}
async function deleteProduct(id) {
    if (!confirm('Delete this product?')) return;
    await api('api/data.php', { entity: 'products', action: 'delete', id });
    toast('Deleted', 'success'); loadProducts();
}
