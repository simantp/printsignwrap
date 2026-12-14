<?php 
$activeTab = 'categories'; 
require dirname(__DIR__) . '/layout/admin_header.php'; 

// Recursive function to render indented categories dropdown parent selectors
function renderParentOptions(array $categories, string $currentParent = '', int $level = 0, string $excludeId = ''): void {
    foreach ($categories as $cat) {
        // Skip current item and its children (to prevent circular references)
        if (!empty($excludeId) && ($cat['id'] === $excludeId || $cat['parent_id'] === $excludeId)) {
            continue;
        }

        $indent = str_repeat('&nbsp;&nbsp;—&nbsp;', $level);
        $selected = ($cat['id'] === $currentParent) ? 'selected' : '';
        echo "<option value=\"{$cat['id']}\" {$selected}>{$indent}{$cat['name']}</option>";
    }
}

// Recursive category tree renderer
function renderCategoryTreeHTML(array $nodes, array $allCategories, string $route): void {
    if (empty($nodes)) return;
    
    echo '<ul style="list-style: none; padding-left: 0;">';
    foreach ($nodes as $node) {
        $activeBadge = $node['active'] ? 'badge-active' : 'badge-inactive';
        $activeText = $node['active'] ? 'Active' : 'Inactive';
        echo "
        <li style=\"margin-bottom: 12px;\">
          <div style=\"display: flex; align-items: center; justify-content: space-between; padding: 12px 18px; background-color: #F8FAFC; border: 1px solid var(--admin-border); border-radius: 10px;\">
            <div>
              <strong style=\"color: var(--admin-text-dark);\">{$node['name']}</strong> 
              <code style=\"font-size: 11px; margin-left: 8px; color: var(--admin-text-muted);\">{$node['id']}</code>
              <span class=\"badge-pill {$activeBadge}\" style=\"margin-left: 10px;\">
                {$activeText}
              </span>
            </div>
            <div style=\"display: flex; gap: 8px;\">
              <button class=\"action-icon-btn btn-edit-category\" data-id=\"{$node['id']}\" data-name=\"{$node['name']}\" data-parent=\"{$node['parent_id']}\" data-desc=\"{$node['description']}\" data-order=\"{$node['display_order']}\" data-active=\"{$node['active']}\" title=\"Edit\">✎</button>
              <button class=\"action-icon-btn btn-delete btn-delete-category\" data-id=\"{$node['id']}\" title=\"Delete\">🗑</button>
            </div>
          </div>";
          
          // Render children recursively
          $children = array_filter($allCategories, function($c) use ($node) {
              return $c['parent_id'] === $node['id'];
          });
          if (!empty($children)) {
              echo '<div class="category-tree-node">';
              renderCategoryTreeHTML($children, $allCategories, $route);
              echo '</div>';
          }
        echo '</li>';
    }
    echo '</ul>';
}

