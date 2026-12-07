<?php
/**
 * Fallback template (required by WordPress). The top page uses front-page.php and
 * 事業紹介 uses page-business.php; anything else shows its title and content here.
 *
 * @package inabata_wp_theme
 */

get_header();
?>

  <main id="main">
    <section class="page-hero">
      <div class="l-container">
        <h1 class="section-title"><?php echo esc_html( is_singular() ? get_the_title() : wp_get_document_title() ); ?></h1>
      </div>
    </section>
    <div class="l-container">
      <?php
      while ( have_posts() ) :
        the_post();
        if ( ! is_singular() ) :
          ?>
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <?php
        endif;
        the_content();
      endwhile;
      ?>
    </div>
  </main>

<?php
get_footer();
