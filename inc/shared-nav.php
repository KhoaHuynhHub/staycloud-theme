<?php
/**
 * Shared Navigation — dùng chung cho tất cả H2 page templates
 * Thay onclick navigateTo() → href permalink thật qua sc_page_url()
 */
if ( ! function_exists( 'sc_page_url' ) ) {
    function sc_page_url( $slug ) {
        $page = get_page_by_path( $slug );
        return $page ? get_permalink( $page->ID ) : home_url( '/' . $slug . '/' );
    }
}

$_logo_url = '';
$_logo_id  = get_theme_mod( 'custom_logo' );
if ( $_logo_id ) {
    $_logo_url = wp_get_attachment_image_url( $_logo_id, 'full' );
}

$_blog_url      = get_post_type_archive_link( 'sc_blog' ) ?: home_url( '/blog/' );
$_feat_room_url = sc_page_url( 'tinh-nang/quan-ly-phong' );
$_feat_ten_url  = sc_page_url( 'tinh-nang/quan-ly-nguoi-thue' );
$_feat_con_url  = sc_page_url( 'tinh-nang/quan-ly-hop-dong' );
$_feat_dnu_url  = sc_page_url( 'tinh-nang/quan-ly-dien-nuoc-dich-vu' );
$_feat_tch_url  = sc_page_url( 'tinh-nang/quan-ly-thu-chi-cong-no' );
$_feat_dsh_url  = sc_page_url( 'tinh-nang/dashboard-bao-cao-van-hanh' );
$_feat_sec_url  = sc_page_url( 'tinh-nang/phan-quyen-bao-mat-du-lieu' );
$_sol_nha_url   = sc_page_url( 'giai-phap/nha-tro' );
$_sol_hom_url   = sc_page_url( 'giai-phap/homestay' );
$_sol_can_url   = sc_page_url( 'giai-phap/can-ho-dich-vu' );
$_sol_kyt_url   = sc_page_url( 'giai-phap/ky-tuc-xa' );
$_pricing_url   = sc_page_url( 'bang-gia' );
$_contact_url   = sc_page_url( 'lien-he' );
$_demo_url      = sc_page_url( 'dang-ky' );
?>
<nav id="main-nav">
    <a class="nav-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <img
        src="<?php echo esc_url( $_logo_url ); ?>"
        id="nav-logo-img" alt="StayCloud" style="height:30px;width:auto;display:block;">
    </a>
    <ul class="nav-links">
      <li class="nav-item">
        <a href="#">Tính năng <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg></a>
        <div class="dropdown">
          <a href="<?php echo esc_url( $_feat_room_url ); ?>">Quản lý phòng &amp; sơ đồ tòa nhà</a>
          <a href="<?php echo esc_url( $_feat_ten_url ); ?>">Quản lý người thuê &amp; hồ sơ cư trú</a>
          <a href="<?php echo esc_url( $_feat_con_url ); ?>">Quản lý hợp đồng &amp; tiền cọc</a>
          <a href="<?php echo esc_url( $_feat_dnu_url ); ?>">Quản lý điện nước &amp; dịch vụ</a>
          <a href="<?php echo esc_url( $_feat_tch_url ); ?>">Quản lý thu chi &amp; công nợ</a>
          <a href="<?php echo esc_url( $_feat_dsh_url ); ?>">Dashboard &amp; báo cáo vận hành</a>
          <a href="<?php echo esc_url( $_feat_sec_url ); ?>">Phân quyền &amp; bảo mật dữ liệu</a>
        </div>
      </li>
      <li class="nav-item">
        <a href="#">Giải pháp <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg></a>
        <div class="dropdown">
          <a href="<?php echo esc_url( $_sol_nha_url ); ?>">Nhà trọ</a>
          <a href="<?php echo esc_url( $_sol_hom_url ); ?>">Homestay</a>
          <a href="<?php echo esc_url( $_sol_can_url ); ?>">Căn hộ dịch vụ</a>
          <a href="<?php echo esc_url( $_sol_kyt_url ); ?>">Ký túc xá</a>
        </div>
      </li>
      <li class="nav-item"><a href="<?php echo esc_url( $_pricing_url ); ?>">Bảng giá</a></li>
      <li class="nav-item">
        <a href="<?php echo esc_url( $_blog_url ); ?>">Blog <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg></a>
        <div class="dropdown">
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'tin-tuc-nganh-luu-tru', $_blog_url ) ); ?>">Tin tức ngành lưu trú</a>
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'kien-thuc-van-hanh', $_blog_url ) ); ?>">Kiến thức vận hành</a>
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'phap-ly-an-toan', $_blog_url ) ); ?>">Pháp lý &amp; An toàn</a>
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'meo-hay-toi-uu', $_blog_url ) ); ?>">Mẹo hay &amp; Tối ưu</a>
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'cau-chuyen-thanh-cong', $_blog_url ) ); ?>">Câu chuyện thành công</a>
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'khuyen-mai-uu-dai', $_blog_url ) ); ?>">Khuyến mãi &amp; Ưu đãi</a>
        </div>
      </li>
      <li class="nav-item"><a href="<?php echo esc_url( $_contact_url ); ?>">Liên hệ</a></li>
    </ul>
    <a href="<?php echo esc_url( $_demo_url ); ?>" class="nav-cta">Đăng ký Demo</a>
    <button class="hamburger-btn" id="hamburger-btn" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </nav>

  <!-- Mobile Menu Overlay -->
  <div class="mobile-menu" id="mobile-menu">
    <div class="mobile-menu-inner">
      <!-- Tính năng -->
      <div class="mobile-nav-item" id="mob-features">
        <button class="mobile-nav-link" onclick="toggleMobileDropdown('mob-features')">
          Tính năng
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </button>
        <div class="mobile-dropdown">
          <a href="<?php echo esc_url( $_feat_room_url ); ?>">Quản lý phòng &amp; sơ đồ tòa nhà</a>
          <a href="<?php echo esc_url( $_feat_ten_url ); ?>">Quản lý người thuê &amp; hồ sơ cư trú</a>
          <a href="<?php echo esc_url( $_feat_con_url ); ?>">Quản lý hợp đồng &amp; tiền cọc</a>
          <a href="<?php echo esc_url( $_feat_dnu_url ); ?>">Quản lý điện nước &amp; dịch vụ</a>
          <a href="<?php echo esc_url( $_feat_tch_url ); ?>">Quản lý thu chi &amp; công nợ</a>
          <a href="<?php echo esc_url( $_feat_dsh_url ); ?>">Dashboard &amp; báo cáo vận hành</a>
          <a href="<?php echo esc_url( $_feat_sec_url ); ?>">Phân quyền &amp; bảo mật dữ liệu</a>
        </div>
      </div>
      <!-- Giải pháp -->
      <div class="mobile-nav-item" id="mob-solutions">
        <button class="mobile-nav-link" onclick="toggleMobileDropdown('mob-solutions')">
          Giải pháp
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </button>
        <div class="mobile-dropdown">
          <a href="<?php echo esc_url( $_sol_nha_url ); ?>">Nhà trọ</a>
          <a href="<?php echo esc_url( $_sol_hom_url ); ?>">Homestay</a>
          <a href="<?php echo esc_url( $_sol_can_url ); ?>">Căn hộ dịch vụ</a>
          <a href="<?php echo esc_url( $_sol_kyt_url ); ?>">Ký túc xá</a>
        </div>
      </div>
      <!-- Simple links -->
      <div class="mobile-nav-item">
        <a href="<?php echo esc_url( $_pricing_url ); ?>" class="mobile-nav-link">Bảng giá</a>
      </div>
      <div class="mobile-nav-item" id="mob-blog">
        <button class="mobile-nav-link" onclick="toggleMobileDropdown('mob-blog')">
          Blog
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </button>
        <div class="mobile-dropdown">
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'tin-tuc-nganh-luu-tru', $_blog_url ) ); ?>">Tin tức ngành lưu trú</a>
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'kien-thuc-van-hanh', $_blog_url ) ); ?>">Kiến thức vận hành</a>
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'phap-ly-an-toan', $_blog_url ) ); ?>">Pháp lý &amp; An toàn</a>
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'meo-hay-toi-uu', $_blog_url ) ); ?>">Mẹo hay &amp; Tối ưu</a>
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'cau-chuyen-thanh-cong', $_blog_url ) ); ?>">Câu chuyện thành công</a>
          <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', 'khuyen-mai-uu-dai', $_blog_url ) ); ?>">Khuyến mãi &amp; Ưu đãi</a>
        </div>
      </div>
      <div class="mobile-nav-item">
        <a href="<?php echo esc_url( $_contact_url ); ?>" class="mobile-nav-link">Liên hệ</a>
      </div>
      <div class="mobile-menu-actions">
        <a href="<?php echo esc_url( $_demo_url ); ?>" class="nav-cta">Đăng ký Demo</a>
      </div>
    </div>
  </div>
