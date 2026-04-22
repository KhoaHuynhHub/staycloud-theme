<?php
/**
 * Shared Footer — dùng chung cho tất cả H2 page templates
 * sc_opt() fallback về default nếu SCF Free không có Options Page
 */
if ( ! function_exists( 'sc_opt' ) ) {
    function sc_opt( $key, $default = '' ) {
        if ( ! function_exists( 'get_field' ) ) return $default;
        $val = get_field( $key, 'option' );
        return ( $val !== null && $val !== '' && $val !== false ) ? $val : $default;
    }
}
if ( ! function_exists( 'sc_page_url' ) ) {
    function sc_page_url( $slug ) {
        $page = get_page_by_path( $slug );
        return $page ? get_permalink( $page->ID ) : home_url( '/' . $slug . '/' );
    }
}

// Với SCF Free không có Options Page → đọc từ group_sc_landing (H1) trên front page
// Fallback: get_field() không truyền post_id → lấy từ page hiện tại hoặc dùng default
$_logo_url     = '';
$_logo_id      = get_theme_mod( 'custom_logo' );
if ( $_logo_id ) $_logo_url = wp_get_attachment_image_url( $_logo_id, 'full' );

// Thử đọc từ Options Page (SCF Pro) trước, fallback về front page ID, rồi default
function _sc_global( $key, $default ) {
    if ( ! function_exists( 'get_field' ) ) return $default;
    // 1. Options Page (SCF Pro)
    $val = get_field( $key, 'option' );
    if ( $val !== null && $val !== '' && $val !== false ) return $val;
    // 2. Front page (H1 fields)
    $front_id = get_option( 'page_on_front' );
    if ( $front_id ) {
        $val = get_field( $key, $front_id );
        if ( $val !== null && $val !== '' && $val !== false ) return $val;
    }
    return $default;
}

$_hotline      = _sc_global( 'sc_hotline',       '0919 601 909' );
$_hotline_href = _sc_global( 'sc_hotline_href',  '0919601909' );
$_email        = _sc_global( 'sc_email',         'support@staycloud.vn' );
$_mst          = _sc_global( 'sc_mst',           '0123456789' );
$_copyright    = _sc_global( 'sc_copyright_year', date( 'Y' ) );
$_zalo_url     = _sc_global( 'sc_zalo_url',      'https://zalo.me/0919601909' );
$_messenger    = _sc_global( 'sc_messenger_url',  'https://m.me/' );