// Build root nodes list for tree
$rootCategories = array_filter($categories, function($c) {
    return empty($c['parent_id']);
});
?>

      <div class="admin-header">
        <div class="admin-title-col">
          <h1>Category Management</h1>
          <p>Organize product catalog categories and child relationships.</p>
        </div>
      </div>

      <div class="form-grid-2">
        <!-- Left Column: Category Hierarchy Tree -->
        <div class="table-card" style="padding: 30px;">
          <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 20px;">Category Structure</h3>
          <div id="category-tree-container">
            <?php if (empty($categories)): ?>
            <div style="color: var(--admin-text-muted); font-size: 13px; text-align: center; padding: 20px;">No categories added yet.</div>
            <?php else: ?>
              <?php renderCategoryTreeHTML($rootCategories, $categories, $route("")); ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Right Column: Add/Edit Form -->
        <div class="table-card" style="padding: 30px;">
          <h3 class="drawer-title" id="category-form-title" style="font-size: 16px; margin-bottom: 20px;">Add New Category</h3>
          
          <form id="category-admin-form" action="<?php echo $route('admin/categories'); ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo \App\Core\Session::getCsrfToken(); ?>">
            <input type="hidden" id="category-edit-id" name="edit_id" value="">
            <input type="hidden" id="category-form-action" name="action" value="save">
            
            <div class="admin-form-group">
              <label for="category-name">Category Name <span>*</span></label>
              <input type="text" id="category-name" name="name" class="admin-input" required placeholder="e.g. Mobile Accessories">
            </div>

            <div class="admin-form-group">
              <label for="category-slug">URL Slug</label>
              <input type="text" id="category-slug" name="slug" class="admin-input" placeholder="e.g. mobile-accessories">
            </div>

            <div class="admin-form-group">
              <label for="category-parent">Parent Category</label>
              <select id="category-parent" name="parent_id" class="select-filter" style="width: 100%;">
                <option value="">None (Top Level)</option>
                <?php renderParentOptions($categories); ?>
              </select>
            </div>

            <div class="admin-form-group">
              <label for="category-desc">Description</label>
              <textarea id="category-desc" name="description" class="admin-input" placeholder="Enter category description..."></textarea>
            </div>

            <div class="admin-form-group">
              <label for="category-order">Display Order</label>
              <input type="number" id="category-order" name="display_order" class="admin-input" value="0">
            </div>

            <div class="toggle-group active" id="category-status-toggle-group">
              <input type="hidden" id="category-status-toggle" name="active" value="1">
              <div class="toggle-switch"><div class="toggle-knob"></div></div>
              <span class="toggle-label">Category Active Status</span>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
              <button type="submit" class="admin-btn btn-admin-primary" id="btn-category-save">Save Category</button>
              <button type="button" class="admin-btn btn-admin-secondary" id="btn-category-clear" style="display:none;">Cancel Edit</button>
            </div>
          </form>
        </div>
      </div>

  <script>
    const appUrl = '<?php echo $route(""); ?>';
    const csrfToken = '<?php echo \App\Core\Session::getCsrfToken(); ?>';

    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('category-admin-form');
      const formTitle = document.getElementById('category-form-title');
      const editId = document.getElementById('category-edit-id');
      const nameInput = document.getElementById('category-name');
      const slugInput = document.getElementById('category-slug');
      const clearBtn = document.getElementById('btn-category-clear');
      const toggleGroup = document.getElementById('category-status-toggle-group');
      const toggleInput = document.getElementById('category-status-toggle');

      // Toggle group click
      toggleGroup.addEventListener('click', () => {
        toggleGroup.classList.toggle('active');
        toggleInput.value = toggleGroup.classList.contains('active') ? '1' : '0';
      });

      // Edit click
      document.querySelectorAll('.btn-edit-category').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.getAttribute('data-id');
          const name = btn.getAttribute('data-name');
          const parent = btn.getAttribute('data-parent');
          const desc = btn.getAttribute('data-desc');
          const order = btn.getAttribute('data-order');
          const active = btn.getAttribute('data-active');

          editId.value = id;
          nameInput.value = name;
          slugInput.value = id;
          document.getElementById('category-parent').value = parent || '';
          document.getElementById('category-desc').value = desc || '';
          document.getElementById('category-order').value = order || 0;

          if (active == 1) {
            toggleGroup.classList.add('active');
            toggleInput.value = '1';
          } else {
            toggleGroup.classList.remove('active');
            toggleInput.value = '0';
          }

          formTitle.textContent = 'Edit Category';
          clearBtn.style.display = 'block';
        });
      });

      // Clear edit
      clearBtn.addEventListener('click', () => {
        form.reset();
        editId.value = '';
        formTitle.textContent = 'Add New Category';
        clearBtn.style.display = 'none';
        toggleGroup.classList.add('active');
        toggleInput.value = '1';
      });

      // Form submit Ajax
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);

        try {
          const res = await fetch(form.getAttribute('action'), {
            method: 'POST',
            body: formData
          });

          const contentType = res.headers.get("content-type");
          if (contentType && contentType.indexOf("application/json") !== -1) {
            const data = await res.json();
            if (res.ok && data.success) {
              window.location.reload();
            } else {
              alert(data.error || 'Failed to save category');
            }
          } else {
            const rawError = await res.text();
            alert('Server Error: ' + rawError);
          }
        } catch (err) {
          alert('Network connection error: ' + err.message);
        }
      });

      // Delete Action
      document.querySelectorAll('.btn-delete-category').forEach(btn => {
        btn.addEventListener('click', async () => {
          const id = btn.getAttribute('data-id');
          window.confirmDelete(`Are you sure you want to delete category "${id}"? This detaches any nested categories.`, async () => {
            const formData = new FormData();
            formData.append('csrf_token', csrfToken);
            formData.append('action', 'delete');
            formData.append('id', id);

            try {
              const res = await fetch(form.getAttribute('action'), {
                method: 'POST',
                body: formData
              });

              const contentType = res.headers.get("content-type");
              if (contentType && contentType.indexOf("application/json") !== -1) {
                const data = await res.json();
                if (res.ok && data.success) {
                  window.location.reload();
                } else {
                  alert(data.error || 'Failed to delete category');
                }
              } else {
                const rawError = await res.text();
                alert('Server Error: ' + rawError);
              }
            } catch (err) {
              alert('Network error: ' + err.message);
            }
          });
        });
      });
    });
  </script>

<?php require dirname(__DIR__) . '/layout/admin_footer.php'; ?>
