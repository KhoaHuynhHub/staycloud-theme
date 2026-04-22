<?php

/**
 * Single Template: sc_blog CPT
 *
 * @package StayCloud
 */
if (! defined('ABSPATH')) {
  exit;
}

if (! have_posts()) {
  wp_redirect(get_post_type_archive_link('sc_blog'));
  exit;
}
the_post();

$post_id    = get_the_ID();
$post_title = get_the_title();
$post_date  = get_the_date('d/m/Y');
$post_author = sc_f('sc_blog_author', get_the_author(), $post_id);
$post_img   = get_the_post_thumbnail_url($post_id, 'large');
if (! $post_img) {
  $post_img = sc_f('sc_blog_image', '', $post_id);
}
$post_content  = sc_f('sc_blog_content', get_the_content(), $post_id);
$post_excerpt  = sc_f('sc_blog_excerpt', get_the_excerpt(), $post_id);

// Category
$cats = get_the_terms($post_id, 'sc_blog_cat');
$cat_name = ($cats && ! is_wp_error($cats)) ? $cats[0]->name : '';
$cat_slug = ($cats && ! is_wp_error($cats)) ? $cats[0]->slug : '';

$blog_archive_url = get_post_type_archive_link('sc_blog');

// Sidebar: related posts (cùng chuyên mục)
$sidebar_args = array(
  'post_type'      => 'sc_blog',
  'posts_per_page' => 8,
  'post__not_in'   => array($post_id),
  'orderby'        => 'date',
  'order'          => 'DESC',
);
if ($cat_slug) {
  $sidebar_args['tax_query'] = array(
    array(
      'taxonomy' => 'sc_blog_cat',
      'field'    => 'slug',
      'terms'    => $cat_slug,
    ),
  );
}
$sidebar_query = new WP_Query($sidebar_args);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo esc_html($post_title); ?> – StayCloud Blog</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,400&display=swap" rel="stylesheet">
  <?php get_template_part('inc/shared-css'); ?>
  <style>
    .sc-single-wrap {
      max-width: 1100px;
      margin: 0 auto;
      padding: 2.5rem 1.5rem 4rem;
      display: flex;
      gap: 3rem;
      align-items: flex-start;
    }

    .sc-single-main {
      flex: 1;
      min-width: 0;
    }

    .sc-single-hero-img {
      width: 100%;
      max-height: 440px;
      object-fit: cover;
      border-radius: 14px;
      margin-bottom: 2rem;
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
    }

    .sc-single-meta {
      display: flex;
      align-items: center;
      gap: 1rem;
      font-size: 0.82rem;
      color: #7A98B2;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
    }

    .sc-single-cat {
      background: rgba(100, 210, 230, 0.18);
      color: var(--sky);
      border-radius: 4px;
      padding: 0.2rem 0.65rem;
      font-size: 0.78rem;
      font-weight: 600;
    }

    .sc-single-title {
      font-size: clamp(1.5rem, 3.5vw, 2.2rem);
      font-weight: 700;
      color: #0F2133;
      line-height: 1.3;
      margin-bottom: 1.5rem;
    }

    .sc-single-body {
      font-size: 1rem;
      line-height: 1.85;
      color: #1E3A52;
    }

    .sc-single-body h2,
    .sc-single-body h3 {
      color: #0F2133;
      margin-top: 2rem;
      margin-bottom: 2rem;
    }

    .sc-single-body p {
      margin-bottom: 1.1rem;
    }

    .sc-single-body ul,
    .sc-single-body ol {
      padding-left: 1.4rem;
      margin-bottom: 1.1rem;
    }

    .sc-single-body img {
      max-width: 100%;
      border-radius: 8px;
      margin: 1rem 0;
    }

    .sc-single-excerpt {
      font-size: 1rem;
      line-height: 1.75;
      color: #3A5570;
      margin-bottom: 1.75rem;
      padding: 1rem 1.25rem;
      background: #F0F8FD;
      border-left: 3px solid var(--sky);
      border-radius: 0 8px 8px 0;
    }

    /* ── Chuyên mục tag ── */
    .sc-single-bottom {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 1.5rem 4rem;
    }

    .sc-single-cats {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 1.25rem 0;
      border-top: 1px solid #E2EBF3;
      border-bottom: 1px solid #E2EBF3;
      margin-bottom: 2.5rem;
    }

    .sc-single-cats-label {
      font-size: 0.9rem;
      font-weight: 600;
      color: #1E3A52;
    }

    .sc-single-cat-tag {
      display: inline-block;
      border: 1.5px solid var(--sky);
      color: var(--sky);
      border-radius: 20px;
      padding: 0.25rem 1rem;
      font-size: 0.85rem;
      font-weight: 500;
      text-decoration: none;
      transition: background 0.15s, color 0.15s;
    }

    .sc-single-cat-tag:hover {
      background: var(--sky);
      color: white;
    }