$_blog_url     = get_post_type_archive_link( 'sc_blog' ) ?: home_url( '/blog/' );
?>
    <footer>
      <div class="footer-wrap">
        <div class="footer-top">
          <div class="footer-brand">
            <img id="footer-logo-img" src="<?php echo esc_url( $_logo_url ); ?>" alt="StayCloud" style="height:36px;width:auto;display:block;margin-bottom:0.75rem;">
            <p>Phần mềm quản lý lưu trú chuyên nghiệp. Chuẩn hóa vận hành, an toàn pháp lý, phát triển bền vững cho mọi mô hình lưu trú tại Việt Nam.</p>
            <ul style="list-style:none;padding:0;margin-top:1rem;display:flex;flex-direction:column;gap:0.45rem;">
              <li style="font-size:0.82rem;color:#7A98B2;"><span style="color:#a0b4c8;font-weight:600;margin-right:0.4rem;">MST:</span><?php echo esc_html( $_mst ); ?></li>
              <li style="font-size:0.82rem;color:#7A98B2;"><span style="color:#a0b4c8;font-weight:600;margin-right:0.4rem;">Hotline:</span><a href="tel:<?php echo esc_attr( $_hotline_href ); ?>" style="color:#7A98B2;text-decoration:none;"><?php echo esc_html( $_hotline ); ?></a></li>
              <li style="font-size:0.82rem;color:#7A98B2;"><span style="color:#a0b4c8;font-weight:600;margin-right:0.4rem;">Email:</span><a href="mailto:<?php echo esc_attr( $_email ); ?>" style="color:#7A98B2;text-decoration:none;"><?php echo esc_html( $_email ); ?></a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Sản phẩm</h4>
            <ul>
              <li><a href="<?php echo esc_url( sc_page_url( 'tinh-nang/quan-ly-phong' ) ); ?>">Quản lý phòng</a></li>
              <li><a href="<?php echo esc_url( sc_page_url( 'tinh-nang/quan-ly-hop-dong' ) ); ?>">Hợp đồng &amp; cọc</a></li>
              <li><a href="<?php echo esc_url( sc_page_url( 'tinh-nang/quan-ly-dien-nuoc-dich-vu' ) ); ?>">Điện nước</a></li>
              <li><a href="<?php echo esc_url( sc_page_url( 'tinh-nang/phan-quyen-bao-mat-du-lieu' ) ); ?>">Tạm trú – Tạm vắng</a></li>
              <li><a href="<?php echo esc_url( sc_page_url( 'tinh-nang/dashboard-bao-cao-van-hanh' ) ); ?>">Dashboard</a></li>
              <li><a href="<?php echo esc_url( sc_page_url( 'bang-gia' ) ); ?>">Bảng giá</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Giải pháp</h4>
            <ul>
              <li><a href="<?php echo esc_url( sc_page_url( 'giai-phap/nha-tro' ) ); ?>">Nhà trọ</a></li>
              <li><a href="<?php echo esc_url( sc_page_url( 'giai-phap/homestay' ) ); ?>">Homestay</a></li>
              <li><a href="<?php echo esc_url( sc_page_url( 'giai-phap/can-ho-dich-vu' ) ); ?>">Căn hộ dịch vụ</a></li>
              <li><a href="<?php echo esc_url( sc_page_url( 'giai-phap/ky-tuc-xa' ) ); ?>">Ký túc xá</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Hỗ trợ</h4>
            <ul>
              <li><a href="<?php echo esc_url( $_blog_url ); ?>">Blog</a></li>
              <li><a href="#">Hướng dẫn sử dụng</a></li>
              <li><a href="<?php echo esc_url( sc_page_url( 'lien-he' ) ); ?>">Liên hệ</a></li>
              <li><a href="#">Chính sách bảo mật</a></li>
              <li><a href="#">Điều khoản dịch vụ</a></li>
            </ul>
          </div>
        </div>
        <div class="footer-bottom"><span>Copyright &copy; <?php echo esc_html( $_copyright ); ?> StayCloud. All Rights Reserved</span></div>
      </div>
    </footer>

  <!-- Global Floating Actions -->
  <div class="global-float-btns">
    <a href="<?php echo esc_url( $_messenger ); ?>" target="_blank" class="global-float-messenger" title="Messenger">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="white">
        <path d="M12 0C5.374 0 0 4.975 0 11.111c0 3.497 1.745 6.616 4.472 8.652V24l4.086-2.242c1.09.301 2.246.464 3.442.464 6.626 0 12-4.974 12-11.111C24 4.975 18.626 0 12 0zm1.194 14.963l-3.055-3.26-5.963 3.26L10.732 8l3.131 3.259L19.752 8l-6.558 6.963z" />
      </svg>
    </a>
    <a href="<?php echo esc_url( $_zalo_url ); ?>" target="_blank" class="global-float-zalo" title="Zalo">
      <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="48" height="48" viewBox="0,0,256,256">
        <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal">
          <g transform="scale(5.33333,5.33333)">
            <path d="M15,36v-29.173l-1.211,-0.811c-5.149,2.067 -8.789,7.096 -8.789,12.984v10c0,7.732 6.268,14 14,14h10c4.722,0 8.883,-2.348 11.417,-5.931v-1.069z" fill="#ffffff"></path>
            <path d="M29,5h-10c-1.845,0 -3.601,0.366 -5.214,1.014c-3.333,3.236 -5.786,8.514 -5.786,12.986c0,6.771 0.936,10.735 3.712,14.607c0.216,0.301 0.357,0.653 0.376,1.022c0.043,0.835 -0.129,2.365 -1.634,3.742c-0.162,0.148 -0.059,0.419 0.16,0.428c0.942,0.041 2.843,-0.014 4.797,-0.877c0.557,-0.246 1.191,-0.203 1.729,0.083c3.313,1.759 7.193,1.995 10.86,1.995c4.676,0 9.339,-1.04 12.417,-2.916c1.621,-2.285 2.583,-5.07 2.583,-8.084v-10c0,-7.732 -6.268,-14 -14,-14z" fill="#0088ff"></path>
            <path d="M36.75,27c-2.067,0 -3.75,-1.683 -3.75,-3.75c0,-2.067 1.683,-3.75 3.75,-3.75c2.067,0 3.75,1.683 3.75,3.75c0,2.067 -1.683,3.75 -3.75,3.75zM36.75,21c-1.24,0 -2.25,1.01 -2.25,2.25c0,1.24 1.01,2.25 2.25,2.25c1.24,0 2.25,-1.01 2.25,-2.25c0,-1.24 -1.01,-2.25 -2.25,-2.25z" fill="#ffffff"></path>
            <path d="M31.5,27h-1c-0.276,0 -0.5,-0.224 -0.5,-0.5v-8.5h1.5z" fill="#ffffff"></path>
            <path d="M27,19.75v0.519c-0.629,-0.476 -1.403,-0.769 -2.25,-0.769c-2.067,0 -3.75,1.683 -3.75,3.75c0,2.067 1.683,3.75 3.75,3.75c0.847,0 1.621,-0.293 2.25,-0.769v0.269c0,0.276 0.224,0.5 0.5,0.5h1v-7.25zM24.75,25.5c-1.24,0 -2.25,-1.01 -2.25,-2.25c0,-1.24 1.01,-2.25 2.25,-2.25c1.24,0 2.25,1.01 2.25,2.25c0,1.24 -1.01,2.25 -2.25,2.25z" fill="#ffffff"></path>
            <path d="M21.25,18h-8v1.5h5.321l-5.571,6.5h0.026c-0.163,0.211 -0.276,0.463 -0.276,0.75v0.25h7.5c0.276,0 0.5,-0.224 0.5,-0.5v-1h-5.321l5.571,-6.5h-0.026c0.163,-0.211 0.276,-0.463 0.276,-0.75z" fill="#ffffff"></path>
          </g>
        </g>
      </svg>
    </a>
    <a href="tel:<?php echo esc_attr( $_hotline_href ); ?>" class="global-float-phone" title="Hotline">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
      </svg>
    </a>
  </div>
