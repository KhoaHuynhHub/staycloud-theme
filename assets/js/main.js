/**
 * StayCloud – Main JavaScript
 * UI interactions only (mobile menu, scroll reveal, nav scroll, pricing toggle)
 * SPA routing removed — each section is now a real WordPress page/template.
 *
 * @package StayCloud
 * @version 2.0.0
 */

/* ─────────────────────────────────────────
   1. MOBILE MENU
───────────────────────────────────────── */
(function () {
  const hamburgerBtn = document.getElementById('hamburger-btn');
  const mobileMenu   = document.getElementById('mobile-menu');

  if (!hamburgerBtn || !mobileMenu) return;

  function closeMobileMenu() {
    hamburgerBtn.classList.remove('open');
    mobileMenu.classList.remove('open');
    hamburgerBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  // Make closeMobileMenu globally accessible so inline onclick="" can call it.
  window.closeMobileMenu = closeMobileMenu;

  hamburgerBtn.addEventListener('click', function () {
    var isOpen = mobileMenu.classList.contains('open');
    if (isOpen) {
      closeMobileMenu();
    } else {
      hamburgerBtn.classList.add('open');
      mobileMenu.classList.add('open');
      hamburgerBtn.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    }
  });

  // Close menu when clicking outside
  document.addEventListener('click', function (e) {
    if (
      mobileMenu.classList.contains('open') &&
      !mobileMenu.contains(e.target) &&
      !hamburgerBtn.contains(e.target)
    ) {
      closeMobileMenu();
    }
  });

  // Close on ESC
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && mobileMenu.classList.contains('open')) {
      closeMobileMenu();
    }
  });
})();

/* ─────────────────────────────────────────
   2. MOBILE DROPDOWN ACCORDION
───────────────────────────────────────── */
window.toggleMobileDropdown = function (id) {
  var item = document.getElementById(id);
  if (!item) return;

  var isExpanded = item.classList.contains('expanded');
  var btn = item.querySelector('.mobile-nav-link[aria-expanded]');

  // Collapse all open items
  document.querySelectorAll('.mobile-nav-item.expanded').forEach(function (el) {
    el.classList.remove('expanded');
    var b = el.querySelector('.mobile-nav-link[aria-expanded]');
    if (b) b.setAttribute('aria-expanded', 'false');
  });

  // Expand clicked item if it was closed
  if (!isExpanded) {
    item.classList.add('expanded');
    if (btn) btn.setAttribute('aria-expanded', 'true');
  }
};

/* ─────────────────────────────────────────
   3. NAVIGATION SCROLL EFFECT
───────────────────────────────────────── */
(function () {
  var nav = document.getElementById('main-nav');
  if (!nav) return;

  function updateNav() {
    if (window.scrollY > 20) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
  }

  window.addEventListener('scroll', updateNav, { passive: true });
  updateNav();
})();

/* ─────────────────────────────────────────
   4. SCROLL REVEAL (IntersectionObserver)
───────────────────────────────────────── */
(function () {
  if (!('IntersectionObserver' in window)) {
    // Fallback: make all reveal elements visible immediately
    document.querySelectorAll('.reveal').forEach(function (el) {
      el.classList.add('visible');
    });
    return;
  }

  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry, i) {
        if (entry.isIntersecting) {
          setTimeout(function () {
            entry.target.classList.add('visible');
          }, i * 55);
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.08 }
  );

  document.querySelectorAll('.reveal').forEach(function (el) {
    observer.observe(el);
  });
})();

/* ─────────────────────────────────────────
   5. PRICING PAGE – BILLING TOGGLE
   (only active when on the pricing page)
───────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
  var tog = document.getElementById('billing-toggle');
  if (!tog) return;

  tog.addEventListener('change', function () {
    var yearly = tog.checked;

    document.querySelectorAll('.pricing-amount[data-monthly]').forEach(function (el) {
      var monthly = parseInt(el.dataset.monthly, 10);
      var annualMonthly = Math.round((monthly * 10) / 12 / 1000) * 1000;
      el.textContent = (yearly ? annualMonthly : monthly).toLocaleString('vi-VN');
    });

    var labelMonthly = document.getElementById('billing-label-monthly');
    var labelYearly  = document.getElementById('billing-label-yearly');
    if (labelMonthly) labelMonthly.classList.toggle('active', !yearly);
    if (labelYearly)  labelYearly.classList.toggle('active', yearly);
  });
});

/* ─────────────────────────────────────────
   6. FAQ ACCORDION
   (works on any page containing .pfaq-item)
───────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.pfaq-item').forEach(function (item) {
    var btn = item.querySelector('.pfaq-q');
    if (!btn) return;

    btn.addEventListener('click', function () {
      var isOpen = item.classList.contains('open');
      // Close all
      document.querySelectorAll('.pfaq-item.open').forEach(function (x) {
        x.classList.remove('open');
      });
      // Open clicked if it was closed
      if (!isOpen) {
        item.classList.add('open');
      }
    });
  });
});

/* ─────────────────────────────────────────
   7. REGISTRATION FORM – SUCCESS FEEDBACK
───────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
  var regForm = document.querySelector('.reg-form-card form');
  if (!regForm) return;

  regForm.addEventListener('submit', function (e) {
    e.preventDefault();
    var btn = regForm.querySelector('.reg-submit-btn');
    if (!btn) return;

    btn.textContent = 'Đang gửi...';
    btn.disabled = true;

    // Simulated async submit — replace with real fetch/AJAX when backend is ready
    setTimeout(function () {
      btn.textContent = 'Đăng ký thành công!';
      btn.style.background = 'linear-gradient(135deg,#059669,#047857)';
      regForm.reset();

      setTimeout(function () {
        btn.textContent = 'Đăng ký dùng thử ngay';
        btn.style.background = '';
        btn.disabled = false;
      }, 3000);
    }, 1200);
  });
});

/* ─────────────────────────────────────────
   8. CONTACT FORM – BASIC VALIDATION FEEDBACK
───────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
  var contactForm = document.querySelector('.contact-form-section form');
  if (!contactForm) return;

  contactForm.addEventListener('submit', function (e) {
    e.preventDefault();
    var btn = contactForm.querySelector('.contact-submit-btn');
    if (!btn) return;

    btn.textContent = 'Đang gửi...';
    btn.disabled = true;

    setTimeout(function () {
      btn.textContent = 'Gửi thành công!';
      btn.style.background = 'linear-gradient(135deg,#059669,#047857)';
      contactForm.reset();

      setTimeout(function () {
        btn.textContent = 'Gửi liên hệ';
        btn.style.background = '';
        btn.disabled = false;
      }, 3000);
    }, 1000);
  });
});
