<?php
/**
 * Template Name: StayCloud Contact
 * Description: Trang liên hệ – H2 Full CMS Mode
 *
 * @package StayCloud
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$title       = sc_f( 'sc_contact_title',       'Liên hệ' );
$form_title  = sc_f( 'sc_contact_form_title',  'Liên hệ với chúng tôi' );
$map_url     = sc_f( 'sc_contact_map_url',     'https://maps.google.com/maps?q=Saigon+Trade+Center,+37+Ton+Duc+Thang,+Quan+1,+Ho+Chi+Minh+City&output=embed&hl=vi&z=16' );
$map_address = sc_f( 'sc_contact_map_address', 'Tầng 19 – Tòa nhà Saigon Trade Center<br>37 Tôn Đức Thắng – Phường Sài Gòn – TP. HCM' );
$hotline     = sc_opt( 'sc_hotline',    '0919 601 909' );
$hotline_h   = sc_opt( 'sc_hotline_href', '0919601909' );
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

  <!-- ── Contact Hero ── -->
  <div class="contact-hero">
    <div>
      <h1><?php echo esc_html( $title ); ?></h1>
      <div class="contact-hero-line"></div>
    </div>
  </div>

  <!-- ── Contact Form Section ── -->
  <div class="contact-form-section">
    <div class="contact-form-inner">
      <h2><?php echo esc_html( $form_title ); ?></h2>
      <form method="post" action="" id="sc-contact-form">
        <?php wp_nonce_field( 'sc_contact_submit', 'sc_contact_nonce' ); ?>
        <div class="contact-row">
          <div class="contact-field">
            <label for="c-name">Họ và Tên</label>
            <input id="c-name" name="sc_name" type="text" placeholder="Nhập họ và tên của bạn" required>
          </div>
          <div class="contact-field">
            <label for="c-phone">Số điện thoại</label>
            <input id="c-phone" name="sc_phone" type="tel" placeholder="Nhập số điện thoại" required
                   pattern="^(0|[+]84)[0-9]{9,10}$"
                   title="Vui lòng nhập số điện thoại hợp lệ (0xxxxxxxxx hoặc +84xxxxxxxxx)">
          </div>
        </div>
        <div class="contact-field">
          <label for="c-email">Email</label>
          <input id="c-email" name="sc_email" type="email" placeholder="Nhập địa chỉ email" required>
        </div>
        <div class="contact-field">
          <label for="c-message">Lời nhắn</label>
          <textarea id="c-message" name="sc_message" placeholder="Nhập lời nhắn của bạn..." required minlength="10"></textarea>
        </div>
        <button type="submit" class="contact-submit-btn">Gửi liên hệ</button>
        <div id="sc-contact-msg" style="margin-top:1rem;font-size:0.9rem;"></div>
      </form>
    </div>
  </div>

  <!-- ── Map Section ── -->
  <div class="contact-map-section">
    <div class="contact-map-inner">
      <div class="contact-map-address">
        <h3><?php echo wp_kses( $map_address, array( 'br' => array() ) ); ?></h3>
      </div>
      <div class="contact-map-embed">
        <iframe
          title="Bản đồ StayCloud"
          src="<?php echo esc_url( $map_url ); ?>"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>
  </div>

</main>

<?php get_template_part( 'inc/shared-footer' ); ?>
<?php get_template_part( 'inc/shared-js' ); ?>

<script>
(function() {
  var form = document.getElementById('sc-contact-form');
  var msg  = document.getElementById('sc-contact-msg');
  if (!form) return;
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    var data = new FormData(form);
    data.append('action', 'sc_contact_form');
    fetch('<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>', {
      method: 'POST',
      body: data
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
      if (res.success) {
        msg.style.color = '#059669';
        msg.textContent = 'Cảm ơn bạn! Chúng tôi sẽ liên hệ lại trong thời gian sớm nhất.';
        form.reset();
      } else {
        msg.style.color = '#dc2626';
        msg.textContent = res.data || 'Có lỗi xảy ra. Vui lòng thử lại.';
      }
    })
    .catch(function() {
      msg.style.color = '#dc2626';
      msg.textContent = 'Không thể gửi. Vui lòng thử lại sau.';
    });
  });
})();
</script>

<?php
ob_start();
wp_footer();
$wf = ob_get_clean();
$wf = preg_replace( '/<link[^>]*rel=[\'"]stylesheet[\'"][^>]*>/i', '', $wf );
echo $wf;
?>
</body>
</html>
