<?php
// Admin Products View
$products = $products ?? [];
?>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="fw-700">SACCO Products Management</div>
    <button class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#productModal" onclick="clearProductForm()">
      <i class="fas fa-plus me-1"></i> Add Product
    </button>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Icon</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Link/Route</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($products)): ?>
          <tr><td colspan="6" class="text-center py-5 text-muted">No products found.</td></tr>
          <?php else: foreach($products as $p): ?>
          <tr>
            <td>
              <div class="icon-box-soft bg-primary-soft text-primary"><i class="<?= Security::e($p['icon']) ?>"></i></div>
            </td>
            <td>
              <div class="fw-700 small"><?= Security::e($p['name']) ?></div>
              <div class="text-muted" style="font-size:11px"><?= Security::e(substr($p['description']??'',0,60)) ?>...</div>
            </td>
            <td><span class="badge bg-light text-dark border"><?= $p['category'] ?></span></td>
            <td><code class="small"><?= Security::e($p['link']) ?></code></td>
            <td>
              <span class="badge-status-<?= $p['status']?'active':'inactive' ?>"><?= $p['status']?'Active':'Inactive' ?></span>
            </td>
            <td>
              <button class="btn-action btn-edit me-1" onclick='editProduct(<?= json_encode($p) ?>)'><i class="fas fa-edit"></i></button>
              <button class="btn-action btn-delete" onclick="confirmDelete('<?= base_url ?>admin/?admin_action=delete_product', <?= $p['id'] ?>, 'Product')"><i class="fas fa-trash-alt"></i></button>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" id="productForm">
      <div class="modal-header">
        <h5 class="modal-title fw-700">Product Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" name="id" id="product_id" value="0">
        <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
        
        <div class="mb-3">
          <label class="form-label">Product Name</label>
          <input type="text" name="name" id="product_name" class="form-control" placeholder="e.g. Business Loan" required>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Category</label>
          <select name="category" id="product_category" class="form-select">
            <option value="Savings">Savings</option>
            <option value="Loans">Loans</option>
            <option value="Shares">Shares</option>
            <option value="Other">Other</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" id="product_description" class="form-control" rows="3"></textarea>
        </div>

        <div class="row mb-3">
          <div class="col-6">
            <label class="form-label">Icon (FontAwesome)</label>
            <input type="text" name="icon" id="product_icon" class="form-control" placeholder="fas fa-box" required>
          </div>
          <div class="col-6">
            <label class="form-label">Link / Page Route</label>
            <input type="text" name="link" id="product_link" class="form-control" placeholder="?p=loans">
          </div>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="status" value="1" id="productStatus" checked>
          <label class="form-check-label small fw-600" for="productStatus">Active & Visible</label>
        </div>
      </div>
      <div class="modal-footer bg-light border-0 px-4 py-3">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-700">Save Product</button>
      </div>
    </form>
  </div>
</div>

<script>
function clearProductForm(){
  document.getElementById('productForm').reset();
  document.getElementById('product_id').value = 0;
}
function editProduct(p){
  clearProductForm();
  document.getElementById('product_id').value = p.id;
  document.getElementById('product_name').value = p.name;
  document.getElementById('product_category').value = p.category;
  document.getElementById('product_description').value = p.description || '';
  document.getElementById('product_icon').value = p.icon;
  document.getElementById('product_link').value = p.link || '';
  document.getElementById('productStatus').checked = (p.status == 1);
  new bootstrap.Modal(document.getElementById('productModal')).show();
}
document.getElementById('productForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Saving...';
  fetch('<?= base_url ?>admin/?admin_action=save_product', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Save Product';
      if(d.status === 'success'){ adminToast('Product saved!', 'success'); setTimeout(()=>location.reload(), 800); }
      else adminToast('Error saving product.', 'error');
    });
});
</script>
