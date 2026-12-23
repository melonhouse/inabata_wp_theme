<?php
/**
 * News (ニュース): post type, its category and tag, URLs, edit fields, list rendering,
 * the top page's filter endpoint and the block editor styles of the article body.
 *
 * URLs:
 *   /news/            NEWS list (category "news"), 10 a page: /news/page/2/
 *   /news/ir/         IRニュース list (category "ir"):          /news/ir/page/2/
 *   /news/123/        article (post ID)
 *
 * Every post has exactly one category (NEWS or IRニュース) and at most one tag
 * (お知らせ, 決算短信, ...). Each tag belongs to one category (set on the tag's edit screen),
 * and a post can only take a tag of its own category: the edit screen offers only those,
 * and saving checks it. Both are chosen in the "ニュース設定" box, which also says where
 * the post leads: its own page, a PDF or an outside site. The box needs the free
 * Advanced Custom Fields plugin; the values are plain post meta / terms, so the pages
 * render without it.
 *
 * @package inabata_wp_theme
 */

defined( 'ABSPATH' ) || exit;

const INABATA_NEWS_PER_PAGE      = 10;
const INABATA_NEWS_HOME_COUNT    = 5;
const INABATA_NEWS_SETUP_VERSION = '2'; // bump to re-run the rewrite flush and term setup

/**
 * The category terms (slug => name). The first is the default list (/news/).
 */
function inabata_news_categories() {
	return array(
		'news' => 'NEWS',
		'ir'   => 'IRニュース',
	);
}

/**
 * The tag terms created on setup: slug => [name, category slug].
 */
function inabata_news_default_tags() {
	return array(
		'announcements'  => array( 'お知らせ', 'news' ),
		'press-releases' => array( 'プレスリリース', 'news' ),
		'business'       => array( '事業紹介', 'news' ),
		'sustainability' => array( 'サステナビリティ', 'news' ),
		'careers'        => array( '採用', 'news' ),
		'earnings'       => array( '決算短信', 'ir' ),
	);
}

/**
 * Category slug a tag belongs to (term meta news_tag_category; NEWS when unset).
 *
 * @param int|WP_Term $term Tag.
 */
function inabata_news_tag_category( $term ) {
	$term_id  = $term instanceof WP_Term ? $term->term_id : (int) $term;
	$category = get_term_meta( $term_id, 'news_tag_category', true );
	return isset( inabata_news_categories()[ $category ] ) ? $category : 'news';
}

/**
 * Filters of the top page's news tabs (key => label), in display order.
 * "all" shows every post, "ir" the IRニュース category, any other key the tag with that slug.
 */
function inabata_news_home_filters() {
	return array(
		'all'            => 'すべて',
		'announcements'  => 'お知らせ',
		'press-releases' => 'プレスリリース',
		'business'       => '事業紹介',
		'ir'             => 'IRニュース',
		'sustainability' => 'サステナビリティ',
		'careers'        => '採用',
	);
}

/* ---------------------------------------------------------
   post type, taxonomies, URLs
   --------------------------------------------------------- */
add_action(
	'init',
	function () {
		register_post_type(
			'news',
			array(
				'labels'        => array(
					'name'          => 'ニュース',
					'singular_name' => 'ニュース',
					'add_new'       => '新規追加',
					'add_new_item'  => 'ニュースを追加',
					'edit_item'     => 'ニュースを編集',
					'new_item'      => '新しいニュース',
					'view_item'     => 'ニュースを表示',
					'search_items'  => 'ニュースを検索',
					'not_found'     => 'ニュースはありません',
					'all_items'     => 'ニュース一覧',
					'menu_name'     => 'ニュース',
				),
				'public'        => true,
				'show_in_rest'  => true, // block editor
				'menu_position' => 5,
				'menu_icon'     => 'dashicons-megaphone',
				'supports'      => array( 'title', 'editor', 'revisions' ),
				'has_archive'   => 'news',
				'rewrite'       => array(
					'slug'       => 'news',
					'with_front' => false,
				),
			)
		);

		// Chosen in the "ニュース設定" box (one each), so the editor's own term panels are hidden:
		// show_in_rest false keeps them out of the block editor, meta_box_cb false out of quick edit.
		$taxonomy_args = array(
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_rest'       => false,
			'show_admin_column'  => true,
			'meta_box_cb'        => false,
			'rewrite'            => false,
			'query_var'          => false,
		);
		register_taxonomy(
			'news_category',
			'news',
			array_merge(
				$taxonomy_args,
				array(
					'hierarchical' => true,
					'labels'       => array(
						'name'          => 'カテゴリー',
						'singular_name' => 'カテゴリー',
						'menu_name'     => 'カテゴリー',
						'all_items'     => 'すべてのカテゴリー',
						'edit_item'     => 'カテゴリーを編集',
						'add_new_item'  => 'カテゴリーを追加',
					),
				)
			)
		);
		register_taxonomy(
			'news_tag',
			'news',
			array_merge(
				$taxonomy_args,
				array(
					'hierarchical' => false,
					'labels'       => array(
						'name'          => 'タグ',
						'singular_name' => 'タグ',
						'menu_name'     => 'タグ',
						'all_items'     => 'すべてのタグ',
						'edit_item'     => 'タグを編集',
						'add_new_item'  => 'タグを追加',
					),
				)
			)
		);

		// /news/ir/ and article URLs by post ID (ahead of the post type's /news/{slug}/ rule).
		add_rewrite_rule( '^news/ir/?$', 'index.php?post_type=news&inabata_news_cat=ir', 'top' );
		add_rewrite_rule( '^news/ir/page/([0-9]+)/?$', 'index.php?post_type=news&inabata_news_cat=ir&paged=$matches[1]', 'top' );
		add_rewrite_rule( '^news/([0-9]+)/?$', 'index.php?post_type=news&p=$matches[1]', 'top' );
	}
);

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'inabata_news_cat';
		return $vars;
	}
);

