<?php require __DIR__ . '/layout/header.php'; ?>

  <!-- Dynamic Product Detail Content Section -->
  <section class="details-section" id="details-container">
    <div class="container">
      
      <!-- Breadcrumbs -->
      <div style="font-size: 13px; font-weight: 600; color: var(--color-gray); margin-bottom: 30px;">
        <a href="<?php echo $route(''); ?>" style="color: var(--color-gray);">Home</a> &nbsp;/&nbsp; 
        <a href="<?php echo $route('products'); ?>" style="color: var(--color-gray);">Products</a> &nbsp;/&nbsp; 
        <span id="breadcrumb-product-name" style="color: var(--color-dark);"><?php echo $escape($product['name']); ?></span>
      </div>

      <!-- Main Layout Grid -->
      <div class="details-grid">
        <!-- Left: Image Gallery -->
        <div class="gallery-container">
          <div class="gallery-main-frame">
            <img id="main-product-img" src="<?php echo $route($product['image'] ?: 'public/assets/images/placeholder.png'); ?>" alt="<?php echo $escape($product['name']); ?>">
          </div>
          <!-- Thumbnail Row -->
          <div class="gallery-thumbs" id="gallery-thumbs-row">
            <?php 
            $gallery = !empty($product['gallery']) ? $product['gallery'] : [$product['image']];
            foreach ($gallery as $idx => $imgSrc): 
            ?>
            <button class="gallery-thumb <?php echo $idx === 0 ? 'active' : ''; ?>" data-src="<?php echo $route($imgSrc); ?>">
              <img src="<?php echo $route($imgSrc); ?>" alt="<?php echo $escape($product['name']); ?> thumbnail">
            </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Right: Info Panel -->
        <div class="details-info">
          <span class="section-badge" id="product-category-badge"><?php echo $escape($product['category_id'] ?? 'Signage Range'); ?></span>
          <div class="details-title-row">
            <h1 class="details-title" id="product-name"><?php echo $escape($product['name']); ?></h1>
            <?php if (!empty($product['badge'] ?? '')): ?>
            <span class="card-badge" id="product-tag" style="position: static; margin-bottom: 0;"><?php echo $escape($product['badge']); ?></span>
            <?php endif; ?>
          </div>
          
          <p class="details-summary" id="product-summary"><?php echo $escape($product['summary'] ?? ''); ?></p>
          
          <style>
            .details-description p {
              margin-bottom: 24px !important;
              line-height: 1.7;
              color: var(--color-gray);
            }
            .details-description ul {
              margin-bottom: 24px !important;
              padding-left: 20px;
            }
            .details-description li {
              margin-bottom: 10px;
              line-height: 1.6;
              color: var(--color-gray);
              list-style-type: disc;
            }
          </style>

          <div class="details-description" id="product-description">
            <?php echo $product['description'] ?? ''; ?>
          </div>

          <!-- Feature Specs List -->
          <?php if (!empty($product['specs'])): ?>
          <h3 class="details-features-title">Key Features</h3>
          <ul class="details-features-list" id="features-list">
            <?php foreach ($product['specs'] as $spec): ?>
            <li class="feature-item" style="display:flex; gap:10px; align-items:flex-start; margin-bottom:10px; font-size:14px; color:var(--color-gray);">
              <svg viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" style="width:16px; height:16px; margin-top:2px; flex-shrink:0;">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
              <span><?php echo $escape($spec); ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>

          <!-- Technical Table -->
          <?php if (!empty($product['table'])): ?>
          <h3 class="details-features-title">Technical Specifications</h3>
          <div class="specs-table-container">
            <table class="specs-table">
              <tbody id="specs-table-body">
                <?php foreach ($product['table'] as $key => $val): ?>
                <tr>
                  <th style="padding: 12px 16px; font-weight:700; color:var(--color-dark); border-bottom:1px solid #e2e8f0; font-size:13px; text-align:left; background-color:#F8FAFC; width:35%;"><?php echo $escape($key); ?></th>
                  <td style="padding: 12px 16px; color:var(--color-gray); border-bottom:1px solid #e2e8f0; font-size:13px;"><?php echo $escape($val); ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>

          <!-- Action Row -->
          <div class="details-actions-row">
            <button class="btn btn-primary" id="btn-open-enquiry">Enquire About This Product</button>
            <a href="tel:+61449987411" class="btn btn-call-cta">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
              </svg>
              <span>Call +61 449 987 411</span>
            </a>
            <a href="<?php echo $route('products'); ?>" class="btn btn-secondary">Back to Catalog</a>
          </div>

          <style>
            .details-actions-row {
              display: flex;
              gap: 10px;
              flex-wrap: wrap;
              align-items: center;
              width: 100%;
              margin-top: 8px;
            }
            .details-actions-row .btn,
            .details-actions-row .btn-call-cta {
              flex: 0 0 auto;
              white-space: nowrap;
              font-size: 13.5px;
              font-weight: 700;
              padding: 13px 20px;
              border-radius: 100px;
              display: inline-flex;
              align-items: center;
              justify-content: center;
              gap: 8px;
              transition: all 0.25s ease;
              line-height: 1.2;
              text-decoration: none;
              box-sizing: border-box;
            }
            .details-actions-row .btn-primary {
              background-color: var(--color-primary);
              color: var(--color-white);
              border: 1.5px solid var(--color-primary);
            }
            .details-actions-row .btn-primary:hover {
              background-color: var(--color-primary-hover);
              border-color: var(--color-primary-hover);
              transform: translateY(-2px);
              box-shadow: 0 4px 14px rgba(238, 75, 62, 0.28);
            }
            .details-actions-row .btn-call-cta {
              border: 1.5px solid var(--color-primary);
              color: var(--color-primary);
              background-color: var(--color-primary-light);
            }
            .details-actions-row .btn-call-cta:hover {
              background-color: var(--color-primary);
              color: var(--color-white);
              transform: translateY(-2px);
              box-shadow: 0 4px 14px rgba(238, 75, 62, 0.28);
            }
            .details-actions-row .btn-call-cta svg {
              color: currentColor;
              flex-shrink: 0;
            }
            .details-actions-row .btn-secondary {
              border: 1.5px solid var(--color-dark);
              color: var(--color-dark);
              background-color: transparent;
            }
            .details-actions-row .btn-secondary:hover {
              background-color: var(--color-dark);
              color: var(--color-white);
              transform: translateY(-2px);
            }
            @media (max-width: 640px) {
              .details-actions-row {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
              }
              .details-actions-row .btn,
              .details-actions-row .btn-call-cta {
                width: 100%;
                text-align: center;
                justify-content: center;
              }
            }
          </style>
        </div>
      </div>
    </div>
  </section>

  <!-- Related Products & Cross-Linking (SEO Internal Link Equity) -->
  <?php if (!empty($related)): ?>
  <section style="background-color: var(--color-light); padding: 70px 0; border-top: 1px solid var(--color-border);">
    <div class="container">
      <div style="margin-bottom: 36px; text-align: center;">
        <span class="section-badge">Related Products</span>
        <h2 class="section-title" style="font-size: 28px;">Related Products &amp; Solutions in Sydney</h2>
        <p style="font-size: 14px; color: var(--color-gray); margin-top: 6px; max-width: 650px; margin-left: auto; margin-right: auto;">
          Combine with complementary commercial signage, vehicle graphics, and digital printing solutions engineered in Sydney.
        </p>
      </div>

      <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
        <?php foreach ($related as $rel): ?>
        <div class="product-card" onclick="window.location.href='<?php echo $route('product/' . $rel['id']); ?>'" style="cursor: pointer; background: var(--color-white); border-radius: 16px; border: 1px solid var(--color-border); overflow: hidden; display: flex; flex-direction: column;">
          <div class="product-img-container" style="position: relative; aspect-ratio: 4/3; overflow: hidden; background: #F1F5F9;">
            <img src="<?php echo $route($rel['image'] ?: 'public/assets/images/placeholder.png'); ?>" alt="<?php echo $escape($rel['name']) . ' Sydney'; ?>" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy">
          </div>
          <div class="product-body" style="padding: 20px; display: flex; flex-direction: column; flex-grow: 1;">
            <h3 class="product-title" style="font-size: 16px; font-weight: 700; color: var(--color-dark); margin-bottom: 8px;">
              <?php echo $escape($rel['name']); ?>
            </h3>
            <p class="product-desc" style="font-size: 13px; color: var(--color-gray); line-height: 1.5; margin-bottom: 16px; flex-grow: 1;">
              <?php echo $escape($rel['summary'] ?: 'Custom commercial signage and vehicle wrapping across Sydney.'); ?>
            </p>
            <div class="product-footer" style="margin-top: auto; padding-top: 12px; border-top: 1px solid var(--color-border);">
              <a href="<?php echo $route('product/' . $rel['id']); ?>" class="btn btn-outline" style="width: 100%; text-align: center; justify-content: center; font-size: 12px; font-weight: 700; padding: 10px;">
                View Details &gt;
              </a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Modal Popup Overlay for product details enquiry -->
  <div class="modal-overlay" id="enquiry-modal">
    <div class="modal-container">
      <button class="modal-close-btn" id="btn-close-modal">&times;</button>
      <div id="modal-form-content">
        <h2 class="modal-title">Enquire about this product</h2>
        <p class="modal-subtitle">Fill out the details below, and our team will get back to you within 24 hours.</p>
        
        <div style="background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 16px; margin-bottom: 16px; font-size: 13px; color: var(--color-dark); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
          <span>Prefer direct consultation?</span>
          <a href="tel:+61449987411" style="font-weight: 700; color: var(--color-primary); text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
            📞 Call +61 449 987 411
          </a>
        </div>
        
        <!-- Ajax request validation response banner -->
        <div id="enquiry-error-banner" style="background-color: #FEE2E2; border: 1px solid #FCA5A5; color: #DC2626; padding: 12px; border-radius: 8px; font-size: 13px; font-weight: 600; margin-bottom: 16px; display: none;"></div>

        <form id="modal-enquiry-form" method="POST" action="<?php echo $route('contact/submit'); ?>">
          <!-- CSRF Token verification -->
          <input type="hidden" name="csrf_token" value="<?php echo \App\Core\Session::getCsrfToken(); ?>">
          <input type="hidden" name="category" value="<?php echo $escape($product['category_id']); ?>">

          <!-- Product Name Field (Readonly) -->
          <div class="form-group">
            <label for="modal-product-name">Product of Interest</label>
            <input type="text" id="modal-product-name" name="subject" class="form-input" readonly value="<?php echo $escape($product['name']); ?>" style="background-color: #E2E8F0; font-weight: 700; cursor: not-allowed;">
          </div>

          <!-- Name & Phone -->
          <div class="form-group-row">
            <div class="form-group">
              <label for="modal-user-name">Your Name <span>*</span></label>
              <input type="text" id="modal-user-name" name="name" class="form-input" required placeholder="Enter name">
            </div>
            <div class="form-group">
              <label for="modal-user-phone">Phone</label>
              <input type="tel" id="modal-user-phone" name="phone" class="form-input" placeholder="Enter phone">
            </div>
          </div>

          <!-- Email -->
          <div class="form-group">
            <label for="modal-user-email">Email Address <span>*</span></label>
            <input type="email" id="modal-user-email" name="email" class="form-input" required placeholder="Enter email">
          </div>

          <!-- Message -->
          <div class="form-group">
            <label for="modal-details">Project Details / Message</label>
            <textarea id="modal-details" name="details" class="form-input" placeholder="Details about sizing, quantity, installation, or special requirements..."></textarea>
          </div>

          <!-- Submit -->
          <button type="submit" class="form-submit-btn">Send Enquiry &gt;</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Detail Page Gallery Swapping Javascript helper -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const mainImg = document.getElementById('main-product-img');
      const thumbs = document.querySelectorAll('.gallery-thumb');

      thumbs.forEach(thumb => {
        thumb.addEventListener('click', () => {
          thumbs.forEach(t => t.classList.remove('active'));
          thumb.classList.add('active');

          const newSrc = thumb.getAttribute('data-src');
          mainImg.style.opacity = '0.4';
          setTimeout(() => {
            mainImg.src = newSrc;
            mainImg.style.opacity = '1';
          }, 150);
        });
      });

      // Enquiry Modal toggling logic
      const modal = document.getElementById('enquiry-modal');
      const btnOpen = document.getElementById('btn-open-enquiry');
      const btnClose = document.getElementById('btn-close-modal');
      const form = document.getElementById('modal-enquiry-form');
      const formContent = document.getElementById('modal-form-content');
      const errorBanner = document.getElementById('enquiry-error-banner');

      if (btnOpen && modal) {
        btnOpen.addEventListener('click', () => {
          modal.classList.add('open');
          document.body.style.overflow = 'hidden';
        });
      }

      const closeModal = () => {
        modal.classList.remove('open');
        document.body.style.overflow = '';
      };

      if (btnClose) btnClose.addEventListener('click', closeModal);
      if (modal) {
        modal.addEventListener('click', (e) => {
          if (e.target === modal) closeModal();
        });
      }

      // Ajax Submission
      if (form) {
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
              formContent.innerHTML = `
                <div style="text-align: center; padding: 40px 10px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                  <div style="width: 64px; height: 64px; background-color: #D1FAE5; color: #10B981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 32px; font-weight: bold;">
                    ✓
                  </div>
                  <h2 style="font-size: 24px; font-weight: 800; color: var(--color-dark); margin-bottom: 12px;">Enquiry Sent!</h2>
                  <p style="font-size: 14px; color: var(--color-gray); max-width: 320px; line-height: 1.6; margin-bottom: 24px;">
                    Thank you, <strong>${data.name}</strong>. We've received your enquiry regarding <strong><?php echo $escape($product['name']); ?></strong>. Our team will review the details and get back to you.
                  </p>
                  <button onclick="window.location.reload()" class="btn btn-secondary" style="font-size: 12px; padding: 10px 20px;">Close Window</button>
                </div>
              `;
            } else {
              errorBanner.textContent = data.error || 'Submission failed. Please try again.';
              errorBanner.style.display = 'block';
            }
          } catch (err) {
            errorBanner.textContent = 'A connection error occurred. Please verify your network and try again.';
            errorBanner.style.display = 'block';
          }
        });
      }
    });
  </script>

<?php require __DIR__ . '/layout/footer.php'; ?>
