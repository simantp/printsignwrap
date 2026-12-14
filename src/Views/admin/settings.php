<?php 
$activeTab = 'settings'; 
require dirname(__DIR__) . '/layout/admin_header.php'; 
?>

      <div class="admin-header">
        <div class="admin-title-col">
          <h1>System Settings &amp; SEO Tools</h1>
          <p>Manage admin account security, edit search engine crawler access (robots.txt), and verify XML sitemap indexing.</p>
        </div>
      </div>

      <!-- Alert Banner -->
      <div id="settings-alert-banner" style="display:none; padding: 15px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-bottom: 24px;"></div>

      <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1.1fr; gap: 30px; align-items: start;">
        <!-- Left Column: Password security -->
        <div class="table-card" style="padding: 30px;">
          <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 20px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Change Password</h3>
          
          <form id="password-settings-form" action="<?php echo $route('admin/settings'); ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo \App\Core\Session::getCsrfToken(); ?>">
            <input type="hidden" name="action" value="password">

            <div class="admin-form-group">
              <label for="current-password">Current Password <span>*</span></label>
              <input type="password" id="current-password" name="current_password" class="admin-input" required placeholder="Enter current password">
            </div>

            <div class="admin-form-group">
              <label for="new-password">New Password <span>*</span></label>
              <input type="password" id="new-password" name="new_password" class="admin-input" required placeholder="Min 6 characters">
            </div>

            <div class="admin-form-group">
              <label for="confirm-password">Confirm New Password <span>*</span></label>
              <input type="password" id="confirm-password" class="admin-input" required placeholder="Repeat new password">
            </div>

            <button type="submit" class="admin-btn btn-admin-primary" style="margin-top: 10px;">Update Password</button>
          </form>
        </div>

        <!-- Right Column: SEO Crawler configuration & Sitemap Tools -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
          
          <!-- Robots.txt Editor -->
          <div class="table-card" style="padding: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 10px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Search Crawler Rules (robots.txt)</h3>
            <p style="color: var(--admin-text-muted); font-size: 12px; margin-bottom: 20px;">Control which folders and pages major search engine indexers can crawl on your website.</p>
            
            <form id="robots-settings-form" action="<?php echo $route('admin/settings'); ?>" method="POST">
              <input type="hidden" name="csrf_token" value="<?php echo \App\Core\Session::getCsrfToken(); ?>">
              <input type="hidden" name="action" value="robots">

              <div class="admin-form-group">
                <label for="robots-txt">robots.txt Contents</label>
                <textarea id="robots-txt" name="robots_txt" class="admin-input" rows="8" style="font-family: monospace; font-size: 13px; line-height: 1.5;" required><?php echo $escape($robots); ?></textarea>
              </div>

              <button type="submit" class="admin-btn btn-admin-primary">Save Robots.txt</button>
            </form>
          </div>

          <!-- XML Sitemap Management -->
          <div class="table-card" style="padding: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 10px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">XML Sitemap Tools</h3>
            <p style="color: var(--admin-text-muted); font-size: 12px; margin-bottom: 24px;">Your XML sitemap is dynamically generated. As categories and products are saved, the indexing map updates automatically.</p>
            
            <div style="display: flex; gap: 12px;">
              <a href="<?php echo $route('sitemap.xml'); ?>" target="_blank" class="admin-btn btn-admin-secondary" style="display: inline-flex; align-items: center; justify-content: center; text-decoration: none; font-weight: 700; width: 100%;">
                Preview Sitemap.xml
              </a>
            </div>
          </div>

        </div>
      </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const alertBanner = document.getElementById('settings-alert-banner');
      
      const pwdForm = document.getElementById('password-settings-form');
      const robotsForm = document.getElementById('robots-settings-form');

      // Helper function to show alert banner
      function showAlert(msg, isSuccess = true) {
        alertBanner.textContent = msg;
        if (isSuccess) {
          alertBanner.style.backgroundColor = '#D1FAE5';
          alertBanner.style.border = '1px solid #10B981';
          alertBanner.style.color = '#065F46';
        } else {
          alertBanner.style.backgroundColor = '#FEE2E2';
          alertBanner.style.border = '1px solid #FCA5A5';
          alertBanner.style.color = '#991B1B';
        }
        alertBanner.style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      // Password change handler
      pwdForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBanner.style.display = 'none';

        const currentPwd = document.getElementById('current-password').value;
        const newPwd = document.getElementById('new-password').value;
        const confirmPwd = document.getElementById('confirm-password').value;

        if (newPwd.length < 6) {
          showAlert('New password must be at least 6 characters long.', false);
          return;
        }

        if (newPwd !== confirmPwd) {
          showAlert('Confirm password does not match new password.', false);
          return;
        }

        const formData = new FormData(pwdForm);
        try {
          const res = await fetch(pwdForm.action, {
            method: 'POST',
            body: formData
          });

          const data = await res.json();
          if (res.ok && data.success) {
            showAlert('Password updated successfully!');
            pwdForm.reset();
          } else {
            showAlert(data.error || 'Failed to update password.', false);
          }
        } catch (err) {
          showAlert('Network connection error.', false);
        }
      });

      // Robots change handler
      robotsForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBanner.style.display = 'none';

        const formData = new FormData(robotsForm);
        try {
          const res = await fetch(robotsForm.action, {
            method: 'POST',
            body: formData
          });

          const data = await res.json();
          if (res.ok && data.success) {
            showAlert('Robots.txt updated successfully!');
          } else {
            showAlert(data.error || 'Failed to update robots.txt.', false);
          }
        } catch (err) {
          showAlert('Network connection error.', false);
        }
      });
    });
  </script>

<?php require dirname(__DIR__) . '/layout/admin_footer.php'; ?>