/**
 * Article permalinks: /news/{ID}/.
 */
add_filter(
	'post_type_link',
	function ( $link, $post ) {
		if ( 'news' !== $post->post_type || ! get_option( 'permalink_structure' ) ) {
			return $link;
		}
		return home_url( user_trailingslashit( 'news/' . $post->ID ) );
	},
	10,
	2
);

/**
 * One-time setup after the theme changes: create the terms and rebuild the rewrite rules.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'inabata_news_setup_version' ) === INABATA_NEWS_SETUP_VERSION ) {
			return;
		}
		foreach ( inabata_news_categories() as $slug => $name ) {
			if ( ! term_exists( $slug, 'news_category' ) ) {
				wp_insert_term( $name, 'news_category', array( 'slug' => $slug ) );
			}
		}
		foreach ( inabata_news_default_tags() as $slug => list( $name, $category ) ) {
			$term = term_exists( $slug, 'news_tag' );
			if ( ! $term ) {
				$term = wp_insert_term( $name, 'news_tag', array( 'slug' => $slug ) );
			}
			if ( ! is_wp_error( $term ) && '' === get_term_meta( (int) $term['term_id'], 'news_tag_category', true ) ) {
				update_term_meta( (int) $term['term_id'], 'news_tag_category', $category );
				update_term_meta( (int) $term['term_id'], '_news_tag_category', 'field_inabata_news_tag_category' );
			}
		}
		flush_rewrite_rules( false );
		update_option( 'inabata_news_setup_version', INABATA_NEWS_SETUP_VERSION );
	},
	99
);
add_action( 'after_switch_theme', fn() => delete_option( 'inabata_news_setup_version' ) );

/* ---------------------------------------------------------
   list query and redirects
   --------------------------------------------------------- */
/**
 * Category slug of the list being shown: "ir" on /news/ir/, otherwise "news".
 */
function inabata_news_current_category() {
	return 'ir' === get_query_var( 'inabata_news_cat' ) ? 'ir' : 'news';
}

/**
 * URL of a news list: the category's first page, or page $page.
 */
function inabata_news_list_url( $category = 'news', $page = 1 ) {
	$path = 'ir' === $category ? 'news/ir/' : 'news/';
	if ( $page > 1 ) {
		$path .= 'page/' . (int) $page . '/';
	}
	return home_url( user_trailingslashit( $path ) );
}

add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'news' ) ) {
			return;
		}
		$query->set( 'posts_per_page', INABATA_NEWS_PER_PAGE );
		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy' => 'news_category',
					'field'    => 'slug',
					'terms'    => 'ir' === $query->get( 'inabata_news_cat' ) ? 'ir' : 'news',
				),
			)
		);
	}
);

/**
 * A post that leads to a PDF or an outside site has no page of its own: send visitors there.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_singular( 'news' ) || is_preview() ) {
			return;
		}
		$link = inabata_news_link( get_queried_object() );
		if ( 'page' !== $link['type'] ) {
			wp_redirect( $link['url'], 302, 'INABATA' ); // phpcs:ignore WordPress.Security.SafeRedirect -- the editor's own link
			exit;
		}
	}
);

/* ---------------------------------------------------------
   post data
   --------------------------------------------------------- */
/**
 * Where a post leads.
 *
 * @return array{type: string, url: string} type is page, pdf or external.
 */
function inabata_news_link( $post ) {
	$post = get_post( $post );
	$type = get_post_meta( $post->ID, 'news_link_type', true );
	if ( 'pdf' === $type ) {
		$url = wp_get_attachment_url( (int) get_post_meta( $post->ID, 'news_pdf', true ) );
		if ( $url ) {
			return array(
				'type' => 'pdf',
				'url'  => $url,
			);
		}
	} elseif ( 'external' === $type ) {
		$url = get_post_meta( $post->ID, 'news_url', true );
		if ( $url ) {
			return array(
				'type' => 'external',
				'url'  => $url,
			);
		}
	}
	return array(
		'type' => 'page',
		'url'  => get_permalink( $post ),
	);
}

