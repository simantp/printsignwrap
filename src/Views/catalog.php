<?php require __DIR__ . '/layout/header.php'; ?>

  <!-- Products Catalog Hero -->
  <section class="catalog-hero" style="background-color: var(--color-light); padding: 80px 0 60px 0; text-align: center;">
    <div class="container" style="max-width: 800px;">
      <span class="section-badge">Product Catalog</span>
      <h1 class="section-title">Everything we make,<br>in one place.</h1>
      <p class="section-subtitle" style="margin: 0 auto 18px auto;">Browse our complete range of signage, custom printing, and branded merchandise.</p>
      
      <div style="display: inline-flex; align-items: center; gap: 8px; background: var(--color-white); border: 1px solid var(--color-border); padding: 8px 18px; border-radius: 50px; font-size: 13px; margin-bottom: 26px;">
        <span style="color: var(--color-gray);">Need an urgent quote or bespoke fabrication?</span>
        <a href="tel:+61449987411" style="font-weight: 700; color: var(--color-primary); text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
          📞 +61 449 987 411
        </a>
      </div>
      
      <!-- Filter Pills (Dynamic from active categories) -->
      <div class="filter-container">
        <button class="filter-pill active" data-filter="all">All</button>
        <?php foreach ($categories as $cat): ?>
          <?php if ($cat['active']): ?>
          <button class="filter-pill" data-filter="<?php echo $escape($cat['id']); ?>"><?php echo $escape($cat['name']); ?></button>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Category Lists (Dynamic from database categories) -->
  <?php foreach ($categories as $cat): ?>
    <?php if ($cat['active']): ?>
    <section class="catalog-category" data-category="<?php echo $escape($cat['id']); ?>" id="<?php echo $escape($cat['id']); ?>-catalog">
      <div class="container">
        <div class="category-header-bar">
          <span class="section-badge"><?php echo $escape($cat['name']); ?></span>
          <h2 class="section-title"><?php echo $escape($cat['name']); ?></h2>
          <p class="section-subtitle"><?php echo $escape($cat['description'] ?? ''); ?></p>
        </div>

        <div class="product-grid">
          <?php 
          $catProducts = $groupedProducts[$cat['id']] ?? $groupedProducts[$cat['name']] ?? []; 
          if (empty($catProducts)):
          ?>
            <div style="grid-column: 1/-1; text-align: center; color: var(--color-gray); padding: 40px 0;">No active products in this category.</div>
          <?php else: ?>
            <?php foreach ($catProducts as $prod): ?>
            <div class="product-card" onclick="window.location.href='<?php echo $route('product/' . $prod['id']); ?>'" style="cursor: pointer;">
              <?php if (!empty($prod['badge'] ?? '')): ?>
              <span class="card-badge"><?php echo $escape($prod['badge']); ?></span>
              <?php elseif ((bool)($prod['bestseller'] ?? false)): ?>
              <span class="card-badge">Best Seller</span>
              <?php elseif ((bool)($prod['featured'] ?? false)): ?>
              <span class="card-badge">Featured</span>
              <?php elseif ((bool)($prod['new'] ?? false)): ?>
              <span class="card-badge">New</span>
              <?php endif; ?>
              
              <div class="product-img-container">
                <img src="<?php echo $route($prod['image'] ?: 'public/assets/images/placeholder.png'); ?>" alt="<?php echo $escape($prod['name']); ?>" class="product-img" loading="lazy">
              </div>
              <div class="product-body">
                <h3 class="product-title"><?php echo $escape($prod['name']); ?></h3>
                <p class="product-desc"><?php echo $escape($prod['summary'] ?? ''); ?></p>
                
                <!-- Bullet specs listing -->
                <ul class="product-specs">
                  <?php 
                  // Retrieve specs for this card
                  $db = \App\Core\Database::getConnection();
                  $stmtSpecs = $db->prepare("SELECT feature_text FROM product_specs WHERE product_id = :id LIMIT 3");
                  $stmtSpecs->execute(['id' => $prod['id']]);
                  $specs = $stmtSpecs->fetchAll(\PDO::FETCH_COLUMN);
                  foreach ($specs as $spec):
                  ?>
                  <li class="spec-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <span><?php echo $escape($spec); ?></span>
                  </li>
                  <?php endforeach; ?>
                </ul>

                <div class="product-footer" style="justify-content: center; width: 100%;">
                  <a href="<?php echo $route('product/' . $prod['id']); ?>" class="product-btn" style="width: 100%; text-align: center; justify-content: center;">View Details &gt;</a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>
  <?php endforeach; ?>

  <!-- FAQ Section (Dynamic FAQ Accordions) -->
  <?php 
  $faqBadge = $productsPage['badge'] ?? 'FAQ';
  $faqTitle = $productsPage['title'] ?? 'Frequently Asked Questions';
  
  $faqsList = [];
  for ($i = 1; $i <= 4; $i++) {
      $q = $productsPage['extra']["faq{$i}_q"] ?? '';
      $a = $productsPage['extra']["faq{$i}_a"] ?? '';
      if (!empty($q)) {
          $faqsList[] = ['q' => $q, 'a' => $a];
      }
  }
  
  if (empty($faqsList)) {
      $faqsList = [
          ['q' => 'What is your typical turnaround time?', 'a' => 'Most print displays and promotional products take 3 to 5 business days. Fabric structures and illuminated 3D shopfront letters take 7 to 14 business days from layout sign-off.'],
          ['q' => 'Do you install signs and wraps?', 'a' => 'Yes, our certified sign writers handle full installation for all vehicle wraps and shopfront signage throughout Sydney.'],
          ['q' => 'Can I see a design proof before printing?', 'a' => 'Absolutely! We provide free design proofs for every order and will not print until you approve the layouts.'],
          ['q' => 'What file formats do you accept?', 'a' => 'We prefer high-resolution vector files (PDF, EPS, or AI) with text outlined for printing. High-res JPEGs are accepted for photos.']
      ];
  }
  ?>
  <section class="faq" id="faq" style="background-color: var(--color-light); padding: 90px 0;">
    <div class="container" style="max-width: 800px;">
      <div style="text-align: center; margin-bottom: 50px;">
        <span class="section-badge"><?php echo $escape($faqBadge); ?></span>
        <h2 class="section-title"><?php echo $escape($faqTitle); ?></h2>
        <p class="section-subtitle">Common details about our ordering process and lead times.</p>
      </div>

      <div class="faq-list" style="display: flex; flex-direction: column; gap: 16px;">
        <?php foreach ($faqsList as $faq): ?>
        <div class="faq-item">
          <div class="faq-header">
            <h3 class="faq-question"><?php echo $escape($faq['q']); ?></h3>
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-panel">
            <p class="faq-answer"><?php echo $escape($faq['a']); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CTA Banner Section -->
  <section class="cta-section" id="contact" style="background-color: var(--color-dark); padding: 90px 0;">
    <div class="container">
      <div class="cta-banner" style="background-color: var(--color-dark-light); border: 1px solid rgba(255, 255, 255, 0.05); padding: 70px 40px; border-radius: 28px;">
        <h2 style="color: var(--color-white); font-size: 38px;">Work with Sydney's leading team.</h2>
        <p style="color: rgba(255, 255, 255, 0.7); margin-bottom: 30px;">Let's make your brand impossible to miss. Get in touch with our team today.</p>
        <a href="<?php echo $route('contact'); ?>" class="btn btn-primary">Enquire Now &gt;</a>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/layout/footer.php'; ?>
