<?php
$brands = ['Cosmic Collection', 'Starlight Prints', 'Retro Nebula', 'Astro Sport'];
$types = [
    'Ankle'     => 'Ankle Socks',
    'Crew'      => 'Crew Socks',
    'Knee-High' => 'Knee-High Socks',
    'No-Show'   => 'No-Show Socks'
];
$sizes = [
    'S'         => 'Small (S)',
    'M'         => 'Medium (M)',
    'L'         => 'Large (L)',
    'XL'        => 'Extra Large (XL)',
    'Free Size' => 'Free Size'
];
$selectedBrand = $aproduct['fld_product_brand'] ?? '';
$selectedType  = $aproduct['fld_product_type'] ?? '';
$selectedSize  = $aproduct['fld_product_size'] ?? '';
ob_start();
?>

<!-- Header Card -->
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
  <div class="card-body">
    <h2 class="mb-1">Products</h2>
    <p class="text-muted mb-0">Manage and track all custom sock inventory items</p>
  </div>
</div>

<!-- Form Card -->
<div class="card shadow-sm mb-4">
  <div class="card-body">
    <div class="row g-0 align-items-center mb-3">
      <div class="col">
        <h5 class="mb-0">
          <i class="bi bi-pencil-square text-primary me-2"></i>
          <?php echo isset($aproduct) ? 'Edit Product' : 'Product Form'; ?>
        </h5>
        <small class="text-muted">Fill in the details of a sock product</small>
      </div>
      <div class="col-auto">
        <span class="badge bg-primary">* Required fields</span>
      </div>
    </div>
    <hr>
    <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
      <div class="row g-3">
        <div class="col-md-3">
          <label for="pid" class="form-label">Product ID <span class="text-danger">*</span></label>
          <input name="product_num" id="pid" type="text" class="form-control" placeholder="e.g. P001"
                 value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_num']) : ''; ?>" required>
          <div class="invalid-feedback">Please enter the product ID.</div>
        </div>
        <div class="col-md-3">
          <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
          <input name="product_name" id="name" type="text" class="form-control" placeholder="e.g. Nebula Crew Socks"
                 value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_name']) : ''; ?>" required>
          <div class="invalid-feedback">Please enter the product name.</div>
        </div>
        <div class="col-md-3">
          <label for="price" class="form-label">Price (RM) <span class="text-danger">*</span></label>
          <input name="product_price" id="price" type="number" step="0.01" min="0" class="form-control" placeholder="Enter Price"
                 value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_price']) : ''; ?>" required>
          <div class="invalid-feedback">Please enter a valid price (0 or more).</div>
        </div>
        <div class="col-md-3">
          <label for="brand" class="form-label">Brand / Series <span class="text-danger">*</span></label>
          <select name="product_brand" id="brand" class="form-select" required>
            <option value="">Select Series</option>
            <?php foreach ($brands as $brand): ?>
              <option value="<?= htmlspecialchars($brand) ?>" <?= $selectedBrand === $brand ? 'selected' : '' ?>><?= htmlspecialchars($brand) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback">Please select a brand.</div>
        </div>
        <div class="col-md-3">
          <label for="product_type" class="form-label">Sock Type <span class="text-danger">*</span></label>
          <select name="product_type" id="product_type" class="form-select" required>
            <option value="">Select Sock Type</option>
            <?php foreach ($types as $value => $label): ?>
              <option value="<?= htmlspecialchars($value) ?>" <?= $selectedType === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback">Please select a sock type.</div>
        </div>
        <div class="col-md-3">
          <label for="sock_size" class="form-label">Sock Size <span class="text-danger">*</span></label>
          <select name="product_size" id="sock_size" class="form-select" required>
            <option value="">Select Size</option>
            <?php foreach ($sizes as $value => $label): ?>
              <option value="<?= htmlspecialchars($value) ?>" <?= $selectedSize === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback">Please select a sock size.</div>
        </div>
        <div class="col-md-3">
          <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
          <input name="product_quantity" id="quantity" type="number" min="0" class="form-control" placeholder="Enter Stock Quantity"
                 value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_quantity']) : ''; ?>" required>
          <div class="invalid-feedback">Please enter a quantity (0 or more).</div>
        </div>
        <div class="col-md-3">
          <label for="product_image" class="form-label">Image Filename</label>
          <input name="product_image" id="product_image" type="text" class="form-control" placeholder="e.g. p001.png"
       value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_image'] ?? '') : ''; ?>" required>