/**
 * The post's first term in a taxonomy, or null.
 */
function inabata_news_term( $post, $taxonomy ) {
	$terms = get_the_terms( $post, $taxonomy );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
}

/**
 * Label shown next to the date: the tag, or the category when the post has no tag.
 */
function inabata_news_label( $post ) {
	$term = inabata_news_term( $post, 'news_tag' ) ?? inabata_news_term( $post, 'news_category' );
	return $term ? $term->name : '';
}

/**
 * Date as shown on the lists and the article: 2026年12月14日.
 */
function inabata_news_date( $post ) {
	return get_the_date( 'Y年n月j日', $post );
}

/* ---------------------------------------------------------
   list rendering (lists, top page)
   --------------------------------------------------------- */
/**
 * Query for the top page: the latest posts for one of inabata_news_home_filters().
 */
function inabata_news_home_query( $filter = 'all' ) {
	$args = array(
		'post_type'           => 'news',
		'post_status'         => 'publish',
		'posts_per_page'      => INABATA_NEWS_HOME_COUNT,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( 'ir' === $filter ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'news_category',
				'field'    => 'slug',
				'terms'    => 'ir',
			),
		);
	} elseif ( 'all' !== $filter ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'news_tag',
				'field'    => 'slug',
				'terms'    => $filter,
			),
		);
	}
	return new WP_Query( $args );
}

/**
 * The <li> items of a list, one per post of $query.
 */
function inabata_news_items_html( WP_Query $query ) {
	ob_start();
	while ( $query->have_posts() ) {
		$query->the_post();
		get_template_part( 'template-parts/news-item' );
	}
	wp_reset_postdata();
	return ob_get_clean();
}

/**
 * Top page tabs: GET /wp-json/inabata/v1/news?filter=ir → { html: "<li>…</li>…" }.
 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'inabata/v1',
			'/news',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array(
					'filter' => array(
						'type'    => 'string',
						'default' => 'all',
						'enum'    => array_keys( inabata_news_home_filters() ),
					),
				),
				'callback'            => function ( WP_REST_Request $request ) {
					return array( 'html' => inabata_news_items_html( inabata_news_home_query( $request['filter'] ) ) );
				},
			)
		);
	}
);

/* ---------------------------------------------------------
   edit screen: "ニュース設定" box (Advanced Custom Fields)
   --------------------------------------------------------- */
add_action(
	'acf/include_fields',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}
		$is_type = fn( $type ) => array(
			array(
				array(
					'field'    => 'field_inabata_news_link_type',
					'operator' => '==',
					'value'    => $type,
				),
			),
		);
		acf_add_local_field_group(
			array(
				'key'                   => 'group_inabata_news',
				'title'                 => 'ニュース設定',
				'position'              => 'side',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'show_in_rest'          => 0,
				'location'              => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'news',
						),
					),
				),
				'fields'                => array(
					array(
						'key'           => 'field_inabata_news_category',
						'label'         => 'カテゴリー',
						'name'          => 'news_category',
						'type'          => 'taxonomy',
						'taxonomy'      => 'news_category',
						'field_type'    => 'radio',
						'required'      => 1,
						'allow_null'    => 0,
						'add_term'      => 0,
						'save_terms'    => 1,
						'load_terms'    => 1,
						'return_format' => 'id',
					),
					array(
						'key'           => 'field_inabata_news_tag',
						'label'         => 'タグ',
						'name'          => 'news_tag',
						'instructions'  => '1つだけ選べます。選んだカテゴリーのタグだけが表示されます。',
						'type'          => 'taxonomy',
						'taxonomy'      => 'news_tag',
						'field_type'    => 'radio',
						'allow_null'    => 1,
						'add_term'      => 0,
						'save_terms'    => 1,
						'load_terms'    => 1,
						'return_format' => 'id',
					),
					array(
						'key'           => 'field_inabata_news_link_type',
						'label'         => 'リンク先',
						'name'          => 'news_link_type',
						'type'          => 'radio',
						'choices'       => array(
							'page'     => '詳細ページ（本文を表示）',
							'pdf'      => 'PDF',
							'external' => '外部サイト（別タブ）',
						),
						'default_value' => 'page',
						'layout'        => 'vertical',
						'return_format' => 'value',
					),
					array(
						'key'               => 'field_inabata_news_pdf',
						'label'             => 'PDFファイル',
						'name'              => 'news_pdf',
						'type'              => 'file',
						'required'          => 1,
						'return_format'     => 'id',
						'library'           => 'all',
						'mime_types'        => 'pdf',
						'conditional_logic' => $is_type( 'pdf' ),
					),
					array(
						'key'               => 'field_inabata_news_url',
						'label'             => '外部サイトのURL',
						'name'              => 'news_url',
						'type'              => 'url',
						'required'          => 1,
						'conditional_logic' => $is_type( 'external' ),
					),
				),
			)
		);
	}
);

