<?php require dirname(__DIR__) . '/layout/admin_header.php'; ?>

  <!-- Admin View Container -->
  <div class="admin-container">
    <div class="admin-header-row" style="margin-bottom: 30px;">
      <div>
        <h1 class="admin-page-title" style="margin-bottom: 6px;">Customer Inquiries</h1>
        <p style="color: var(--admin-text-muted); font-size: 13px;">Manage, review, and follow up on general briefs and product inquiries.</p>
      </div>
    </div>

    <!-- Table Card Container -->
    <div class="table-card">
      <div style="overflow-x: auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th style="width: 50px;">ID</th>
              <th style="width: 140px;">Date &amp; Time</th>
              <th style="width: 200px;">Sender Details</th>
              <th style="width: 250px;">Subject / Product</th>
              <th>Message Preview</th>
              <th style="width: 100px; text-align: center;">Status</th>
              <th style="width: 120px; text-align: center;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($inquiries)): ?>
            <tr>
              <td colspan="7" style="text-align: center; color: var(--admin-text-muted); padding: 40px 0;">No inquiries received yet.</td>
            </tr>
            <?php else: ?>
              <?php foreach ($inquiries as $inq): ?>
              <tr id="inq-row-<?php echo $inq['id']; ?>" class="<?php echo $inq['status'] === 'unread' ? 'unread-row' : ''; ?>" style="<?php echo $inq['status'] === 'unread' ? 'background-color: #F8FAFC; font-weight: 600;' : ''; ?>">
                <td><code>#<?php echo $inq['id']; ?></code></td>
                <td style="font-size: 12px; color: var(--admin-text-muted);">
                  <?php echo date('d M Y, h:i A', strtotime($inq['created_at'])); ?>
                </td>
                <td>
                  <div style="display:flex; flex-direction:column; gap:4px;">
                    <span style="color: var(--admin-text); font-weight: 700;"><?php echo $escape($inq['name']); ?></span>
                    <span style="font-size: 11px; color: var(--admin-text-muted);"><?php echo $escape($inq['email']); ?></span>
                    <?php if (!empty($inq['phone'])): ?>
                      <span style="font-size: 11px; color: var(--admin-text-muted);">📞 <?php echo $escape($inq['phone']); ?></span>
                    <?php endif; ?>
                  </div>
                </td>
                <td>
                  <span class="badge-pill" style="background-color: #E2E8F0; color: #475569; display: inline-block; font-size: 11px; max-width: 240px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <?php echo $escape($inq['subject'] ?: 'General Inquiry'); ?>
                  </span>
                </td>
                <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 12px; color: var(--admin-text-muted);">
                  <?php echo $escape(mb_strimwidth($inq['message'], 0, 80, "...")); ?>
                </td>
                <td style="text-align: center;">
                  <span id="status-badge-<?php echo $inq['id']; ?>" class="badge-pill" style="font-size: 11px; background-color: <?php echo $inq['status'] === 'unread' ? '#FEE2E2; color: #EF4444;' : '#DCFCE7; color: #16A34A;'; ?>">
                    <?php echo ucfirst($inq['status']); ?>
                  </span>
                </td>
                <td style="text-align: center;">
                  <div style="display:flex; justify-content:center; gap:8px;">
                    <button class="action-icon-btn btn-view-inquiry" data-id="<?php echo $inq['id']; ?>" data-message="<?php echo $escape($inq['message']); ?>" title="Read Message">👁</button>
                    <button class="action-icon-btn btn-toggle-status" data-id="<?php echo $inq['id']; ?>" data-status="<?php echo $escape($inq['status']); ?>" title="Mark Read/Unread">🔄</button>
                    <button class="action-icon-btn btn-delete btn-delete-inquiry" data-id="<?php echo $inq['id']; ?>" title="Delete Inquiry">🗑</button>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Inquiry Details View Overlay Drawer -->
  <div class="drawer-overlay" id="inquiry-drawer">
    <div class="drawer-container" style="max-width: 550px;">
      <div class="drawer-header">
        <h2 class="drawer-title">Inquiry Details</h2>
        <span class="drawer-close" id="btn-close-inquiry-drawer">&times;</span>
      </div>
      <div class="drawer-body" style="padding: 24px;">
        <div style="background-color: #F8FAFC; border-radius: 8px; padding: 20px; border: 1px solid var(--admin-border);">
          <pre id="inquiry-full-message" style="white-space: pre-wrap; font-family: inherit; font-size: 13px; line-height: 1.6; color: var(--admin-text); margin: 0;"></pre>
        </div>
      </div>
      <div class="drawer-footer">
        <button class="admin-btn btn-admin-secondary" id="btn-close-inquiry-drawer-footer">Close Details</button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const drawer = document.getElementById('inquiry-drawer');
      const drawerMsg = document.getElementById('inquiry-full-message');
      const closeBtn = document.getElementById('btn-close-inquiry-drawer');
      const closeFooter = document.getElementById('btn-close-inquiry-drawer-footer');

      // View details
      document.querySelectorAll('.btn-view-inquiry').forEach(btn => {
        btn.addEventListener('click', () => {
          const msg = btn.getAttribute('data-message');
          drawerMsg.textContent = msg;
          drawer.classList.add('open');
        });
      });

      const closeDrawer = () => {
        drawer.classList.remove('open');
      };

      if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
      if (closeFooter) closeFooter.addEventListener('click', closeDrawer);
      if (drawer) {
        drawer.addEventListener('click', (e) => {
          if (e.target === drawer) closeDrawer();
        });
      }

      // Mark status read/unread
      document.querySelectorAll('.btn-toggle-status').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.getAttribute('data-id');
          const currentStatus = btn.getAttribute('data-status');

          fetch('<?php echo $route("admin/inquiries"); ?>', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=toggle_status&id=${id}&status=${currentStatus}`
          })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              const row = document.getElementById(`inq-row-${id}`);
              const badge = document.getElementById(`status-badge-${id}`);
              
              btn.setAttribute('data-status', data.new_status);
              badge.textContent = data.new_status.charAt(0).toUpperCase() + data.new_status.slice(1);
              
              if (data.new_status === 'unread') {
                row.style.backgroundColor = '#F8FAFC';
                row.style.fontWeight = '600';
                badge.style.backgroundColor = '#FEE2E2';
                badge.style.color = '#EF4444';
              } else {
                row.style.backgroundColor = '';
                row.style.fontWeight = '';
                badge.style.backgroundColor = '#DCFCE7';
                badge.style.color = '#16A34A';
              }
            }
          });
        });
      });

      // Delete inquiry
      document.querySelectorAll('.btn-delete-inquiry').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.getAttribute('data-id');
          window.confirmDelete('Are you sure you want to delete this customer inquiry?', () => {
            fetch('<?php echo $route("admin/inquiries"); ?>', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
              },
              body: `action=delete&id=${id}`
            })
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                const row = document.getElementById(`inq-row-${id}`);
                row.remove();
              } else {
                alert('Failed to delete inquiry.');
              }
            });
          });
        });
      });
    });
  </script>

<?php require dirname(__DIR__) . '/layout/admin_footer.php'; ?>