/* ── Bài viết mới nhất ── */
    .sc-latest-wrap { margin-top: 0.5rem; }

    .sc-latest-title {
      font-size: 1.1rem;
      font-weight: 700;
      color: #0F2133;
      margin-bottom: 1.25rem;
    }

    .sc-latest-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1.25rem;
    }

    .sc-latest-card {
      text-decoration: none;
      color: inherit;
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid #E2EBF3;
      background: #fff;
      transition: box-shadow 0.18s, transform 0.18s;
    }

    .sc-latest-card:hover {
      box-shadow: 0 6px 24px rgba(0,146,209,0.12);
      transform: translateY(-2px);
    }

    .sc-latest-img-wrap {
      position: relative;
      width: 100%;
      aspect-ratio: 16/9;
      overflow: hidden;
      background: #E0F4FD;
    }

    .sc-latest-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .sc-latest-img-placeholder {
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #E0F4FD, #BAE8FA);
    }

    .sc-latest-cat {
      position: absolute;
      top: 0.5rem;
      left: 0.5rem;
      background: rgba(0,146,209,0.85);
      color: white;
      font-size: 0.65rem;
      font-weight: 700;
      padding: 0.15rem 0.5rem;
      border-radius: 100px;
      backdrop-filter: blur(4px);
    }

    .sc-latest-info {
      padding: 0.75rem;
    }

    .sc-latest-info h4 {
      font-size: 0.85rem;
      font-weight: 600;
      color: #0F2133;
      line-height: 1.4;
      margin: 0 0 0.4rem;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .sc-latest-date {
      font-size: 0.72rem;
      color: #7A98B2;
    }

    @media (max-width: 900px) {
      .sc-latest-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width:768px) {
      .sc-single-wrap {
        flex-direction: column;
      }

      .blog-page-sidebar {
        width: 100%;
      }

      .sc-latest-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 480px) {
      .sc-latest-grid { grid-template-columns: 1fr 1fr; }
    }
  </style>
  <?php wp_head(); ?>
</head>

<body>
  <?php wp_body_open(); ?>

  <?php get_template_part('inc/shared-nav'); ?>

  <main style="padding-top:72px;">

    <!-- ── Breadcrumb ── -->
    <div class="blog-breadcrumb-bar">
      <div class="blog-breadcrumb-inner">
        <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
        <span class="blog-breadcrumb-sep">&rsaquo;</span>
        <a href="<?php echo esc_url($blog_archive_url); ?>">Blog</a>
        <?php if ($cat_name) : ?>
          <span class="blog-breadcrumb-sep">&rsaquo;</span>
          <a href="<?php echo esc_url(add_query_arg('sc_blog_cat', $cat_slug, $blog_archive_url)); ?>"><?php echo esc_html($cat_name); ?></a>
        <?php endif; ?>
        <span class="blog-breadcrumb-sep">&rsaquo;</span>
        <span class="blog-breadcrumb-current"><?php echo esc_html($post_title); ?></span>
      </div>
    </div>

    <div class="blog-page-container">
      <div class="sc-single-wrap">

        <!-- ── Article ── -->
        <div class="sc-single-main">

          <h1 class="sc-single-title"><?php echo esc_html($post_title); ?></h1>

          <div class="sc-single-meta">
            <span><?php echo esc_html($post_date); ?></span>
            <?php if ($post_author) : ?>
              <span>Tác giả: <?php echo esc_html($post_author); ?></span>
            <?php endif; ?>
          </div>

          <?php if ($post_excerpt) : ?>
            <p class="sc-single-excerpt"><?php echo esc_html($post_excerpt); ?></p>
          <?php endif; ?>

          <?php if ($post_img) : ?>
            <img src="<?php echo esc_url($post_img); ?>"
              alt="<?php echo esc_attr($post_title); ?>"
              class="sc-single-hero-img" loading="lazy">
          <?php endif; ?>

          <div class="sc-single-body">
            <?php
            // Nếu có sections repeater → render theo từng section
            if ( function_exists('have_rows') && have_rows('sc_blog_sections', $post_id) ) :
                while ( have_rows('sc_blog_sections', $post_id) ) : the_row();
                    $sec_heading = get_sub_field('sec_heading');
                    $sec_image   = get_sub_field('sec_image');
                    $sec_body    = get_sub_field('sec_body');
            ?>
                <?php if ( $sec_image ) : ?>
                  <img src="<?php echo esc_url($sec_image); ?>"
                       alt="<?php echo esc_attr($sec_heading); ?>"
                       class="sc-section-img" loading="lazy">
                <?php endif; ?>
                <?php if ( $sec_heading ) : ?>
                  <h2><?php echo esc_html($sec_heading); ?></h2>
                <?php endif; ?>
                <?php if ( $sec_body ) : ?>
                  <?php echo wp_kses_post($sec_body); ?>
                <?php endif; ?>
            <?php endwhile;
            else :
                // Fallback: dùng nội dung từ Classic Editor
                echo wp_kses_post($post_content);
            endif; ?>
          </div>
        </div><!-- /.sc-single-main -->

        <!-- ── Sidebar ── -->
        <aside class="blog-page-sidebar" style="position:sticky;top:90px;">
          <div class="blog-sidebar-box">
            <h3>BÀI VIẾT LIÊN QUAN</h3>
            <ul class="blog-sidebar-list">
              <?php if ($sidebar_query->have_posts()) :
                while ($sidebar_query->have_posts()) : $sidebar_query->the_post(); ?>
                  <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
              <?php endwhile;
                wp_reset_postdata();
              endif; ?>
            </ul>
          </div>
        </aside>

      </div><!-- /.sc-single-wrap -->

      <!-- ── Chuyên mục + Bài viết mới nhất ── -->
      <div class="sc-single-bottom">

        <?php if ($cat_name) : ?>
          <div class="sc-single-cats">
            <span class="sc-single-cats-label">Chuyên mục:</span>
            <a href="<?php echo esc_url(add_query_arg('sc_blog_cat', $cat_slug, $blog_archive_url)); ?>"
               class="sc-single-cat-tag"><?php echo esc_html($cat_name); ?></a>
          </div>
        <?php endif; ?>

        <?php
        $latest_query = new WP_Query(array(
            'post_type'      => 'sc_blog',
            'posts_per_page' => 4,
            'post__not_in'   => array($post_id),
            'orderby'        => 'date',
            'order'          => 'DESC',
        ));
        if ($latest_query->have_posts()) :
        ?>
          <div class="sc-latest-wrap">
            <h3 class="sc-latest-title">Bài viết mới nhất</h3>
            <div class="sc-latest-grid">
              <?php while ($latest_query->have_posts()) : $latest_query->the_post();
                  $lthumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                  if (!$lthumb) $lthumb = sc_f('sc_blog_image', '', get_the_ID());
                  $lcats  = get_the_terms(get_the_ID(), 'sc_blog_cat');
                  $lcat   = ($lcats && !is_wp_error($lcats)) ? $lcats[0]->name : '';
              ?>
                <a href="<?php the_permalink(); ?>" class="sc-latest-card">
                  <div class="sc-latest-img-wrap">
                    <?php if ($lthumb) : ?>
                      <img src="<?php echo esc_url($lthumb); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                    <?php else : ?>
                      <div class="sc-latest-img-placeholder"></div>
                    <?php endif; ?>
                    <?php if ($lcat) : ?>
                      <span class="sc-latest-cat"><?php echo esc_html($lcat); ?></span>
                    <?php endif; ?>
                  </div>
                  <div class="sc-latest-info">
                    <h4><?php the_title(); ?></h4>
                    <span class="sc-latest-date"><?php echo get_the_date('d/m/Y H:i'); ?></span>
                  </div>
                </a>
              <?php endwhile; wp_reset_postdata(); ?>
            </div>
          </div>
        <?php endif; ?>

      </div><!-- /.sc-single-bottom -->

    </div><!-- /.blog-page-container -->

    <!-- ── CTA ── -->
    <?php
    $hotline   = sc_opt('sc_hotline',      '0919 601 909');
    $hotline_h = sc_opt('sc_hotline_href', '0919601909');
    $cta_title = '';
    ?>
    <section class="cta-section">
      <div class="cta-glow"></div>
      <div class="cta-inner">
        <h2 class="cta-title">Đừng để quản lý thủ công<br>làm chậm <span style="color:var(--orange)">sự phát triển của bạn</span></h2>
        <div class="cta-btns" style="padding-top:2rem;">
          <a href="<?php echo esc_url(sc_page_url('dang-ky')); ?>" class="btn-primary" style="font-size:1rem;padding:1rem 2.4rem;">Đăng ký dùng thử</a>
          <a href="tel:<?php echo esc_attr($hotline_h); ?>" class="btn-ghost btn-ghost-white" style="font-size:1rem;padding:1rem 2.4rem;display:inline-flex;align-items:center;justify-content:center;gap:0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            Hotline: <?php echo esc_html($hotline); ?>
          </a>
        </div>
      </div>
    </section>

  </main>

  <?php get_template_part('inc/shared-footer'); ?>
  <?php get_template_part('inc/shared-js'); ?>

  <?php
  ob_start();
  wp_footer();
  $wf = ob_get_clean();
  $wf = preg_replace('/<link[^>]*rel=[\'"]stylesheet[\'"][^>]*>/i', '', $wf);
  echo $wf;
  ?>
</body>

</html>