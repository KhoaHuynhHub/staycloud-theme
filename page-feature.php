<?php
/**
 * Template Name: StayCloud Feature
 * Description: Template dùng chung cho 7 trang tính năng – H2 Full CMS Mode
 *
 * @package StayCloud
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$title       = sc_f( 'sc_feat_title',       get_the_title() );
$subtitle    = sc_f( 'sc_feat_subtitle',    '' );
$cta_text    = sc_f( 'sc_feat_cta_text',    'Bắt đầu dùng thử miễn phí ngay hôm nay.' );
$support_img = sc_f( 'sc_feat_support_img', '' );
$hotline     = sc_opt( 'sc_hotline',        '0919 601 909' );
$hotline_h   = sc_opt( 'sc_hotline_href',   '0919601909' );

// ACF Pro: Repeater fields
$focuses = array();
if ( function_exists( 'have_rows' ) && have_rows( 'sc_feat_focuses' ) ) {
    while ( have_rows( 'sc_feat_focuses' ) ) {
        the_row();
        $focuses[] = array(
            'focus_title' => get_sub_field( 'focus_title' ) ?: '',
            'focus_desc'  => get_sub_field( 'focus_desc' )  ?: '',
        );
    }
}

$pains = array();
if ( function_exists( 'have_rows' ) && have_rows( 'sc_feat_pains' ) ) {
    while ( have_rows( 'sc_feat_pains' ) ) {
        the_row();
        $pains[] = array(
            'pain_title'    => get_sub_field( 'pain_title' )    ?: '',
            'pain_desc'     => get_sub_field( 'pain_desc' )     ?: '',
            'pain_solution' => get_sub_field( 'pain_solution' ) ?: '',
            'pain_image'    => get_sub_field( 'pain_image' )    ?: '',
        );
    }
}

$supports = array();
if ( function_exists( 'have_rows' ) && have_rows( 'sc_feat_supports' ) ) {
    while ( have_rows( 'sc_feat_supports' ) ) {
        the_row();
        $supports[] = array( 'support' => get_sub_field( 'support' ) ?: '' );
    }
}

$benefits = array();
if ( function_exists( 'have_rows' ) && have_rows( 'sc_feat_benefits' ) ) {
    while ( have_rows( 'sc_feat_benefits' ) ) {
        the_row();
        $benefits[] = array( 'benefit' => get_sub_field( 'benefit' ) ?: '' );
    }
}

// Hero background: tìm ảnh pain[0] hoặc dùng SCF hero img
$hero_bg_img = ! empty( $pains[0]['pain_image'] ) ? $pains[0]['pain_image'] : '';
$hero_style  = $hero_bg_img
    ? "background: linear-gradient(to right, rgba(5,15,40,0.96) 0%, rgba(5,15,40,0.92) 32%, rgba(5,15,40,0.55) 55%, rgba(5,15,40,0.08) 72%, rgba(5,15,40,0.0) 85%), url('" . esc_url( $hero_bg_img ) . "') center/cover no-repeat;"
    : '';

$card_colors = array(
    array( 'bg' => 'rgba(100,210,230,0.25)', 'stroke' => 'var(--sky)' ),
    array( 'bg' => 'rgba(240,160,20,0.2)',   'stroke' => '#D4880A' ),
    array( 'bg' => 'rgba(180,140,240,0.22)', 'stroke' => '#7C3AED' ),
    array( 'bg' => 'rgba(80,200,130,0.2)',   'stroke' => '#059669' ),
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo esc_html( $title ); ?> – StayCloud</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,400&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
  <?php get_template_part( 'inc/shared-css' ); ?>
</head>
<body>
<?php wp_body_open(); ?>

<?php get_template_part( 'inc/shared-nav' ); ?>

<main style="padding-top:72px;">

  <!-- ── Hero Banner ── -->
  <div class="dp-hero" style="<?php echo esc_attr( $hero_style ); ?>">
    <div class="dp-hero-inner" style="padding-left: clamp(1rem, 3vw, 3rem);">
      <div>
        <h1 class="dp-hero-title">Phần mềm quản lý</h1>
        <h1 class="dp-hero-title"><?php echo esc_html( $title ); ?></h1>
        <?php if ( $subtitle ) : ?>
          <p class="dp-hero-sub"><?php echo esc_html( $subtitle ); ?></p>
        <?php endif; ?>
        <div class="dp-hero-cta">
          <a href="<?php echo esc_url( sc_page_url( 'dang-ky' ) ); ?>" class="btn-white" style="border-radius:999px;font-size:1rem;padding:1rem 2.4rem;">Dùng thử miễn phí</a>
          <a href="tel:<?php echo esc_attr( $hotline_h ); ?>" class="btn-ghost btn-ghost-white" style="border-radius:999px;font-size:1rem;padding:1rem 2.4rem;display:inline-flex;align-items:center;justify-content:center;gap:0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            Hotline: <?php echo esc_html( $hotline ); ?>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- ── 4 Overview Cards ── -->
  <?php if ( ! empty( $focuses ) ) : ?>
  <div class="dp-overview">
    <div class="dp-overview-inner">
      <h2 class="dp-section-title">Quản lý &amp; vận hành tự động</h2>
      <div class="dp-cards-4">
        <?php foreach ( $focuses as $i => $f ) :
            $c = $card_colors[ $i % 4 ];
        ?>
          <div class="dp-card reveal">
            <div class="dp-card-icon" style="background:<?php echo esc_attr( $c['bg'] ); ?>;">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="<?php echo esc_attr( $c['stroke'] ); ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <div class="dp-card-title"><?php echo esc_html( $f['focus_title'] ); ?></div>
            <div class="dp-card-desc"><?php echo esc_html( $f['focus_desc'] ); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- ── 4 Pain Sections (alternating) ── -->
  <?php foreach ( $pains as $i => $pain ) :
      $is_reverse = ( $i % 2 === 1 );
      $alt_bg     = $is_reverse ? 'alt-bg' : '';
      $support    = ! empty( $supports[ $i ]['support'] ) ? $supports[ $i ]['support'] : '';
  ?>
  <div class="dp-feature-section <?php echo esc_attr( $alt_bg ); ?>">
    <div class="dp-feature-inner <?php echo $is_reverse ? 'reverse' : ''; ?>">
      <div class="dp-feature-text reveal">
        <div class="dp-feature-label">Bài toán <?php echo $i + 1; ?></div>
        <h3 class="dp-feature-title"><?php echo esc_html( $pain['pain_title'] ); ?></h3>
        <p class="dp-feature-desc"><?php echo esc_html( $pain['pain_desc'] ); ?></p>
        <?php if ( $pain['pain_solution'] ) : ?>
          <div class="dp-feature-list">
            <div class="dp-feature-list-item">
              <div class="dot"></div>
              <span><?php echo esc_html( $pain['pain_solution'] ); ?></span>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <div class="dp-feature-img reveal">
        <?php if ( ! empty( $pain['pain_image'] ) ) : ?>
          <img src="<?php echo esc_url( $pain['pain_image'] ); ?>"
               alt="<?php echo esc_attr( $pain['pain_title'] ); ?>"
               style="width:100%;border-radius:12px;box-shadow:0 12px 40px rgba(0,0,0,0.15);"
               loading="lazy">
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endforeach; ?>

  <!-- ── Support Section ── -->
  <div class="dp-support-section">
    <div class="dp-support-inner">
      <div class="dp-support-heading reveal">
        <h2>Đội ngũ chăm sóc khách hàng<br>đồng hành cùng bạn</h2>
        <p>Quản lý dễ dàng – Vận hành hiệu quả – Dữ liệu minh bạch.</p>
      </div>
      <div class="dp-support-body">
        <?php
        $img_src = $support_img ?: content_url( 'uploads/2026/04/tu-van-scaled.jpg' );
        ?>
        <img src="<?php echo esc_url( $img_src ); ?>"
             alt="Hỗ trợ tận tâm mọi lúc mọi nơi"
             style="width:100%;max-width:360px;height:380px;object-fit:cover;border-radius:16px;align-self:center;"
             loading="lazy">
        <div class="dp-support-checklist">
          <?php foreach ( $supports as $s ) : ?>
            <div class="dp-support-check-item reveal">
              <div class="dp-check-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M5 13l4 4L19 7"/>
                </svg>
              </div>
              <span><?php echo esc_html( $s['support'] ); ?></span>
            </div>
          <?php endforeach; ?>
          <?php foreach ( $benefits as $b ) : ?>
            <div class="dp-support-check-item reveal">
              <div class="dp-check-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M5 13l4 4L19 7"/>
                </svg>
              </div>
              <span><?php echo esc_html( $b['benefit'] ); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- ── CTA Banner ── -->
  <div class="dp-cta-banner">
    <div class="dp-cta-inner">
      <h2 class="dp-cta-title">Đơn giản hóa quản lý &amp; vận hành cùng StayCloud</h2>
      <p class="dp-cta-sub"><?php echo esc_html( $cta_text ); ?></p>
      <div class="dp-cta-btns">
        <a href="tel:<?php echo esc_attr( $hotline_h ); ?>" class="btn-primary"
           style="font-size:0.95rem;padding:0.9rem 2rem;display:inline-flex;align-items:center;justify-content:center;gap:0.5rem;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
          </svg>
          <?php echo esc_html( $hotline ); ?>
        </a>
        <a href="<?php echo esc_url( sc_page_url( 'bang-gia' ) ); ?>" class="btn-ghost btn-ghost-white"
           style="font-size:0.95rem;padding:0.9rem 2rem;">Bảng giá →</a>
      </div>
    </div>
  </div>

</main>

<?php get_template_part( 'inc/shared-footer' ); ?>
<?php get_template_part( 'inc/shared-js' ); ?>

<?php
ob_start();
wp_footer();
$wf = ob_get_clean();
$wf = preg_replace( '/<link[^>]*rel=[\'"]stylesheet[\'"][^>]*>/i', '', $wf );
echo $wf;
?>
</body>
</html>
