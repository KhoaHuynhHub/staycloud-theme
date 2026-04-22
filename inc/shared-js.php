<?php
/**
 * Shared JS — Mobile menu + IntersectionObserver + syncFooterLogo
 * KHÔNG chứa: navigateTo(), showBlogPage(), buildDpFooter(), showPricingPage()
 * Các hàm đó chỉ dùng trong H1 (staycloud-landing.php)
 */
$_logo_url = '';
$_logo_id  = get_theme_mod( 'custom_logo' );
if ( $_logo_id ) $_logo_url = wp_get_attachment_image_url( $_logo_id, 'full' );

function _sc_global_js( $key, $default ) {
    if ( ! function_exists( 'get_field' ) ) return $default;
    $val = get_field( $key, 'option' );
    if ( $val !== null && $val !== '' && $val !== false ) return $val;
    $front_id = get_option( 'page_on_front' );
    if ( $front_id ) {
        $val = get_field( $key, $front_id );
        if ( $val !== null && $val !== '' && $val !== false ) return $val;
    }
    return $default;
}
?>
<script>
/* SC_DATA — PHP → JS bridge (H2 version, dùng sc_opt fallback) */
var SC_DATA = {
    logo:          "<?php echo esc_js( $_logo_url ); ?>",
    hotline:       "<?php echo esc_js( _sc_global_js( 'sc_hotline',       '0919 601 909' ) ); ?>",
    hotlineHref:   "<?php echo esc_js( _sc_global_js( 'sc_hotline_href',  '0919601909' ) ); ?>",
    email:         "<?php echo esc_js( _sc_global_js( 'sc_email',         'support@staycloud.vn' ) ); ?>",
    address:       "<?php echo esc_js( _sc_global_js( 'sc_address',       'Tầng 10, Saigon Trade Center, 37 Tôn Đức Thắng, Q.1, TP.HCM' ) ); ?>",
    zaloUrl:       "<?php echo esc_js( _sc_global_js( 'sc_zalo_url',      'https://zalo.me/0919601909' ) ); ?>",
    messengerUrl:  "<?php echo esc_js( _sc_global_js( 'sc_messenger_url', 'https://m.me/' ) ); ?>",
    priceBasic:    "<?php echo esc_js( _sc_global_js( 'sc_price_basic',   '199.000' ) ); ?>",
    pricePro:      "<?php echo esc_js( _sc_global_js( 'sc_price_pro',     '399.000' ) ); ?>",
    pricePremium:  "<?php echo esc_js( _sc_global_js( 'sc_price_premium', '799.000' ) ); ?>",
    mst:           "<?php echo esc_js( _sc_global_js( 'sc_mst',           '0123456789' ) ); ?>",
    copyrightYear: "<?php echo esc_js( _sc_global_js( 'sc_copyright_year', date( 'Y' ) ) ); ?>",
    homeUrl:       "<?php echo esc_js( home_url( '/' ) ); ?>",
    mediaBase:     "<?php echo esc_js( content_url( 'uploads' ) ); ?>",
};
</script>
<script>
  // ─── Mobile Menu ─────────────────────────────────────────
  const hamburgerBtn = document.getElementById('hamburger-btn');
  const mobileMenu   = document.getElementById('mobile-menu');

  function closeMobileMenu() {
    hamburgerBtn.classList.remove('open');
    mobileMenu.classList.remove('open');
    document.body.style.overflow = '';
  }

  hamburgerBtn.addEventListener('click', () => {
    const isOpen = mobileMenu.classList.contains('open');
    if (isOpen) {
      closeMobileMenu();
    } else {
      hamburgerBtn.classList.add('open');
      mobileMenu.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
  });

  function toggleMobileDropdown(id) {
    const item = document.getElementById(id);
    const isExpanded = item.classList.contains('expanded');
    document.querySelectorAll('.mobile-nav-item.expanded').forEach(el => el.classList.remove('expanded'));
    if (!isExpanded) item.classList.add('expanded');
  }

  // ─── IntersectionObserver reveal ─────────────────────────
  document.addEventListener('DOMContentLoaded', () => {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach((e, i) => {
        if (e.isIntersecting) {
          setTimeout(() => e.target.classList.add('visible'), i * 55);
          obs.unobserve(e.target);
        }
      });
    }, { threshold: 0.08 });
    document.querySelectorAll('.reveal').forEach(el => obs.observe(el));
  });

  // ─── Sticky Nav shadow ────────────────────────────────────
  window.addEventListener('scroll', () => {
    const nav = document.getElementById('main-nav');
    if (nav) nav.classList.toggle('scrolled', window.scrollY > 20);
  }, { passive: true });

  // ─── Sync footer logo từ nav-logo-img ────────────────────
  (function syncFooterLogo() {
    function doSync() {
      var scLogo = (typeof SC_DATA !== 'undefined' && SC_DATA.logo) ? SC_DATA.logo : '';
      var navImg = document.getElementById('nav-logo-img');
      var src = scLogo || ((navImg || {}).src) || '';
      if (!src) return;
      if (scLogo && navImg) navImg.src = scLogo;
      var staticLogo = document.getElementById('footer-logo-img');
      if (staticLogo) staticLogo.src = src;
      document.querySelectorAll('.dp-footer-logo-img').forEach(function(el) { el.src = src; });
    }
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', doSync);
    } else {
      doSync();
    }
  })();
</script>
