<?php
/**
 * INABATA theme setup.
 *
 * The markup, styles and scripts come from the static site (index.html / page-business.html):
 * assets/css/style.css, assets/js/main.js and GSAP + ScrollTrigger (top page only).
 *
 * @package inabata_wp_theme
 */

defined( 'ABSPATH' ) || exit;

const INABATA_GSAP_VERSION = '3.13.0';
const INABATA_FONTS_URL    = 'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700&family=Noto+Sans+JP:wght@400;500;600;700&family=Roboto+Condensed:wght@500&family=Roboto:wght@500&display=swap';

require_once __DIR__ . '/inc/news.php';

/**
 * Echo the theme directory URL (for "assets/..." paths in the templates).
 */
function inabata_uri() {
	echo esc_url( get_template_directory_uri() );
}

/**
 * URL of the 事業紹介 page (fixed page with the slug "business").
 */
function inabata_business_url() {
	$page = get_page_by_path( 'business' );
	return $page ? get_permalink( $page ) : home_url( '/business/' );
}

/**
 * Breadcrumb items (page hero and footer): HOME, then the current page and its parents.
 * News: HOME › ニュース (› IRニュース) (› article).
 *
 * @return array<int, array{label: string, url: string, current: bool}>
 */
function inabata_breadcrumb() {
	$items = array(
		array(
			'label'   => 'HOME',
			'url'     => home_url( '/' ),
			'current' => is_front_page(),
		),
	);
	if ( is_page() && ! is_front_page() ) {
		$items[] = array(
			'label'   => get_the_title(),
			'url'     => get_permalink(),
			'current' => true,
		);
	} elseif ( is_post_type_archive( 'news' ) || is_singular( 'news' ) ) {
		$is_ir   = is_singular( 'news' )
			? 'ir' === ( inabata_news_term( get_queried_object(), 'news_category' )->slug ?? '' )
			: 'ir' === inabata_news_current_category();
		$items[] = array(
			'label'   => 'ニュース',
			'url'     => inabata_news_list_url(),
			'current' => is_post_type_archive( 'news' ) && ! $is_ir,
		);
		if ( $is_ir ) {
			$items[] = array(
				'label'   => 'IRニュース',
				'url'     => inabata_news_list_url( 'ir' ),
				'current' => is_post_type_archive( 'news' ),
			);
		}
		if ( is_singular( 'news' ) ) {
			$items[] = array(
				'label'   => get_the_title( get_queried_object() ),
				'url'     => get_permalink( get_queried_object() ),
				'current' => true,
			);
		}
	}
	return $items;
}

/**
 * Version string for a theme file (changes whenever the file does, so browsers refetch it).
 */
function inabata_file_version( $relative_path ) {
	$file = get_template_directory() . '/' . $relative_path;
	return file_exists( $file ) ? (string) filemtime( $file ) : null;
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'script', 'style' ) );
	}
);

/**
 * Page titles as in the static site.
 */
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( is_front_page() ) {
			return array( 'title' => '稲畑産業株式会社 | INABATA & Co., Ltd.' );
		}
		if ( is_post_type_archive( 'news' ) ) {
			$parts['title'] = 'ir' === inabata_news_current_category() ? 'IRニュース | ニュース' : 'ニュース';
		}
		return array( 'title' => $parts['title'] . ' | 稲畑産業株式会社 | INABATA & Co., Ltd.' );
	}
);
add_filter( 'document_title_separator', fn() => '|' );

/**
 * Meta description (fixed texts from the static site).
 */
add_action(
	'wp_head',
	function () {
		if ( is_front_page() ) {
			$description = '当たり前をつなぐ、未来を紡ぐ。稲畑産業株式会社のコーポレートサイトです。';
		} elseif ( is_page( 'business' ) ) {
			$description = '稲畑産業の事業紹介。市場・分野、事業部門、エリアから稲畑産業の事業を探せます。';
		} elseif ( is_post_type_archive( 'news' ) ) {
			$description = 'ir' === inabata_news_current_category()
				? '稲畑産業株式会社のIRニュース一覧です。'
				: '稲畑産業株式会社のニュース一覧です。';
		} else {
			return;
		}
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	},
	1
);

/**
 * Top page only: before first paint, mark JS as available and start in splash mode
 * (hides the header etc. until the splash movie in main.js takes over).
 */
add_action(
	'wp_head',
	function () {
		if ( ! is_front_page() ) {
			return;
		}
		wp_print_inline_script_tag(
			"document.documentElement.classList.add('js');\n" .
			"if (!matchMedia('(prefers-reduced-motion: reduce)').matches) document.documentElement.classList.add('is-splash');"
		);
	},
	2
);

/**
 * Preconnect to the font and GSAP CDNs.
 */
add_filter(
	'wp_resource_hints',
	function ( $urls, $relation_type ) {
		if ( 'preconnect' !== $relation_type ) {
			return $urls;
		}
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
		if ( is_front_page() ) {
			$urls[] = array(
				'href'        => 'https://cdn.jsdelivr.net',
				'crossorigin' => 'anonymous',
			);
		}
		return $urls;
	},
	10,
	2
);

/**
 * Styles also used by the block editor (registered here so the admin can enqueue them too).
 */
add_action(
	'init',
	function () {
		wp_register_style( 'inabata-fonts', INABATA_FONTS_URL, array(), null );
		wp_register_style(
			'inabata-news-content',
			get_template_directory_uri() . '/assets/css/news-content.css',
			array(),
			inabata_file_version( 'assets/css/news-content.css' )
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_singular( 'news' ) ) {
			// The article body is block content: keep the core block styles, add the theme's own.
			wp_enqueue_style( 'inabata-news-content' );
		} else {
			// The other pages are hand-written templates: drop the block editor styles.
			wp_dequeue_style( 'wp-block-library' );
		}
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );

		wp_enqueue_style( 'inabata-fonts' );
		wp_enqueue_style(
			'inabata-style',
			get_template_directory_uri() . '/assets/css/style.css',
			array( 'inabata-fonts' ),
			inabata_file_version( 'assets/css/style.css' )
		);

		$deps = array();
		if ( is_front_page() ) {
			$gsap = 'https://cdn.jsdelivr.net/npm/gsap@' . INABATA_GSAP_VERSION . '/dist/';
			wp_enqueue_script( 'gsap', $gsap . 'gsap.min.js', array(), null, array( 'strategy' => 'defer' ) );
			wp_enqueue_script( 'gsap-scrolltrigger', $gsap . 'ScrollTrigger.min.js', array( 'gsap' ), null, array( 'strategy' => 'defer' ) );
			$deps = array( 'gsap', 'gsap-scrolltrigger' );
		}
		wp_enqueue_script(
			'inabata-main',
			get_template_directory_uri() . '/assets/js/main.js',
			$deps,
			inabata_file_version( 'assets/js/main.js' ),
			array( 'strategy' => 'defer' )
		);
	}
);

/**
 * Leave out the emoji polyfill (not needed by these pages).
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
