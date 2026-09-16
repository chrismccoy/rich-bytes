<?php
/**
 * Theme setup: supports, menus, image sizes and comment removal.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports, navigation menus and image sizes.
 */
function rich_bytes_setup() {
	load_theme_textdomain( 'rich-bytes', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);

	add_theme_support(
		'custom-logo',
		[
			'height'      => 36,
			'width'       => 160,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => [ 'site-title' ],
		]
	);

	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );

	add_image_size( 'rich-bytes-card', 720, 420, true );

	add_image_size( 'rich-bytes-embed', 1280, 880, true );

	add_image_size( 'rich-bytes-thumb', 480, 256, true );

	register_nav_menus(
		[
			'primary' => esc_html__( 'Primary Pills', 'rich-bytes' ),
		]
	);

	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'post', 'trackbacks' );
	remove_post_type_support( 'page', 'comments' );
	remove_post_type_support( 'page', 'trackbacks' );
}

/**
 * Register the image sizes in the media library size selector.
 */
function rich_bytes_image_size_names( $sizes ) {
	$sizes['rich-bytes-card']  = esc_html__( 'Paper card preview', 'rich-bytes' );
	$sizes['rich-bytes-embed'] = esc_html__( 'App browser panel', 'rich-bytes' );
	$sizes['rich-bytes-thumb'] = esc_html__( 'Download thumbnail', 'rich-bytes' );

	return $sizes;
}
add_filter( 'image_size_names_choose', 'rich_bytes_image_size_names' );

/**
 * Keep crawlers off the search results.
 */
function rich_bytes_robots_txt( $output, $public ) {
	if ( '1' !== (string) $public ) {
		return $output;
	}

	/**
	 * Filters whether the theme adds a search Disallow rule to robots.txt.
	 */
	if ( ! apply_filters( 'rich_bytes_block_search_crawling', true ) ) {
		return $output;
	}

	$path = wp_parse_url( home_url(), PHP_URL_PATH );
	$path = is_string( $path ) ? untrailingslashit( $path ) : '';

	return $output . 'Disallow: ' . $path . "/?s=\n" . 'Disallow: ' . $path . "/search/\n";
}
add_filter( 'robots_txt', 'rich_bytes_robots_txt', 10, 2 );

/**
 * The 16 browser-top swatches used across papers, modals and feature rows.
 */
function rich_bytes_swatches() {
	return [
		'#FFE45E',
		'#B5E1FF',
		'#FFC4D6',
		'#C3FF95',
		'#FFFFFF',
		'#FFD4A8',
		'#D8C5FF',
		'#FFA8A8',
		'#A8F0E3',
		'#FFDBA8',
		'#C5D1FF',
		'#F0E6A8',
		'#B0FFD8',
		'#FFB5E8',
		'#C8E6FF',
		'#E8D5B5',
	];
}
