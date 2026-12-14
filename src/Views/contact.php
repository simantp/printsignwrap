<?php require __DIR__ . '/layout/header.php'; ?>

  <!-- Contact Us Main Form Section -->
  <section class="contact-section" style="padding: 100px 0; background-color: var(--color-white);">
    <div class="container contact-grid">
      
      <!-- Left Content: Studio Details & Hours -->
      <div class="contact-info">
        <span class="section-badge"><?php echo $escape($page['badge'] ?? 'Get In Touch'); ?></span>
        <h1 class="section-title" style="font-size: 42px; margin-bottom: 20px;"><?php echo $escape($page['title'] ?? 'Tell us about your project.'); ?></h1>
        <p class="contact-info-desc" style="font-size: 16px; color: var(--color-gray); line-height: 1.6; margin-bottom: 40px;">
          <?php echo $escape($page['description'] ?? 'Drop a quick brief below. We\'ll review it and reply with a fixed quote.'); ?>
        </p>

        <!-- Contact details -->
        <ul class="contact-details-list" style="list-style: none; display: flex; flex-direction: column; gap: 24px; margin-bottom: 40px; padding-left: 0;">
          <!-- Phone -->
          <li class="contact-detail-item" style="display: flex; gap: 16px; align-items: center;">
            <div class="detail-icon" style="width: 44px; height: 44px; border-radius: 50%; background-color: var(--color-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
              </svg>
            </div>
            <div class="detail-content">
              <span class="detail-label" style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-gray); letter-spacing: 0.05em;">Phone</span>
              <a href="tel:<?php echo str_replace(' ', '', $escape($page['extra']['phone'] ?? '+61449987411')); ?>" class="detail-value" style="font-size: 16px; font-weight: 700; color: var(--color-dark); text-decoration: none;"><?php echo $escape($page['extra']['phone'] ?? '+61 449 987 411'); ?></a>
            </div>
          </li>

          <!-- Email -->
          <li class="contact-detail-item" style="display: flex; gap: 16px; align-items: center;">
            <div class="detail-icon" style="width: 44px; height: 44px; border-radius: 50%; background-color: var(--color-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
              </svg>
            </div>
            <div class="detail-content">
              <span class="detail-label" style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-gray); letter-spacing: 0.05em;">Email</span>
              <a href="mailto:<?php echo $escape($page['extra']['email'] ?? 'info@printsignwrap.com.au'); ?>" class="detail-value" style="font-size: 16px; font-weight: 700; color: var(--color-dark); text-decoration: none;"><?php echo $escape($page['extra']['email'] ?? 'info@printsignwrap.com.au'); ?></a>
            </div>
          </li>

          <!-- Studio -->
          <li class="contact-detail-item" style="display: flex; gap: 16px; align-items: center;">
            <div class="detail-icon" style="width: 44px; height: 44px; border-radius: 50%; background-color: var(--color-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
              </svg>
            </div>
            <div class="detail-content">
              <span class="detail-label" style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-gray); letter-spacing: 0.05em;">Studio Address</span>
              <a href="https://maps.google.com/?q=74A+Belmore+Road+North,+Riverwood+NSW+2210" target="_blank" rel="noopener" class="detail-value" style="font-size: 16px; font-weight: 700; color: var(--color-dark); text-decoration: none;"><?php echo $escape($page['extra']['studioAddress'] ?? '74A Belmore Road North, Riverwood NSW 2210'); ?></a>
            </div>
          </li>
        </ul>

        <!-- Studio Hours -->
        <div class="hours-card" style="background-color: var(--color-light); border: 1px solid var(--color-border); padding: 30px; border-radius: 20px;">
          <div class="hours-title" style="font-size: 16px; font-weight: 800; color: var(--color-dark); margin-bottom: 8px;"><?php echo $escape($page['extra']['hoursTitle'] ?? 'Studio Hours'); ?></div>
          <div class="hours-time" style="font-size: 14px; color: var(--color-dark); font-weight: 600; margin-bottom: 4px;"><?php echo $escape($page['extra']['hoursTime'] ?? 'Mon – Fri · 8:30am – 5:30pm'); ?></div>
          <div class="hours-note" style="font-size: 12px; color: var(--color-gray); font-style: italic;"><?php echo $escape($page['extra']['hoursNote'] ?? 'Saturdays by appointment.'); ?></div>
        </div>

        <!-- Google Map Embed -->
        <div class="map-card" style="margin-top: 24px; border-radius: 16px; overflow: hidden; border: 1px solid var(--color-border); box-shadow: var(--color-shadow);">
          <iframe 
            title="PrintSignWrap Riverwood Studio Location"
            src="https://maps.google.com/maps?q=74A+Belmore+Road+North,+Riverwood+NSW+2210&t=&z=15&ie=UTF8&iwloc=&output=embed" 
            width="100%" 
            height="220" 
            style="border:0; display: block;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
          <div style="padding: 12px 18px; background: var(--color-light); display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--color-border);">
            <span style="font-size: 12px; font-weight: 700; color: var(--color-dark);">📍 74A Belmore Rd North, Riverwood</span>
            <a href="https://maps.google.com/?q=74A+Belmore+Road+North,+Riverwood+NSW+2210" target="_blank" rel="noopener" style="font-size: 12px; font-weight: 700; color: var(--color-primary); text-decoration: none;">Get Directions &rarr;</a>
          </div>
        </div>
      </div>

      <!-- Right Content: Brief Form Card -->
      <div class="form-card" id="brief-form-container">
        <!-- Validation error notification -->
        <div id="brief-error-banner" style="background-color: #FEE2E2; border: 1px solid #FCA5A5; color: #DC2626; padding: 12px; border-radius: 8px; font-size: 13px; font-weight: 600; margin-bottom: 16px; display: none;"></div>

        <form id="project-brief-form" method="POST" action="<?php echo $route('contact/submit'); ?>">
          <!-- CSRF Token protection -->
          <input type="hidden" name="csrf_token" value="<?php echo \App\Core\Session::getCsrfToken(); ?>">
          <input type="hidden" name="subject" value="<?php echo $escape($_GET['subject'] ?? ''); ?>">

          <!-- Name & Phone Row -->
          <div class="form-group-row">
            <div class="form-group">
              <label for="user-name">Your name <span>*</span></label>
              <input type="text" id="user-name" name="name" class="form-input" required placeholder="Enter your name">
            </div>
            <div class="form-group">
              <label for="user-phone">Phone</label>
              <input type="tel" id="user-phone" name="phone" class="form-input" placeholder="Enter your phone number">
            </div>
          </div>

          <!-- Email -->
          <div class="form-group">
            <label for="user-email">Email <span>*</span></label>
            <input type="email" id="user-email" name="email" class="form-input" required placeholder="Enter your email address">
          </div>

          <!-- Dropdown Option -->
          <div class="form-group">
            <label for="service-needed">What do you need?</label>
            <select id="service-needed" name="category" class="form-input">
              <option value="">Select a category...</option>
              <?php 
              $categories = \App\Models\Category::getAll();
              foreach ($categories as $cat):
              ?>
              <option value="<?php echo $escape($cat['id']); ?>"><?php echo $escape($cat['name']); ?></option>
              <?php endforeach; ?>
              <option value="other">Other / Custom Signage</option>
            </select>
          </div>

          <!-- Project Details -->
          <div class="form-group">
            <label for="project-details">Project details</label>
            <textarea id="project-details" name="details" class="form-input" placeholder="Quantities, sizes, deadline, any inspiration links..."><?php 
              if (isset($_GET['subject'])) {
                  echo "I am interested in your promotion: " . $escape($_GET['subject']) . "\n\nMy project details: ";
              }
            ?></textarea>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="form-submit-btn" id="btn-submit-brief">
            <span>Send my brief</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="22" y1="2" x2="11" y2="13"></line>
              <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
            </svg>
          </button>

          <div class="form-footer-text">
            We'll only use your details to reply to your inquiry.
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- Contact Page Ajax Submission logic -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('project-brief-form');
      const container = document.getElementById('brief-form-container');
      const errorBanner = document.getElementById('brief-error-banner');

      if (form && container) {
        form.addEventListener('submit', async (e) => {
          e.preventDefault();
          errorBanner.style.display = 'none';

          const formData = new FormData(form);
          try {
            const res = await fetch(form.action, {
              method: 'POST',
              body: formData
            });

            const data = await res.json();
            if (res.ok && data.success) {
              container.innerHTML = `
                <div style="text-align: center; padding: 40px 10px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                  <div style="width: 64px; height: 64px; background-color: #D1FAE5; color: #10B981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 32px; font-weight: bold;">
                    ✓
                  </div>
                  <h2 style="font-size: 24px; font-weight: 800; color: var(--color-dark); margin-bottom: 12px;">Enquiry Sent Successfully!</h2>
                  <p style="font-size: 14px; color: var(--color-gray); max-width: 320px; line-height: 1.6; margin-bottom: 24px;">
                    Thank you, <strong>${data.name}</strong>. We've received your project details and will review them. Our team will get back to you.
                  </p>
                  <button onclick="window.location.reload()" class="btn btn-secondary" style="font-size: 12px; padding: 10px 20px;">Send another brief</button>
                </div>
              `;
            } else {
              errorBanner.textContent = data.error || 'Brief submission failed.';
              errorBanner.style.display = 'block';
            }
          } catch (err) {
            errorBanner.textContent = 'A connection error occurred. Please try again.';
            errorBanner.style.display = 'block';
          }
        });
      }
    });
  </script>

<?php require __DIR__ . '/layout/footer.php'; ?>
