(function() {
  "use strict";


  function toggleScrolled() {
    const selectBody = document.querySelector('body');
    const selectHeader = document.querySelector('#header');
    if (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top')) return;
    window.scrollY > 100 ? selectBody.classList.add('scrolled') : selectBody.classList.remove('scrolled');
  }

  document.addEventListener('scroll', toggleScrolled);
  window.addEventListener('load', toggleScrolled);

  /**
   * Mobile nav toggle
   */
  const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

  function mobileNavToogle() {
    document.querySelector('body').classList.toggle('mobile-nav-active');
    mobileNavToggleBtn.classList.toggle('bi-list');
    mobileNavToggleBtn.classList.toggle('bi-x');
  }
  if (mobileNavToggleBtn) {
    mobileNavToggleBtn.addEventListener('click', mobileNavToogle);
  }

  /**
   * Hide mobile nav on same-page/hash links
   */
  document.querySelectorAll('#navmenu a').forEach(navmenu => {
    navmenu.addEventListener('click', () => {
      if (document.querySelector('.mobile-nav-active')) {
        mobileNavToogle();
      }
    });

  });

  /**
   * Toggle mobile nav dropdowns
   */
  document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
    navmenu.addEventListener('click', function(e) {
      e.preventDefault();
      this.parentNode.classList.toggle('active');
      this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
      e.stopImmediatePropagation();
    });
  });

  /**
   * Scroll top button
   */
  let scrollTop = document.querySelector('.scroll-top');

  function toggleScrollTop() {
    if (scrollTop) {
      window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
    }
  }
  scrollTop.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  window.addEventListener('load', toggleScrollTop);
  document.addEventListener('scroll', toggleScrollTop);

  /**
   * Animation on scroll function and init
   */
  function aosInit() {
    AOS.init({
      duration: 600,
      easing: 'ease-in-out',
      once: true,
      mirror: false
    });
  }
  window.addEventListener('load', aosInit);

  /**
   * Initiate glightbox
   */
  const glightbox = GLightbox({
    selector: '.glightbox'
  });

  /**
   * Init swiper sliders
   */
  function initSwiper() {
    document.querySelectorAll(".init-swiper").forEach(function(swiperElement) {
      let config = JSON.parse(
        swiperElement.querySelector(".swiper-config").innerHTML.trim()
      );

      if (swiperElement.classList.contains("swiper-tab")) {
        initSwiperWithCustomPagination(swiperElement, config);
      } else {
        new Swiper(swiperElement, config);
      }
    });
  }

  window.addEventListener("load", initSwiper);

  /**
   * Initiate Pure Counter
   */
  new PureCounter();

  /**
   * Frequently Asked Questions Toggle
   */
  document.querySelectorAll('.faq-item h3, .faq-item .faq-toggle').forEach((faqItem) => {
    faqItem.addEventListener('click', () => {
      faqItem.parentNode.classList.toggle('faq-active');
    });
  });

  /**
   * Correct scrolling position upon page load for URLs containing hash links.
   */
  window.addEventListener('load', function(e) {
    if (window.location.hash) {
      if (document.querySelector(window.location.hash)) {
        setTimeout(() => {
          let section = document.querySelector(window.location.hash);
          let scrollMarginTop = getComputedStyle(section).scrollMarginTop;
          window.scrollTo({
            top: section.offsetTop - parseInt(scrollMarginTop),
            behavior: 'smooth'
          });
        }, 100);
      }
    }
  });

  /**
   * Navmenu Scrollspy
   */
  let navmenulinks = document.querySelectorAll('.navmenu a');

  function navmenuScrollspy() {
    navmenulinks.forEach(navmenulink => {
      if (!navmenulink.hash) return;
      let section = document.querySelector(navmenulink.hash);
      if (!section) return;
      let position = window.scrollY + 200;
      if (position >= section.offsetTop && position <= (section.offsetTop + section.offsetHeight)) {
        document.querySelectorAll('.navmenu a.active').forEach(link => link.classList.remove('active'));
        navmenulink.classList.add('active');
      } else {
        navmenulink.classList.remove('active');
      }
    })
  }
  window.addEventListener('load', navmenuScrollspy);
  document.addEventListener('scroll', navmenuScrollspy);

  /**
   * Theme switch via URL param (?theme=warm|neon)
   */
  const themeParam = new URLSearchParams(window.location.search).get('theme');
  if (themeParam === 'warm' || themeParam === 'neon') {
    document.documentElement.setAttribute('data-theme', themeParam);
  }

  /**
   * Hero badge typing effect
   */
  const badgeText = document.querySelector('.company-badge .badge-text');
  if (badgeText) {
    const fullText = badgeText.getAttribute('data-badge-text') || badgeText.textContent.trim();
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion) {
      badgeText.textContent = fullText;
    } else {
      let index = 0;
      badgeText.textContent = '';
      badgeText.parentElement.classList.add('is-typing');

      const timer = window.setInterval(() => {
        index += 1;
        badgeText.textContent = fullText.slice(0, index);
        if (index >= fullText.length) {
          window.clearInterval(timer);
          badgeText.parentElement.classList.remove('is-typing');
        }
      }, 40);
    }
  }

  /**
   * Staggered reveal for cards
   */
  const staggerGroups = document.querySelectorAll('.stagger-group');
  const staggerObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const items = entry.target.querySelectorAll('.stagger-item');
        items.forEach((item, index) => {
          item.style.setProperty('--stagger-delay', `${index * 90}ms`);
          item.classList.add('is-visible');
        });
        staggerObserver.unobserve(entry.target);
      });
    },
    { threshold: 0.2 }
  );

  staggerGroups.forEach((group) => staggerObserver.observe(group));

  /**
   * Hero gradient + image parallax
   */
  const hero = document.querySelector('.hero');
  const heroContent = document.querySelector('.hero .hero-content');
  const heroImage = document.querySelector('.hero .hero-image img');
  const heroImageWrap = document.querySelector('.hero .hero-image');
  let heroRaf = null;

  function updateHeroVars(event) {
    if (!hero) return;
    const rect = hero.getBoundingClientRect();
    const x = Math.min(Math.max(event.clientX - rect.left, 0), rect.width);
    const y = Math.min(Math.max(event.clientY - rect.top, 0), rect.height);
    const xPercent = ((x / rect.width) * 100).toFixed(2);
    const yPercent = ((y / rect.height) * 100).toFixed(2);

    hero.style.setProperty('--cursor-x', `${xPercent}%`);
    hero.style.setProperty('--cursor-y', `${yPercent}%`);

    if (heroContent) {
      heroContent.style.setProperty('--panel-x', `${xPercent}%`);
      heroContent.style.setProperty('--panel-y', `${yPercent}%`);
    }

    if (heroImageWrap) {
      heroImageWrap.style.setProperty('--panel-x', `${xPercent}%`);
      heroImageWrap.style.setProperty('--panel-y', `${yPercent}%`);
    }

    if (heroImage) {
      const tiltX = ((xPercent - 50) / 12).toFixed(2);
      const tiltY = ((yPercent - 50) / 12).toFixed(2);
      heroImage.style.setProperty('--hero-tilt-x', `${tiltX}px`);
      heroImage.style.setProperty('--hero-tilt-y', `${tiltY}px`);
    }
  }

  if (hero) {
    hero.addEventListener('mousemove', (event) => {
      if (heroRaf) return;
      heroRaf = window.requestAnimationFrame(() => {
        updateHeroVars(event);
        heroRaf = null;
      });
    });

    hero.addEventListener('mouseleave', () => {
      hero.style.removeProperty('--cursor-x');
      hero.style.removeProperty('--cursor-y');
      if (heroContent) {
        heroContent.style.removeProperty('--panel-x');
        heroContent.style.removeProperty('--panel-y');
      }
      if (heroImageWrap) {
        heroImageWrap.style.removeProperty('--panel-x');
        heroImageWrap.style.removeProperty('--panel-y');
      }
      if (heroImage) {
        heroImage.style.removeProperty('--hero-tilt-x');
        heroImage.style.removeProperty('--hero-tilt-y');
      }
    });
  }

})();