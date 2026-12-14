<?php 
$activeTab = 'pages'; 
require dirname(__DIR__) . '/layout/admin_header.php'; 
?>

      <div class="admin-header">
        <div class="admin-title-col">
          <h1>Page Content Editor</h1>
          <p>Modify text copy, stats, operating hours, and SEO metadata for all pages.</p>
        </div>
      </div>

      <!-- Tab Buttons -->
      <div class="pages-tabs" style="display: flex; gap: 8px; margin-bottom: 30px; border-bottom: 1px solid var(--admin-border); padding-bottom: 12px; flex-wrap: wrap;">
        <button type="button" class="admin-btn btn-tab active" data-tab="tab-home" style="padding: 10px 18px; font-weight: 700;">Home Page</button>
        <button type="button" class="admin-btn btn-tab" data-tab="tab-vehicle-wraps" style="padding: 10px 18px; font-weight: 700; background-color: transparent; border-color: transparent; color: var(--admin-text-muted);">Vehicle Wraps</button>
        <button type="button" class="admin-btn btn-tab" data-tab="tab-signage" style="padding: 10px 18px; font-weight: 700; background-color: transparent; border-color: transparent; color: var(--admin-text-muted);">Signage</button>
        <button type="button" class="admin-btn btn-tab" data-tab="tab-digital-printing" style="padding: 10px 18px; font-weight: 700; background-color: transparent; border-color: transparent; color: var(--admin-text-muted);">Digital Printing</button>
        <button type="button" class="admin-btn btn-tab" data-tab="tab-print-display" style="padding: 10px 18px; font-weight: 700; background-color: transparent; border-color: transparent; color: var(--admin-text-muted);">Print &amp; Display</button>
        <button type="button" class="admin-btn btn-tab" data-tab="tab-about" style="padding: 10px 18px; font-weight: 700; background-color: transparent; border-color: transparent; color: var(--admin-text-muted);">About Page</button>
        <button type="button" class="admin-btn btn-tab" data-tab="tab-contact" style="padding: 10px 18px; font-weight: 700; background-color: transparent; border-color: transparent; color: var(--admin-text-muted);">Contact Page</button>
        <button type="button" class="admin-btn btn-tab" data-tab="tab-faq" style="padding: 10px 18px; font-weight: 700; background-color: transparent; border-color: transparent; color: var(--admin-text-muted);">Catalog FAQ</button>
        <button type="button" class="admin-btn btn-tab" data-tab="tab-global" style="padding: 10px 18px; font-weight: 700; background-color: transparent; border-color: transparent; color: var(--admin-text-muted);">Global SEO</button>
      </div>

      <!-- Success / Error notification banner -->
      <div id="pages-alert-banner" style="display:none; padding: 15px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-bottom: 24px;"></div>

      <form id="pages-content-form" action="<?php echo $route('admin/pages'); ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo \App\Core\Session::getCsrfToken(); ?>">

        <!-- TAB: HOME PAGE -->
        <div id="tab-home" class="tab-content-panel">
          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Hero Section Content</h3>
            
            <div class="admin-form-group">
              <label for="home-badge">Hero Badge (piped category tags)</label>
              <input type="text" id="home-badge" name="pages[home][badge]" class="admin-input" value="<?php echo $escape($home['badge'] ?? ''); ?>" placeholder="e.g. Vehicle | Wraps | Signage">
            </div>

            <div class="admin-form-group">
              <label for="home-title">Hero Main Heading (use newlines for break lines)</label>
              <textarea id="home-title" name="pages[home][title]" class="admin-input" rows="3" placeholder="Brands that are&#10;impossible&#10;to miss."><?php echo $escape($home['title'] ?? ''); ?></textarea>
            </div>

            <div class="admin-form-group">
              <label for="home-desc">Hero Paragraph Text</label>
              <textarea id="home-desc" name="pages[home][description]" class="admin-input" rows="3"><?php echo $escape($home['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-grid-2">
              <div class="admin-form-group">
                <label for="home-btn-quote">Quote Button Text</label>
                <input type="text" id="home-btn-quote" name="pages[home][extra][heroBtnQuoteText]" class="admin-input" value="<?php echo $escape($home['extra']['heroBtnQuoteText'] ?? 'Get a free quote'); ?>">
              </div>
              <div class="admin-form-group">
                <label for="home-btn-work">Portfolio Button Text</label>
                <input type="text" id="home-btn-work" name="pages[home][extra][heroBtnWorkText]" class="admin-input" value="<?php echo $escape($home['extra']['heroBtnWorkText'] ?? 'View our work'); ?>">
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Key Stat Metrics</h3>
            <div class="form-grid-3">
              <div class="admin-form-group">
                <label for="home-stat-clients">Happy Clients Stat</label>
                <input type="text" id="home-stat-clients" name="pages[home][extra][statClients]" class="admin-input" value="<?php echo $escape($home['extra']['statClients'] ?? '2,400+'); ?>">
              </div>
              <div class="admin-form-group">
                <label for="home-stat-years">Years Experience Stat</label>
                <input type="text" id="home-stat-years" name="pages[home][extra][statYears]" class="admin-input" value="<?php echo $escape($home['extra']['statYears'] ?? '12'); ?>">
              </div>
              <div class="admin-form-group">
                <label for="home-stat-turnaround">Turnaround Speed Stat</label>
                <input type="text" id="home-stat-turnaround" name="pages[home][extra][statTurnaround]" class="admin-input" value="<?php echo $escape($home['extra']['statTurnaround'] ?? '< 24h'); ?>">
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Portfolio &amp; Pitch Headlines</h3>
            
            <div class="admin-form-group">
              <label for="home-showcase-title">Showcase Section Title</label>
              <input type="text" id="home-showcase-title" name="pages[home][extra][showcaseTitle]" class="admin-input" value="<?php echo $escape($home['extra']['showcaseTitle'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
              <label for="home-showcase-desc">Showcase Subtitle</label>
              <textarea id="home-showcase-desc" name="pages[home][extra][showcaseDesc]" class="admin-input" rows="2"><?php echo $escape($home['extra']['showcaseDesc'] ?? ''); ?></textarea>
            </div>

            <div class="admin-form-group">
              <label for="home-why-title">"Why Us" Section Title</label>
              <input type="text" id="home-why-title" name="pages[home][extra][whyTitle]" class="admin-input" value="<?php echo $escape($home['extra']['whyTitle'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
              <label for="home-why-desc">"Why Us" Subtitle</label>
              <textarea id="home-why-desc" name="pages[home][extra][whyDesc]" class="admin-input" rows="2"><?php echo $escape($home['extra']['whyDesc'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Search Engine Optimization (SEO)</h3>
            <div class="admin-form-group">
              <label for="home-seo-title">SEO Title Tag</label>
              <input type="text" id="home-seo-title" name="pages[home][seo_title]" class="admin-input" value="<?php echo $escape($home['seo_title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label for="home-seo-desc">SEO Meta Description</label>
              <textarea id="home-seo-desc" name="pages[home][seo_desc]" class="admin-input" rows="2"><?php echo $escape($home['seo_desc'] ?? ''); ?></textarea>
            </div>
            <div class="admin-form-group">
              <label for="home-seo-keywords">SEO Meta Keywords</label>
              <input type="text" id="home-seo-keywords" name="pages[home][seo_keywords]" class="admin-input" value="<?php echo $escape($home['seo_keywords'] ?? ''); ?>">
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Hero Image Slider</h3>
            <div class="admin-form-group">
              <label for="home-slider-images">Slider Images (Comma-separated URLs or paths):</label>
              <textarea id="home-slider-images" name="pages[home][extra][sliderImages]" class="admin-input" rows="2" placeholder="e.g. public/assets/images/hero_van_wrap.png, public/assets/images/fav_vehicle_wrap.png"><?php echo $escape($home['extra']['sliderImages'] ?? 'public/assets/images/hero_van_wrap.png, public/assets/images/fav_vehicle_wrap.png'); ?></textarea>
              <p style="font-size: 11px; color: var(--admin-text-muted); margin-top: 6px; line-height: 1.4;">Enter file paths relative to the project root, separated by commas. These will slide automatically in the website hero banner.</p>
            </div>
            <div class="admin-form-group" style="margin-top: 15px; border-top: 1px dashed var(--admin-border); padding-top: 15px;">
              <label for="home-slider-interval">Auto-Slide Interval (in seconds):</label>
              <input type="number" id="home-slider-interval" name="pages[home][extra][sliderInterval]" class="admin-input" value="<?php echo $escape($home['extra']['sliderInterval'] ?? '5'); ?>" min="0" max="60" style="max-width: 120px;">
              <p style="font-size: 11px; color: var(--admin-text-muted); margin-top: 4px;">Set how many seconds each slide remains visible. Enter 0 to disable auto-sliding.</p>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Featured Promotion Banner</h3>
            
            <div class="admin-form-group">
              <label for="home-promo-active">Promo Status</label>
              <select id="home-promo-active" name="pages[home][extra][promoActive]" class="admin-input" style="max-width: 200px;">
                <option value="0" <?php echo ($home['extra']['promoActive'] ?? '0') === '0' ? 'selected' : ''; ?>>Inactive (Hidden)</option>
                <option value="1" <?php echo ($home['extra']['promoActive'] ?? '0') === '1' ? 'selected' : ''; ?>>Active (Visible)</option>
              </select>
            </div>

            <div class="form-grid-2">
              <div class="admin-form-group">
                <label for="home-promo-badge">Highlight Tag/Badge (e.g. SPECIAL PROMO)</label>
                <input type="text" id="home-promo-badge" name="pages[home][extra][promoBadge]" class="admin-input" value="<?php echo $escape($home['extra']['promoBadge'] ?? 'Special Offer'); ?>" placeholder="e.g. Special Offer">
              </div>
              <div class="admin-form-group">
                <label for="home-promo-title">Promo Heading</label>
                <input type="text" id="home-promo-title" name="pages[home][extra][promoTitle]" class="admin-input" value="<?php echo $escape($home['extra']['promoTitle'] ?? 'Claim 10% Off Shopfront Signage'); ?>" placeholder="e.g. Get 10% Off Shopfront Signage">
              </div>
            </div>

            <div class="admin-form-group">
              <label for="home-promo-desc">Promo Description / Subtitle</label>
              <textarea id="home-promo-desc" name="pages[home][extra][promoDesc]" class="admin-input" rows="3" placeholder="Describe the promotion details here..."><?php echo $escape($home['extra']['promoDesc'] ?? 'Get professional design and installation on all shopfront signs and fleet vehicle wraps this month. Free mockup included.'); ?></textarea>
            </div>

            <div class="form-grid-2">
              <div class="admin-form-group">
                <label for="home-promo-btn-text">CTA Button Text</label>
                <input type="text" id="home-promo-btn-text" name="pages[home][extra][promoBtnText]" class="admin-input" value="<?php echo $escape($home['extra']['promoBtnText'] ?? 'Claim Offer Now'); ?>">
              </div>
              <div class="admin-form-group">
                <label for="home-promo-btn-url">CTA Link / Redirect</label>
                <input type="text" id="home-promo-btn-url" name="pages[home][extra][promoBtnUrl]" class="admin-input" value="<?php echo $escape($home['extra']['promoBtnUrl'] ?? 'contact?subject=Claim Special Promotion'); ?>">
              </div>
            </div>

            <div class="admin-form-group" style="margin-top: 15px; border-top: 1px dashed var(--admin-border); padding-top: 15px;">
              <label for="home-promo-image">Featured Promo Image</label>
              <div style="display:flex; gap:10px; margin-bottom: 10px;">
                <input type="text" id="home-promo-image" name="pages[home][extra][promoImage]" class="admin-input" value="<?php echo $escape($home['extra']['promoImage'] ?? ''); ?>" placeholder="File path or image URL relative to root">
              </div>
              <div style="display:flex; flex-direction:column; gap:6px;">
                <span style="font-size: 11px; color: var(--admin-text-muted);">Or upload a new promo image directly:</span>
                <input type="file" name="promo_upload_image" class="admin-input" accept="image/*" style="padding: 8px;">
              </div>
            </div>
          </div>
        </div>

        <!-- TAB: VEHICLE WRAPS PAGE -->
        <div id="tab-vehicle-wraps" class="tab-content-panel" style="display: none;">
          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Hero Section &amp; Hero Image (Right Side)</h3>
            
            <div style="display: flex; gap: 24px; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap;">
              <div style="width: 220px; flex-shrink: 0;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: var(--admin-text-dark); margin-bottom: 8px;">Hero Image Preview</label>
                <div style="border-radius: 12px; overflow: hidden; border: 1px solid var(--admin-border); background: #f8fafc; aspect-ratio: 4/3; display: flex; align-items: center; justify-content: center;">
                  <img src="<?php echo $route($pageVehicleWraps['extra']['heroImage'] ?? 'public/assets/images/hero_van_wrap.png'); ?>" alt="Hero Preview" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
              </div>
              <div style="flex-grow: 1; min-width: 260px;">
                <div class="admin-form-group">
                  <label for="wraps-hero-image">Hero Image File Path or URL:</label>
                  <input type="text" id="wraps-hero-image" name="pages[vehicle_wraps][extra][heroImage]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['extra']['heroImage'] ?? 'public/assets/images/hero_van_wrap.png'); ?>" placeholder="e.g. public/assets/images/hero_van_wrap.png">
                  <p style="font-size: 11px; color: var(--admin-text-muted); margin-top: 4px;">Displays on the right side of the hero section on desktop.</p>
                </div>
                <div class="admin-form-group" style="margin-top: 12px;">
                  <label>Or Upload New Hero Image:</label>
                  <input type="file" name="hero_upload_vehicle_wraps" class="admin-input" accept="image/*" style="padding: 8px;">
                </div>
              </div>
            </div>

            <div class="admin-form-group">
              <label for="wraps-badge">Hero Badge (Pill text)</label>
              <input type="text" id="wraps-badge" name="pages[vehicle_wraps][badge]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['badge'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
              <label for="wraps-title">Hero Main Heading (H1)</label>
              <textarea id="wraps-title" name="pages[vehicle_wraps][title]" class="admin-input" rows="2"><?php echo $escape($pageVehicleWraps['title'] ?? ''); ?></textarea>
            </div>

            <div class="admin-form-group">
              <label for="wraps-desc">Hero Intro Description (HTML supported)</label>
              <textarea id="wraps-desc" name="pages[vehicle_wraps][description]" class="admin-input" rows="4"><?php echo $escape($pageVehicleWraps['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-grid-2">
              <div class="admin-form-group">
                <label for="wraps-phone">Direct Phone Number</label>
                <input type="text" id="wraps-phone" name="pages[vehicle_wraps][extra][phone]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['extra']['phone'] ?? '+61 449 987 411'); ?>">
              </div>
              <div class="admin-form-group">
                <label for="wraps-products-heading">Products Section Heading</label>
                <input type="text" id="wraps-products-heading" name="pages[vehicle_wraps][extra][productsHeading]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['extra']['productsHeading'] ?? 'Our Commercial Vehicle Wrapping Solutions'); ?>">
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Guide &amp; Overview Section</h3>
            <div class="admin-form-group">
              <label>Guide Section Heading</label>
              <input type="text" name="pages[vehicle_wraps][extra][guideHeading]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['extra']['guideHeading'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label>Guide Content (HTML paragraphs)</label>
              <textarea name="pages[vehicle_wraps][extra][guideHtml]" class="admin-input" rows="4"><?php echo $escape($pageVehicleWraps['extra']['guideHtml'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Key Value Pillars (4 Items)</h3>
            <div class="form-grid-2">
              <div class="admin-form-group">
                <label>Pillar 1 Title</label>
                <input type="text" name="pages[vehicle_wraps][extra][pillar1_title]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['extra']['pillar1_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 1 Description</label>
                <textarea name="pages[vehicle_wraps][extra][pillar1_desc]" class="admin-input" rows="2"><?php echo $escape($pageVehicleWraps['extra']['pillar1_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 2 Title</label>
                <input type="text" name="pages[vehicle_wraps][extra][pillar2_title]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['extra']['pillar2_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 2 Description</label>
                <textarea name="pages[vehicle_wraps][extra][pillar2_desc]" class="admin-input" rows="2"><?php echo $escape($pageVehicleWraps['extra']['pillar2_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 3 Title</label>
                <input type="text" name="pages[vehicle_wraps][extra][pillar3_title]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['extra']['pillar3_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 3 Description</label>
                <textarea name="pages[vehicle_wraps][extra][pillar3_desc]" class="admin-input" rows="2"><?php echo $escape($pageVehicleWraps['extra']['pillar3_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 4 Title</label>
                <input type="text" name="pages[vehicle_wraps][extra][pillar4_title]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['extra']['pillar4_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 4 Description</label>
                <textarea name="pages[vehicle_wraps][extra][pillar4_desc]" class="admin-input" rows="2"><?php echo $escape($pageVehicleWraps['extra']['pillar4_desc'] ?? ''); ?></textarea>
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Frequently Asked Questions</h3>
            <?php for ($i = 1; $i <= 4; $i++): ?>
            <div style="border-bottom: 1px dashed var(--admin-border); padding-bottom: 15px; margin-bottom: 15px;">
              <div class="admin-form-group">
                <label>FAQ <?php echo $i; ?> Question:</label>
                <input type="text" name="pages[vehicle_wraps][extra][faq<?php echo $i; ?>_q]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['extra']["faq{$i}_q"] ?? ''); ?>">
              </div>
              <div class="admin-form-group">
                <label>FAQ <?php echo $i; ?> Answer:</label>
                <textarea name="pages[vehicle_wraps][extra][faq<?php echo $i; ?>_a]" class="admin-input" rows="2"><?php echo $escape($pageVehicleWraps['extra']["faq{$i}_a"] ?? ''); ?></textarea>
              </div>
            </div>
            <?php endfor; ?>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Search Engine Optimization (SEO)</h3>
            <div class="admin-form-group">
              <label>SEO Title Tag</label>
              <input type="text" name="pages[vehicle_wraps][seo_title]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['seo_title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label>SEO Meta Description</label>
              <textarea name="pages[vehicle_wraps][seo_desc]" class="admin-input" rows="2"><?php echo $escape($pageVehicleWraps['seo_desc'] ?? ''); ?></textarea>
            </div>
            <div class="admin-form-group">
              <label>SEO Meta Keywords</label>
              <input type="text" name="pages[vehicle_wraps][seo_keywords]" class="admin-input" value="<?php echo $escape($pageVehicleWraps['seo_keywords'] ?? ''); ?>">
            </div>
          </div>
        </div>

        <!-- TAB: SIGNAGE PAGE -->
        <div id="tab-signage" class="tab-content-panel" style="display: none;">
          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Hero Section &amp; Hero Image (Right Side)</h3>
            
            <div style="display: flex; gap: 24px; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap;">
              <div style="width: 220px; flex-shrink: 0;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: var(--admin-text-dark); margin-bottom: 8px;">Hero Image Preview</label>
                <div style="border-radius: 12px; overflow: hidden; border: 1px solid var(--admin-border); background: #f8fafc; aspect-ratio: 4/3; display: flex; align-items: center; justify-content: center;">
                  <img src="<?php echo $route($pageSignage['extra']['heroImage'] ?? 'public/uploads/custom-3d-letter-signage-1787308574.jpg'); ?>" alt="Hero Preview" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
              </div>
              <div style="flex-grow: 1; min-width: 260px;">
                <div class="admin-form-group">
                  <label for="signage-hero-image">Hero Image File Path or URL:</label>
                  <input type="text" id="signage-hero-image" name="pages[signage][extra][heroImage]" class="admin-input" value="<?php echo $escape($pageSignage['extra']['heroImage'] ?? 'public/uploads/custom-3d-letter-signage-1787308574.jpg'); ?>" placeholder="e.g. public/uploads/custom-3d-letter-signage-1787308574.jpg">
                  <p style="font-size: 11px; color: var(--admin-text-muted); margin-top: 4px;">Displays on the right side of the hero section on desktop.</p>
                </div>
                <div class="admin-form-group" style="margin-top: 12px;">
                  <label>Or Upload New Hero Image:</label>
                  <input type="file" name="hero_upload_signage" class="admin-input" accept="image/*" style="padding: 8px;">
                </div>
              </div>
            </div>

            <div class="admin-form-group">
              <label for="signage-badge">Hero Badge (Pill text)</label>
              <input type="text" id="signage-badge" name="pages[signage][badge]" class="admin-input" value="<?php echo $escape($pageSignage['badge'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
              <label for="signage-title">Hero Main Heading (H1)</label>
              <textarea id="signage-title" name="pages[signage][title]" class="admin-input" rows="2"><?php echo $escape($pageSignage['title'] ?? ''); ?></textarea>
            </div>

            <div class="admin-form-group">
              <label for="signage-desc">Hero Intro Description (HTML supported)</label>
              <textarea id="signage-desc" name="pages[signage][description]" class="admin-input" rows="4"><?php echo $escape($pageSignage['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-grid-2">
              <div class="admin-form-group">
                <label for="signage-phone">Direct Phone Number</label>
                <input type="text" id="signage-phone" name="pages[signage][extra][phone]" class="admin-input" value="<?php echo $escape($pageSignage['extra']['phone'] ?? '+61 449 987 411'); ?>">
              </div>
              <div class="admin-form-group">
                <label for="signage-products-heading">Products Section Heading</label>
                <input type="text" id="signage-products-heading" name="pages[signage][extra][productsHeading]" class="admin-input" value="<?php echo $escape($pageSignage['extra']['productsHeading'] ?? 'Our Commercial Signage Solutions'); ?>">
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Guide &amp; Overview Section</h3>
            <div class="admin-form-group">
              <label>Guide Section Heading</label>
              <input type="text" name="pages[signage][extra][guideHeading]" class="admin-input" value="<?php echo $escape($pageSignage['extra']['guideHeading'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label>Guide Content (HTML paragraphs)</label>
              <textarea name="pages[signage][extra][guideHtml]" class="admin-input" rows="4"><?php echo $escape($pageSignage['extra']['guideHtml'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Key Value Pillars (4 Items)</h3>
            <div class="form-grid-2">
              <div class="admin-form-group">
                <label>Pillar 1 Title</label>
                <input type="text" name="pages[signage][extra][pillar1_title]" class="admin-input" value="<?php echo $escape($pageSignage['extra']['pillar1_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 1 Description</label>
                <textarea name="pages[signage][extra][pillar1_desc]" class="admin-input" rows="2"><?php echo $escape($pageSignage['extra']['pillar1_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 2 Title</label>
                <input type="text" name="pages[signage][extra][pillar2_title]" class="admin-input" value="<?php echo $escape($pageSignage['extra']['pillar2_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 2 Description</label>
                <textarea name="pages[signage][extra][pillar2_desc]" class="admin-input" rows="2"><?php echo $escape($pageSignage['extra']['pillar2_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 3 Title</label>
                <input type="text" name="pages[signage][extra][pillar3_title]" class="admin-input" value="<?php echo $escape($pageSignage['extra']['pillar3_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 3 Description</label>
                <textarea name="pages[signage][extra][pillar3_desc]" class="admin-input" rows="2"><?php echo $escape($pageSignage['extra']['pillar3_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 4 Title</label>
                <input type="text" name="pages[signage][extra][pillar4_title]" class="admin-input" value="<?php echo $escape($pageSignage['extra']['pillar4_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 4 Description</label>
                <textarea name="pages[signage][extra][pillar4_desc]" class="admin-input" rows="2"><?php echo $escape($pageSignage['extra']['pillar4_desc'] ?? ''); ?></textarea>
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Frequently Asked Questions</h3>
            <?php for ($i = 1; $i <= 4; $i++): ?>
            <div style="border-bottom: 1px dashed var(--admin-border); padding-bottom: 15px; margin-bottom: 15px;">
              <div class="admin-form-group">
                <label>FAQ <?php echo $i; ?> Question:</label>
                <input type="text" name="pages[signage][extra][faq<?php echo $i; ?>_q]" class="admin-input" value="<?php echo $escape($pageSignage['extra']["faq{$i}_q"] ?? ''); ?>">
              </div>
              <div class="admin-form-group">
                <label>FAQ <?php echo $i; ?> Answer:</label>
                <textarea name="pages[signage][extra][faq<?php echo $i; ?>_a]" class="admin-input" rows="2"><?php echo $escape($pageSignage['extra']["faq{$i}_a"] ?? ''); ?></textarea>
              </div>
            </div>
            <?php endfor; ?>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Search Engine Optimization (SEO)</h3>
            <div class="admin-form-group">
              <label>SEO Title Tag</label>
              <input type="text" name="pages[signage][seo_title]" class="admin-input" value="<?php echo $escape($pageSignage['seo_title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label>SEO Meta Description</label>
              <textarea name="pages[signage][seo_desc]" class="admin-input" rows="2"><?php echo $escape($pageSignage['seo_desc'] ?? ''); ?></textarea>
            </div>
            <div class="admin-form-group">
              <label>SEO Meta Keywords</label>
              <input type="text" name="pages[signage][seo_keywords]" class="admin-input" value="<?php echo $escape($pageSignage['seo_keywords'] ?? ''); ?>">
            </div>
          </div>
        </div>

        <!-- TAB: DIGITAL PRINTING PAGE -->
        <div id="tab-digital-printing" class="tab-content-panel" style="display: none;">
          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Hero Section &amp; Hero Image (Right Side)</h3>
            
            <div style="display: flex; gap: 24px; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap;">
              <div style="width: 220px; flex-shrink: 0;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: var(--admin-text-dark); margin-bottom: 8px;">Hero Image Preview</label>
                <div style="border-radius: 12px; overflow: hidden; border: 1px solid var(--admin-border); background: #f8fafc; aspect-ratio: 4/3; display: flex; align-items: center; justify-content: center;">
                  <img src="<?php echo $route($pageDigitalPrinting['extra']['heroImage'] ?? 'public/assets/images/fav_brochures.png'); ?>" alt="Hero Preview" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
              </div>
              <div style="flex-grow: 1; min-width: 260px;">
                <div class="admin-form-group">
                  <label for="print-hero-image">Hero Image File Path or URL:</label>
                  <input type="text" id="print-hero-image" name="pages[digital_printing][extra][heroImage]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['extra']['heroImage'] ?? 'public/assets/images/fav_brochures.png'); ?>" placeholder="e.g. public/assets/images/fav_brochures.png">
                  <p style="font-size: 11px; color: var(--admin-text-muted); margin-top: 4px;">Displays on the right side of the hero section on desktop.</p>
                </div>
                <div class="admin-form-group" style="margin-top: 12px;">
                  <label>Or Upload New Hero Image:</label>
                  <input type="file" name="hero_upload_digital_printing" class="admin-input" accept="image/*" style="padding: 8px;">
                </div>
              </div>
            </div>

            <div class="admin-form-group">
              <label for="print-badge">Hero Badge (Pill text)</label>
              <input type="text" id="print-badge" name="pages[digital_printing][badge]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['badge'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
              <label for="print-title">Hero Main Heading (H1)</label>
              <textarea id="print-title" name="pages[digital_printing][title]" class="admin-input" rows="2"><?php echo $escape($pageDigitalPrinting['title'] ?? ''); ?></textarea>
            </div>

            <div class="admin-form-group">
              <label for="print-desc">Hero Intro Description (HTML supported)</label>
              <textarea id="print-desc" name="pages[digital_printing][description]" class="admin-input" rows="4"><?php echo $escape($pageDigitalPrinting['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-grid-2">
              <div class="admin-form-group">
                <label for="print-phone">Direct Phone Number</label>
                <input type="text" id="print-phone" name="pages[digital_printing][extra][phone]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['extra']['phone'] ?? '+61 449 987 411'); ?>">
              </div>
              <div class="admin-form-group">
                <label for="print-products-heading">Products Section Heading</label>
                <input type="text" id="print-products-heading" name="pages[digital_printing][extra][productsHeading]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['extra']['productsHeading'] ?? 'Our Digital & Offset Printing Solutions'); ?>">
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Guide &amp; Overview Section</h3>
            <div class="admin-form-group">
              <label>Guide Section Heading</label>
              <input type="text" name="pages[digital_printing][extra][guideHeading]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['extra']['guideHeading'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label>Guide Content (HTML paragraphs)</label>
              <textarea name="pages[digital_printing][extra][guideHtml]" class="admin-input" rows="4"><?php echo $escape($pageDigitalPrinting['extra']['guideHtml'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Key Value Pillars (4 Items)</h3>
            <div class="form-grid-2">
              <div class="admin-form-group">
                <label>Pillar 1 Title</label>
                <input type="text" name="pages[digital_printing][extra][pillar1_title]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['extra']['pillar1_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 1 Description</label>
                <textarea name="pages[digital_printing][extra][pillar1_desc]" class="admin-input" rows="2"><?php echo $escape($pageDigitalPrinting['extra']['pillar1_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 2 Title</label>
                <input type="text" name="pages[digital_printing][extra][pillar2_title]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['extra']['pillar2_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 2 Description</label>
                <textarea name="pages[digital_printing][extra][pillar2_desc]" class="admin-input" rows="2"><?php echo $escape($pageDigitalPrinting['extra']['pillar2_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 3 Title</label>
                <input type="text" name="pages[digital_printing][extra][pillar3_title]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['extra']['pillar3_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 3 Description</label>
                <textarea name="pages[digital_printing][extra][pillar3_desc]" class="admin-input" rows="2"><?php echo $escape($pageDigitalPrinting['extra']['pillar3_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 4 Title</label>
                <input type="text" name="pages[digital_printing][extra][pillar4_title]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['extra']['pillar4_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 4 Description</label>
                <textarea name="pages[digital_printing][extra][pillar4_desc]" class="admin-input" rows="2"><?php echo $escape($pageDigitalPrinting['extra']['pillar4_desc'] ?? ''); ?></textarea>
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Frequently Asked Questions</h3>
            <?php for ($i = 1; $i <= 4; $i++): ?>
            <div style="border-bottom: 1px dashed var(--admin-border); padding-bottom: 15px; margin-bottom: 15px;">
              <div class="admin-form-group">
                <label>FAQ <?php echo $i; ?> Question:</label>
                <input type="text" name="pages[digital_printing][extra][faq<?php echo $i; ?>_q]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['extra']["faq{$i}_q"] ?? ''); ?>">
              </div>
              <div class="admin-form-group">
                <label>FAQ <?php echo $i; ?> Answer:</label>
                <textarea name="pages[digital_printing][extra][faq<?php echo $i; ?>_a]" class="admin-input" rows="2"><?php echo $escape($pageDigitalPrinting['extra']["faq{$i}_a"] ?? ''); ?></textarea>
              </div>
            </div>
            <?php endfor; ?>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Search Engine Optimization (SEO)</h3>
            <div class="admin-form-group">
              <label>SEO Title Tag</label>
              <input type="text" name="pages[digital_printing][seo_title]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['seo_title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label>SEO Meta Description</label>
              <textarea name="pages[digital_printing][seo_desc]" class="admin-input" rows="2"><?php echo $escape($pageDigitalPrinting['seo_desc'] ?? ''); ?></textarea>
            </div>
            <div class="admin-form-group">
              <label>SEO Meta Keywords</label>
              <input type="text" name="pages[digital_printing][seo_keywords]" class="admin-input" value="<?php echo $escape($pageDigitalPrinting['seo_keywords'] ?? ''); ?>">
            </div>
          </div>
        </div>

        <!-- TAB: PRINT & DISPLAY PAGE -->
        <div id="tab-print-display" class="tab-content-panel" style="display: none;">
          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Hero Section &amp; Hero Image (Right Side)</h3>
            
            <div style="display: flex; gap: 24px; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap;">
              <div style="width: 220px; flex-shrink: 0;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: var(--admin-text-dark); margin-bottom: 8px;">Hero Image Preview</label>
                <div style="border-radius: 12px; overflow: hidden; border: 1px solid var(--admin-border); background: #f8fafc; aspect-ratio: 4/3; display: flex; align-items: center; justify-content: center;">
                  <img src="<?php echo $route($pagePrintDisplay['extra']['heroImage'] ?? 'public/assets/images/fav_pull_up_banners.png'); ?>" alt="Hero Preview" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
              </div>
              <div style="flex-grow: 1; min-width: 260px;">
                <div class="admin-form-group">
                  <label for="display-hero-image">Hero Image File Path or URL:</label>
                  <input type="text" id="display-hero-image" name="pages[print_display][extra][heroImage]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['extra']['heroImage'] ?? 'public/assets/images/fav_pull_up_banners.png'); ?>" placeholder="e.g. public/assets/images/fav_pull_up_banners.png">
                  <p style="font-size: 11px; color: var(--admin-text-muted); margin-top: 4px;">Displays on the right side of the hero section on desktop.</p>
                </div>
                <div class="admin-form-group" style="margin-top: 12px;">
                  <label>Or Upload New Hero Image:</label>
                  <input type="file" name="hero_upload_print_display" class="admin-input" accept="image/*" style="padding: 8px;">
                </div>
              </div>
            </div>

            <div class="admin-form-group">
              <label for="display-badge">Hero Badge (Pill text)</label>
              <input type="text" id="display-badge" name="pages[print_display][badge]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['badge'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
              <label for="display-title">Hero Main Heading (H1)</label>
              <textarea id="display-title" name="pages[print_display][title]" class="admin-input" rows="2"><?php echo $escape($pagePrintDisplay['title'] ?? ''); ?></textarea>
            </div>

            <div class="admin-form-group">
              <label for="display-desc">Hero Intro Description (HTML supported)</label>
              <textarea id="display-desc" name="pages[print_display][description]" class="admin-input" rows="4"><?php echo $escape($pagePrintDisplay['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-grid-2">
              <div class="admin-form-group">
                <label for="display-phone">Direct Phone Number</label>
                <input type="text" id="display-phone" name="pages[print_display][extra][phone]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['extra']['phone'] ?? '+61 449 987 411'); ?>">
              </div>
              <div class="admin-form-group">
                <label for="display-products-heading">Products Section Heading</label>
                <input type="text" id="display-products-heading" name="pages[print_display][extra][productsHeading]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['extra']['productsHeading'] ?? 'Our Large-Format Banners & Event Displays'); ?>">
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Guide &amp; Overview Section</h3>
            <div class="admin-form-group">
              <label>Guide Section Heading</label>
              <input type="text" name="pages[print_display][extra][guideHeading]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['extra']['guideHeading'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label>Guide Content (HTML paragraphs)</label>
              <textarea name="pages[print_display][extra][guideHtml]" class="admin-input" rows="4"><?php echo $escape($pagePrintDisplay['extra']['guideHtml'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Key Value Pillars (4 Items)</h3>
            <div class="form-grid-2">
              <div class="admin-form-group">
                <label>Pillar 1 Title</label>
                <input type="text" name="pages[print_display][extra][pillar1_title]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['extra']['pillar1_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 1 Description</label>
                <textarea name="pages[print_display][extra][pillar1_desc]" class="admin-input" rows="2"><?php echo $escape($pagePrintDisplay['extra']['pillar1_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 2 Title</label>
                <input type="text" name="pages[print_display][extra][pillar2_title]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['extra']['pillar2_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 2 Description</label>
                <textarea name="pages[print_display][extra][pillar2_desc]" class="admin-input" rows="2"><?php echo $escape($pagePrintDisplay['extra']['pillar2_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 3 Title</label>
                <input type="text" name="pages[print_display][extra][pillar3_title]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['extra']['pillar3_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 3 Description</label>
                <textarea name="pages[print_display][extra][pillar3_desc]" class="admin-input" rows="2"><?php echo $escape($pagePrintDisplay['extra']['pillar3_desc'] ?? ''); ?></textarea>
              </div>
              <div class="admin-form-group">
                <label>Pillar 4 Title</label>
                <input type="text" name="pages[print_display][extra][pillar4_title]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['extra']['pillar4_title'] ?? ''); ?>">
                <label style="margin-top:6px; font-size:11px;">Pillar 4 Description</label>
                <textarea name="pages[print_display][extra][pillar4_desc]" class="admin-input" rows="2"><?php echo $escape($pagePrintDisplay['extra']['pillar4_desc'] ?? ''); ?></textarea>
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Frequently Asked Questions</h3>
            <?php for ($i = 1; $i <= 4; $i++): ?>
            <div style="border-bottom: 1px dashed var(--admin-border); padding-bottom: 15px; margin-bottom: 15px;">
              <div class="admin-form-group">
                <label>FAQ <?php echo $i; ?> Question:</label>
                <input type="text" name="pages[print_display][extra][faq<?php echo $i; ?>_q]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['extra']["faq{$i}_q"] ?? ''); ?>">
              </div>
              <div class="admin-form-group">
                <label>FAQ <?php echo $i; ?> Answer:</label>
                <textarea name="pages[print_display][extra][faq<?php echo $i; ?>_a]" class="admin-input" rows="2"><?php echo $escape($pagePrintDisplay['extra']["faq{$i}_a"] ?? ''); ?></textarea>
              </div>
            </div>
            <?php endfor; ?>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Search Engine Optimization (SEO)</h3>
            <div class="admin-form-group">
              <label>SEO Title Tag</label>
              <input type="text" name="pages[print_display][seo_title]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['seo_title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label>SEO Meta Description</label>
              <textarea name="pages[print_display][seo_desc]" class="admin-input" rows="2"><?php echo $escape($pagePrintDisplay['seo_desc'] ?? ''); ?></textarea>
            </div>
            <div class="admin-form-group">
              <label>SEO Meta Keywords</label>
              <input type="text" name="pages[print_display][seo_keywords]" class="admin-input" value="<?php echo $escape($pagePrintDisplay['seo_keywords'] ?? ''); ?>">
            </div>
          </div>
        </div>

        <!-- TAB: ABOUT PAGE -->
        <div id="tab-about" class="tab-content-panel" style="display: none;">
          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">About Section Content</h3>
            
            <div class="admin-form-group">
              <label for="about-badge">Page Badge</label>
              <input type="text" id="about-badge" name="pages[about][badge]" class="admin-input" value="<?php echo $escape($about['badge'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
              <label for="about-title">About Title Heading</label>
              <textarea id="about-title" name="pages[about][title]" class="admin-input" rows="3"><?php echo $escape($about['title'] ?? ''); ?></textarea>
            </div>

            <div class="admin-form-group">
              <label for="about-hero-p1">First Paragraph Description</label>
              <textarea id="about-hero-p1" name="pages[about][extra][heroP1]" class="admin-input" rows="4"><?php echo $escape($about['extra']['heroP1'] ?? ($about['description'] ?? '')); ?></textarea>
            </div>

            <div class="admin-form-group">
              <label for="about-hero-p2">Second Paragraph Description</label>
              <textarea id="about-hero-p2" name="pages[about][extra][heroP2]" class="admin-input" rows="4"><?php echo $escape($about['extra']['heroP2'] ?? ''); ?></textarea>
            </div>

            <div class="admin-form-group">
              <label for="about-btn-text">CTA Button Text</label>
              <input type="text" id="about-btn-text" name="pages[about][extra][heroBtnText]" class="admin-input" value="<?php echo $escape($about['extra']['heroBtnText'] ?? 'Start a project'); ?>">
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Search Engine Optimization (SEO)</h3>
            <div class="admin-form-group">
              <label for="about-seo-title">SEO Title Tag</label>
              <input type="text" id="about-seo-title" name="pages[about][seo_title]" class="admin-input" value="<?php echo $escape($about['seo_title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label for="about-seo-desc">SEO Meta Description</label>
              <textarea id="about-seo-desc" name="pages[about][seo_desc]" class="admin-input" rows="2"><?php echo $escape($about['seo_desc'] ?? ''); ?></textarea>
            </div>
            <div class="admin-form-group">
              <label for="about-seo-keywords">SEO Meta Keywords</label>
              <input type="text" id="about-seo-keywords" name="pages[about][seo_keywords]" class="admin-input" value="<?php echo $escape($about['seo_keywords'] ?? ''); ?>">
            </div>
          </div>
        </div>

        <!-- TAB: CONTACT PAGE -->
        <div id="tab-contact" class="tab-content-panel" style="display: none;">
          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Contact Intro</h3>
            
            <div class="admin-form-group">
              <label for="contact-badge">Page Badge</label>
              <input type="text" id="contact-badge" name="pages[contact][badge]" class="admin-input" value="<?php echo $escape($contact['badge'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
              <label for="contact-title">Contact Heading</label>
              <input type="text" id="contact-title" name="pages[contact][title]" class="admin-input" value="<?php echo $escape($contact['title'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
              <label for="contact-desc">Form Description</label>
              <textarea id="contact-desc" name="pages[contact][description]" class="admin-input" rows="2"><?php echo $escape($contact['description'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Studio Contact Info</h3>
            <div class="form-grid-3">
              <div class="admin-form-group">
                <label for="contact-phone">Studio Phone Number</label>
                <input type="text" id="contact-phone" name="pages[contact][extra][phone]" class="admin-input" value="<?php echo $escape($contact['extra']['phone'] ?? '+61 449 987 411'); ?>">
              </div>
              <div class="admin-form-group">
                <label for="contact-email">Studio Public Email</label>
                <input type="email" id="contact-email" name="pages[contact][extra][email]" class="admin-input" value="<?php echo $escape($contact['extra']['email'] ?? ''); ?>">
              </div>
              <div class="admin-form-group">
                <label for="contact-address">Studio Location / Address</label>
                <input type="text" id="contact-address" name="pages[contact][extra][studioAddress]" class="admin-input" value="<?php echo $escape($contact['extra']['studioAddress'] ?? ''); ?>">
              </div>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Studio Operating Hours</h3>
            
            <div class="admin-form-group">
              <label for="contact-hours-title">Hours Section Title</label>
              <input type="text" id="contact-hours-title" name="pages[contact][extra][hoursTitle]" class="admin-input" value="<?php echo $escape($contact['extra']['hoursTitle'] ?? 'Studio Hours'); ?>">
            </div>

            <div class="admin-form-group">
              <label for="contact-hours-time">Open Hours Time Range</label>
              <input type="text" id="contact-hours-time" name="pages[contact][extra][hoursTime]" class="admin-input" value="<?php echo $escape($contact['extra']['hoursTime'] ?? 'Mon – Fri · 8:30am – 5:30pm'); ?>">
            </div>

            <div class="admin-form-group">
              <label for="contact-hours-note">Footer Footnote Note</label>
              <input type="text" id="contact-hours-note" name="pages[contact][extra][hoursNote]" class="admin-input" value="<?php echo $escape($contact['extra']['hoursNote'] ?? 'Saturdays by appointment.'); ?>">
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Search Engine Optimization (SEO)</h3>
            <div class="admin-form-group">
              <label for="contact-seo-title">SEO Title Tag</label>
              <input type="text" id="contact-seo-title" name="pages[contact][seo_title]" class="admin-input" value="<?php echo $escape($contact['seo_title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
              <label for="contact-seo-desc">SEO Meta Description</label>
              <textarea id="contact-seo-desc" name="pages[contact][seo_desc]" class="admin-input" rows="2"><?php echo $escape($contact['seo_desc'] ?? ''); ?></textarea>
            </div>
            <div class="admin-form-group">
              <label for="contact-seo-keywords">SEO Meta Keywords</label>
              <input type="text" id="contact-seo-keywords" name="pages[contact][seo_keywords]" class="admin-input" value="<?php echo $escape($contact['seo_keywords'] ?? ''); ?>">
            </div>
          </div>
        </div>

        <!-- TAB: PRODUCTS FAQ -->
        <div id="tab-faq" class="tab-content-panel" style="display: none;">
          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Products Page FAQ Header</h3>
            
            <div class="admin-form-group">
              <label for="faq-badge">FAQ Section Badge</label>
              <input type="text" id="faq-badge" name="pages[products][badge]" class="admin-input" value="<?php echo $escape($productsPage['badge'] ?? 'FAQ'); ?>">
            </div>

            <div class="admin-form-group">
              <label for="faq-title">FAQ Section Main Heading</label>
              <input type="text" id="faq-title" name="pages[products][title]" class="admin-input" value="<?php echo $escape($productsPage['title'] ?? 'Questions? We have answers.'); ?>">
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Frequently Asked Questions</h3>
            
            <!-- FAQ Item 1 -->
            <div style="border-bottom: 1px dashed var(--admin-border); padding-bottom: 20px; margin-bottom: 20px;">
              <h4 style="font-size: 13px; color: var(--admin-text-dark); margin-bottom: 10px;">FAQ Item 1</h4>
              <div class="admin-form-group">
                <label>Question:</label>
                <input type="text" name="pages[products][extra][faq1_q]" class="admin-input" value="<?php echo $escape($productsPage['extra']['faq1_q'] ?? 'What is your typical turnaround time?'); ?>">
              </div>
              <div class="admin-form-group">
                <label>Answer:</label>
                <textarea name="pages[products][extra][faq1_a]" class="admin-input" rows="2"><?php echo $escape($productsPage['extra']['faq1_a'] ?? 'Most print displays and promotional products take 3 to 5 business days. Fabric structures and illuminated 3D shopfront letters take 7 to 14 business days from layout sign-off.'); ?></textarea>
              </div>
            </div>

            <!-- FAQ Item 2 -->
            <div style="border-bottom: 1px dashed var(--admin-border); padding-bottom: 20px; margin-bottom: 20px;">
              <h4 style="font-size: 13px; color: var(--admin-text-dark); margin-bottom: 10px;">FAQ Item 2</h4>
              <div class="admin-form-group">
                <label>Question:</label>
                <input type="text" name="pages[products][extra][faq2_q]" class="admin-input" value="<?php echo $escape($productsPage['extra']['faq2_q'] ?? 'Do you install signs and wraps?'); ?>">
              </div>
              <div class="admin-form-group">
                <label>Answer:</label>
                <textarea name="pages[products][extra][faq2_a]" class="admin-input" rows="2"><?php echo $escape($productsPage['extra']['faq2_a'] ?? 'Yes, our certified sign writers handle full installation for all vehicle wraps and shopfront signage throughout Sydney.'); ?></textarea>
              </div>
            </div>

            <!-- FAQ Item 3 -->
            <div style="border-bottom: 1px dashed var(--admin-border); padding-bottom: 20px; margin-bottom: 20px;">
              <h4 style="font-size: 13px; color: var(--admin-text-dark); margin-bottom: 10px;">FAQ Item 3</h4>
              <div class="admin-form-group">
                <label>Question:</label>
                <input type="text" name="pages[products][extra][faq3_q]" class="admin-input" value="<?php echo $escape($productsPage['extra']['faq3_q'] ?? 'Can I see a design proof before printing?'); ?>">
              </div>
              <div class="admin-form-group">
                <label>Answer:</label>
                <textarea name="pages[products][extra][faq3_a]" class="admin-input" rows="2"><?php echo $escape($productsPage['extra']['faq3_a'] ?? 'Absolutely! We provide free design proofs for every order and will not print until you approve the layouts.'); ?></textarea>
              </div>
            </div>

            <!-- FAQ Item 4 -->
            <div>
              <h4 style="font-size: 13px; color: var(--admin-text-dark); margin-bottom: 10px;">FAQ Item 4</h4>
              <div class="admin-form-group">
                <label>Question:</label>
                <input type="text" name="pages[products][extra][faq4_q]" class="admin-input" value="<?php echo $escape($productsPage['extra']['faq4_q'] ?? 'What file formats do you accept?'); ?>">
              </div>
              <div class="admin-form-group">
                <label>Answer:</label>
                <textarea name="pages[products][extra][faq4_a]" class="admin-input" rows="2"><?php echo $escape($productsPage['extra']['faq4_a'] ?? 'We prefer high-resolution vector files (PDF, EPS, or AI) with text outlined for printing. High-res JPEGs are accepted for photos.'); ?></textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB: GLOBAL CONFIGS & CATALOG SEO -->
        <div id="tab-global" class="tab-content-panel" style="display: none;">
          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Global Brand &amp; Layout Text</h3>
            
            <div class="admin-form-group">
              <label for="global-title">Global Header Title (Default Fallback Tag)</label>
              <input type="text" id="global-title" name="pages[global][title]" class="admin-input" value="<?php echo $escape($global['title'] ?? 'PrintSignWrap - Complete Printing Solutions Sydney'); ?>">
            </div>

            <div class="admin-form-group">
              <label for="global-desc">Global Brand Tagline</label>
              <textarea id="global-desc" name="pages[global][description]" class="admin-input" rows="2"><?php echo $escape($global['description'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="table-card" style="padding: 30px; margin-bottom: 30px;">
            <h3 class="drawer-title" style="font-size: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">Products Catalog Page SEO</h3>
            <p style="color: var(--admin-text-muted); font-size: 12px; margin-top: -16px; margin-bottom: 20px;">The products catalog operates dynamically. Configure the search metadata directly here.</p>
            
            <div class="admin-form-group">
              <label for="global-seo-products-title">Catalog Page Title Tag</label>
              <input type="text" id="global-seo-products-title" name="pages[global][extra][seoProductsTitle]" class="admin-input" value="<?php echo $escape($global['extra']['seoProductsTitle'] ?? ''); ?>">
            </div>
            
            <div class="admin-form-group">
              <label for="global-seo-products-desc">Catalog Meta Description</label>
              <textarea id="global-seo-products-desc" name="pages[global][extra][seoProductsDesc]" class="admin-input" rows="2"><?php echo $escape($global['extra']['seoProductsDesc'] ?? ''); ?></textarea>
            </div>

            <div class="admin-form-group">
              <label for="global-seo-products-keywords">Catalog Meta Keywords</label>
              <input type="text" id="global-seo-products-keywords" name="pages[global][extra][seoProductsKeywords]" class="admin-input" value="<?php echo $escape($global['extra']['seoProductsKeywords'] ?? ''); ?>">
            </div>
          </div>
        </div>

        <!-- Sticky Form Footer -->
        <div style="position: sticky; bottom: 0; left: 0; right: 0; padding: 20px; background-color: var(--color-white); border-top: 1px solid var(--admin-border); display: flex; justify-content: flex-end; z-index: 100; box-shadow: 0 -10px 20px rgba(0,0,0,0.02); border-radius: 0 0 16px 16px;">
          <button type="submit" class="admin-btn btn-admin-primary" style="padding: 12px 28px; font-size: 14px;">Save Page Changes</button>
        </div>
      </form>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const tabButtons = document.querySelectorAll('.btn-tab');
      const panels = document.querySelectorAll('.tab-content-panel');
      const form = document.getElementById('pages-content-form');
      const alertBanner = document.getElementById('pages-alert-banner');

      // Tab switcher
      tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
          tabButtons.forEach(b => {
            b.classList.remove('active');
            b.style.backgroundColor = 'transparent';
            b.style.borderColor = 'transparent';
            b.style.color = 'var(--admin-text-muted)';
          });
          btn.classList.add('active');
          btn.style.backgroundColor = '';
          btn.style.borderColor = '';
          btn.style.color = '';

          const tabId = btn.getAttribute('data-tab');
          panels.forEach(p => {
            p.style.display = p.id === tabId ? 'block' : 'none';
          });
        });
      });

      // Submit Form Ajax
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBanner.style.display = 'none';

        const formData = new FormData(form);
        try {
          const res = await fetch(form.action, {
            method: 'POST',
            body: formData
          });

          const contentType = res.headers.get("content-type");
          if (contentType && contentType.indexOf("application/json") !== -1) {
            const data = await res.json();
            if (res.ok && data.success) {
              alertBanner.textContent = 'Page configurations saved successfully!';
              alertBanner.style.backgroundColor = '#D1FAE5';
              alertBanner.style.border = '1px solid #10B981';
              alertBanner.style.color = '#065F46';
              alertBanner.style.display = 'block';
              window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
              alertBanner.textContent = data.error || 'Failed to save configurations.';
              alertBanner.style.backgroundColor = '#FEE2E2';
              alertBanner.style.border = '1px solid #FCA5A5';
              alertBanner.style.color = '#991B1B';
              alertBanner.style.display = 'block';
              window.scrollTo({ top: 0, behavior: 'smooth' });
            }
          } else {
            const rawText = await res.text();
            alertBanner.innerHTML = '<strong>Server Error:</strong> ' + rawText;
            alertBanner.style.backgroundColor = '#FEE2E2';
            alertBanner.style.border = '1px solid #FCA5A5';
            alertBanner.style.color = '#991B1B';
            alertBanner.style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
          }
        } catch (err) {
          alertBanner.textContent = 'Network connection failed. Please ensure the server is running.';
          alertBanner.style.backgroundColor = '#FEE2E2';
          alertBanner.style.border = '1px solid #FCA5A5';
          alertBanner.style.color = '#991B1B';
          alertBanner.style.display = 'block';
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      });
    });
  </script>

<?php require dirname(__DIR__) . '/layout/admin_footer.php'; ?>
