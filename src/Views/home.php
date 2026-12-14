<?php require __DIR__ . '/layout/header.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container hero-grid">
      <!-- Left Content -->
      <div class="hero-content">
        <span class="section-badge" id="hero-badge"><?php echo $escape($page['badge'] ?? 'Vehicle | Wraps | Signage'); ?></span>
        <h1 class="hero-title" id="hero-heading">
          <?php echo str_replace("\n", '<br>', $escape($page['title'] ?? "Brands that are\nimpossible\nto miss.")); ?>
        </h1>
        <p class="hero-desc">
          <?php echo $escape($page['description'] ?? 'Sydney\'s leading signage team.'); ?>
        </p>
        <div class="hero-btns">
          <a href="<?php echo $route('contact'); ?>" class="btn btn-primary" id="hero-btn-quote"><?php echo $escape($page['extra']['heroBtnQuoteText'] ?? 'Get a free quote'); ?></a>
          <a href="#favourites" class="btn btn-secondary" id="hero-btn-work"><?php echo $escape($page['extra']['heroBtnWorkText'] ?? 'View our work'); ?></a>
        </div>
        
        <!-- Stats bar -->
        <div class="hero-stats">
          <div class="stat-item">
            <span class="stat-num"><?php echo $escape($page['extra']['statClients'] ?? '2,400+'); ?></span>
            <span class="stat-label">Happy Clients</span>
          </div>
          <div class="stat-item">
            <span class="stat-num"><?php echo $escape($page['extra']['statYears'] ?? '12'); ?></span>
            <span class="stat-label">Years Exp</span>
          </div>
          <div class="stat-item">
            <span class="stat-num"><?php echo $escape($page['extra']['statTurnaround'] ?? '< 24h'); ?></span>
            <span class="stat-label">Turnaround</span>
          </div>
        </div>
      </div>

      <!-- Right Interactive Image -->
      <?php 
      $sliderImagesRaw = $page['extra']['sliderImages'] ?? 'public/assets/images/hero_van_wrap.png, public/assets/images/fav_vehicle_wrap.png';
      $sliderImages = array_filter(array_map('trim', explode(',', $sliderImagesRaw)));
      if (empty($sliderImages)) {
          $sliderImages = ['public/assets/images/hero_van_wrap.png', 'public/assets/images/fav_vehicle_wrap.png'];
      }
      ?>
      <div class="hero-image-wrapper" id="hero-image-slider" data-images="<?php 
        $resolvedUrls = [];
        foreach ($sliderImages as $img) {
            $resolvedUrls[] = $route($img);
        }
        echo $escape(implode(',', $resolvedUrls));
      ?>" data-interval="<?php echo $escape($page['extra']['sliderInterval'] ?? '5'); ?>">
        <div class="floating-badge">
          <span>Based in Sydney 🇦🇺</span>
        </div>
        
        <div class="hero-image-container">
          <img src="<?php echo $route($sliderImages[0]); ?>" alt="Custom Wrapped Delivery Van" class="hero-image" id="hero-img">
          
          <div class="hero-overlay-card">
            <span class="overlay-tag">Feature Case Study</span>
            <h3 class="overlay-title">Signage that moves your brand</h3>
            <p class="overlay-desc">Vehicle wraps, decals and full fleet livery, designed and installed by our certified specialists.</p>
            <a href="#favourites" class="overlay-link">
              <span>View more</span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </a>
          </div>
        </div>
        
        <!-- Carousel Dots -->
        <div class="carousel-dots">
          <?php foreach ($sliderImages as $index => $img): ?>
            <span class="dot <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>"></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Promo Section -->
  <?php if (($page['extra']['promoActive'] ?? '0') === '1'): ?>
  <section class="promo-section" style="padding: 60px 0; background-color: var(--color-light);">
    <div class="container">
      <div class="promo-card" style="
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 40px;
        background: var(--color-dark);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 28px;
        padding: 50px 60px;
        align-items: center;
        overflow: hidden;
        position: relative;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
      ">
        <!-- Text details -->
        <div class="promo-text-side" style="position: relative; z-index: 2;">
          <span class="promo-badge" style="
            display: inline-block;
            background: linear-gradient(135deg, var(--color-primary), #FF7A6E);
            color: white;
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 20px;
          "><?php echo $escape($page['extra']['promoBadge'] ?? 'Special Offer'); ?></span>
          
          <h2 class="promo-heading" style="
            color: var(--color-white);
            font-size: 36px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 16px;
          "><?php echo $escape($page['extra']['promoTitle'] ?? 'Acrylic 3D LED Signage Promotion'); ?></h2>
          
          <p class="promo-desc" style="
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
            max-width: 520px;
          "><?php echo $escape($page['extra']['promoDesc'] ?? 'Claim custom signage promotion for your business shopfront or vehicle fleet wrap.'); ?></p>
          
          <a href="<?php echo $route($page['extra']['promoBtnUrl'] ?? 'contact?subject=Claim Promo'); ?>" id="btn-open-promo-enquiry" class="btn btn-primary" style="
            padding: 14px 28px;
            border-radius: 100px;
            font-weight: 700;
            font-size: 14px;
            text-transform: none;
            letter-spacing: 0;
            display: inline-block;
          "><?php echo $escape($page['extra']['promoBtnText'] ?? 'Claim Offer Now'); ?> &gt;</a>
        </div>
        
        <!-- Image side -->
        <div class="promo-image-side" style="
          display: flex;
          justify-content: center;
          align-items: center;
          position: relative;
          z-index: 2;
        ">
          <?php if (!empty($page['extra']['promoImage'])): ?>
            <img src="<?php echo $route($page['extra']['promoImage']); ?>" alt="Promo Image" style="
              max-width: 100%;
              max-height: 280px;
              height: auto;
              border-radius: 20px;
              box-shadow: 0 15px 30px rgba(0,0,0,0.35);
              transform: rotate(2deg) scale(1.02);
              object-fit: cover;
            ">
          <?php endif; ?>
        </div>
        
        <!-- Radial glow effect -->
        <div style="
          position: absolute;
          top: -50%;
          left: -50%;
          width: 200%;
          height: 200%;
          background: radial-gradient(circle, rgba(238, 75, 62, 0.08) 0%, transparent 60%);
          pointer-events: none;
          z-index: 1;
        "></div>
      </div>
    </div>
  </section>
  <style>
    @media (max-width: 768px) {
      .promo-card {
        grid-template-columns: 1fr !important;
        padding: 40px 30px !important;
        text-align: center;
      }
      .promo-desc {
        margin-left: auto;
        margin-right: auto;
      }
      .promo-image-side {
        margin-top: 20px;
      }
    }
  </style>
  <?php endif; ?>

  <!-- Categories Section -->
  <section class="categories" id="categories">
    <div class="container">
      <div class="categories-header">
        <div>
          <span class="section-badge">Product Range</span>
          <h2 class="section-title">Browse by category.</h2>
        </div>
        <a href="<?php echo $route('products'); ?>" class="see-all-link">
          <span>See all range</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </a>
      </div>

      <!-- Categories Grid -->
      <div class="categories-grid">
        <!-- Card 1: Vehicle Wraps -->
        <div class="category-card" id="cat-wraps" onclick="window.location.href='<?php echo $route('vehicle-wraps-sydney'); ?>'" style="cursor: pointer;">
          <div class="category-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.5 2.8C2 10.9 2 11.2 2 11.5V16c0 .6.4 1 1 1h2"></path>
              <circle cx="7" cy="17" r="2"></circle>
              <path d="M9 17h6"></path>
              <circle cx="17" cy="17" r="2"></circle>
            </svg>
          </div>
          <h3 class="category-title">Vehicle Wraps</h3>
          <p class="category-desc">High-impact van wraps, tradesman ute graphics, truck signage &amp; fleet branding using 3M cast vinyl.</p>
          <a href="<?php echo $route('vehicle-wraps-sydney'); ?>" class="category-link">
            <span>Explore Wraps</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>

        <!-- Card 2: Signage -->
        <div class="category-card" id="cat-signage" onclick="window.location.href='<?php echo $route('signage-sydney'); ?>'" style="cursor: pointer;">
          <div class="category-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="18" height="12" rx="2"></rect>
              <line x1="9" y1="15" x2="9" y2="21"></line>
              <line x1="15" y1="15" x2="15" y2="21"></line>
            </svg>
          </div>
          <h3 class="category-title">Business Signage</h3>
          <p class="category-desc">Custom 3D illuminated letters, light boxes, neon, acrylic reception signs &amp; shopfronts engineered to last.</p>
          <a href="<?php echo $route('signage-sydney'); ?>" class="category-link">
            <span>Explore Signage</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>

        <!-- Card 3: Digital Printing -->
        <div class="category-card" id="cat-printing" onclick="window.location.href='<?php echo $route('digital-printing-sydney'); ?>'" style="cursor: pointer;">
          <div class="category-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
              <polyline points="14 2 14 8 20 8"></polyline>
              <line x1="16" y1="13" x2="8" y2="13"></line>
              <line x1="16" y1="17" x2="8" y2="17"></line>
              <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
          </div>
          <h3 class="category-title">Digital Printing</h3>
          <p class="category-desc">Commercial product booklets, presentation folders, brochures, invoice books &amp; custom printed bags.</p>
          <a href="<?php echo $route('digital-printing-sydney'); ?>" class="category-link">
            <span>Explore Digital Print</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>

        <!-- Card 4: Print & Display -->
        <div class="category-card" id="cat-print" onclick="window.location.href='<?php echo $route('print-display-sydney'); ?>'" style="cursor: pointer;">
          <div class="category-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="6 9 6 2 18 2 18 9"></polyline>
              <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
              <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
          </div>
          <h3 class="category-title">Print &amp; Display</h3>
          <p class="category-desc">High-visibility outdoor fence mesh, vinyl banners, pull-up banners &amp; exhibition trade show booths.</p>
          <a href="<?php echo $route('print-display-sydney'); ?>" class="category-link">
            <span>Explore Displays</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Studio Favourites Section -->
  <section class="favourites" id="favourites">
    <div class="container">
      <div class="fav-header">
        <span class="section-badge">Studio Favourites</span>
        <h2 class="section-title"><?php echo $escape($page['extra']['showcaseTitle'] ?? 'A few favourites from the studio.'); ?></h2>
        <p class="section-subtitle"><?php echo $escape($page['extra']['showcaseDesc'] ?? 'Browse our gallery of recent projects.'); ?></p>
      </div>

      <!-- Favourites Grid from DB -->
      <div class="fav-grid">
        <?php foreach ($featuredProducts as $prod): ?>
        <div class="fav-card">
          <a href="<?php echo $route('product/' . $prod['id']); ?>" class="fav-img-container">
            <img src="<?php echo $route($prod['image'] ?: 'public/assets/images/placeholder.png'); ?>" alt="<?php echo $escape($prod['name']); ?>" class="fav-img">
          </a>
          <div class="fav-body">
            <span class="fav-title"><?php echo $escape($prod['name']); ?></span>
            <a href="<?php echo $route('product/' . $prod['id']); ?>" class="fav-link">View &gt;</a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Action Button -->
      <div class="fav-btn-container">
        <a href="<?php echo $route('products'); ?>" class="btn btn-dark" id="btn-view-range">View all studio range &gt;</a>
      </div>
    </div>
  </section>

  <!-- Value Propositions Section ("Why Us") -->
  <section class="why-us" id="why-us">
    <div class="container">
      <span class="section-badge">Why Us</span>
      <h2 class="section-title"><?php echo $escape($page['extra']['whyTitle'] ?? 'Studio-grade craft, end-to-end.'); ?></h2>
      <p class="section-subtitle"><?php echo $escape($page['extra']['whyDesc'] ?? 'From first sketch to final installation.'); ?></p>

      <div class="why-us-grid">
        <div class="why-card">
          <div class="why-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
          </div>
          <h3 class="why-title">Quick Turnaround</h3>
          <p class="why-desc">For order deadlines that don't wait. We design, print and deliver quickly to meet your brand's needs.</p>
        </div>

        <div class="why-card">
          <div class="why-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
            </svg>
          </div>
          <h3 class="why-title">Certified Installation</h3>
          <p class="why-desc">Our experienced team of sign writers ensure your vehicle wraps and shopfronts are installed to perfection.</p>
        </div>

        <div class="why-card">
          <div class="why-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
          </div>
          <h3 class="why-title">Assistance & Consultation</h3>
          <p class="why-desc">Not sure what materials or layouts fit your project? Talk to our friendly team for personalized solutions.</p>
        </div>

        <div class="why-card">
          <div class="why-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="7" height="9"></rect>
              <rect x="14" y="3" width="7" height="5"></rect>
              <rect x="14" y="12" width="7" height="9"></rect>
              <rect x="3" y="16" width="7" height="5"></rect>
            </svg>
          </div>
          <h3 class="why-title">Range of Services</h3>
          <p class="why-desc">From banners to uniforms and timber letters, we offer all visual solutions in one studio.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Banner Section -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-banner">
        <h2>Ready to brief your next project?</h2>
        <p>Get in touch with our team today — we'll help bring your brand's vision to life with high-impact signage.</p>
        <a href="<?php echo $route('contact'); ?>" class="btn btn-dark">Work with us &gt;</a>
      </div>
    </div>
  </section>

  <!-- Promo Enquiry Modal Overlay -->
  <div class="modal-overlay" id="promo-enquiry-modal" style="
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
  ">
    <div class="modal-container" style="
      background-color: var(--color-white);
      padding: 40px;
      border-radius: 24px;
      width: 100%;
      max-width: 520px;
      position: relative;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      transform: scale(0.95);
      transition: transform 0.3s ease;
    ">
      <button class="modal-close-btn" id="btn-close-promo-modal" style="
        position: absolute;
        top: 20px;
        right: 20px;
        background: none;
        border: none;
        font-size: 28px;
        font-weight: 300;
        color: var(--color-gray);
        cursor: pointer;
        line-height: 1;
        padding: 4px;
        transition: color 0.2s;
      ">&times;</button>
      
      <div id="promo-modal-form-content">
        <h2 class="modal-title" style="font-size: 24px; font-weight: 800; color: var(--color-dark); margin-bottom: 8px;">Claim Promotion Offer</h2>
        <p class="modal-subtitle" style="font-size: 14px; color: var(--color-gray); margin-bottom: 24px;">Fill in your details below, and our team will lock in this special offer for you!</p>
        
        <div id="promo-enquiry-error-banner" style="background-color: #FEE2E2; border: 1px solid #FCA5A5; color: #DC2626; padding: 12px; border-radius: 8px; font-size: 13px; font-weight: 600; margin-bottom: 16px; display: none;"></div>

        <form id="promo-enquiry-form" method="POST" action="<?php echo $route('contact/submit'); ?>">
          <input type="hidden" name="csrf_token" value="<?php echo \App\Core\Session::getCsrfToken(); ?>">
          <input type="hidden" name="category" value="signage">

          <!-- Promo Heading Field (Readonly) -->
          <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-gray); margin-bottom: 8px; letter-spacing: 0.05em;">Promotion Campaign</label>
            <input type="text" name="subject" class="form-input" readonly value="<?php echo $escape($page['extra']['promoTitle'] ?? 'Acrylic 3D LED Signage Promotion'); ?>" style="
              width: 100%;
              padding: 14px 18px;
              border: 1px solid var(--color-border);
              border-radius: 12px;
              font-family: inherit;
              font-size: 14px;
              outline: none;
              box-sizing: border-box;
              background-color: #E2E8F0;
              font-weight: 700;
              cursor: not-allowed;
            ">
          </div>

          <!-- Name & Phone -->
          <div class="form-group-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
            <div class="form-group">
              <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-gray); margin-bottom: 8px; letter-spacing: 0.05em;">Your Name <span>*</span></label>
              <input type="text" name="name" class="form-input" required placeholder="Enter name" style="
                width: 100%;
                padding: 14px 18px;
                border: 1px solid var(--color-border);
                border-radius: 12px;
                font-family: inherit;
                font-size: 14px;
                outline: none;
                box-sizing: border-box;
                background-color: var(--color-light);
              ">
            </div>
            <div class="form-group">
              <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-gray); margin-bottom: 8px; letter-spacing: 0.05em;">Phone</label>
              <input type="tel" name="phone" class="form-input" placeholder="Enter phone" style="
                width: 100%;
                padding: 14px 18px;
                border: 1px solid var(--color-border);
                border-radius: 12px;
                font-family: inherit;
                font-size: 14px;
                outline: none;
                box-sizing: border-box;
                background-color: var(--color-light);
              ">
            </div>
          </div>

          <!-- Email -->
          <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-gray); margin-bottom: 8px; letter-spacing: 0.05em;">Email Address <span>*</span></label>
            <input type="email" name="email" class="form-input" required placeholder="Enter email" style="
              width: 100%;
              padding: 14px 18px;
              border: 1px solid var(--color-border);
              border-radius: 12px;
              font-family: inherit;
              font-size: 14px;
              outline: none;
              box-sizing: border-box;
              background-color: var(--color-light);
            ">
          </div>

          <!-- Message -->
          <div class="form-group" style="margin-bottom: 24px;">
            <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-gray); margin-bottom: 8px; letter-spacing: 0.05em;">Project Details / Message</label>
            <textarea name="details" class="form-input" placeholder="Details about sizing, quantity, installation, or special requirements..." style="
              width: 100%;
              padding: 14px 18px;
              border: 1px solid var(--color-border);
              border-radius: 12px;
              font-family: inherit;
              font-size: 14px;
              outline: none;
              box-sizing: border-box;
              background-color: var(--color-light);
              min-height: 100px;
              resize: vertical;
            ">I would like to claim the promotion offer: <?php echo $escape($page['extra']['promoTitle'] ?? 'Acrylic 3D LED Signage Promotion'); ?></textarea>
          </div>

          <!-- Submit -->
          <button type="submit" class="form-submit-btn" style="
            width: 100%;
            background-color: var(--color-primary);
            color: white;
            border: none;
            padding: 16px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
          ">Claim Promotion Offer &gt;</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // Promo Enquiry Modal toggling logic
      const promoModal = document.getElementById('promo-enquiry-modal');
      const btnOpenPromo = document.getElementById('btn-open-promo-enquiry');
      const btnClosePromo = document.getElementById('btn-close-promo-modal');
      const promoForm = document.getElementById('promo-enquiry-form');
      const promoFormContent = document.getElementById('promo-modal-form-content');
      const promoErrorBanner = document.getElementById('promo-enquiry-error-banner');

      if (btnOpenPromo && promoModal) {
        btnOpenPromo.addEventListener('click', (e) => {
          e.preventDefault(); // Prevent page redirect
          promoModal.style.opacity = '1';
          promoModal.style.pointerEvents = 'auto';
          promoModal.querySelector('.modal-container').style.transform = 'scale(1)';
          document.body.style.overflow = 'hidden';
        });
      }

      const closePromoModal = () => {
        if (promoModal) {
          promoModal.style.opacity = '0';
          promoModal.style.pointerEvents = 'none';
          promoModal.querySelector('.modal-container').style.transform = 'scale(0.95)';
          document.body.style.overflow = '';
        }
      };

      if (btnClosePromo) btnClosePromo.addEventListener('click', closePromoModal);
      if (promoModal) {
        promoModal.addEventListener('click', (e) => {
          if (e.target === promoModal) closePromoModal();
        });
      }

      // Ajax Submission
      if (promoForm) {
        promoForm.addEventListener('submit', async (e) => {
          e.preventDefault();
          promoErrorBanner.style.display = 'none';

          const formData = new FormData(promoForm);
          try {
            const res = await fetch(promoForm.action, {
              method: 'POST',
              body: formData
            });

            const data = await res.json();
            if (res.ok && data.success) {
              promoFormContent.innerHTML = `
                <div style="text-align: center; padding: 40px 10px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                  <div style="width: 64px; height: 64px; background-color: #D1FAE5; color: #10B981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 32px; font-weight: bold;">
                    ✓
                  </div>
                  <h2 style="font-size: 24px; font-weight: 800; color: var(--color-dark); margin-bottom: 12px;">Enquiry Sent!</h2>
                  <p style="font-size: 14px; color: var(--color-gray); max-width: 320px; line-height: 1.6; margin-bottom: 24px;">
                    Thank you, <strong>\${data.name}</strong>. We've received your enquiry regarding this special promotion. Our team will review the details and get back to you with a mockup!
                  </p>
                  <button onclick="window.location.reload()" class="btn btn-secondary" style="font-size: 12px; padding: 10px 20px;">Close Window</button>
                </div>
              `;
            } else {
              promoErrorBanner.textContent = data.error || 'Submission failed. Please try again.';
              promoErrorBanner.style.display = 'block';
            }
          } catch (err) {
            promoErrorBanner.textContent = 'A connection error occurred. Please verify your network and try again.';
            promoErrorBanner.style.display = 'block';
          }
        });
      }
    });
  </script>

<?php require __DIR__ . '/layout/footer.php'; ?>
