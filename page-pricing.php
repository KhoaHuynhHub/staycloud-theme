<?php
/**
 * Template Name: StayCloud Pricing
 * Description: Bảng giá – H2 Full CMS Mode
 *
 * @package StayCloud
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$hero_title     = sc_f( 'sc_pricing_hero_title',    'Bảng giá StayCloud' );
$section_title  = sc_f( 'sc_pricing_section_title', 'Lựa chọn gói phù hợp với quy mô của bạn' );

// Gói Cơ Bản
$basic_name     = sc_f( 'sc_plan_basic_name',  'Gói Cơ Bản' );
$basic_price    = sc_f( 'sc_plan_basic_price', '199.000' );
$basic_rooms    = sc_f( 'sc_plan_basic_rooms', '15' );
$basic_desc     = sc_f( 'sc_plan_basic_desc',  'Bộ công cụ thiết yếu giúp bạn bắt đầu số hóa vận hành lưu trú nhanh chóng, tiết kiệm chi phí.' );
$basic_feats = array();
if ( function_exists( 'have_rows' ) && have_rows( 'sc_plan_basic_features' ) ) {
    while ( have_rows( 'sc_plan_basic_features' ) ) {
        the_row();
        $basic_feats[] = array(
            'text'    => get_sub_field( 'text' )    ?: '',
            'enabled' => (bool) get_sub_field( 'enabled' ),
        );
    }
}
$basic_raw      = (int) str_replace( array( '.', ',', ' ' ), '', $basic_price );

// Gói Chuyên Nghiệp
$pro_name       = sc_f( 'sc_plan_pro_name',  'Gói Chuyên Nghiệp' );
$pro_price      = sc_f( 'sc_plan_pro_price', '399.000' );
$pro_rooms      = sc_f( 'sc_plan_pro_rooms', '60' );
$pro_desc       = sc_f( 'sc_plan_pro_desc',  'Đầy đủ tính năng vận hành chuyên nghiệp – quản lý cư trú pháp lý, tích hợp thanh toán, báo cáo thông minh.' );
$pro_feats = array();
if ( function_exists( 'have_rows' ) && have_rows( 'sc_plan_pro_features' ) ) {
    while ( have_rows( 'sc_plan_pro_features' ) ) {
        the_row();
        $pro_feats[] = array(
            'text'    => get_sub_field( 'text' )    ?: '',
            'enabled' => (bool) get_sub_field( 'enabled' ),
        );
    }
}
$pro_raw        = (int) str_replace( array( '.', ',', ' ' ), '', $pro_price );

// Gói Cao Cấp
$prem_name      = sc_f( 'sc_plan_prem_name',  'Gói Cao Cấp' );
$prem_price     = sc_f( 'sc_plan_prem_price', '799.000' );
$prem_desc      = sc_f( 'sc_plan_prem_desc',  'Toàn bộ sức mạnh StayCloud – quản lý đa cơ sở, phân tích AI, tích hợp API và hỗ trợ triển khai tận nơi.' );
$prem_feats = array();
if ( function_exists( 'have_rows' ) && have_rows( 'sc_plan_prem_features' ) ) {
    while ( have_rows( 'sc_plan_prem_features' ) ) {
        the_row();
        $prem_feats[] = array(
            'text'    => get_sub_field( 'text' )    ?: '',
            'enabled' => (bool) get_sub_field( 'enabled' ),
        );
    }
}
$prem_raw       = (int) str_replace( array( '.', ',', ' ' ), '', $prem_price );

$demo_url       = sc_page_url( 'dang-ky' );
$contact_url    = sc_page_url( 'lien-he' );

// Default feature lists nếu chưa điền SCF
$default_basic_feats = array(
    array( 'text' => 'Quản lý tối đa 15 phòng', 'enabled' => true ),
    array( 'text' => 'Sơ đồ phòng trực quan', 'enabled' => true ),
    array( 'text' => 'Quản lý hợp đồng & tiền cọc', 'enabled' => true ),
    array( 'text' => 'Ghi nhận điện – nước – dịch vụ', 'enabled' => true ),
    array( 'text' => 'Thu chi & công nợ cơ bản', 'enabled' => true ),
    array( 'text' => '2 tài khoản nhân viên', 'enabled' => true ),
    array( 'text' => 'Hỗ trợ qua hotline & chat', 'enabled' => true ),
    array( 'text' => 'Quản lý cư trú (tạm trú/vắng)', 'enabled' => false ),
    array( 'text' => 'Báo cáo nâng cao & AI', 'enabled' => false ),
    array( 'text' => 'Tích hợp thanh toán online', 'enabled' => false ),
    array( 'text' => 'Quản lý đa cơ sở', 'enabled' => false ),
);
$default_pro_feats = array(
    array( 'text' => 'Quản lý tối đa 60 phòng', 'enabled' => true ),
    array( 'text' => 'Sơ đồ phòng nâng cao', 'enabled' => true ),
    array( 'text' => 'Hợp đồng điện tử & chữ ký số', 'enabled' => true ),
    array( 'text' => 'Điện – nước – dịch vụ tự động', 'enabled' => true ),
    array( 'text' => 'Thu chi, công nợ & xuất hóa đơn', 'enabled' => true ),
    array( 'text' => 'Không giới hạn tài khoản nhân viên', 'enabled' => true ),
    array( 'text' => 'Quản lý cư trú – tạm trú/tạm vắng', 'enabled' => true ),
    array( 'text' => 'Báo cáo vận hành & Dashboard', 'enabled' => true ),
    array( 'text' => 'Tích hợp VNPAY, MoMo, ZaloPay', 'enabled' => true ),
    array( 'text' => 'Hỗ trợ ưu tiên 24/7', 'enabled' => true ),
    array( 'text' => 'Quản lý đa cơ sở', 'enabled' => false ),
);
$default_prem_feats = array(
    array( 'text' => 'Không giới hạn số phòng', 'enabled' => true ),
    array( 'text' => 'Quản lý đa cơ sở (nhiều địa điểm)', 'enabled' => true ),
    array( 'text' => 'Toàn bộ tính năng Chuyên Nghiệp', 'enabled' => true ),
    array( 'text' => 'Phân tích kinh doanh thông minh AI', 'enabled' => true ),
    array( 'text' => 'Tích hợp kênh OTA (Booking, Agoda…)', 'enabled' => true ),
    array( 'text' => 'Tích hợp API mở (ERP, kế toán…)', 'enabled' => true ),
    array( 'text' => 'Báo cáo tùy chỉnh theo yêu cầu', 'enabled' => true ),
    array( 'text' => 'SLA cam kết uptime 99.9%', 'enabled' => true ),
    array( 'text' => 'Hỗ trợ triển khai & đào tạo tận nơi', 'enabled' => true ),
    array( 'text' => 'Account Manager riêng', 'enabled' => true ),
);
if ( empty( $basic_feats ) ) $basic_feats = $default_basic_feats;
if ( empty( $pro_feats ) )   $pro_feats   = $default_pro_feats;
if ( empty( $prem_feats ) )  $prem_feats  = $default_prem_feats;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo esc_html( $hero_title ); ?> – StayCloud</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,400&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
  <?php get_template_part( 'inc/shared-css' ); ?>
</head>
<body>
<?php wp_body_open(); ?>

<?php get_template_part( 'inc/shared-nav' ); ?>

<main style="padding-top:72px;">

  <!-- ── Pricing Hero ── -->
  <div class="pricing-hero">
    <div class="pricing-hero-inner">
      <h1><?php echo esc_html( $hero_title ); ?></h1>
    </div>
  </div>

  <!-- ── Pricing Cards ── -->
  <div class="pricing-section">
    <div class="pricing-inner">
      <h2 class="pricing-title"><?php echo esc_html( $section_title ); ?></h2>


<div class="pricing-cards">

        <!-- GÓI CƠ BẢN -->
        <div class="pricing-card">
          <div class="pricing-card-header">
            <div class="pricing-tier"><?php echo esc_html( $basic_name ); ?></div>
            <div class="pricing-price">
              <span class="pricing-amount" data-monthly="<?php echo esc_attr( $basic_raw ); ?>"><?php echo esc_html( $basic_price ); ?></span>
              <span class="pricing-currency">đ</span>
            </div>
            <div class="pricing-period">/ tháng · tối đa <?php echo esc_html( $basic_rooms ); ?> phòng</div>
            <div class="pricing-rooms">Dành cho nhà trọ nhỏ, hộ kinh doanh cá thể</div>
          </div>
          <p class="pricing-card-desc"><?php echo esc_html( $basic_desc ); ?></p>
          <ul class="pricing-features">
            <?php foreach ( $basic_feats as $feat ) :
                $enabled = ! empty( $feat['enabled'] );
            ?>
              <li class="<?php echo $enabled ? '' : 'muted'; ?>">
                <?php if ( $enabled ) : ?>
                  <span class="check"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="1,6 4.5,9.5 11,2"/></svg></span>
                <?php else : ?>
                  <span class="check" style="background:rgba(0,0,0,0.04);color:#ccc;">—</span>
                <?php endif; ?>
                <?php echo esc_html( $feat['text'] ); ?>
              </li>
            <?php endforeach; ?>
          </ul>
          <a href="<?php echo esc_url( $demo_url ); ?>" class="pricing-btn pricing-btn-ghost">Dùng thử miễn phí</a>
        </div>

        <!-- GÓI CHUYÊN NGHIỆP -->
        <div class="pricing-card featured">
          <div class="pricing-card-header">
            <div class="pricing-tier"><?php echo esc_html( $pro_name ); ?></div>
            <div class="pricing-price">
              <span class="pricing-amount" data-monthly="<?php echo esc_attr( $pro_raw ); ?>"><?php echo esc_html( $pro_price ); ?></span>
              <span class="pricing-currency">đ</span>
            </div>
            <div class="pricing-period">/ tháng · tối đa <?php echo esc_html( $pro_rooms ); ?> phòng</div>
            <div class="pricing-rooms">Dành cho homestay, căn hộ dịch vụ</div>
          </div>
          <p class="pricing-card-desc"><?php echo esc_html( $pro_desc ); ?></p>
          <ul class="pricing-features">
            <?php foreach ( $pro_feats as $feat ) :
                $enabled = ! empty( $feat['enabled'] );
            ?>
              <li class="<?php echo $enabled ? '' : 'muted'; ?>">
                <?php if ( $enabled ) : ?>
                  <span class="check"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="1,6 4.5,9.5 11,2"/></svg></span>
                <?php else : ?>
                  <span class="check" style="background:rgba(0,0,0,0.04);color:#ccc;">—</span>
                <?php endif; ?>
                <?php echo esc_html( $feat['text'] ); ?>
              </li>
            <?php endforeach; ?>
          </ul>
          <a href="<?php echo esc_url( $demo_url ); ?>" class="pricing-btn pricing-btn-primary">Dùng thử miễn phí</a>
        </div>

        <!-- GÓI CAO CẤP -->
        <div class="pricing-card">
          <div class="pricing-card-header">
            <div class="pricing-tier"><?php echo esc_html( $prem_name ); ?></div>
            <div class="pricing-price">
              <span class="pricing-amount" data-monthly="<?php echo esc_attr( $prem_raw ); ?>"><?php echo esc_html( $prem_price ); ?></span>
              <span class="pricing-currency">đ</span>
            </div>
            <div class="pricing-period">/ tháng · không giới hạn phòng</div>
            <div class="pricing-rooms">Dành cho chuỗi cơ sở, ký túc xá lớn</div>
          </div>
          <p class="pricing-card-desc"><?php echo esc_html( $prem_desc ); ?></p>
          <ul class="pricing-features">
            <?php foreach ( $prem_feats as $feat ) :
                $enabled = ! empty( $feat['enabled'] );
            ?>
              <li class="<?php echo $enabled ? '' : 'muted'; ?>">
                <?php if ( $enabled ) : ?>
                  <span class="check"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="1,6 4.5,9.5 11,2"/></svg></span>
                <?php else : ?>
                  <span class="check" style="background:rgba(0,0,0,0.04);color:#ccc;">—</span>
                <?php endif; ?>
                <?php echo esc_html( $feat['text'] ); ?>
              </li>
            <?php endforeach; ?>
          </ul>
          <a href="<?php echo esc_url( $demo_url ); ?>" class="pricing-btn pricing-btn-orange">Dùng thử miễn phí</a>
        </div>

      </div>

      <p class="pricing-note">Bạn có hơn 60 phòng hoặc cần giải pháp riêng?
        <a href="<?php echo esc_url( $contact_url ); ?>">Liên hệ tư vấn doanh nghiệp →</a>
      </p>
    </div>
  </div>

  <!-- ── So sánh tính năng ── -->
  <div class="pricing-compare">
    <div class="pricing-compare-inner">
      <h2>So sánh chi tiết các gói</h2>
      <table class="compare-table">
        <thead>
          <tr>
            <th style="width:44%">Tính năng</th>
            <th>Cơ Bản</th>
            <th class="featured-col">Chuyên Nghiệp</th>
            <th>Cao Cấp</th>
          </tr>
        </thead>
        <tbody>
          <tr class="cat-row"><td colspan="4">Quản lý phòng &amp; tài sản</td></tr>
          <tr><td>Số phòng tối đa</td><td>15</td><td>60</td><td>Không giới hạn</td></tr>
          <tr><td>Sơ đồ phòng trực quan</td><td class="check-yes">✓</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
          <tr><td>Quản lý đa cơ sở</td><td class="check-no">—</td><td class="check-no">—</td><td class="check-yes">✓</td></tr>

          <tr class="cat-row"><td colspan="4">Hợp đồng &amp; cư trú</td></tr>
          <tr><td>Hợp đồng thuê phòng</td><td class="check-yes">✓</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
          <tr><td>Hợp đồng điện tử &amp; chữ ký số</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
          <tr><td>Quản lý tạm trú / tạm vắng</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
          <tr><td>Lịch sử cư trú &amp; hồ sơ khách</td><td class="check-yes">✓</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>

          <tr class="cat-row"><td colspan="4">Điện – nước – dịch vụ</td></tr>
          <tr><td>Ghi nhận chỉ số điện nước</td><td class="check-yes">✓</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
          <tr><td>Tự động tính phí theo kỳ</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
          <tr><td>Thông báo đến ngày thanh toán</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>

          <tr class="cat-row"><td colspan="4">Tài chính &amp; báo cáo</td></tr>
          <tr><td>Thu chi &amp; công nợ</td><td class="check-yes">✓</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
          <tr><td>Xuất hóa đơn điện tử</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
          <tr><td>Dashboard vận hành</td><td class="check-yes">Cơ bản</td><td class="check-yes">Nâng cao</td><td class="check-yes">AI + tùy chỉnh</td></tr>
          <tr><td>Tích hợp thanh toán online</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
          <tr><td>Tích hợp kênh OTA</td><td class="check-no">—</td><td class="check-no">—</td><td class="check-yes">✓</td></tr>
          <tr><td>Tích hợp API mở</td><td class="check-no">—</td><td class="check-no">—</td><td class="check-yes">✓</td></tr>

          <tr class="cat-row"><td colspan="4">Hỗ trợ &amp; triển khai</td></tr>
          <tr><td>Số tài khoản nhân viên</td><td>2</td><td>Không giới hạn</td><td>Không giới hạn</td></tr>
          <tr><td>Hỗ trợ kỹ thuật</td><td>Chat &amp; hotline</td><td>Ưu tiên 24/7</td><td>Account Manager</td></tr>
          <tr><td>Đào tạo &amp; triển khai tận nơi</td><td class="check-no">—</td><td class="check-no">—</td><td class="check-yes">✓</td></tr>
          <tr><td>SLA uptime</td><td>99.5%</td><td>99.7%</td><td>99.9%</td></tr>
        </tbody>
      </table>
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
