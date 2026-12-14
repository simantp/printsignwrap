// Omnimark CMS - Admin Products Interactivity Manager
document.addEventListener('DOMContentLoaded', () => {
  const productDrawer = document.getElementById('product-form-drawer');
  const productForm = document.getElementById('product-editor-form');
  const modalChoose = document.getElementById('media-choose-modal');
  let selectedMediaId = null;
  let currentChooserInput = null;
  let isMultiChooser = false;

  // Toggle Switches Interactivity
  document.querySelectorAll('.toggle-group').forEach(group => {
    group.addEventListener('click', () => {
      group.classList.toggle('active');
      const hiddenInput = group.querySelector('input[type="hidden"]');
      if (hiddenInput) {
        hiddenInput.value = group.classList.contains('active') ? '1' : '0';
      }
    });
  });

  // Tab switching inside drawer
  const tabs = document.querySelectorAll('#product-form-drawer .tab-btn');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      const target = tab.getAttribute('data-drawer-tab');
      document.querySelectorAll('#product-editor-form .tab-content').forEach(content => {
        content.classList.remove('active');
        if (content.id === target) {
          content.classList.add('active');
        }
      });
    });
  });

  // Search and Filters Table Rows
  const searchInput = document.getElementById('product-search-input');
  const categoryFilter = document.getElementById('product-filter-category');
  const statusFilter = document.getElementById('product-filter-status');
  const tableRows = document.querySelectorAll('.data-table tbody tr');

  function filterTable() {
    const searchVal = searchInput.value.toLowerCase();
    const catVal = categoryFilter.value.toLowerCase();
    const statusVal = statusFilter.value;

    tableRows.forEach(row => {
      if (row.querySelector('td[colspan]')) return; // skip empty messages

      const name = row.querySelector('.item-name-bold').textContent.toLowerCase();
      const slug = row.querySelector('.item-slug').textContent.toLowerCase();
      const skuEl = row.querySelector('code');
      const sku = skuEl ? skuEl.textContent.toLowerCase() : '';
      
      const rowCat = row.getAttribute('data-category').toLowerCase();
      const rowActive = row.getAttribute('data-active');

      const matchesSearch = !searchVal || name.includes(searchVal) || slug.includes(searchVal) || sku.includes(searchVal);
      const matchesCategory = !catVal || rowCat === catVal || row.querySelector('.item-slug').textContent.toLowerCase().includes(catVal);
      const matchesStatus = !statusVal || 
        (statusVal === 'active' && rowActive === '1') || 
        (statusVal === 'inactive' && rowActive === '0');

      if (matchesSearch && matchesCategory && matchesStatus) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  if (searchInput) searchInput.addEventListener('input', filterTable);
  if (categoryFilter) categoryFilter.addEventListener('change', filterTable);
  if (statusFilter) statusFilter.addEventListener('change', filterTable);

  // Add Product Button Click
  document.getElementById('btn-add-product').addEventListener('click', () => {
    productForm.reset();
    document.getElementById('product-edit-id').value = '';
    document.getElementById('product-form-action').value = 'save';
    document.getElementById('product-drawer-title').textContent = 'Add New Product';

    // Reset toggles to default
    setToggleState('product-toggle-active-group', true);
    setToggleState('product-toggle-featured-group', false);
    setToggleState('product-toggle-new-group', false);
    setToggleState('product-toggle-bestseller-group', false);

    // Click basic tab
    tabs[0].click();
    productDrawer.classList.add('open');
  });

  function setToggleState(groupId, isActive) {
    const group = document.getElementById(groupId);
    if (group) {
      if (isActive) group.classList.add('active');
      else group.classList.remove('active');
      const input = group.querySelector('input');
      if (input) input.value = isActive ? '1' : '0';
    }
  }

  // Edit Product Button Click
  document.querySelectorAll('.btn-edit-product').forEach(btn => {
    btn.addEventListener('click', async () => {
      const id = btn.getAttribute('data-id');
      try {
        const res = await fetch(`${appUrl}admin/products?action=get&id=${id}`);
        if (!res.ok) throw new Error('Failed to load product details');
        const prod = await res.json();

        // Populate fields
        document.getElementById('product-edit-id').value = prod.id;
        document.getElementById('product-form-name').value = prod.name;
        document.getElementById('product-form-slug').value = prod.id;
        document.getElementById('product-form-sku').value = prod.sku || '';
        document.getElementById('product-form-category').value = prod.category_id || '';
        document.getElementById('product-form-stock').value = prod.stock ?? 99;
        document.getElementById('product-form-price').value = prod.price || '';
        document.getElementById('product-form-sale').value = prod.sale_price || '';
        document.getElementById('product-form-summary').value = prod.summary || '';
        document.getElementById('product-form-desc').value = prod.description || '';

        // Toggles
        setToggleState('product-toggle-active-group', prod.active == 1);
        setToggleState('product-toggle-featured-group', prod.featured == 1);
        setToggleState('product-toggle-new-group', prod.new == 1);
        setToggleState('product-toggle-bestseller-group', prod.bestseller == 1);

        // Specs & Technical tables
        document.getElementById('product-form-specs').value = (prod.specs || []).join('\n');
        
        let tableText = '';
        if (prod.table) {
          tableText = Object.entries(prod.table).map(([k, v]) => `${k} | ${v}`).join('\n');
        }
        document.getElementById('product-form-table').value = tableText;

        // Images
        document.getElementById('product-form-img-main').value = prod.image || '';
        document.getElementById('product-form-img-gallery').value = (prod.gallery || []).join(', ');

        document.getElementById('product-drawer-title').textContent = 'Edit Product';
        tabs[0].click();
        productDrawer.classList.add('open');
      } catch (err) {
        alert(err.message);
      }
    });
  });

  // Cancel drawer buttons
  document.getElementById('btn-close-product-drawer').addEventListener('click', closeDrawer);
  document.getElementById('btn-cancel-product').addEventListener('click', closeDrawer);

  function closeDrawer() {
    productDrawer.classList.remove('open');
  }

  // Save changes click
  document.getElementById('btn-save-product').addEventListener('click', () => {
    productForm.requestSubmit();
  });

  // Product submit save action
  productForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(productForm);
    try {
      const res = await fetch(productForm.getAttribute('action'), {
        method: 'POST',
        body: formData
      });

      const contentType = res.headers.get("content-type");
      if (contentType && contentType.indexOf("application/json") !== -1) {
        const data = await res.json();
        if (res.ok && data.success) {
          closeDrawer();
          window.location.reload();
        } else {
          alert(data.error || 'Failed to save product details.');
        }
      } else {
        const rawError = await res.text();
        alert('Server Error: ' + rawError);
      }
    } catch (err) {
      alert('A network connection error occurred: ' + err.message);
    }
  });

  // Duplicate Action
  document.querySelectorAll('.btn-duplicate-product').forEach(btn => {
    btn.addEventListener('click', async () => {
      const id = btn.getAttribute('data-id');
      if (confirm(`Do you want to duplicate product listing "${id}"?`)) {
        const formData = new FormData();
        formData.append('csrf_token', csrfToken);
        formData.append('action', 'duplicate');
        formData.append('id', id);

        try {
          const res = await fetch(`${appUrl}admin/products`, {
            method: 'POST',
            body: formData
          });

          const data = await res.json();
          if (res.ok && data.success) {
            window.location.reload();
          } else {
            alert(data.error || 'Failed to duplicate product.');
          }
        } catch (err) {
          alert('Error: Network connection failed.');
        }
      }
    });
  });

  // Delete Action
  document.querySelectorAll('.btn-delete-product').forEach(btn => {
    btn.addEventListener('click', async () => {
      const id = btn.getAttribute('data-id');
      window.confirmDelete(`Are you sure you want to delete product listing "${id}"? This cannot be undone.`, async () => {
        const formData = new FormData();
        formData.append('csrf_token', csrfToken);
        formData.append('action', 'delete');
        formData.append('id', id);

        try {
          const res = await fetch(`${appUrl}admin/products`, {
            method: 'POST',
            body: formData
          });

          const data = await res.json();
          if (res.ok && data.success) {
            window.location.reload();
          } else {
            alert(data.error || 'Failed to delete product.');
          }
        } catch (err) {
          alert('Error: Network connection failed.');
        }
      });
    });
  });

  // --- Image Selector Modal Chooser ---
  const confirmChooseBtn = document.getElementById('btn-confirm-choose');
  
  document.getElementById('btn-choose-main-img').addEventListener('click', () => {
    openChooserModal('product-form-img-main', false);
  });

  document.getElementById('btn-choose-gallery-imgs').addEventListener('click', () => {
    openChooserModal('product-form-img-gallery', true);
  });

  async function openChooserModal(targetInputId, allowMultiple) {
    currentChooserInput = document.getElementById(targetInputId);
    isMultiChooser = allowMultiple;
    selectedMediaId = allowMultiple ? [] : null;

    confirmChooseBtn.disabled = true;
    
    try {
      const res = await fetch(`${appUrl}admin/media`); // Request the media HTML/JSON
      // Wait, we need a JSON endpoint for media list to render cleanly.
      // We can easily fetch all media list using a simple action filter, or load them from DB
      // Let's check: if we fetch admin/media?action=list, we can output JSON in AdminController!
      // Yes! Let's check if we can add an Action gate to get JSON media in AdminController.
      // Let's modify AdminController.php in our minds:
      // If action=list, return json(Media::getAll()). Let's make sure our JS fetches it.
      const listRes = await fetch(`${appUrl}admin/media?action=list`);
      if (!listRes.ok) throw new Error('Failed to load media files');
      const mediaFiles = await listRes.json();

      const modalGrid = document.getElementById('modal-media-grid');
      modalGrid.innerHTML = '';

      if (mediaFiles.length === 0) {
        modalGrid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: var(--admin-text-muted); padding: 40px;">No images uploaded. Go to Media Library and upload files first.</div>';
        modalChoose.style.display = 'flex';
        return;
      }

      mediaFiles.forEach(item => {
        const card = document.createElement('div');
        card.className = 'media-item-card';
        card.setAttribute('data-id', item.filepath);
        card.innerHTML = `<img class="media-item-img" src="${appUrl}${item.filepath}" alt="${item.filename}">`;

        card.addEventListener('click', () => {
          if (isMultiChooser) {
            card.classList.toggle('selected');
            if (card.classList.contains('selected')) {
              selectedMediaId.push(item.filepath);
            } else {
              selectedMediaId = selectedMediaId.filter(p => p !== item.filepath);
            }
            confirmChooseBtn.disabled = selectedMediaId.length === 0;
          } else {
            document.querySelectorAll('#modal-media-grid .media-item-card').forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            selectedMediaId = item.filepath;
            confirmChooseBtn.disabled = false;
          }
        });

        modalGrid.appendChild(card);
      });

      modalChoose.style.display = 'flex';
    } catch (e) {
      alert(e.message);
    }
  }

  // Close modals
  document.getElementById('btn-close-choose-modal').addEventListener('click', closeChooserModal);
  document.getElementById('btn-cancel-choose').addEventListener('click', closeChooserModal);

  function closeChooserModal() {
    modalChoose.style.display = 'none';
  }

  confirmChooseBtn.addEventListener('click', () => {
    if (currentChooserInput) {
      if (isMultiChooser && Array.isArray(selectedMediaId)) {
        const currentVal = currentChooserInput.value.trim();
        const newVal = selectedMediaId.join(', ');
        currentChooserInput.value = currentVal ? `${currentVal}, ${newVal}` : newVal;
      } else {
        currentChooserInput.value = selectedMediaId;
      }
    }
    closeChooserModal();
  });
});
