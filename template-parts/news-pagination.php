<?php
/**
 * Pagination of the news lists: ‹ 1 2 3 … 15 ›.
 * Shows the first and last page, and the current page with one page either side.
 *
 * @package inabata_wp_theme
 */

global $wp_query;

$news_total = (int) $wp_query->max_num_pages;
if ( $news_total < 2 ) {
	return;
}
$news_current  = max( 1, (int) get_query_var( 'paged' ) );
$news_category = inabata_news_current_category();

// Page numbers to show; 0 stands for a gap (…).
$news_pages = array();
for ( $i = 1; $i <= $news_total; $i++ ) {
	if ( 1 === $i || $news_total === $i || abs( $i - $news_current ) <= 1 || ( $news_current <= 2 && $i <= 3 ) || ( $news_current >= $news_total - 1 && $i >= $news_total - 2 ) ) {
		$news_pages[] = $i;
	} elseif ( end( $news_pages ) !== 0 ) {
		$news_pages[] = 0;
	}
}

$news_arrow = '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/icon-chevron-red.svg' ) . '" alt="" width="10.1213" height="17.4142">';
?>
<nav class="pagination" aria-label="ページ送り">
  <?php if ( $news_current > 1 ) : ?>
  <a class="pagination__arrow pagination__arrow--prev" href="<?php echo esc_url( inabata_news_list_url( $news_category, $news_current - 1 ) ); ?>" rel="prev"><span class="u-visually-hidden">前のページ</span><?php echo $news_arrow; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
  <?php else : ?>
  <span class="pagination__arrow pagination__arrow--prev" aria-hidden="true"><?php echo $news_arrow; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
  <?php endif; ?>

  <ol class="pagination__list">
    <?php foreach ( $news_pages as $news_page ) : ?>
      <?php if ( 0 === $news_page ) : ?>
    <li class="pagination__gap" aria-hidden="true">…</li>
      <?php elseif ( $news_page === $news_current ) : ?>
    <li><a class="pagination__page" href="<?php echo esc_url( inabata_news_list_url( $news_category, $news_page ) ); ?>" aria-current="page"><span class="u-visually-hidden">ページ</span><?php echo (int) $news_page; ?></a></li>
      <?php else : ?>
    <li><a class="pagination__page" href="<?php echo esc_url( inabata_news_list_url( $news_category, $news_page ) ); ?>"><span class="u-visually-hidden">ページ</span><?php echo (int) $news_page; ?></a></li>
      <?php endif; ?>
    <?php endforeach; ?>
  </ol>

  <?php if ( $news_current < $news_total ) : ?>
  <a class="pagination__arrow pagination__arrow--next" href="<?php echo esc_url( inabata_news_list_url( $news_category, $news_current + 1 ) ); ?>" rel="next"><span class="u-visually-hidden">次のページ</span><?php echo $news_arrow; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
  <?php else : ?>
  <span class="pagination__arrow pagination__arrow--next" aria-hidden="true"><?php echo $news_arrow; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
  <?php endif; ?>
</nav>
