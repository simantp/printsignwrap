<?php require __DIR__ . '/layout/header.php'; ?>

  <!-- About Hero Section -->
  <section class="about-hero" style="padding: 100px 0 90px 0; border-bottom: 1px solid var(--color-border);">
    <div class="container about-hero-grid">
      <!-- Left Content -->
      <div class="about-hero-text">
        <span class="section-badge"><?php echo $escape($page['badge'] ?? 'About The Studio'); ?></span>
        <h1 class="section-title" style="font-size: 44px; margin-bottom: 24px;"><?php echo $escape($page['title'] ?? 'A signage studio that treats every job like a brand launch.'); ?></h1>
        <p class="about-hero-p" style="font-size: 16px; line-height: 1.7; color: var(--color-gray); margin-bottom: 20px;">
          <?php echo $escape($page['extra']['heroP1'] ?? 'PrintSignWrap is a complete printing and signage solution company based in Sydney, Australia. As a proud sister company of hscreations (with branches in Sydney and Riverwood), we deliver premium design, offset printing, large-format production, and expert installation services.'); ?>
        </p>
        <p class="about-hero-p" style="font-size: 16px; line-height: 1.7; color: var(--color-gray); margin-bottom: 30px;">
          <?php echo $escape($page['extra']['heroP2'] ?? 'We don\'t run an online store. Every project starts with a quick inquiry, a real conversation and a fixed quote.'); ?>
        </p>
        <a href="<?php echo $route('contact'); ?>" class="btn btn-primary" id="about-btn-start" style="margin-top: 16px; display: inline-flex; align-items: center; gap: 8px;">
          <span><?php echo $escape($page['extra']['heroBtnText'] ?? 'Start a project'); ?></span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </a>
      </div>

      <!-- Right Column: Dual Images -->
      <div class="about-images-container" style="position: relative; display: flex; align-items: center; justify-content: center; height: 420px; width: 100%;">
        <div class="about-img-frame" style="width: 250px; height: 320px; border-radius: 16px; overflow: hidden; box-shadow: var(--color-shadow); position: absolute; left: 20px; top: 10px; z-index: 10; border: 4px solid var(--color-white); transform: rotate(-3deg);">
          <img src="<?php echo $route('public/assets/images/fav_shopfront.png'); ?>" alt="Illuminated Shopfront Signage" style="width:100%; height:100%; object-fit:cover;">
        </div>
        <div class="about-img-frame" style="width: 260px; height: 330px; border-radius: 16px; overflow: hidden; box-shadow: var(--color-shadow); position: absolute; right: 20px; bottom: 10px; z-index: 20; border: 4px solid var(--color-white); transform: rotate(3deg);">
          <img src="<?php echo $route('public/assets/images/hero_van_wrap.png'); ?>" alt="Custom Wrapped Delivery Van" style="width:100%; height:100%; object-fit:cover;">
        </div>
      </div>
    </div>
  </section>

  <!-- Core Pillars Section -->
  <section class="about-pillars" style="padding: 90px 0; background-color: var(--color-light);">
    <div class="container">
      <div class="about-pillars-grid">
        <!-- Pillar 1: End-to-end -->
        <div class="pillar-card" style="background-color: var(--color-white); border: 1px solid var(--color-border); padding: 40px 30px; border-radius: 20px; box-shadow: var(--color-shadow); transition: 0.3s;">
          <div class="pillar-icon" style="width: 48px; height: 48px; border-radius: 12px; background-color: var(--color-primary-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
            </svg>
          </div>
          <h3 class="pillar-title" style="font-size: 18px; font-weight: 800; color: var(--color-dark); margin-bottom: 12px;">End-to-end</h3>
          <p class="pillar-desc" style="font-size: 14px; color: var(--color-gray); line-height: 1.6;">Design, print, fabrication and install all happen in-house — no handoffs, no surprises.</p>
        </div>

        <!-- Pillar 2: Craft-led -->
        <div class="pillar-card" style="background-color: var(--color-white); border: 1px solid var(--color-border); padding: 40px 30px; border-radius: 20px; box-shadow: var(--color-shadow); transition: 0.3s;">
          <div class="pillar-icon" style="width: 48px; height: 48px; border-radius: 12px; background-color: #ECFDF5; color: #10B981; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
            </svg>
          </div>
          <h3 class="pillar-title" style="font-size: 18px; font-weight: 800; color: var(--color-dark); margin-bottom: 12px;">Craft-led</h3>
          <p class="pillar-desc" style="font-size: 14px; color: var(--color-gray); line-height: 1.6;">We sweat the details — alignment, colour, finish — because that's what makes signage feel premium.</p>
        </div>

        <!-- Pillar 3: Quote-first -->
        <div class="pillar-card" style="background-color: var(--color-white); border: 1px solid var(--color-border); padding: 40px 30px; border-radius: 20px; box-shadow: var(--color-shadow); transition: 0.3s;">
          <div class="pillar-icon" style="width: 48px; height: 48px; border-radius: 12px; background-color: #FEF3C7; color: #F59E0B; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
            </svg>
          </div>
          <h3 class="pillar-title" style="font-size: 18px; font-weight: 800; color: var(--color-dark); margin-bottom: 12px;">Quote-first</h3>
          <p class="pillar-desc" style="font-size: 14px; color: var(--color-gray); line-height: 1.6;">No carts. Every job is priced to the brief so the number you see is the number you pay.</p>
        </div>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/layout/footer.php'; ?>
