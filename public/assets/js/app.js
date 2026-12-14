document.addEventListener('DOMContentLoaded', () => {
  // Mobile Hamburger Navigation Menu Toggle
  const hamburger = document.getElementById('hamburger');
  const header = document.querySelector('.header');
  const navLinks = document.querySelectorAll('.nav-link');

  if (hamburger && header) {
    hamburger.addEventListener('click', () => {
      header.classList.toggle('mobile-nav-active');
      
      // Animate hamburger to X shape
      const spans = hamburger.querySelectorAll('span');
      if (header.classList.contains('mobile-nav-active')) {
        spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
        spans[1].style.opacity = '0';
        spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
      } else {
        spans[0].style.transform = 'none';
        spans[1].style.opacity = '1';
        spans[2].style.transform = 'none';
      }
    });
  }

  // Close mobile navigation menu on link click
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      if (header.classList.contains('mobile-nav-active')) {
        header.classList.remove('mobile-nav-active');
        const spans = hamburger.querySelectorAll('span');
        spans[0].style.transform = 'none';
        spans[1].style.opacity = '1';
        spans[2].style.transform = 'none';
      }
    });
  });

  // Hero Section Carousel Interactivity (Auto-sliding & click transitions)
  const dots = document.querySelectorAll('.hero-image-wrapper .dot');
  const heroImage = document.getElementById('hero-img');
  const heroWrapper = document.getElementById('hero-image-slider');
  
  let heroImages = [
    'assets/images/hero_van_wrap.png',
    'assets/images/fav_vehicle_wrap.png'
  ];
  let sliderInterval = 5;

  if (heroWrapper) {
    if (heroWrapper.getAttribute('data-images')) {
      const customImages = heroWrapper.getAttribute('data-images').split(',').map(s => s.trim()).filter(Boolean);
      if (customImages.length > 0) {
        heroImages = customImages;
      }
    }
    if (heroWrapper.getAttribute('data-interval')) {
      sliderInterval = parseInt(heroWrapper.getAttribute('data-interval'), 10);
    }
  }

  let currentSlide = 0;
  let autoSlideTimer = null;

  function showSlide(index) {
    currentSlide = index;
    dots.forEach(d => d.classList.remove('active'));
    if (dots[index]) {
      dots[index].classList.add('active');
    }
    
    if (heroImage && heroImages[index]) {
      heroImage.style.opacity = '0.5';
      setTimeout(() => {
        heroImage.src = heroImages[index];
        heroImage.style.opacity = '1';
      }, 150);
    }
  }

  function startAutoSlide() {
    if (sliderInterval > 0 && heroImages.length > 1) {
      autoSlideTimer = setInterval(() => {
        let nextSlide = (currentSlide + 1) % heroImages.length;
        showSlide(nextSlide);
      }, sliderInterval * 1000);
    }
  }

  function resetAutoSlide() {
    if (autoSlideTimer) {
      clearInterval(autoSlideTimer);
    }
    startAutoSlide();
  }

  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      showSlide(index);
      resetAutoSlide();
    });
  });

  // Start auto slide on page load
  startAutoSlide();

  // Navigation Active Link Highlighting on Scroll
  const sections = document.querySelectorAll('section, header');
  
  window.addEventListener('scroll', () => {
    let current = '';
    
    sections.forEach(section => {
      const sectionTop = section.offsetTop;
      const sectionHeight = section.clientHeight;
      if (pageYOffset >= (sectionTop - 150)) {
        current = section.getAttribute('id') || '';
      }
    });

    navLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href').slice(1) === current) {
        link.classList.add('active');
      }
    });
  });

  // --- Catalog Page Filter Tabs ---
  const filterPills = document.querySelectorAll('.filter-pill');
  const catalogCategories = document.querySelectorAll('.catalog-category');

  if (filterPills.length > 0) {
    filterPills.forEach(pill => {
      pill.addEventListener('click', () => {
        // Toggle active status on pills
        filterPills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');

        const filterValue = pill.getAttribute('data-filter');

        catalogCategories.forEach(category => {
          const categoryValue = category.getAttribute('data-category');
          if (filterValue === 'all' || filterValue === categoryValue) {
            category.classList.remove('hidden');
          } else {
            category.classList.add('hidden');
          }
        });
      });
    });
  }

  // --- FAQ Accordion Toggles ---
  const faqHeaders = document.querySelectorAll('.faq-header');

  if (faqHeaders.length > 0) {
    faqHeaders.forEach(header => {
      header.addEventListener('click', () => {
        const item = header.parentElement;
        const isActive = item.classList.contains('active');

        // Close all open items
        document.querySelectorAll('.faq-item').forEach(i => {
          i.classList.remove('active');
        });

        // Toggle clicked item
        if (!isActive) {
          item.classList.add('active');
        }
      });
    });
  }

  // --- Contact Brief Form Handler ---
  const briefForm = document.getElementById('project-brief-form');
  const briefFormContainer = document.getElementById('brief-form-container');

  if (briefForm && briefFormContainer) {
    briefForm.addEventListener('submit', (e) => {
      e.preventDefault();
      
      const userName = document.getElementById('user-name').value;
      const userEmail = document.getElementById('user-email').value;

      // Show success confirmation inside the card container
      briefFormContainer.innerHTML = `
        <div style="text-align: center; padding: 40px 10px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
          <div style="width: 64px; height: 64px; background-color: #D1FAE5; color: #10B981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 32px; font-weight: bold;">
            ✓
          </div>
          <h2 style="font-size: 24px; font-weight: 800; color: var(--color-dark); margin-bottom: 12px;">Brief Sent Successfully!</h2>
          <p style="font-size: 14px; color: var(--color-gray); max-width: 320px; line-height: 1.6; margin-bottom: 24px;">
            Thank you, <strong>${userName}</strong>. We've received your project details and will review them. Our team will get back to you at <strong>${userEmail}</strong> within one business day with a fixed quote.
          </p>
          <button onclick="window.location.reload()" class="btn btn-secondary" style="font-size: 12px; padding: 10px 20px;">Send another brief</button>
        </div>
      `;
    });
  }
});
