<?php
/**
 * One news item of a list (top page, /news/, /news/ir/) for the current post in the loop.
 * The icon says where it leads: arrow (article), PDF, or an outside site in a new tab.
 *
 * @package inabata_wp_theme
 */

$news_link  = inabata_news_link( get_post() );
$news_label = inabata_news_label( get_post() );
?>
<li class="news__item">
  <a class="news__link" href="<?php echo esc_url( $news_link['url'] ); ?>"<?php echo 'external' === $news_link['type'] ? ' target="_blank" rel="noopener"' : ''; ?>>
    <span class="news__item-content">
      <span class="news__item-title"><?php the_title(); ?><?php if ( 'pdf' === $news_link['type'] ) : ?><span class="u-visually-hidden">（PDF）</span><?php elseif ( 'external' === $news_link['type'] ) : ?><span class="u-visually-hidden">（新しいタブで開きます）</span><?php endif; ?></span>
      <span class="news__item-meta">
        <time class="news__item-date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( inabata_news_date( get_post() ) ); ?></time>
        <?php if ( $news_label ) : ?>
        <span class="news__item-category"><?php echo esc_html( $news_label ); ?></span>
        <?php endif; ?>
      </span>
    </span>
    <?php if ( 'pdf' === $news_link['type'] ) : ?>
    <img class="news__item-icon news__item-icon--pdf" src="<?php inabata_uri(); ?>/assets/images/icon-pdf.svg" alt="" width="24" height="24">
    <?php elseif ( 'external' === $news_link['type'] ) : ?>
    <span class="icon-circle news__item-icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-external-red.svg" alt="" width="15" height="16"></span>
    <?php else : ?>
    <span class="icon-circle news__item-icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
    <?php endif; ?>
  </a>
</li>
