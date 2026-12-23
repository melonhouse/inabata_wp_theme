<?php
/**
 * News article (Figma page-news-detail): date, label, title, then the block editor content.
 * Posts that lead to a PDF or an outside site are redirected there (inc/news.php).
 *
 * @package inabata_wp_theme
 */

get_header();
?>

  <main id="main">
    <!-- ===================== page-hero (breadcrumb only) ===================== -->
    <div class="page-hero">
      <?php get_template_part( 'template-parts/breadcrumb' ); ?>
    </div>

    <div class="page-news__body">
      <?php
      while ( have_posts() ) :
        the_post();
        $news_label = inabata_news_label( get_post() );
        ?>
      <article class="news-article">
        <div class="l-container">
          <header class="news-article__header">
            <p class="news-article__meta">
              <time class="news-article__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( inabata_news_date( get_post() ) ); ?></time>
              <?php if ( $news_label ) : ?>
              <span class="news__item-category"><?php echo esc_html( $news_label ); ?></span>
              <?php endif; ?>
            </p>
            <h1 class="news-article__title"><?php the_title(); ?></h1>
          </header>

          <div class="news-article__body news-content">
            <?php the_content(); ?>
          </div>
        </div>
      </article>
      <?php endwhile; ?>
    </div>
  </main>

<?php
get_footer();
