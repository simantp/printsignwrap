<?php 
$activeTab = 'products'; 
require dirname(__DIR__) . '/layout/admin_header.php'; 
?>

      <div class="admin-header">
        <div class="admin-title-col">
          <h1>Product Management</h1>
          <p>Create, edit, duplicate, search, and update product items.</p>
        </div>
        <div class="admin-action-col">
          <button class="admin-btn btn-admin-secondary" id="btn-ai-import-trigger" style="background-color:#EDE9FE; color:#6D28D9; border:1px solid #C084FC; margin-right: 8px;">✨ Import via AI Link</button>
          <button class="admin-btn btn-admin-primary" id="btn-add-product">Add New Product</button>
        </div>
      </div>

      <!-- Bulk Actions Panel (Hidden by default) -->
      <div class="bulk-controls-bar" id="product-bulk-bar">
        <div class="bulk-info"><span id="product-bulk-count">0</span> items selected</div>
        <div class="bulk-actions">
          <button class="admin-btn btn-admin-secondary" id="btn-bulk-active">Mark Active</button>
          <button class="admin-btn btn-admin-secondary" id="btn-bulk-inactive">Mark Inactive</button>
          <button class="admin-btn btn-admin-danger" id="btn-bulk-delete">Delete Selected</button>
        </div>
      </div>

      <!-- Products Table list -->
      <div class="table-card">
        <div class="table-header">
          <div class="table-search-bar">
            <input type="text" id="product-search-input" class="search-input" placeholder="Search by name, SKU...">
          </div>
          <div class="table-filters">
            <select id="product-filter-category" class="select-filter">
              <option value="">All Categories</option>
              <?php foreach ($categories as $cat): ?>
              <option value="<?php echo $escape($cat['name']); ?>"><?php echo $escape($cat['name']); ?></option>
              <?php endforeach; ?>
            </select>
            <select id="product-filter-status" class="select-filter">
              <option value="">All Status</option>
              <option value="active">Active Only</option>
              <option value="inactive">Inactive Only</option>
            </select>
          </div>
        </div>

        <div style="overflow-x: auto; width: 100%;">
        <table class="data-table">
          <thead>
            <tr>
              <th class="checkbox-col"><input type="checkbox" id="product-select-all"></th>
              <th>Image</th>
              <th>Product Details</th>
              <th>Flags</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="products-list-body">
            <?php foreach ($products as $prod): ?>
            <tr data-category="<?php echo $escape($prod['category_id']); ?>" data-active="<?php echo $prod['active']; ?>">
              <td class="checkbox-col">
                <input type="checkbox" class="product-select-row" data-id="<?php echo $prod['id']; ?>">
              </td>
              <td>
                <div class="item-thumb-container">
                  <img class="item-thumb" src="<?php echo $route($prod['image'] ?: 'public/assets/images/placeholder.png'); ?>" alt="<?php echo $escape($prod['name']); ?>">
                </div>
              </td>
              <td>
                <span class="item-name-bold"><?php echo $escape($prod['name']); ?></span>
                <span class="item-slug"><?php echo $escape($prod['id']); ?> (<?php echo $escape($prod['category_id']); ?>)</span>
              </td>
              <td>
                <?php if ($prod['featured']): ?>
                  <span class="badge-pill badge-featured" style="margin-right:4px;">Featured</span>
                <?php endif; ?>
                <?php if ($prod['new']): ?>
                  <span class="badge-pill badge-active" style="background-color:#E0F2FE; color:#0284C7; margin-right:4px;">New</span>
                <?php endif; ?>
                <?php if ($prod['bestseller']): ?>
                  <span class="badge-pill badge-warning" style="background-color:#FEF3C7; color:#D97706; margin-right:4px;">Best Seller</span>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge-pill <?php echo $prod['active'] ? 'badge-active' : 'badge-inactive'; ?>">
                  <?php echo $prod['active'] ? 'Active' : 'Inactive'; ?>
                </span>
              </td>
              <td>
                <div class="actions-cell">
                  <button class="action-icon-btn btn-edit-product" data-id="<?php echo $prod['id']; ?>" title="Edit Listing">✎</button>
                  <button class="action-icon-btn btn-duplicate-product" data-id="<?php echo $prod['id']; ?>" title="Duplicate Listing">📋</button>
                  <button class="action-icon-btn btn-delete btn-delete-product" data-id="<?php echo $prod['id']; ?>" title="Delete Listing">🗑</button>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div>

        <!-- Pagination controls -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination-container" style="display: flex; justify-content: space-between; align-items: center; padding: 16px 30px; border-top: 1px solid var(--admin-border); background: var(--admin-white);">
          <span style="font-size: 14px; color: var(--admin-text-muted);">
            Showing <?php echo count($products); ?> of <?php echo $totalProducts; ?> products
          </span>
          <div style="display: flex; gap: 8px;">
            <?php if ($currentPage > 1): ?>
              <a href="?page=<?php echo $currentPage - 1; ?>" class="admin-btn" style="padding: 6px 12px; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; height: 32px; background: #FFF; border: 1px solid var(--admin-border); color: var(--admin-text-dark); border-radius: 6px;">&lt; Prev</a>
            <?php else: ?>
              <span class="admin-btn" style="padding: 6px 12px; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; height: 32px; background: #F1F5F9; border: 1px solid var(--admin-border); color: #94A3B8; border-radius: 6px; cursor: not-allowed;">&lt; Prev</span>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <?php if ($i == $currentPage): ?>
                <span class="admin-btn" style="padding: 6px 12px; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; height: 32px; background: var(--admin-primary); border: 1px solid var(--admin-primary); color: #FFF; border-radius: 6px; font-weight: bold;"><?php echo $i; ?></span>
              <?php else: ?>
                <a href="?page=<?php echo $i; ?>" class="admin-btn" style="padding: 6px 12px; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; height: 32px; background: #FFF; border: 1px solid var(--admin-border); color: var(--admin-text-dark); border-radius: 6px;"><?php echo $i; ?></a>
              <?php endif; ?>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
              <a href="?page=<?php echo $currentPage + 1; ?>" class="admin-btn" style="padding: 6px 12px; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; height: 32px; background: #FFF; border: 1px solid var(--admin-border); color: var(--admin-text-dark); border-radius: 6px;">Next &gt;</a>
            <?php else: ?>
              <span class="admin-btn" style="padding: 6px 12px; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; height: 32px; background: #F1F5F9; border: 1px solid var(--admin-border); color: #94A3B8; border-radius: 6px; cursor: not-allowed;">Next &gt;</span>
            <?php endif; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>

  <!-- Product Form Modal Drawer Overlay -->
  <div class="drawer-overlay" id="product-form-drawer">
    <div class="drawer-container">
      <div class="drawer-header">
        <h2 class="drawer-title" id="product-drawer-title">Add New Product</h2>
        <span class="drawer-close" id="btn-close-product-drawer">&times;</span>
      </div>

      <div class="drawer-body">
        <!-- Form Drawer Sub Tabs -->
        <div class="form-tabs">
          <span class="tab-btn active" data-drawer-tab="tab-product-basic">Product Information</span>
          <span class="tab-btn" data-drawer-tab="tab-product-images">Additional Gallery</span>
        </div>

        <form id="product-editor-form" action="<?php echo $route('admin/products'); ?>" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?php echo \App\Core\Session::getCsrfToken(); ?>">
          <input type="hidden" id="product-edit-id" name="edit_id" value="">
          <input type="hidden" id="product-form-action" name="action" value="save">

          <!-- Drawer Tab 1: Basic Info -->
          <div class="tab-content active" id="tab-product-basic">
            <div class="admin-form-group">
              <label for="product-form-name">Product Name <span>*</span></label>
              <input type="text" id="product-form-name" name="name" class="admin-input" required placeholder="e.g. Custom LED Billboard">
            </div>

            <div class="admin-form-group">
              <label for="product-form-slug">URL Slug</label>
              <input type="text" id="product-form-slug" name="slug" class="admin-input" placeholder="e.g. custom-led-billboard">
            </div>

            <!-- Hidden SKU, Stock, and Summary to maintain JS compatibility without breaking admin scripts -->
            <input type="hidden" id="product-form-sku" name="sku" value="">
            <input type="hidden" id="product-form-stock" name="stock" value="99">
            <input type="hidden" id="product-form-summary" name="summary" value="">
            
            <!-- Hidden price inputs to maintain JS compatibility -->
            <input type="hidden" id="product-form-price" name="price" value="">
            <input type="hidden" id="product-form-sale" name="sale_price" value="">

            <!-- Hidden specs textareas to maintain JS compatibility -->
            <textarea id="product-form-specs" name="specs" style="display:none;"></textarea>
            <textarea id="product-form-table" name="table" style="display:none;"></textarea>

            <div class="admin-form-group">
              <label for="product-form-category">Category <span>*</span></label>
              <select id="product-form-category" name="category_id" class="select-filter" style="width:100%;" required>
                <option value="" disabled selected>Select Category</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $escape($cat['id']); ?>"><?php echo $escape($cat['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="admin-form-group">
              <label for="product-form-desc">Full Description</label>
              <textarea id="product-form-desc" name="description" class="admin-input" style="height: 140px;" placeholder="Full descriptive text. Support line breaks..."></textarea>
            </div>

            <div class="admin-form-group" style="margin-top: 15px; border-top: 1px dashed var(--admin-border); padding-top: 15px;">
              <label>Product Image <span>*</span></label>
              <div style="display:flex; gap:10px; margin-bottom: 10px;">
                <input type="text" id="product-form-img-main" name="image" class="admin-input" placeholder="Select or upload main product image">
                <button type="button" class="admin-btn btn-admin-secondary" id="btn-choose-main-img">Browse</button>
              </div>
              <div style="display:flex; flex-direction:column; gap:6px;">
                <span style="font-size: 11px; color: var(--admin-text-muted);">Or upload new image directly:</span>
                <input type="file" name="product_upload_image" class="admin-input" accept="image/*" style="padding: 8px;">
              </div>
            </div>

            <!-- Toggles -->
            <div class="form-grid-2" style="margin-top: 10px;">
              <div class="toggle-group active" id="product-toggle-active-group">
                <input type="hidden" id="product-toggle-active" name="active" value="1">
                <div class="toggle-switch"><div class="toggle-knob"></div></div>
                <span class="toggle-label">Active / Live</span>
              </div>
              <div class="toggle-group" id="product-toggle-featured-group">
                <input type="hidden" id="product-toggle-featured" name="featured" value="0">
                <div class="toggle-switch"><div class="toggle-knob"></div></div>
                <span class="toggle-label">Featured Product</span>
              </div>
            </div>

            <div class="form-grid-2" style="margin-top: 10px;">
              <div class="toggle-group" id="product-toggle-new-group">
                <input type="hidden" id="product-toggle-new" name="new" value="0">
                <div class="toggle-switch"><div class="toggle-knob"></div></div>
                <span class="toggle-label">New Arrival</span>
              </div>
              <div class="toggle-group" id="product-toggle-bestseller-group">
                <input type="hidden" id="product-toggle-bestseller" name="bestseller" value="0">
                <div class="toggle-switch"><div class="toggle-knob"></div></div>
                <span class="toggle-label">Best Seller</span>
              </div>
            </div>
          </div>

          <!-- Drawer Tab 3: Images -->
          <div class="tab-content" id="tab-product-images">
            <h3 class="drawer-title" style="font-size: 13px; margin-bottom: 12px;">Additional Gallery Images</h3>
            
            <div class="admin-form-group">
              <label>Select Gallery Images (Comma-separated URLs):</label>
              <div style="display:flex; gap:10px;">
                <input type="text" id="product-form-img-gallery" name="gallery" class="admin-input" placeholder="e.g. url1, url2, url3">
                <button type="button" class="admin-btn btn-admin-secondary" id="btn-choose-gallery-imgs">Browse</button>
              </div>
            </div>
            
            <p style="font-size:11px; color:var(--admin-text-muted); line-height: 1.5; margin-top: 20px;">
              <strong>Tip:</strong> You can upload new images to the <strong>Media Library</strong> first, then click "Browse" here to pick them for your product.
            </p>
          </div>
        </form>
      </div>

      <div class="drawer-footer">
        <button class="admin-btn btn-admin-secondary" id="btn-cancel-product" style="margin-right: auto;">Cancel</button>
        <button class="admin-btn btn-admin-primary" id="btn-save-product">Save Changes</button>
      </div>
    </div>
  </div>

  <!-- Media Choose Dialog Modal overlay (For choosing files in forms) -->
  <div class="drawer-overlay" id="media-choose-modal" style="z-index: 1500; align-items: center; justify-content: center;">
    <div class="modal-container" style="max-width: 750px; display:flex; flex-direction:column; height:80vh;">
      <button class="modal-close-btn" id="btn-close-choose-modal">&times;</button>
      <h2 class="modal-title">Select Media File</h2>
      <p class="modal-subtitle" style="margin-bottom:15px;">Click on an image to select it for your product listing.</p>
      
      <div class="media-browser" style="flex-grow:1; margin-bottom:20px;">
        <div class="media-grid" id="modal-media-grid">
          <!-- Populated dynamically -->
        </div>
      </div>
      
      <div style="display:flex; justify-content:flex-end; gap:12px;">
        <button class="admin-btn btn-admin-secondary" id="btn-cancel-choose">Cancel</button>
        <button class="admin-btn btn-admin-primary" id="btn-confirm-choose" disabled>Confirm Selection</button>
      </div>
    </div>
  </div>

  <!-- AI Import Modal Drawer Overlay -->
  <div class="drawer-overlay" id="ai-import-modal" style="z-index: 1600; align-items: center; justify-content: center; display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px);">
    <div class="modal-container" style="max-width: 480px; width: 90%; background: #ffffff; border-radius: 16px; padding: 30px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
      <h2 class="modal-title" style="font-size: 20px; font-weight: 800; color: #0F172A; margin-bottom: 8px;">Import via AI Link</h2>
      <p style="font-size: 13px; color: #64748B; margin-bottom: 24px; line-height: 1.5;">Paste any product link (e.g. from supplier or competitor). Our AI will analyze the details, write copyright-free copy, and generate a professional product photo.</p>
      
      <div id="ai-import-error-banner" style="background-color: #FEE2E2; border: 1px solid #FCA5A5; color: #DC2626; padding: 12px; border-radius: 8px; font-size: 13px; font-weight: 600; margin-bottom: 16px; display: none;"></div>

      <div class="admin-form-group" id="ai-import-input-group">
        <div style="margin-bottom: 12px;">
          <label for="ai-import-url">Product Webpage Link URL</label>
          <input type="url" id="ai-import-url" class="admin-input" placeholder="https://example.com/product/custom-neon-sign" style="width: 100%; margin-top: 6px;">
        </div>
        <div style="margin-bottom: 12px;">
          <label for="ai-import-category">Product Category <span>*</span></label>
          <select id="ai-import-category" class="select-filter" style="width:100%; margin-top: 6px;" required>
            <option value="" disabled selected>Select Category</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $escape($cat['id']); ?>"><?php echo $escape($cat['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- Spinner Loader (Hidden by default) -->
      <div id="ai-import-loader" style="display: none; text-align: center; padding: 20px 0;">
        <div style="width: 40px; height: 40px; border: 4px solid #E2E8F0; border-top-color: #6D28D9; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 15px auto;"></div>
        <p style="font-size: 13px; font-weight: 600; color: #4F46E5;" id="ai-loader-text">Scraping page content...</p>
        <p style="font-size: 11px; color: #94A3B8; margin-top: 4px;">This takes about 10-15 seconds to crawl and generate assets.</p>
      </div>

      <div style="display:flex; justify-content:flex-end; gap:12px; margin-top: 24px;" id="ai-import-buttons">
        <button class="admin-btn btn-admin-secondary" id="btn-cancel-ai-import" style="padding: 10px 20px; font-weight: 600; border-radius: 8px;">Cancel</button>
        <button class="admin-btn btn-admin-primary" id="btn-submit-ai-import" style="padding: 10px 20px; font-weight: 600; border-radius: 8px; background: #6D28D9; border-color: #6D28D9; color: #ffffff;">✨ Run Import</button>
      </div>
    </div>
  </div>

  <style>
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
  </style>

  <!-- Admin JS Loader -->
  <script>
    // Keep environment app URL path
    const appUrl = '<?php echo $route(""); ?>';
    const csrfToken = '<?php echo \App\Core\Session::getCsrfToken(); ?>';

    // Auto-generate Slug from Product Name (only for new entries)
    document.addEventListener('DOMContentLoaded', () => {
      const nameInput = document.getElementById('product-form-name');
      const slugInput = document.getElementById('product-form-slug');
      const editIdInput = document.getElementById('product-edit-id');
      
      if (nameInput && slugInput && editIdInput) {
        nameInput.addEventListener('input', () => {
          if (!editIdInput.value) {
            slugInput.value = nameInput.value.toString().toLowerCase()
              .replace(/\s+/g, '-')
              .replace(/[^\w\-]+/g, '')
              .replace(/\-\-+/g, '-')
              .replace(/^-+/, '')
              .replace(/-+$/, '');
          }
        });
      }

      // AI Import Modal Actions
      const aiImportTrigger = document.getElementById('btn-ai-import-trigger');
      const aiImportModal = document.getElementById('ai-import-modal');
      const btnCancelAi = document.getElementById('btn-cancel-ai-import');
      const btnSubmitAi = document.getElementById('btn-submit-ai-import');
      const aiUrlInput = document.getElementById('ai-import-url');
      const aiErrorBanner = document.getElementById('ai-import-error-banner');
      const aiLoader = document.getElementById('ai-import-loader');
      const aiLoaderText = document.getElementById('ai-loader-text');
      const aiInputGroup = document.getElementById('ai-import-input-group');
      const aiButtons = document.getElementById('ai-import-buttons');

      if (aiImportTrigger) {
        aiImportTrigger.addEventListener('click', () => {
          aiUrlInput.value = '';
          const catDropdown = document.getElementById('ai-import-category');
          if (catDropdown) catDropdown.value = '';
          aiErrorBanner.style.display = 'none';
          aiLoader.style.display = 'none';
          aiInputGroup.style.display = 'block';
          aiButtons.style.display = 'flex';
          aiImportModal.style.display = 'flex';
          setTimeout(() => {
            aiImportModal.classList.add('open');
          }, 10);
        });
      }

      const closeAiModal = () => {
        aiImportModal.classList.remove('open');
        setTimeout(() => {
          aiImportModal.style.display = 'none';
        }, 300);
      };

      if (btnCancelAi) btnCancelAi.addEventListener('click', closeAiModal);

      if (btnSubmitAi) {
        btnSubmitAi.addEventListener('click', async () => {
          const url = aiUrlInput.value.trim();
          const categoryId = document.getElementById('ai-import-category').value;
          if (!url) {
            aiErrorBanner.textContent = 'Please enter a valid URL link.';
            aiErrorBanner.style.display = 'block';
            return;
          }
          if (!categoryId) {
            aiErrorBanner.textContent = 'Please select a product category.';
            aiErrorBanner.style.display = 'block';
            return;
          }

          aiErrorBanner.style.display = 'none';
          aiInputGroup.style.display = 'none';
          aiButtons.style.display = 'none';
          aiLoader.style.display = 'block';

          aiLoaderText.textContent = 'Scraping website details...';

          setTimeout(() => {
            if (aiLoader.style.display === 'block') {
              aiLoaderText.textContent = 'AI analyzing copy & writing details...';
            }
          }, 3500);

          setTimeout(() => {
            if (aiLoader.style.display === 'block') {
              aiLoaderText.textContent = 'Pollinations generating text-free image...';
            }
          }, 8000);

          try {
            const formData = new FormData();
            formData.append('csrf_token', csrfToken);
            formData.append('url', url);

            const res = await fetch(`${appUrl}admin/products/ai-import`, {
              method: 'POST',
              body: formData
            });

            const data = await res.json();
            if (res.ok && data.success) {
              closeAiModal();
              
              // Open the standard Add Product drawer
              document.getElementById('btn-add-product').click();
              
              // Populate fields
              document.getElementById('product-form-name').value = data.name;
              document.getElementById('product-form-slug').value = data.name.toLowerCase().replace(/\s+/g, '-').replace(/[^\w\-]+/g, '').replace(/\-\-+/g, '-').replace(/^-+/, '').replace(/-+$/, '');
              document.getElementById('product-form-desc').value = data.description;
              document.getElementById('product-form-category').value = categoryId;
              
              if (data.image_path) {
                document.getElementById('product-form-img-main').value = data.image_path;
              }
            } else {
              throw new Error(data.error || 'Failed to analyze page contents.');
            }
          } catch (err) {
            aiLoader.style.display = 'none';
            aiInputGroup.style.display = 'block';
            aiButtons.style.display = 'flex';
            aiErrorBanner.textContent = err.message;
            aiErrorBanner.style.display = 'block';
          }
        });
      }
    });
  </script>
  <script src="<?php echo $route($adminJsFile); ?>"></script>

<?php require dirname(__DIR__) . '/layout/admin_footer.php'; ?>
