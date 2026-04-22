<?php
/**
 * Archive Template: sc_blog CPT
 * URL: /blog/
 *
 * @package StayCloud
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$current_cat = isset( $_GET['sc_blog_cat'] ) ? sanitize_key( $_GET['sc_blog_cat'] ) : '';

$categories = array(
    array( 'slug' => '',                       'name' => 'Tất cả' ),
    array( 'slug' => 'tin-tuc-nganh-luu-tru',  'name' => 'Tin tức ngành lưu trú' ),
    array( 'slug' => 'kien-thuc-van-hanh',      'name' => 'Kiến thức vận hành' ),
    array( 'slug' => 'phap-ly-an-toan',         'name' => 'Pháp lý & An toàn' ),
    array( 'slug' => 'meo-hay-toi-uu',          'name' => 'Mẹo hay & Tối ưu' ),
    array( 'slug' => 'cau-chuyen-thanh-cong',   'name' => 'Câu chuyện thành công' ),
    array( 'slug' => 'khuyen-mai-uu-dai',       'name' => 'Khuyến mãi & Ưu đãi' ),
);

$blog_archive_url = get_post_type_archive_link( 'sc_blog' );

// WP_Query for current view
$query_args = array(
    'post_type'      => 'sc_blog',
    'posts_per_page' => 12,
    'paged'          => max( 1, get_query_var( 'paged' ) ),
);
if ( $current_cat ) {
    $query_args['tax_query'] = array(
        array(
            'taxonomy' => 'sc_blog_cat',
            'field'    => 'slug',
            'terms'    => $current_cat,
        ),
    );
}
$blog_query = new WP_Query( $query_args );

// Sidebar: latest posts excluding current category
$sidebar_args = array(
    'post_type'      => 'sc_blog',
    'posts_per_page' => 8,
    'orderby'        => 'date',
    'order'          => 'DESC',
);
if ( $current_cat ) {
    $sidebar_args['tax_query'] = array(
        array(
            'taxonomy' => 'sc_blog_cat',
            'field'    => 'slug',
            'terms'    => $current_cat,
            'operator' => 'NOT IN',
        ),
    );
}
$sidebar_query = new WP_Query( $sidebar_args );

$page_title = 'Blog';
if ( $current_cat ) {
    foreach ( $categories as $c ) {
        if ( $c['slug'] === $current_cat ) {
            $page_title = $c['name'];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo esc_html( $page_title ); ?> – StayCloud</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,400&display=swap" rel="stylesheet">
  <?php get_template_part( 'inc/shared-css' ); ?>
  <?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>

<?php get_template_part( 'inc/shared-nav' ); ?>

<main style="padding-top:72px;">

  <!-- ── Breadcrumb ── -->
  <div class="blog-breadcrumb-bar">
    <div class="blog-breadcrumb-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
      <span class="blog-breadcrumb-sep">&rsaquo;</span>
      <?php if ( $current_cat ) : ?>
        <a href="<?php echo esc_url( $blog_archive_url ); ?>">Blog</a>
        <span class="blog-breadcrumb-sep">&rsaquo;</span>
        <span class="blog-breadcrumb-current"><?php echo esc_html( $page_title ); ?></span>
      <?php else : ?>
        <span class="blog-breadcrumb-current">Blog</span>
      <?php endif; ?>
    </div>
  </div>

  <!-- ── Blog Container ── -->
  <div class="blog-page-container">
    <div class="blog-page-wrap">

      <!-- ── Main Content ── -->
      <div class="blog-page-main">

        <?php if ( $current_cat ) : ?>
          <!-- Single category view -->
          <div class="blog-cat-detail-header">
            <h2><?php echo esc_html( $page_title ); ?></h2>
          </div>
          <div class="blog-section-grid blog-section-grid--wide">
            <?php if ( $blog_query->have_posts() ) :
                while ( $blog_query->have_posts() ) : $blog_query->the_post();
                    $thumb = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
                    if ( ! $thumb ) $thumb = sc_f( 'sc_blog_image', '', get_the_ID() );
            ?>
              <a href="<?php the_permalink(); ?>" class="blog-card">
                <div class="blog-card-img-wrap">
                  <?php if ( $thumb ) : ?>
                    <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="blog-card-img" loading="lazy">
                  <?php endif; ?>
                </div>
                <div class="blog-card-content">
                  <h3 class="blog-card-title"><?php the_title(); ?></h3>
                  <span class="blog-card-date"><?php echo get_the_date( 'd/m/Y' ); ?></span>
                </div>
              </a>
            <?php endwhile; wp_reset_postdata();
            else : ?>
              <div class="blog-empty" style="grid-column:1/-1">
                <p>Chưa có bài viết nào trong chuyên mục này.</p>
              </div>
            <?php endif; ?>
          </div>

        <?php else : ?>
          <!-- All categories view -->
          <?php foreach ( $categories as $cat ) :
              if ( ! $cat['slug'] ) continue;
              $cat_query = new WP_Query( array(
                  'post_type'      => 'sc_blog',
                  'posts_per_page' => 4,
                  'tax_query'      => array(
                      array(
                          'taxonomy' => 'sc_blog_cat',
                          'field'    => 'slug',
                          'terms'    => $cat['slug'],
                      ),
                  ),
              ) );
              if ( ! $cat_query->have_posts() ) continue;
          ?>
            <div class="blog-cat-section">
              <div class="blog-section-header">
                <h2><?php echo esc_html( $cat['name'] ); ?></h2>
                <a href="<?php echo esc_url( add_query_arg( 'sc_blog_cat', $cat['slug'], $blog_archive_url ) ); ?>"
                   class="blog-section-viewall">Xem tất cả &rsaquo;</a>
              </div>
              <div class="blog-section-grid">
                <?php while ( $cat_query->have_posts() ) : $cat_query->the_post();
                    $thumb = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
                    if ( ! $thumb ) $thumb = sc_f( 'sc_blog_image', '', get_the_ID() );
                ?>
                  <a href="<?php the_permalink(); ?>" class="blog-card">
                    <div class="blog-card-img-wrap">
                      <?php if ( $thumb ) : ?>
                        <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="blog-card-img" loading="lazy">
                      <?php endif; ?>
                    </div>
                    <div class="blog-card-content">
                      <h3 class="blog-card-title"><?php the_title(); ?></h3>
                      <span class="blog-card-date"><?php echo get_the_date( 'd/m/Y' ); ?></span>
                    </div>
                  </a>
                <?php endwhile; wp_reset_postdata(); ?>
              </div>
            </div>
          <?php endforeach; ?>

        <?php endif; ?>

        <!-- ── Pagination ── -->
        <?php if ( $blog_query->max_num_pages > 1 ) : ?>
          <div style="text-align:center;margin-top:2.5rem;">
            <?php
            echo paginate_links( array(
                'total'   => $blog_query->max_num_pages,
                'current' => max( 1, get_query_var( 'paged' ) ),
            ) );
            ?>
          </div>
        <?php endif; ?>

      </div><!-- /.blog-page-main -->

      <!-- ── Sidebar ── -->
      <aside class="blog-page-sidebar">
        <div class="blog-sidebar-box">
          <h3>Bài viết nổi bật</h3>
          <ul class="blog-sidebar-list">
            <?php if ( $sidebar_query->have_posts() ) :
                while ( $sidebar_query->have_posts() ) : $sidebar_query->the_post(); ?>
              <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
            <?php endwhile; wp_reset_postdata();
            endif; ?>
          </ul>
        </div>
      </aside>

    </div><!-- /.blog-page-wrap -->
  </div><!-- /.blog-page-container -->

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