/**
 * Tag edit screen: which category the tag belongs to.
 */
add_action(
	'acf/include_fields',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}
		acf_add_local_field_group(
			array(
				'key'      => 'group_inabata_news_tag',
				'title'    => 'タグ設定',
				'location' => array(
					array(
						array(
							'param'    => 'taxonomy',
							'operator' => '==',
							'value'    => 'news_tag',
						),
					),
				),
				'fields'   => array(
					array(
						'key'           => 'field_inabata_news_tag_category',
						'label'         => '使えるカテゴリー',
						'name'          => 'news_tag_category',
						'instructions'  => 'このタグを選べる記事のカテゴリーです。',
						'type'          => 'radio',
						'choices'       => inabata_news_categories(),
						'default_value' => 'news',
						'required'      => 1,
						'layout'        => 'horizontal',
						'return_format' => 'value',
					),
				),
			)
		);
	}
);

/**
 * Saving a post: its tag must belong to its category.
 */
add_filter(
	'acf/validate_value/key=field_inabata_news_tag',
	function ( $valid, $value ) {
		if ( true !== $valid || empty( $value ) ) {
			return $valid;
		}
		$category_id = (int) ( $_POST['acf']['field_inabata_news_category'] ?? 0 ); // phpcs:ignore WordPress.Security.NonceVerification -- ACF checks the nonce
		$category    = $category_id ? get_term( $category_id, 'news_category' ) : null;
		if ( ! $category instanceof WP_Term ) {
			return $valid;
		}
		$tag_id = (int) ( is_array( $value ) ? reset( $value ) : $value );
		if ( inabata_news_tag_category( $tag_id ) !== $category->slug ) {
			return sprintf( 'このタグは「%s」の記事では選べません。', $category->name );
		}
		return $valid;
	},
	10,
	2
);

/**
 * Edit screen of a news post: offer only the tags of the chosen category.
 */
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! $screen || 'news' !== $screen->post_type ) {
			return;
		}
		$categories = array();
		foreach ( get_terms( array( 'taxonomy' => 'news_category', 'hide_empty' => false ) ) as $term ) {
			$categories[ $term->term_id ] = $term->slug;
		}
		$tags = array();
		foreach ( get_terms( array( 'taxonomy' => 'news_tag', 'hide_empty' => false ) ) as $term ) {
			$tags[ $term->term_id ] = inabata_news_tag_category( $term );
		}
		wp_enqueue_script(
			'inabata-admin-news',
			get_template_directory_uri() . '/assets/js/admin-news.js',
			array(),
			inabata_file_version( 'assets/js/admin-news.js' ),
			array( 'in_footer' => true )
		);
		wp_add_inline_script(
			'inabata-admin-news',
			'window.inabataNewsTerms = ' . wp_json_encode( compact( 'categories', 'tags' ) ) . ';',
			'before'
		);
	}
);

/**
 * Tag list: show each tag's category.
 */
add_filter(
	'manage_edit-news_tag_columns',
	function ( $columns ) {
		$columns['news_tag_category'] = '使えるカテゴリー';
		return $columns;
	}
);
add_filter(
	'manage_news_tag_custom_column',
	function ( $content, $column, $term_id ) {
		if ( 'news_tag_category' !== $column ) {
			return $content;
		}
		return esc_html( inabata_news_categories()[ inabata_news_tag_category( $term_id ) ] );
	},
	10,
	3
);

add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( function_exists( 'acf_add_local_field_group' ) || ! $screen || 'news' !== $screen->post_type ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>ニュースのカテゴリー・タグ・リンク先を設定するには、プラグイン「Advanced Custom Fields」を有効にしてください。</p></div>';
	}
);

/* ---------------------------------------------------------
   article body: block styles, front and editor CSS
   --------------------------------------------------------- */
add_action(
	'init',
	function () {
		foreach ( array( 'core/paragraph', 'core/group' ) as $block ) {
			register_block_style(
				$block,
				array(
					'name'  => 'inabata-box',
					'label' => '背景付き（グレー）',
				)
			);
		}
	}
);

/**
 * In the block editor of a news post, show the body as it looks on the site.
 */
add_action(
	'enqueue_block_assets',
	function () {
		if ( ! is_admin() ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'news' !== $screen->post_type ) {
			return;
		}
		wp_enqueue_style( 'inabata-fonts' );
		wp_enqueue_style( 'inabata-news-content' );
	}
);
