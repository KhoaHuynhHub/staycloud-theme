<?php
/**
 * Template Name: StayCloud Home
 * Description: Trang chủ – H2 Full CMS Mode – layout giống hệt H1
 *
 * @package StayCloud
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

// ── Fields ──────────────────────────────────────────────────────
// Hero section — hardcoded, không quản lý bằng ACF
$hero_title    = 'Phần mềm quản lý lưu trú';
$hero_subtitle = 'Giải pháp công nghệ dành cho nhà trọ, homestay, căn hộ dịch vụ, ký túc xá mini. Quản lý phòng, hợp đồng, thu chi, điện nước và đặc biệt là quản lý cư trú – tạm trú, tạm vắng theo quy định.';
$hero_badge    = 'Nền tảng mới – Phiên bản 2.0 vừa ra mắt';
$stat1_num     = '2,500+';
$stat1_label   = 'Chủ cơ sở tin dùng';
$stat2_num     = '85,000+';
$stat2_label   = 'Phòng đang quản lý';
$stat3_num     = '99.9%';
$stat3_label   = 'Uptime đảm bảo';
// Homepage: fully hardcoded — no ACF fields
$cta_title     = 'Đừng để quản lý thủ công<br>làm chậm <span style="color: #F0A014;">sự phát triển của bạn</span>';
$hotline       = sc_opt( 'sc_hotline',      '0919 601 909' );
$hotline_h     = sc_opt( 'sc_hotline_href', '0919601909' );
$theme_images_url = get_template_directory_uri() . '/assets/images';

// SVG icons cho 6 feat-card (theo đúng thứ tự H1)
$feat_icons = array(
    // 1 – Quản lý phòng
    '<path fill-rule="evenodd" clip-rule="evenodd" d="M19.5 20.5V3.25c0-.69-.56-1.25-1.25-1.25H5.75c-.69 0-1.25.56-1.25 1.25V20.5H2V22h20v-1.5h-2.5Zm-5 0h-5v-2h5v2Zm1.5 0V17H8v3.5H6v-17h12v17h-2Zm0-6.5h-3v1.5h3V14Zm-8 0h3v1.5H8V14Zm8-3h-3v1.5h3V11Zm-8 0h3v1.5H8V11Zm8-3h-3v1.5h3V8ZM8 8h3v1.5H8V8Zm8-3h-3v1.5h3V5ZM8 5h3v1.5H8V5Z"/>',
    // 2 – Quản lý người thuê
    '<path fill-rule="evenodd" clip-rule="evenodd" d="M9.5 13c-2.755 0-5-2.245-5-5s2.245-5 5-5 5 2.245 5 5-2.245 5-5 5Zm0-8.5C7.57 4.5 6 6.07 6 8s1.57 3.5 3.5 3.5S13 9.93 13 8s-1.57-3.5-3.5-3.5Zm5.5 7V13c2.756 0 5-2.245 5-5s-2.244-5-5-5v1.5c1.93 0 3.5 1.57 3.5 3.5s-1.57 3.5-3.5 3.5Zm5.815 9.694v.001h-.005l.005-.001Zm0 0-.945-3.524A2.258 2.258 0 0 0 17.695 16v-1.5a3.751 3.751 0 0 1 3.62 2.78l.945 3.525-1.445.389Zm-5-.002v.003h-.01l.01-.003Zm-.944-3.522.944 3.522 1.44-.387-.944-3.525a3.751 3.751 0 0 0-3.62-2.78H6.295a3.76 3.76 0 0 0-3.62 2.78l-.945 3.525 1.45.39.945-3.525A2.257 2.257 0 0 1 6.3 16h6.395c1.02 0 1.91.69 2.175 1.67Z"/>',
    // 3 – Hợp đồng
    '<path fill-rule="evenodd" clip-rule="evenodd" d="M7.105 5H5.5v15.5h5V22H4V3.5h3V2h10v1.5h3V11h-1.5V5h-1.605c-.33 1.15-1.39 2-2.645 2h-4.5c-1.26 0-2.315-.85-2.645-2ZM15.5 3.5h-7v.75c0 .69.56 1.25 1.25 1.25h4.5c.69 0 1.25-.56 1.25-1.25V3.5Zm2.22 9.72a2.164 2.164 0 1 1 3.06 3.06l-5.125 5.125-2.22.74a1.237 1.237 0 0 1-1.28-.3c-.335-.34-.45-.83-.3-1.28l.74-2.22 5.125-5.125Zm-2.875 6.875 4.875-4.875a.664.664 0 1 0-.94-.94l-4.875 4.875-.47 1.41 1.41-.47Z"/>',
    // 4 – Điện nước (lightning bolt)
    'M13 2L3 14h9l-1 8 10-12h-9l1-8z',
    // 5 – Thu chi
    '<path d="M15.75 9.5c-.085 0-.165.01-.25.015V5.75c0-1.855-2.685-3.25-6.25-3.25S3 3.895 3 5.75v12C3 19.605 5.685 21 9.25 21c.94 0 1.865-.105 2.695-.305A6.209 6.209 0 0 0 15.75 22 6.259 6.259 0 0 0 22 15.75a6.259 6.259 0 0 0-6.25-6.25ZM9.25 4C12.15 4 14 5.035 14 5.75c0 .715-1.85 1.75-4.75 1.75S4.5 6.465 4.5 5.75C4.5 5.035 6.35 4 9.25 4ZM4.5 7.905C5.63 8.585 7.305 9 9.25 9c1.945 0 3.62-.42 4.75-1.095v.845c0 .715-1.85 1.75-4.75 1.75S4.5 9.465 4.5 8.75v-.845Zm0 3C5.63 11.585 7.305 12 9.25 12c.555 0 1.085-.035 1.59-.1a6.178 6.178 0 0 0-.905 1.58c-.225.015-.455.025-.685.025-2.9 0-4.75-1.035-4.75-1.75v-.85Zm0 3C5.63 14.585 7.305 15 9.25 15c.1 0 .2-.005.3-.01-.03.25-.05.5-.05.76s.02.495.045.735c-.1 0-.195.015-.295.015-2.9 0-4.75-1.035-4.75-1.75v-.845Zm0 3.845v-.845C5.63 17.585 7.305 18 9.25 18c.225 0 .45-.005.67-.02.195.51.455.985.77 1.42-.465.06-.95.095-1.44.095-2.9 0-4.75-1.035-4.75-1.75v.005Zm11.25 2.75c-2.62 0-4.75-2.13-4.75-4.75S13.13 11 15.75 11s4.75 2.13 4.75 4.75-2.13 4.75-4.75 4.75Z"/>',
    // 6 – Dashboard
    '<path fill-rule="evenodd" clip-rule="evenodd" d="M5.75 21H20.5v-1.5H5.75c-.69 0-1.25-.56-1.25-1.25V3.5H3v14.75A2.755 2.755 0 0 0 5.75 21Zm1.75-8H9v4.5H7.5V13Zm6-6.5H12v11h1.5v-11Zm3 3.5H18v7.5h-1.5V10Z"/>',
);
// fill type per icon (fill vs stroke)
$feat_fill = array( true, true, true, false, true, true );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StayCloud – Phần mềm quản lý lưu trú chuyên nghiệp</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,400&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
  <?php get_template_part( 'inc/shared-css' ); ?>
</head>
<body>
<?php wp_body_open(); ?>

<?php get_template_part( 'inc/shared-nav' ); ?>

<div id="app-main">

  <!-- ══════════ HERO ══════════ -->
  <section class="hero">
    <div class="hero-grid-bg"></div>
    <div class="hero-glow"></div>
    <div class="hero-content container">
      <div>
        <div class="hero-badge"><span class="badge-pulse"></span>Nền tảng mới – Phiên bản 2.0 vừa ra mắt</div>
        <h1 class="hero-title">Phần mềm quản lý lưu trú<br><span class="sky">chuyên nghiệp</span> –<br><em style="font-weight:300;font-style:italic;">Chuẩn hóa vận hành,<br>an toàn pháp lý</em></h1>
        <p class="hero-sub">Giải pháp công nghệ dành cho nhà trọ, homestay, căn hộ dịch vụ, ký túc xá mini. Quản lý phòng, hợp đồng, thu chi, điện nước và đặc biệt là <strong style="color:var(--sky-dark)">quản lý cư trú – tạm trú, tạm vắng</strong> theo quy định.</p>
        <div class="hero-tagline">
          <span class="tagline-item"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>Đơn giản hóa quản lý</span>
          <span style="color:var(--border-sub)">·</span>
          <span class="tagline-item"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>Minh bạch dữ liệu</span>
          <span style="color:var(--border-sub)">·</span>
          <span class="tagline-item"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>Giảm rủi ro pháp lý</span>
        </div>
        <div class="hero-ctas">
          <a href="<?php echo esc_url( sc_page_url( 'dang-ky' ) ); ?>" class="btn-primary">Đăng ký dùng thử</a>
          <a href="tel:<?php echo esc_attr( $hotline_h ); ?>" class="btn-ghost"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>Hotline: <?php echo esc_html( $hotline ); ?></a>
        </div>
        <div class="hero-stats">
          <div class="stat-item">
            <div class="stat-num"><?php echo esc_html( $stat1_num ); ?></div>
            <div class="stat-label"><?php echo esc_html( $stat1_label ); ?></div>
          </div>
          <div class="stat-item">
            <div class="stat-num"><?php echo esc_html( $stat2_num ); ?></div>
            <div class="stat-label"><?php echo esc_html( $stat2_label ); ?></div>
          </div>
          <div class="stat-item">
            <div class="stat-num"><?php echo esc_html( $stat3_num ); ?></div>
            <div class="stat-label"><?php echo esc_html( $stat3_label ); ?></div>
          </div>
        </div>
      </div>
      <div class="hero-visual">
        <div class="dash-card">
          <div class="dash-bar">
            <div class="dot" style="background:#EF4444"></div>
            <div class="dot" style="background:#F59E0B;margin-left:4px"></div>
            <div class="dot" style="background:#10B981;margin-left:4px"></div>
            <div class="dash-bar-title">StayCloud – Dashboard Tổng quan</div>
          </div>
          <div class="dash-body">
            <div class="metrics-row">
              <div class="metric">
                <div class="metric-l">Tổng phòng</div>
                <div class="metric-v">48</div>
                <div class="metric-c up">↑ 4 tháng này</div>
              </div>
              <div class="metric">
                <div class="metric-l">Đang ở</div>
                <div class="metric-v" style="color:var(--sky)">41</div>
                <div class="metric-c" style="font-size:.65rem;color:var(--slate)">85.4% lấp đầy</div>
              </div>
              <div class="metric">
                <div class="metric-l">Thu tháng</div>
                <div class="metric-v" style="color:var(--green)">128M</div>
                <div class="metric-c up">↑ 12%</div>
              </div>
            </div>
            <div style="font-size:.68rem;color:var(--slate);font-weight:600;margin-bottom:.45rem;letter-spacing:.06em">SƠ ĐỒ PHÒNG – TÒA A</div>
            <div class="room-grid">
              <div class="rc occ">A01</div>
              <div class="rc occ">A02</div>
              <div class="rc vac">A03</div>
              <div class="rc occ">A04</div>
              <div class="rc occ">A05</div>
              <div class="rc maint">A06</div>
              <div class="rc occ">B01</div>
              <div class="rc vac">B02</div>
              <div class="rc occ">B03</div>
              <div class="rc occ">B04</div>
              <div class="rc occ">B05</div>
              <div class="rc occ">B06</div>
            </div>
            <div class="legend-row">
              <span><span class="ld" style="background:var(--sky)"></span>Đang ở</span>
              <span><span class="ld" style="background:var(--green)"></span>Trống</span>
              <span><span class="ld" style="background:var(--red)"></span>Bảo trì</span>
            </div>
            <div style="font-size:.68rem;color:var(--slate);font-weight:600;margin-bottom:.4rem;letter-spacing:.06em">HOẠT ĐỘNG GẦN ĐÂY</div>
            <div class="act-row">
              <div class="av" style="color:var(--sky)">NT</div>
              <div class="ai"><div class="an">Nguyễn Thị Lan</div><div class="as">P.A03 · Khai báo tạm trú</div></div>
              <div class="ab bg-g">Hoàn thành</div>
            </div>
            <div class="act-row">
              <div class="av" style="color:var(--slate)">TM</div>
              <div class="ai"><div class="an">Trần Minh Quân</div><div class="as">P.B02 · Hóa đơn tháng 3</div></div>
              <div class="ab bg-o">Chờ TT</div>
            </div>
            <div class="act-row">
              <div class="av" style="color:var(--green)">LH</div>
              <div class="ai"><div class="an">Lê Hoàng Nam</div><div class="as">P.B05 · Gia hạn hợp đồng</div></div>
              <div class="ab bg-b">Đã ký</div>
            </div>
          </div>
        </div>
        <div class="float-c fc1">
          <div class="fc-icon" style="color:var(--sky)"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg></div>
          <div class="fc-num">3 phút</div>
          <div class="fc-sub">Xuất báo cáo tạm trú</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ══════════ LOGOS STRIP ══════════ -->
  <div class="logos-strip">
    <div class="container">
      <div class="logos-label">Tin dùng bởi các chủ nhà trọ và đơn vị vận hành lưu trú hàng đầu</div>
      <div class="logos-row">
        <div class="logo-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 12l9-9 9 9" stroke="currentColor" stroke-width="1.5"/><path d="M5 10v9h4v-5h6v5h4v-9" stroke="currentColor" stroke-width="1.5"/></svg>HomeCity Group</div>
        <div class="logo-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="2" y="3" width="20" height="18" rx="3" stroke="currentColor" stroke-width="1.5"/><path d="M7 8h10M7 12h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>TrọHappy Saigon</div>
        <div class="logo-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 7v5l3 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>CityNest Hanoi</div>
        <div class="logo-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="currentColor" stroke-width="1.5"/></svg>StarHome Premium</div>
        <div class="logo-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="6" width="18" height="15" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M8 6V4a2 2 0 014 0v2" stroke="currentColor" stroke-width="1.5"/></svg>QuickRent 247</div>
      </div>
    </div>
  </div>

  <!-- ══════════ FEATURES ══════════ -->
  <section class="sec" id="features">
    <div class="container">
      <h2 class="sec-title reveal" style="text-align:center">Mọi thứ bạn cần để<br><span class="sky">vận hành chuyên nghiệp</span></h2>
      <div class="features-grid">
        <?php
        $default_feat_cards = array(
            array( 'title' => 'Quản lý phòng &amp; sơ đồ tòa nhà',        'desc' => 'Theo dõi tình trạng phòng theo thời gian thực, kiểm soát tỷ lệ lấp đầy trực quan qua sơ đồ 2D.', 'page_id' => sc_page_url( 'tinh-nang/quan-ly-phong' ) ),
            array( 'title' => 'Quản lý người thuê &amp; hồ sơ cư trú',    'desc' => 'Lưu trữ thông tin đầy đủ, quản lý nhiều người ở chung, lịch sử cư trú rõ ràng và dễ tra cứu.',    'page_id' => sc_page_url( 'tinh-nang/quan-ly-nguoi-thue' ) ),
            array( 'title' => 'Quản lý hợp đồng &amp; tiền cọc',          'desc' => 'Tạo hợp đồng từ mẫu, theo dõi thời hạn và nhắc nhở tự động trước khi hết hạn.',                  'page_id' => sc_page_url( 'tinh-nang/quan-ly-hop-dong' ) ),
            array( 'title' => 'Quản lý điện nước &amp; dịch vụ',          'desc' => 'Tự động tính toán điện nước theo chỉ số, hạn chế sai sót thủ công và xuất hóa đơn nhanh chóng.', 'page_id' => sc_page_url( 'tinh-nang/quan-ly-dien-nuoc-dich-vu' ) ),
            array( 'title' => 'Quản lý thu chi &amp; công nợ',            'desc' => 'Báo cáo thu chi minh bạch, kiểm soát dòng tiền hiệu quả và theo dõi công nợ từng người thuê.',  'page_id' => sc_page_url( 'tinh-nang/quan-ly-thu-chi-cong-no' ) ),
            array( 'title' => 'Dashboard &amp; báo cáo vận hành',          'desc' => 'Nắm toàn cảnh hoạt động chỉ trong một màn hình – doanh thu, lấp đầy, công nợ theo thời gian thực.', 'page_id' => sc_page_url( 'tinh-nang/dashboard-bao-cao-van-hanh' ) ),
        );
        $cards_to_show = $default_feat_cards;

        foreach ( $cards_to_show as $i => $card ) :
            $icon_svg  = isset( $feat_icons[ $i ] ) ? $feat_icons[ $i ] : $feat_icons[0];
            $is_fill   = isset( $feat_fill[ $i ] ) ? $feat_fill[ $i ] : true;
            $card_href = ! empty( $card['page_id'] ) ? esc_url( $card['page_id'] ) : '#';
            $card_title = ! empty( $card['title'] ) ? $card['title'] : '';
            $card_desc  = ! empty( $card['desc'] )  ? $card['desc']  : '';
        ?>
          <a href="<?php echo $card_href; ?>" class="feat-card reveal">
            <div class="feat-icon-w">
              <?php if ( $is_fill ) : ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor" style="color:var(--sky);">
                  <?php echo $icon_svg; ?>
                </svg>
              <?php else : ?>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5">
                  <path d="<?php echo esc_attr( $icon_svg ); ?>"/>
                </svg>
              <?php endif; ?>
            </div>
            <div class="feat-title"><?php echo wp_kses_post( $card_title ); ?></div>
            <div class="feat-desc"><?php echo esc_html( $card_desc ); ?></div>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="feat-view reveal">
        <div class="trial-pill-btn">
          <span class="trial-pill-text">Dùng thử 7 ngày miễn phí</span>
          <a href="<?php echo esc_url( sc_page_url( 'dang-ky' ) ); ?>" class="trial-pill-cta">Đăng ký ngay</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ══════════ STANDOUT ══════════ -->
  <section class="sec" id="standout" style="background:#F4F8FF;">
    <div class="container">
      <div class="standout-grid">
        <div>
          <div class="standout-tag reveal">Điểm nổi bật khác biệt</div>
          <h2 class="standout-title reveal">Quản lý Tạm trú – Tạm vắng<br><span class="orange">theo đúng quy định cư trú</span></h2>
          <p class="standout-desc reveal">Tính năng độc quyền giúp StayCloud vượt trội so với các giải pháp chỉ dừng ở quản lý phòng – bạn luôn sẵn sàng cho kiểm tra hành chính bất kỳ lúc nào.</p>
          <ul class="feature-list">
            <li class="reveal">
              <div class="fl-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="M7.75 18h11.5A2.755 2.755 0 0 0 22 15.25v-7.5A2.755 2.755 0 0 0 19.25 5h-5.69l-2-2H7.75A2.755 2.755 0 0 0 5 5.75v9.5A2.755 2.755 0 0 0 7.75 18ZM6.5 5.75c0-.69.56-1.25 1.25-1.25h3.19l2 2h6.31c.69 0 1.25.56 1.25 1.25v7.5c0 .69-.56 1.25-1.25 1.25H7.75c-.69 0-1.25-.56-1.25-1.25v-9.5ZM4.75 21H19v-1.5H4.75c-.69 0-1.25-.56-1.25-1.25V7H2v11.25A2.755 2.755 0 0 0 4.75 21Z"/></svg>
              </div>
              <div>
                <div class="fl-title">Hồ sơ cư trú tập trung</div>
                <div class="fl-desc">Lưu trữ đầy đủ thông tin cá nhân, giấy tờ tùy thân, quốc tịch, nghề nghiệp trong một hệ thống tập trung – dễ quản lý và tra cứu nhanh.</div>
              </div>
            </li>
            <li class="reveal">
              <div class="fl-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2c-2.42 0-4.705.86-6.5 2.4V2H4v3.75C4 6.44 4.56 7 5.25 7H9V5.5H6.535c1.52-1.28 3.435-2 5.465-2 4.685 0 8.5 3.815 8.5 8.5 0 .945-.155 1.875-.46 2.76l1.42.485c.36-1.045.54-2.135.54-3.25 0-5.515-4.485-10-10-10V2Zm-.75 4.495v5.815l3.47 3.47 1.06-1.06-3.03-3.03V6.495h-1.5ZM15 17h3.75v.005c.69 0 1.25.56 1.25 1.25v3.75h-1.5v-2.4a9.945 9.945 0 0 1-6.5 2.4c-5.515 0-10-4.485-10-10 0-1.115.18-2.205.54-3.25l1.42.485A8.457 8.457 0 0 0 3.5 12c0 4.685 3.815 8.5 8.5 8.5 2.03 0 3.945-.72 5.465-2H15V17Z"/></svg>
              </div>
              <div>
                <div class="fl-title">Theo dõi cư trú rõ ràng</div>
                <div class="fl-desc">Cập nhật trạng thái: Đang ở · Tạm vắng · Đã rời đi. Lưu lại toàn bộ lịch sử và thay đổi trạng thái để tra cứu nhanh khi cần.</div>
              </div>
            </li>
            <li class="reveal">
              <div class="fl-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="M17 2v1.5h3V22H4V3.5h3V2h10Zm-1.5 1.5h-7v.75c0 .69.56 1.25 1.25 1.25h4.5c.69 0 1.25-.56 1.25-1.25V3.5Zm-10 17h13V5h-1.605c-.33 1.15-1.39 2-2.645 2h-4.5c-1.26 0-2.315-.85-2.645-2H5.5v15.5Zm2.5-5h1.5v3H8v-3Zm4.75-5h-1.5v8h1.5v-8Zm1.75 3H16v5h-1.5v-5Z"/></svg>
              </div>
              <div>
                <div class="fl-title">Khai báo hành chính chuẩn mẫu</div>
                <div class="fl-desc">Chuẩn hóa dữ liệu và tự động xuất danh sách khai báo tạm trú – tạm vắng theo mẫu chuẩn, nhanh và chính xác.</div>
              </div>
            </li>
          </ul>
        </div>
        <div class="reveal">
          <div class="standout-mock">
            <div class="mock-header">
              <div class="mock-title">DANH SÁCH CƯ TRÚ – PHÒNG A03</div>
              <div class="mock-export"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3" /></svg>Xuất khai báo</div>
            </div>
            <div class="mock-body">
              <div class="mock-row">
                <div class="mock-av" style="background:rgba(14,165,233,0.15);color:var(--sky)">NL</div>
                <div class="mock-info"><div class="mock-name">Nguyễn Thị Lan</div><div class="mock-meta">CCCD: ••••••••1234 · Vào: 01/10/2024</div></div>
                <div class="status-badge s-green">Đang ở</div>
              </div>
              <div class="mock-row">
                <div class="mock-av" style="background:rgba(245,158,11,0.15);color:var(--orange)">PM</div>
                <div class="mock-info"><div class="mock-name">Phạm Văn Minh</div><div class="mock-meta">CCCD: ••••••••5678 · Vắng từ: 05/03/2025</div></div>
                <div class="status-badge s-orange">Tạm vắng</div>
              </div>
              <div class="mock-row">
                <div class="mock-av" style="background:rgba(239,68,68,0.12);color:var(--red)">TH</div>
                <div class="mock-info"><div class="mock-name">Trần Thanh Hoa</div><div class="mock-meta">Rời đi: 10/02/2025 · Lý do: Chuyển nơi ở</div></div>
                <div class="status-badge s-red">Đã rời</div>
              </div>
              <div class="mock-row">
                <div class="mock-av" style="background:rgba(16,185,129,0.15);color:var(--green)">BT</div>
                <div class="mock-info"><div class="mock-name">Bùi Thanh Tùng</div><div class="mock-meta">CCCD: ••••••••9012 · Vào: 15/03/2025</div></div>
                <div class="status-badge s-green">Đang ở</div>
              </div>
            </div>
            <div class="mock-footer">
              <div class="mock-count">4 người · 2 đang ở · 1 tạm vắng · 1 đã rời</div>
              <div class="mock-btn"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>Xuất danh sách</div>
            </div>
          </div>
          <div style="background:#FFFFFF;border:1px solid var(--border);border-radius:12px;padding:1.1rem;margin-top:1rem;box-shadow:0 2px 8px rgba(0,146,209,0.08);">
            <div style="font-size:.72rem;color:var(--slate);font-weight:600;letter-spacing:.07em;margin-bottom:.8rem;">TIẾN ĐỘ KHAI BÁO THÁNG 3</div>
            <div style="margin-bottom:.6rem;">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;margin-bottom:.3rem;"><span>Tạm trú mới</span><span style="color:var(--green)">12/14</span></div>
              <div style="height:5px;background:var(--sky-mid);border-radius:3px;overflow:hidden;"><div style="width:86%;height:100%;background:var(--sky);border-radius:3px;"></div></div>
            </div>
            <div style="margin-bottom:.6rem;">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;margin-bottom:.3rem;"><span>Cập nhật tạm vắng</span><span style="color:var(--orange)">5/7</span></div>
              <div style="height:5px;background:var(--sky-mid);border-radius:3px;overflow:hidden;"><div style="width:71%;height:100%;background:var(--orange);border-radius:3px;"></div></div>
            </div>
            <div>
              <div style="display:flex;justify-content:space-between;font-size:.75rem;margin-bottom:.3rem;"><span>Hồ sơ hoàn chỉnh</span><span style="color:var(--green)">38/41</span></div>
              <div style="height:5px;background:var(--sky-mid);border-radius:3px;overflow:hidden;"><div style="width:93%;height:100%;background:var(--green);border-radius:3px;"></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ══════════ SOLUTIONS ══════════ -->
  <section class="sec solutions-bg" id="solutions">
    <div class="container">
      <div style="text-align:center;padding:3rem 3rem;">
        <h2 class="sec-title reveal">StayCloud – Giải pháp quản lý lưu trú <span class="sky">toàn diện</span></h2>
        <p class="solutions-intro reveal" style="margin-left:auto;margin-right:auto;">Dành riêng cho nhà trọ, homestay, căn hộ dịch vụ, ký túc xá mini tại Việt Nam. Chuẩn hóa vận hành, minh bạch dữ liệu và hỗ trợ quản lý cư trú bài bản khi quy mô tăng lên.</p>
      </div>

      <?php
      // Default fallback solution rows
      $default_sol = array(
          array(
              'title'    => 'Quản lý nhà trọ rõ phòng, rõ người, rõ công nợ',
              'subtitle' => 'Phù hợp với mô hình nhiều phòng, nhiều người ở ghép, biến động khách thuê thường xuyên.',
              'image'    => $theme_images_url . '/solution_nhatro.png',
              'points'   => array( array( 'point' => 'Theo dõi phòng trống, đang ở, sắp hết hạn' ), array( 'point' => 'Quản lý người thuê và người ở cùng' ), array( 'point' => 'Tính điện nước, nhắc công nợ, tiền cọc' ), array( 'point' => 'Hỗ trợ quản lý tạm trú – tạm vắng có hệ thống' ) ),
              'page_id'  => sc_page_url( 'giai-phap/nha-tro' ),
          ),
          array(
              'title'    => 'Vận hành homestay gọn gàng, linh hoạt và chuyên nghiệp',
              'subtitle' => 'Dành cho mô hình lưu trú ngắn hạn cần kiểm soát check-in, check-out và doanh thu phát sinh.',
              'image'    => $theme_images_url . '/solution_homestay.png',
              'points'   => array( array( 'point' => 'Quản lý trạng thái phòng theo ngày' ), array( 'point' => 'Theo dõi khách đến – đi – phòng cần dọn' ), array( 'point' => 'Lưu thông tin khách lưu trú tập trung' ), array( 'point' => 'Quản lý doanh thu và dịch vụ phát sinh' ) ),
              'page_id'  => sc_page_url( 'giai-phap/homestay' ),
          ),
          array(
              'title'    => 'Quản lý căn hộ dịch vụ bài bản, vận hành chuyên nghiệp',
              'subtitle' => 'Phù hợp với đơn vị cho thuê trung – dài hạn cần kiểm soát hợp đồng, dịch vụ và dữ liệu khách thuê.',
              'image'    => $theme_images_url . '/solution_canho.png',
              'points'   => array( array( 'point' => 'Quản lý hợp đồng, phụ lục, tiền cọc' ), array( 'point' => 'Theo dõi khách thuê theo từng căn' ), array( 'point' => 'Tổng hợp tiền thuê, điện nước, phí dịch vụ' ), array( 'point' => 'Phân quyền đội vận hành nhiều cơ sở' ) ),
              'page_id'  => sc_page_url( 'giai-phap/can-ho-dich-vu' ),
          ),
          array(
              'title'    => 'Quản lý ký túc xá tập trung, minh bạch số người ở',
              'subtitle' => 'Phù hợp với mô hình nhiều giường, nhiều người ở chung, cần kiểm soát chặt danh sách cư trú.',
              'image'    => $theme_images_url . '/solution_ktx.png',
              'points'   => array( array( 'point' => 'Quản lý theo phòng, giường và người ở' ), array( 'point' => 'Theo dõi biến động vào ở, chuyển phòng, rời đi' ), array( 'point' => 'Quản lý danh sách cư trú theo khu/phòng' ), array( 'point' => 'Hỗ trợ thu phí và tổng hợp báo cáo nhanh' ) ),
              'page_id'  => sc_page_url( 'giai-phap/ky-tuc-xa' ),
          ),
      );
      $rows_to_show = $default_sol;

      foreach ( $rows_to_show as $i => $row ) :
          $is_reverse  = ( $i % 2 === 1 );
          $row_class   = 'sol-row' . ( $is_reverse ? ' sol-row-reverse' : '' );
          $link_class  = 'sol-link' . ( $is_reverse ? ' sol-link-orange' : '' );
          $row_img     = ! empty( $row['image'] ) ? $row['image'] : '';
          $row_title   = ! empty( $row['title'] )    ? $row['title']    : '';
          $row_sub     = ! empty( $row['subtitle'] )  ? $row['subtitle'] : '';
          $row_points  = ! empty( $row['points'] )    ? $row['points']   : array();
          $row_link    = ! empty( $row['page_id'] )   ? $row['page_id']  : '#';
      ?>
        <div class="<?php echo esc_attr( $row_class ); ?> reveal">
          <div class="sol-row-img">
            <?php if ( $row_img ) : ?>
              <img src="<?php echo esc_url( $row_img ); ?>" alt="<?php echo esc_attr( $row_title ); ?>" loading="lazy">
            <?php endif; ?>
          </div>
          <div class="sol-row-content">
            <div class="sol-title"><?php echo esc_html( $row_title ); ?></div>
            <div class="sol-sub"><?php echo esc_html( $row_sub ); ?></div>
            <ul class="sol-list">
              <?php foreach ( $row_points as $pt ) : ?>
                <li><span class="ck">✓</span><?php echo esc_html( $pt['point'] ); ?></li>
              <?php endforeach; ?>
            </ul>
            <a href="<?php echo esc_url( $row_link ); ?>" class="<?php echo esc_attr( $link_class ); ?>">Xem chi tiết <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
          </div>
        </div>
      <?php endforeach; ?>

    </div>
  </section>

  <!-- ══════════ PROBLEMS ══════════ -->
  <section class="sec probs" id="problems">
    <div class="container">
      <div class="sec-eye reveal">Vấn đề thị trường</div>
      <h2 class="sec-title reveal">Quản lý thủ công đang khiến bạn<br><span class="sky">mất nhiều hơn bạn nghĩ</span></h2>
      <div class="probs-grid reveal">
        <div class="prob-item">
          <div class="prob-num">01</div>
          <div><div class="prob-title">Dữ liệu không tập trung</div><div class="prob-desc">Quản lý bằng Excel hoặc sổ tay, dễ mất thông tin quan trọng, không có cái nhìn tổng thể.</div></div>
        </div>
        <div class="prob-item">
          <div class="prob-num">02</div>
          <div><div class="prob-title">Không kiểm soát số người ở</div><div class="prob-desc">Không biết chính xác số người thực tế đang cư trú, dễ gặp rủi ro pháp luật và an toàn.</div></div>
        </div>
        <div class="prob-item">
          <div class="prob-num">03</div>
          <div><div class="prob-title">Thất thoát tiền phòng</div><div class="prob-desc">Khó theo dõi công nợ, thanh toán và tính lãi suất chính xác, dễ thất thoát doanh thu.</div></div>
        </div>
        <div class="prob-item">
          <div class="prob-num">04</div>
          <div><div class="prob-title">Thiếu quản lý hợp đồng</div><div class="prob-desc">Hợp đồng hết hạn, người rời đi mà không cập nhật – không có hệ thống nhắc nhở tự động.</div></div>
        </div>
        <div class="prob-item">
          <div class="prob-num">05</div>
          <div><div class="prob-title">Rủi ro khai báo tạm trú</div><div class="prob-desc">Không đủ hồ sơ, dữ liệu không chính xác khi cơ quan chức năng kiểm tra cư trú.</div></div>
        </div>
        <div class="prob-item">
          <div class="prob-num">06</div>
          <div><div class="prob-title">Khó mở rộng quy mô</div><div class="prob-desc">Thiếu dữ liệu tập trung và quy trình chuẩn hóa – cách quản lý cũ không hiệu quả khi tăng phòng.</div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ══════════ BENEFITS ══════════ -->
  <section class="sec" style="background:linear-gradient(to bottom,#FFFFFF,var(--sky-light));">
    <div class="container">
      <div class="benefits-layout">
        <div class="benefits-left reveal">
          <h2 class="sec-title">Tại Sao Chọn<br><span class="sky">Hệ Thống StayCloud</span></h2>
          <div class="benefits-ctas">
            <a href="<?php echo esc_url( sc_page_url( 'dang-ky' ) ); ?>" class="btn-primary">
              Dùng thử miễn phí<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>
        <div class="benefits-right reveal">
          <div class="benefit-row">
            <div class="ben-icon-wrap"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="m20.285 6.28-1.77 1.77h.005a8.464 8.464 0 0 1 1.985 5.45c0 4.685-3.815 8.5-8.5 8.5-4.685 0-8.5-3.815-8.5-8.5 0-4.43 3.415-8.08 7.75-8.46V3.5h-2.25V2h6v1.5h-2.25v1.54a8.455 8.455 0 0 1 4.7 1.95l1.77-1.77 1.06 1.06ZM5 13.5c0 3.86 3.14 7 7 7s7-3.14 7-7-3.14-7-7-7-7 3.14-7 7Zm6.25-5h1.5v6h-1.5v-6Z"/></svg></div>
            <div class="ben-title">Tiết kiệm thời gian quản lý</div>
          </div>
          <div class="benefit-row">
            <div class="ben-icon-wrap"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path d="M15.75 9.5c-.085 0-.165.01-.25.015V5.75c0-1.855-2.685-3.25-6.25-3.25S3 3.895 3 5.75v12C3 19.605 5.685 21 9.25 21c.94 0 1.865-.105 2.695-.305A6.209 6.209 0 0 0 15.75 22 6.259 6.259 0 0 0 22 15.75a6.259 6.259 0 0 0-6.25-6.25ZM9.25 4C12.15 4 14 5.035 14 5.75c0 .715-1.85 1.75-4.75 1.75S4.5 6.465 4.5 5.75C4.5 5.035 6.35 4 9.25 4ZM4.5 7.905C5.63 8.585 7.305 9 9.25 9c1.945 0 3.62-.42 4.75-1.095v.845c0 .715-1.85 1.75-4.75 1.75S4.5 9.465 4.5 8.75v-.845Zm0 3C5.63 11.585 7.305 12 9.25 12c.555 0 1.085-.035 1.59-.1a6.178 6.178 0 0 0-.905 1.58c-.225.015-.455.025-.685.025-2.9 0-4.75-1.035-4.75-1.75v-.85Zm0 3C5.63 14.585 7.305 15 9.25 15c.1 0 .2-.005.3-.01-.03.25-.05.5-.05.76s.02.495.045.735c-.1 0-.195.015-.295.015-2.9 0-4.75-1.035-4.75-1.75v-.845Zm0 3.845v-.845C5.63 17.585 7.305 18 9.25 18c.225 0 .45-.005.67-.02.195.51.455.985.77 1.42-.465.06-.95.095-1.44.095-2.9 0-4.75-1.035-4.75-1.75v.005Zm11.25 2.75c-2.62 0-4.75-2.13-4.75-4.75S13.13 11 15.75 11s4.75 2.13 4.75 4.75-2.13 4.75-4.75 4.75Z"/></svg></div>
            <div class="ben-title">Giảm thất thoát công nợ</div>
          </div>
          <div class="benefit-row">
            <div class="ben-icon-wrap"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="M2 12c0 5.515 4.485 10 10 10s10-4.485 10-10S17.515 2 12 2 2 6.485 2 12Zm1.5 0c0-4.685 3.815-8.5 8.5-8.5 4.685 0 8.5 3.815 8.5 8.5 0 4.685-3.815 8.5-8.5 8.5-4.685 0-8.5-3.815-8.5-8.5Zm6.115 3.175c.245.245.565.365.885.365.32 0 .64-.12.885-.365L17.28 9.28l-1.06-1.06-5.72 5.72-2.22-2.22-1.06 1.06 2.395 2.395Z"/></svg></div>
            <div class="ben-title">Chuẩn hóa quy trình</div>
          </div>
          <div class="benefit-row">
            <div class="ben-icon-wrap"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="M6.375 19.115 12 22.365v.005l5.625-3.25A6.768 6.768 0 0 0 21 13.275V5.1c0-.565-.38-1.065-.925-1.21L12 1.725l-8.075 2.16C3.38 4.035 3 4.53 3 5.095v8.175a6.768 6.768 0 0 0 3.375 5.845ZM4.5 13.27V5.285l7.5-2.01 7.5 2.01v7.985a5.26 5.26 0 0 1-2.625 4.545L12 20.63l-4.875-2.815A5.26 5.26 0 0 1 4.5 13.27Zm5.366.655c.245.245.565.365.885.365.32 0 .64-.12.885-.365L16.78 8.78l-1.06-1.06-4.97 4.97-1.97-1.97-1.06 1.06 2.145 2.145Z"/></svg></div>
            <div class="ben-title">Hạn chế rủi ro pháp lý</div>
          </div>
          <div class="benefit-row">
            <div class="ben-icon-wrap"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.75 21H20.5v-1.5H5.75c-.69 0-1.25-.56-1.25-1.25V3.5H3v14.75A2.755 2.755 0 0 0 5.75 21Zm1.75-8H9v4.5H7.5V13Zm6-6.5H12v11h1.5v-11Zm3 3.5H18v7.5h-1.5V10Z"/></svg></div>
            <div class="ben-title">Sẵn sàng mở rộng quy mô</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ══════════ CTA ══════════ -->
  <section class="cta-section" id="demo">
    <div class="cta-glow"></div>
    <div class="cta-inner">
      <h2 class="cta-title reveal"><?php echo wp_kses_post( $cta_title ); ?></h2>
      <div class="cta-btns reveal" style="padding-top:2rem;">
        <a href="<?php echo esc_url( sc_page_url( 'dang-ky' ) ); ?>" class="btn-primary" style="font-size:1rem;padding:1rem 2.4rem;">Đăng ký dùng thử</a>
        <a href="tel:<?php echo esc_attr( $hotline_h ); ?>" class="btn-ghost btn-ghost-white" style="font-size:1rem;padding:1rem 2.4rem;display:inline-flex;align-items:center;justify-content:center;gap:0.5rem;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
          Hotline: <?php echo esc_html( $hotline ); ?>
        </a>
      </div>
    </div>
  </section>

</div><!-- #app-main -->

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
