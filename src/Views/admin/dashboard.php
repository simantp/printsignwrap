<?php 
$activeTab = 'dashboard'; 
require dirname(__DIR__) . '/layout/admin_header.php'; 
?>

      <div class="admin-header">
        <div class="admin-title-col">
          <h1>CMS Dashboard</h1>
          <p>Quick metrics overview and catalog activity stats.</p>
        </div>
      </div>
      
      <!-- Metrics Widget grid -->
      <div class="dashboard-grid">
        <div class="widget-card">
          <div class="widget-info">
            <span class="widget-label">Total Products</span>
            <span class="widget-value"><?php echo $totalProducts; ?></span>
          </div>
          <div class="widget-icon">📦</div>
        </div>
        <div class="widget-card">
          <div class="widget-info">
            <span class="widget-label">Categories</span>
            <span class="widget-value"><?php echo $totalCategories; ?></span>
          </div>
          <div class="widget-icon">🏷️</div>
        </div>
        <div class="widget-card">
          <div class="widget-info">
            <span class="widget-label">Total Pages</span>
            <span class="widget-value">4</span>
          </div>
          <div class="widget-icon">📄</div>
        </div>
        <div class="widget-card">
          <div class="widget-info">
            <span class="widget-label">Media Items</span>
            <span class="widget-value"><?php echo $totalMedia; ?></span>
          </div>
          <div class="widget-icon">📷</div>
        </div>
      </div>

      <!-- Recent lists -->
      <div class="table-card">
        <div class="table-header">
          <h3 class="drawer-title" style="font-size: 16px;">Recently Added Products</h3>
          <button class="admin-btn btn-admin-primary" onclick="window.location.href='<?php echo $route('admin/products'); ?>?action=add'">Quick Add Product</button>
        </div>
        <table class="data-table">
          <thead>
            <tr>
              <th>Image</th>
              <th>Product Name</th>
              <th>Stock</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($recentProducts)): ?>
            <tr>
              <td colspan="4" style="text-align: center; color: var(--admin-text-muted);">No products created yet.</td>
            </tr>
            <?php else: ?>
              <?php foreach ($recentProducts as $prod): ?>
              <tr>
                <td>
                  <div class="item-thumb-container">
                    <img class="item-thumb" src="<?php echo $route($prod['image'] ?: 'public/assets/images/placeholder.png'); ?>" alt="<?php echo $escape($prod['name']); ?>">
                  </div>
                </td>
                <td>
                  <span class="item-name-bold"><?php echo $escape($prod['name']); ?></span>
                  <span class="item-slug"><?php echo $escape($prod['id']); ?></span>
                </td>
                <td><?php echo $prod['stock']; ?></td>
                <td>
                  <span class="badge-pill <?php echo $prod['active'] ? 'badge-active' : 'badge-inactive'; ?>">
                    <?php echo $prod['active'] ? 'Active' : 'Inactive'; ?>
                  </span>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

<?php require dirname(__DIR__) . '/layout/admin_footer.php'; ?>
