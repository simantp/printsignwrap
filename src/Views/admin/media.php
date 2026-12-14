<?php 
$activeTab = 'media'; 
require dirname(__DIR__) . '/layout/admin_header.php'; 
?>

      <div class="admin-header">
        <div class="admin-title-col">
          <h1>Media Library</h1>
          <p>Upload, store, and reuse compressed images.</p>
        </div>
      </div>

      <!-- Drag & Drop Uploader -->
      <div class="upload-dropzone" id="media-upload-dropzone">
        <input type="file" id="media-file-input" style="display: none;" multiple accept="image/*">
        <div class="upload-icon">📁</div>
        <div class="upload-text">Drag and drop images here, or click to browse</div>
        <div class="upload-subtext">Supports PNG, JPG, JPEG, SVG up to 2MB (compressed automatically on server)</div>
      </div>

      <!-- Media Browser Grid & Detail Sidebar -->
      <div class="media-container">
        <!-- Left: Image grid -->
        <div class="media-browser">
          <div class="media-grid" id="media-library-grid">
            <?php if (empty($media)): ?>
            <div style="grid-column: 1/-1; text-align: center; color: var(--admin-text-muted); padding: 40px 10px;">Your Media Library is empty. Upload images above.</div>
            <?php else: ?>
              <?php foreach ($media as $item): ?>
              <div class="media-item-card" data-id="<?php echo $item['id']; ?>" data-name="<?php echo $escape($item['filename']); ?>" data-path="<?php echo $item['filepath']; ?>" data-size="<?php echo $item['file_size']; ?>" data-type="<?php echo $item['file_type']; ?>">
                <img class="media-item-img" src="<?php echo $route($item['filepath']); ?>" alt="<?php echo $escape($item['filename']); ?>">
              </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Right: Detail bar -->
        <div class="media-details-sidebar" id="media-details-panel">
          <h3 class="drawer-title" style="font-size: 14px; margin-bottom: 16px;">Asset Details</h3>
          <div id="media-sidebar-empty" style="color: var(--admin-text-muted); font-size: 12px; text-align: center; margin-top: 40px;">
            Select an image to view details
          </div>
          <div id="media-sidebar-content" style="display: none;">
            <div class="media-preview-box">
              <img id="media-sidebar-img" src="" alt="Preview" style="width:100%; height:100%; object-fit:contain;">
            </div>
            <div class="media-info-text">
              <strong>Name:</strong> <span id="media-sidebar-name"></span><br>
              <strong>Size:</strong> <span id="media-sidebar-size"></span><br>
              <strong>Type:</strong> <span id="media-sidebar-type"></span>
            </div>
            <div class="admin-form-group">
              <label for="media-sidebar-url">Image URL</label>
              <input type="text" id="media-sidebar-url" class="admin-input" readonly>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <button class="admin-btn btn-admin-secondary" id="btn-media-copyurl" style="width: 100%;">Copy URL</button>
              <button class="admin-btn btn-admin-danger" id="btn-media-delete" style="width: 100%;">Delete File</button>
            </div>
          </div>
        </div>
      </div>

  <script>
    const appUrl = '<?php echo $route(""); ?>';
    const csrfToken = '<?php echo \App\Core\Session::getCsrfToken(); ?>';

    document.addEventListener('DOMContentLoaded', () => {
      const dropzone = document.getElementById('media-upload-dropzone');
      const fileInput = document.getElementById('media-file-input');
      const libraryGrid = document.getElementById('media-library-grid');
      const sidebarEmpty = document.getElementById('media-sidebar-empty');
      const sidebarContent = document.getElementById('media-sidebar-content');

      let activeMediaId = null;

      // Click dropzone to browse
      dropzone.addEventListener('click', () => fileInput.click());

      // Drag highlights
      ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
          e.preventDefault();
          dropzone.style.borderColor = 'var(--admin-primary)';
          dropzone.style.backgroundColor = 'var(--admin-primary-light)';
        });
      });

      ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
          e.preventDefault();
          dropzone.style.borderColor = 'var(--admin-border)';
          dropzone.style.backgroundColor = '#F8FAFC';
        });
      });

      // Drop file
      dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        handleUpload(dt.files);
      });

      fileInput.addEventListener('change', () => {
        handleUpload(fileInput.files);
      });

      async function handleUpload(files) {
        if (files.length === 0) return;

        for (const file of files) {
          if (!file.type.startsWith('image/')) {
            alert('Only image files are allowed.');
            continue;
          }

          const formData = new FormData();
          formData.append('csrf_token', csrfToken);
          formData.append('action', 'upload');
          formData.append('file', file);

          try {
            const res = await fetch(`${appUrl}admin/media`, {
              method: 'POST',
              body: formData
            });

            const data = await res.json();
            if (res.ok && data.success) {
              // Quick reload to show uploaded images
              window.location.reload();
            } else {
              alert(data.error || 'Failed to upload image.');
            }
          } catch (err) {
            alert('Upload failed due to connection error.');
          }
        }
      }

      // Card selection sidebar loaders
      document.querySelectorAll('.media-item-card').forEach(card => {
        card.addEventListener('click', () => {
          document.querySelectorAll('.media-item-card').forEach(c => c.classList.remove('selected'));
          card.classList.add('selected');

          activeMediaId = card.getAttribute('data-id');
          const name = card.getAttribute('data-name');
          const path = card.getAttribute('data-path');
          const size = parseInt(card.getAttribute('data-size'));
          const type = card.getAttribute('data-type');
          
          sidebarEmpty.style.display = 'none';
          sidebarContent.style.display = 'block';

          let cleanPath = path;
          if (cleanPath.startsWith('public/')) {
            cleanPath = cleanPath.substring(7);
          }
          document.getElementById('media-sidebar-img').src = `${appUrl}${cleanPath}`;
          document.getElementById('media-sidebar-name').textContent = name;
          document.getElementById('media-sidebar-type').textContent = type;
          
          // Formats size
          let sizeText = `${Math.round(size / 1024)} KB`;
          if (size > 1024 * 1024) {
            sizeText = `${(size / (1024 * 1024)).toFixed(1)} MB`;
          }
          document.getElementById('media-sidebar-size').textContent = sizeText;

          // Copy URL input value should be the relative filepath
          document.getElementById('media-sidebar-url').value = path;
        });
      });

      // Copy URL click
      const copyBtn = document.getElementById('btn-media-copyurl');
      copyBtn.addEventListener('click', () => {
        const urlInput = document.getElementById('media-sidebar-url');
        urlInput.select();
        urlInput.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(urlInput.value);
        copyBtn.textContent = 'Copied!';
        setTimeout(() => copyBtn.textContent = 'Copy URL', 1500);
      });

      // Delete Media click
      const deleteBtn = document.getElementById('btn-media-delete');
      deleteBtn.addEventListener('click', async () => {
        if (!activeMediaId) return;

        window.confirmDelete('Are you sure you want to delete this file from library? Any dynamic listings referencing it will display placeholders.', async () => {
          const formData = new FormData();
          formData.append('csrf_token', csrfToken);
          formData.append('action', 'delete');
          formData.append('id', activeMediaId);

          try {
            const res = await fetch(`${appUrl}admin/media`, {
              method: 'POST',
              body: formData
            });

            const data = await res.json();
            if (res.ok && data.success) {
              window.location.reload();
            } else {
              alert(data.error || 'Failed to delete file.');
            }
          } catch (err) {
            alert('Connection error.');
          }
        });
      });
    });
  </script>

<?php require dirname(__DIR__) . '/layout/admin_footer.php'; ?>
