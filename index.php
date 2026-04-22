<?php
/**
 * index.php – WordPress required fallback template.
 *
 * WordPress uses this file as the last resort when no more specific
 * template is found in the template hierarchy. In practice, more specific
 * templates (front-page.php, home.php, page.php, single.php, etc.) will
 * always take precedence.
 *
 * @package StayCloud
 */

get_header();
?>

<main class="site-main" id="main-content">
  <div class="container" style="padding-top:4rem;padding-bottom:4rem;">

    <?php if ( have_posts() ) : ?>

      <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
          <header class="entry-header">
            <h1 class="entry-title"><?php the_title(); ?></h1>
          </header>
          <div class="entry-content">
            <?php the_content(); ?>
          </div>
        </article>
      <?php endwhile; ?>

      <?php the_posts_navigation(); ?>

    <?php else : ?>

      <div class="no-results">
        <h2>Không tìm thấy nội dung</h2>
        <p>Trang bạn đang tìm kiếm không tồn tại hoặc đã được di chuyển.</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">Về trang chủ</a>
      </div>

    <?php endif; ?>

  </div>
</main>

<?php get_footer(); ?>
