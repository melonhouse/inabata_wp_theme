<?php
/**
 * Breadcrumb under the page hero (items from inabata_breadcrumb()).
 *
 * @package inabata_wp_theme
 */
?>
      <nav class="breadcrumb" aria-label="パンくずリスト">
        <div class="l-container">
          <ol class="breadcrumb__list">
            <?php foreach ( inabata_breadcrumb() as $crumb ) : ?>
            <li class="breadcrumb__item"><a href="<?php echo esc_url( $crumb['url'] ); ?>"<?php echo $crumb['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $crumb['label'] ); ?></a><img class="breadcrumb__separator" src="<?php inabata_uri(); ?>/assets/images/icon-breadcrumb.svg" alt="" width="8" height="4"></li>
            <?php endforeach; ?>
          </ol>
        </div>
      </nav>
