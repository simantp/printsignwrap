  <!-- Footer Section -->
  <footer class="footer">
    <div class="container">
      <div class="footer-top">
        <!-- Brand -->
        <div class="footer-brand">
          <a href="<?php echo $route(''); ?>" class="logo footer-logo" style="margin-bottom: 16px; display: inline-block;">
            <img src="<?php echo $route('public/assets/images/logo.png'); ?>" alt="PrintSignWrap Logo" style="max-height: 44px; width: auto; object-fit: contain;">
          </a>
          <p style="font-size: 13px; line-height: 1.6; color: var(--color-gray); margin-bottom: 16px;">
            Sydney's premier complete printing, commercial signage, and vehicle wrap agency. Proud sister company of hscreations with dedicated branches in Sydney and Riverwood.
          </p>
          <div style="font-size: 12px; color: var(--color-gray);">
            <strong>ABN:</strong> Certified Australian Business
          </div>
        </div>

        <!-- Core Services Links (SEO Internal Links) -->
        <div>
          <h4 class="footer-title">Services</h4>
          <ul class="footer-links">
            <li><a href="<?php echo $route('vehicle-wraps-sydney'); ?>">Vehicle Wraps Sydney</a></li>
            <li><a href="<?php echo $route('signage-sydney'); ?>">Business Signage Sydney</a></li>
            <li><a href="<?php echo $route('digital-printing-sydney'); ?>">Digital Printing Sydney</a></li>
            <li><a href="<?php echo $route('print-display-sydney'); ?>">Print &amp; Display Sydney</a></li>
            <li><a href="<?php echo $route('products'); ?>">All Products Range</a></li>
          </ul>
        </div>

        <!-- Company Links -->
        <div>
          <h4 class="footer-title">Company</h4>
          <ul class="footer-links">
            <li><a href="<?php echo $route(''); ?>">Home</a></li>
            <li><a href="<?php echo $route('about'); ?>">About Us</a></li>
            <li><a href="<?php echo $route('contact'); ?>">Contact &amp; Quotes</a></li>
            <li><a href="<?php echo $route('contact?subject=Installation+Inquiry'); ?>">Installation Services</a></li>
          </ul>
        </div>

        <!-- Contact/Locations -->
        <div>
          <h4 class="footer-title">Sydney Studio</h4>
          <ul class="footer-links">
            <li><strong>Phone:</strong> <a href="tel:+61449987411" style="color:inherit;text-decoration:none;"><?php echo $escape($contact['extra']['phone'] ?? '+61 449 987 411'); ?></a></li>
            <li><strong>Email:</strong> <a href="mailto:<?php echo $escape($contact['extra']['email'] ?? 'info@printsignwrap.com.au'); ?>" style="color:inherit;text-decoration:none;"><?php echo $escape($contact['extra']['email'] ?? 'info@printsignwrap.com.au'); ?></a></li>
            <li><strong>Studio:</strong> <a href="https://maps.google.com/?q=74A+Belmore+Road+North,+Riverwood+NSW+2210" target="_blank" rel="noopener" style="color:inherit;text-decoration:none;"><?php echo $escape($contact['extra']['studioAddress'] ?? '74A Belmore Road North, Riverwood NSW 2210'); ?></a></li>
            <li><strong>Hours:</strong> <?php echo $escape($contact['extra']['hoursTime'] ?? 'Mon – Fri · 8:30am – 5:30pm'); ?></li>
          </ul>
        </div>
      </div>

      <!-- Sydney Service & Installation Areas (Local SEO Signal) -->
      <div style="border-top: 1px solid var(--color-border); padding: 24px 0; margin-bottom: 20px; font-size: 12px; color: var(--color-gray); line-height: 1.8;">
        <strong style="color: var(--color-dark); display: block; margin-bottom: 6px;">Greater Sydney Service &amp; Installation Coverage:</strong>
        Sydney CBD &bull; Parramatta &bull; Alexandria &bull; Riverwood &bull; Bankstown &bull; Silverwater &bull; North Sydney &bull; Macquarie Park &bull; Blacktown &bull; Penrith &bull; Liverpool &bull; Campbelltown &bull; Castle Hill &bull; Mascot &bull; Brookvale &bull; Chatswood &bull; Ryde &bull; Sutherland Shire &bull; Canterbury &bull; Marrickville &bull; Botany &bull; Wetherill Park
      </div>

      <!-- Footer Bottom -->
      <div class="footer-bottom">
        <span>&copy; <?php echo date('Y'); ?> PrintSignWrap. All Rights Reserved. 74A Belmore Road North, Riverwood NSW 2210.</span>
        <div class="footer-bottom-links">
          <a href="<?php echo $route(''); ?>">Privacy Policy</a>
          <a href="<?php echo $route(''); ?>">Terms of Service</a>
          <a href="<?php echo $route('sitemap.xml'); ?>" target="_blank">Sitemap</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="<?php echo $route($appJsFile); ?>"></script>
</body>
</html>
