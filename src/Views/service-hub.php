<?php require __DIR__ . '/layout/header.php'; ?>

  <!-- Service Hub Hero Section -->
  <section class="catalog-hero" style="padding: 60px 0 50px 0; background-color: var(--color-beige); border-bottom: 1px solid var(--color-border);">
    <div class="container">
      
      <!-- Breadcrumbs -->
      <div style="font-size: 13px; font-weight: 600; color: var(--color-gray); margin-bottom: 24px;">
        <a href="<?php echo $route(''); ?>" style="color: var(--color-gray); text-decoration: none;">Home</a> &nbsp;/&nbsp; 
        <a href="<?php echo $route('products'); ?>" style="color: var(--color-gray); text-decoration: none;">Services</a> &nbsp;/&nbsp; 
        <span style="color: var(--color-dark);"><?php echo $escape($hub['shortTitle']); ?></span>
      </div>

      <div class="service-hero-grid" style="display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 40px; align-items: center;">
        <div>
          <span class="section-badge"><?php echo $escape($hub['badge'] ?? 'Sydney Specialists'); ?></span>
          <h1 class="section-title" style="font-size: clamp(28px, 3.8vw, 42px); line-height: 1.2; margin-bottom: 20px;">
            <?php echo $escape(str_replace(["\u{FFFD}", "—"], ["", " - "], $hub['h1'])); ?>
          </h1>
          <div class="hero-desc" style="font-size: 15px; line-height: 1.75; color: var(--color-gray); margin-bottom: 30px;">
            <?php echo $hub['introHtml']; ?>
          </div>

          <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center;">
            <a href="<?php echo $route('contact?service=' . urlencode($hub['shortTitle'])); ?>" class="btn btn-primary" style="padding: 14px 28px; font-size: 14px; font-weight: 700;">
              Request Free Quote
            </a>
            <a href="tel:+61449987411" class="btn btn-outline" style="padding: 14px 24px; font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
              </svg>
              <span>+61 449 987 411</span>
            </a>
          </div>
        </div>

        <div class="service-hero-media">
          <?php if (!empty($hub['heroImage'])): ?>
          <div style="border-radius: 20px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.12); border: 1px solid rgba(0,0,0,0.06); background: var(--color-white);">
            <img src="<?php echo $route($hub['heroImage']); ?>" alt="<?php echo $escape($hub['h1']); ?>" style="width: 100%; height: 380px; object-fit: cover; display: block;" loading="eager">
          </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </section>

  <!-- Key Value Pillars Section -->
  <section style="padding: 40px 0; background-color: var(--color-white); border-bottom: 1px solid var(--color-border);">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px;">
        <?php foreach ($hub['pillars'] as $pillar): ?>
        <div style="display: flex; gap: 16px; align-items: flex-start;">
          <div style="width: 40px; height: 40px; border-radius: 10px; background-color: var(--color-primary-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
          </div>
          <div>
            <h4 style="font-size: 15px; font-weight: 700; color: var(--color-dark); margin-bottom: 4px;"><?php echo $escape($pillar['title']); ?></h4>
            <p style="font-size: 13px; color: var(--color-gray); line-height: 1.5; margin: 0;"><?php echo $escape($pillar['desc']); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Products Grid Section (Exclusive Category Products) -->
  <section class="products-section" style="padding: 60px 0 70px 0; background-color: var(--color-light);">
    <div class="container">
      <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 36px; flex-wrap: wrap; gap: 16px;">
        <div>
          <span class="section-badge"><?php echo $escape($hub['shortTitle']); ?> Range</span>
          <h2 class="section-title" style="font-size: 28px;"><?php echo $escape($hub['productsHeading']); ?></h2>
        </div>
        <p style="font-size: 14px; color: var(--color-gray); max-width: 500px; margin: 0;">
          All solutions are fully customizable, fabricated in-house, and installed by certified sign writers.
        </p>
      </div>

      <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
        <?php if (!empty($products)): ?>
          <?php foreach ($products as $prod): ?>
          <div class="product-card" onclick="window.location.href='<?php echo $route('product/' . $prod['id']); ?>'" style="cursor: pointer; display: flex; flex-direction: column; background: var(--color-white); border-radius: 16px; border: 1px solid var(--color-border); overflow: hidden; transition: transform 0.2s, box-shadow 0.2s;">
            <div class="product-img-container" style="position: relative; aspect-ratio: 4/3; overflow: hidden; background: #F1F5F9;">
              <img src="<?php echo $route($prod['image'] ?: 'public/assets/images/placeholder.png'); ?>" alt="<?php echo $escape($prod['name']) . ' Sydney'; ?>" class="product-img" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy">
              <?php if (!empty($prod['badge'])): ?>
              <span class="card-badge" style="position: absolute; top: 12px; left: 12px; font-size: 10px;"><?php echo $escape($prod['badge']); ?></span>
              <?php endif; ?>
            </div>
            <div class="product-body" style="padding: 20px; display: flex; flex-direction: column; flex-grow: 1;">
              <h3 class="product-title" style="font-size: 17px; font-weight: 700; margin-bottom: 8px; color: var(--color-dark);">
                <?php echo $escape($prod['name']); ?>
              </h3>
              <p class="product-desc" style="font-size: 13px; color: var(--color-gray); line-height: 1.5; margin-bottom: 16px; flex-grow: 1;">
                <?php echo $escape($prod['summary'] ?: 'Custom high-grade commercial fabrication and installation in Sydney.'); ?>
              </p>
              <div class="product-footer" style="margin-top: auto; padding-top: 12px; border-top: 1px solid var(--color-border);">
                <a href="<?php echo $route('product/' . $prod['id']); ?>" class="btn btn-outline" style="width: 100%; text-align: center; justify-content: center; font-size: 12px; font-weight: 700; padding: 10px;">
                  View Details &amp; Quote &gt;
                </a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p style="color: var(--color-gray); grid-column: 1/-1; text-align: center; padding: 40px 0;">No specific products currently listed in this category. Contact us for custom quotes.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Secondary Section: Browse Our Other Products and Services -->
  <?php if (!empty($otherProducts)): ?>
  <section style="padding: 60px 0 80px 0; background-color: var(--color-white); border-top: 1px solid var(--color-border);">
    <div class="container">
      <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 36px; flex-wrap: wrap; gap: 16px;">
        <div>
          <span class="section-badge">Full Solutions Portfolio</span>
          <h2 class="section-title" style="font-size: 28px;">Browse our other products and services</h2>
        </div>
        <p style="font-size: 14px; color: var(--color-gray); max-width: 500px; margin: 0;">
          Complement your order with our complete range of Sydney commercial signage, vehicle branding, and high-resolution digital print solutions.
        </p>
      </div>

      <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
        <?php foreach ($otherProducts as $prod): ?>
        <div class="product-card" onclick="window.location.href='<?php echo $route('product/' . $prod['id']); ?>'" style="cursor: pointer; display: flex; flex-direction: column; background: var(--color-light); border-radius: 16px; border: 1px solid var(--color-border); overflow: hidden; transition: transform 0.2s, box-shadow 0.2s;">
          <div class="product-img-container" style="position: relative; aspect-ratio: 4/3; overflow: hidden; background: #E2E8F0;">
            <img src="<?php echo $route($prod['image'] ?: 'public/assets/images/placeholder.png'); ?>" alt="<?php echo $escape($prod['name']) . ' Sydney'; ?>" class="product-img" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy">
            <span class="card-badge" style="position: absolute; top: 12px; left: 12px; font-size: 10px; background: rgba(15,23,42,0.8); color: #fff;">
              <?php echo $escape(ucwords(str_replace(['-', '_'], ' ', $prod['category_id'] ?? ''))); ?>
            </span>
          </div>
          <div class="product-body" style="padding: 20px; display: flex; flex-direction: column; flex-grow: 1;">
            <h3 class="product-title" style="font-size: 16px; font-weight: 700; margin-bottom: 8px; color: var(--color-dark);">
              <?php echo $escape($prod['name']); ?>
            </h3>
            <p class="product-desc" style="font-size: 13px; color: var(--color-gray); line-height: 1.5; margin-bottom: 16px; flex-grow: 1;">
              <?php echo $escape($prod['summary'] ?: 'Complete commercial printing, signage & wrap solutions across Sydney.'); ?>
            </p>
            <div class="product-footer" style="margin-top: auto; padding-top: 12px; border-top: 1px solid var(--color-border);">
              <a href="<?php echo $route('product/' . $prod['id']); ?>" class="btn btn-outline" style="width: 100%; text-align: center; justify-content: center; font-size: 12px; font-weight: 700; padding: 10px;">
                View Details &amp; Quote &gt;
              </a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div style="text-align: center; margin-top: 40px;">
        <a href="<?php echo $route('products'); ?>" class="btn btn-primary" style="padding: 14px 32px; font-weight: 700; font-size: 14px;">
          Explore All Products in Catalog &gt;
        </a>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Detailed Service Overview / Industry Guide -->
  <section style="padding: 70px 0; background-color: var(--color-white); border-top: 1px solid var(--color-border);">
    <div class="container">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;" class="service-overview-grid">
        <div>
          <span class="section-badge">Why PrintSignWrap</span>
          <h2 class="section-title" style="font-size: 32px; margin-bottom: 20px;"><?php echo $escape($hub['guideHeading']); ?></h2>
          <div style="font-size: 15px; line-height: 1.8; color: var(--color-gray);">
            <?php echo $hub['guideHtml']; ?>
          </div>
          <div style="margin-top: 30px;">
            <a href="<?php echo $route('contact'); ?>" class="btn btn-primary" style="padding: 14px 28px; font-weight: 700;">
              Speak With Our Sydney Team
            </a>
          </div>
        </div>
        <div>
          <div style="background: var(--color-beige); border: 1px solid var(--color-border); border-radius: 20px; padding: 36px;">
            <h3 style="font-size: 20px; font-weight: 800; color: var(--color-dark); margin-bottom: 20px;">
              Sydney Service Guarantee
            </h3>
            <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 16px;">
              <li style="display: flex; gap: 12px; align-items: center; font-size: 14px; color: var(--color-dark);">
                <span style="color: #10B981; font-weight: bold; font-size: 18px;">✓</span>
                <span><strong>Fixed Quotes:</strong> Transparent pricing with no hidden charges.</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: center; font-size: 14px; color: var(--color-dark);">
                <span style="color: #10B981; font-weight: bold; font-size: 18px;">✓</span>
                <span><strong>Premium Materials:</strong> Official 3M, Avery Dennison, and trade-grade acrylics.</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: center; font-size: 14px; color: var(--color-dark);">
                <span style="color: #10B981; font-weight: bold; font-size: 18px;">✓</span>
                <span><strong>Certified Installation:</strong> Fully insured, licensed sign writers covering all Sydney.</span>
              </li>
              <li style="display: flex; gap: 12px; align-items: center; font-size: 14px; color: var(--color-dark);">
                <span style="color: #10B981; font-weight: bold; font-size: 18px;">✓</span>
                <span><strong>Fast Turnaround:</strong> Design proofing within 24 hours.</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Local Sydney Suburbs & Service Areas Section -->
  <section style="padding: 50px 0; background-color: var(--color-light); border-top: 1px solid var(--color-border);">
    <div class="container">
      <div style="text-align: center; max-width: 800px; margin: 0 auto 30px auto;">
        <span class="section-badge">Coverage</span>
        <h3 style="font-size: 24px; font-weight: 800; margin-bottom: 12px;">Local Sydney Installation &amp; Delivery</h3>
        <p style="font-size: 14px; color: var(--color-gray); line-height: 1.6;">
          We operate across Greater Sydney, delivering and professionally installing <?php echo strtolower($escape($hub['shortTitle'])); ?> for retail, industrial, and commercial businesses across:
        </p>
      </div>
      <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; max-width: 900px; margin: 0 auto;">
        <?php 
        $suburbs = [
            'Sydney CBD', 'Parramatta', 'Alexandria', 'Riverwood', 'Bankstown', 
            'Silverwater', 'North Sydney', 'Macquarie Park', 'Blacktown', 'Penrith', 
            'Liverpool', 'Campbelltown', 'Castle Hill', 'Mascot', 'Brookvale', 
            'Chatswood', 'Ryde', 'Sutherland Shire'
        ];
        foreach ($suburbs as $suburb):
        ?>
        <span style="display: inline-block; padding: 6px 14px; background: var(--color-white); border: 1px solid var(--color-border); border-radius: 50px; font-size: 12px; font-weight: 600; color: var(--color-dark);">
          📍 <?php echo $suburb; ?>
        </span>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Service FAQs Section with Schema -->
  <?php if (!empty($hub['faqs'])): ?>
  <section class="faq" style="background-color: var(--color-white); padding: 80px 0; border-top: 1px solid var(--color-border);">
    <div class="container" style="max-width: 800px;">
      <div style="text-align: center; margin-bottom: 40px;">
        <span class="section-badge">FAQ</span>
        <h2 class="section-title" style="font-size: 30px;">Frequently Asked Questions</h2>
        <p class="section-subtitle">Common questions about <?php echo strtolower($escape($hub['shortTitle'])); ?> in Sydney.</p>
      </div>

      <div class="faq-accordion">
        <?php foreach ($hub['faqs'] as $idx => $faq): ?>
        <div class="faq-item" style="margin-bottom: 16px; border: 1px solid var(--color-border); border-radius: 12px; overflow: hidden; background: var(--color-light);">
          <div class="faq-header" style="padding: 18px 24px; cursor: pointer; display: flex; justify-content: space-between; align-items: center;">
            <h4 style="font-size: 16px; font-weight: 700; color: var(--color-dark); margin: 0;"><?php echo $escape($faq['q']); ?></h4>
            <span style="font-size: 18px; color: var(--color-primary); font-weight: bold;">+</span>
          </div>
          <div class="faq-answer" style="padding: 0 24px 20px 24px; font-size: 14px; line-height: 1.7; color: var(--color-gray);">
            <p style="margin: 0;"><?php echo $escape($faq['a']); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- FAQ Schema JSON-LD -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
      <?php 
      $faqSchemas = [];
      foreach ($hub['faqs'] as $faq) {
          $faqSchemas[] = json_encode([
              "@type" => "Question",
              "name" => $faq['q'],
              "acceptedAnswer" => [
                  "@type" => "Answer",
                  "text" => $faq['a']
              ]
          ], JSON_UNESCAPED_SLASHES);
      }
      echo implode(',' . PHP_EOL, $faqSchemas);
      ?>
    ]
  }
  </script>
  <?php endif; ?>

  <style>
  .service-hero-grid {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 40px;
    align-items: center;
  }
  @media (max-width: 900px) {
    .service-hero-grid {
      grid-template-columns: 1fr !important;
      gap: 30px !important;
    }
    .service-hero-media img {
      height: 260px !important;
    }
    .service-overview-grid {
      grid-template-columns: 1fr !important;
      gap: 30px !important;
    }
  }
  </style>

<?php require __DIR__ . '/layout/footer.php'; ?>
