<?php
/**
 * News lists (Figma page-news): /news/ (NEWS) and /news/ir/ (IRニュース), 10 posts a page.
 * The tabs switch between the two lists (separate URLs).
 *
 * @package inabata_wp_theme
 */

$news_category = inabata_news_current_category();
$news_tabs     = array(
	'news' => array(
		'label' => 'NEWS',
		'icon'  => '<path d="M16.477 12.4808L11.5385 7.54225L16.477 2.604L21.4152 7.54225L16.477 12.4808ZM3.80775 10.8077V3.80775H10.8077V10.8077H3.80775ZM13.1923 20.1923V13.1923H20.1923V20.1923H13.1923ZM3.80775 20.1923V13.1923H10.8077V20.1923H3.80775ZM5.30775 9.30775H9.30775V5.30775H5.30775V9.30775ZM16.502 10.3923L19.327 7.56725L16.502 4.74225L13.677 7.56725L16.502 10.3923ZM14.6923 18.6923H18.6923V14.6923H14.6923V18.6923ZM5.30775 18.6923H9.30775V14.6923H5.30775V18.6923Z" fill="currentColor"/>',
	),
	'ir'   => array(
		'label' => 'IRニュース',
		'icon'  => '<path d="M2.3655 20.577V3.077H11.8653V7.077H21.6345V20.577H2.3655ZM3.86525 19.077H10.3655V16.577H3.86525V19.077ZM3.86525 15.077H10.3655V12.577H3.86525V15.077ZM3.86525 11.077H10.3655V8.577H3.86525V11.077ZM3.86525 7.077H10.3655V4.577H3.86525V7.077ZM11.8653 19.077H20.1348V8.577H11.8653V19.077ZM14.0578 12.577V11.077H17.75V12.577H14.0578ZM14.0578 16.577V15.077H17.75V16.577H14.0578Z" fill="currentColor"/>',
	),
);

get_header();
?>

  <main id="main">
    <!-- ===================== page-hero ===================== -->
    <div class="page-hero">
      <div class="page-hero__heading page-hero__heading--dim">
        <img class="page-hero__image" src="<?php inabata_uri(); ?>/assets/images/news/page-hero.png" alt="" width="1000" height="377">
        <div class="page-hero__inner">
          <h1 class="page-hero__title">
            <span class="page-hero__title-en" lang="en">NEWS</span>
            <span class="page-hero__title-ja">ニュース</span>
          </h1>
        </div>
      </div>
      <?php get_template_part( 'template-parts/breadcrumb' ); ?>
    </div>

    <div class="page-news__body">
      <!-- ===================== news-archive ===================== -->
      <section class="news-archive" aria-labelledby="news-archive-title">
        <div class="l-container">
          <h2 class="section-title" id="news-archive-title">新着情報</h2>

          <nav class="news-archive__tabs" aria-label="ニュースの種類">
            <ul class="tab-list">
              <?php foreach ( $news_tabs as $news_slug => $news_tab ) : ?>
              <li><a class="tab-list__tab" href="<?php echo esc_url( inabata_news_list_url( $news_slug ) ); ?>"<?php echo $news_slug === $news_category ? ' aria-current="page"' : ''; ?>><svg class="tab-list__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><?php echo $news_tab['icon']; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup ?></svg><?php echo esc_html( $news_tab['label'] ); ?></a></li>
              <?php endforeach; ?>
            </ul>
          </nav>

          <?php if ( have_posts() ) : ?>
          <ul class="news__list news-archive__list">
            <?php
            while ( have_posts() ) :
              the_post();
              get_template_part( 'template-parts/news-item' );
            endwhile;
            ?>
          </ul>
          <?php get_template_part( 'template-parts/news-pagination' ); ?>
          <?php else : ?>
          <p class="news__empty news-archive__list">該当するニュースはありません。</p>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </main>

<?php
get_footer();