<div class="invalid-feedback">Please enter the image filename.</div>
        </div>
      </div>

      <?php if (isset($aproduct)): ?>
        <input type="hidden" name="original_product_num" value="<?php echo htmlspecialchars($aproduct['fld_product_num']); ?>">
      <?php endif; ?>

      <hr class="mt-4 mb-3">
      <div>
        <button type="submit" name="<?= isset($aproduct) ? 'update' : 'create' ?>" class="btn btn-primary">
          <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
        </button>
        <button type="reset" class="btn btn-secondary">
          <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Table Card -->
<div class="card shadow-sm">
  <div class="card-body">
    <div class="row align-items-center mb-3">
      <div class="col">
        <h5 class="mb-0"><i class="bi bi-table text-primary me-2"></i>Product List</h5>
        <small class="text-muted">View and manage all socks in the inventory</small>
      </div>
      <div class="col-auto">
        <span class="badge bg-success">Total: <?= count($products ?? []) ?> items</span>
      </div>
    </div>
    <hr>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-dark">
          <tr>
            <th>Product ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Series</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
              <tr>
                <td><?php echo htmlspecialchars($product['fld_product_num']); ?></td>
                <td><?php echo htmlspecialchars($product['fld_product_name']); ?></td>
                <td>RM <?php echo number_format((float)$product['fld_product_price'], 2); ?></td>
                <td><?php echo htmlspecialchars($product['fld_product_brand']); ?></td>
                <td>
                  <a href="<?= BASE_URL ?>productcontroller/edit/<?= htmlspecialchars($product['fld_product_num']) ?>" class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a class="btn btn-sm btn-info text-white" type="button"
                     data-bs-toggle="modal" data-bs-target="#imageModal"
                     data-image="<?= htmlspecialchars($product['fld_product_image'] ?? '') ?>"
                     data-product="<?= htmlspecialchars($product['fld_product_num']) ?> - <?= htmlspecialchars($product['fld_product_name']) ?>">
                    <i class="bi bi-image"></i>
                  </a>
                  <a href="<?= BASE_URL ?>productcontroller/delete/<?= htmlspecialchars($product['fld_product_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?');">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center">No products found</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imageModalLabel">Product Image</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="modalImage" src="" alt="Product image" class="img-fluid rounded">
        <p id="modalNoImage" class="text-muted d-none mt-3">No image available for this product.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const imageModal = document.getElementById('imageModal');
  if (!imageModal) return;

  imageModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const imageFile = button.getAttribute('data-image');
    const productLabel = button.getAttribute('data-product');
    const modalImage = document.getElementById('modalImage');
    const modalNoImage = document.getElementById('modalNoImage');

    document.getElementById('imageModalLabel').textContent = productLabel || 'Product Image';

    if (imageFile && imageFile.trim() !== '') {
      modalImage.src = '<?= BASE_URL ?>images/' + imageFile;
      modalImage.classList.remove('d-none');
      modalNoImage.classList.add('d-none');
    } else {
      modalImage.src = '';
      modalImage.classList.add('d-none');
      modalNoImage.classList.remove('d-none');
    }
  });
});
</script>

<!-- Toast -->
<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="productToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= htmlspecialchars($flash['message']) ?>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('productToast');
  if (toastEl) {
    new bootstrap.Toast(toastEl, { autohide: true, delay: 4000 }).show();
  }
});
</script>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>