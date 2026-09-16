<?php
/**
 * Front end and admin asset registration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cache-busting version for a theme-relative asset.
 */
function rich_bytes_asset_version( $relative_path ) {
	static $versions = [];

	if ( isset( $versions[ $relative_path ] ) ) {
		return $versions[ $relative_path ];
	}

	$absolute = get_template_directory() . $relative_path;
	$mtime    = file_exists( $absolute ) ? filemtime( $absolute ) : false;

	$versions[ $relative_path ] = ( false !== $mtime ) ? (string) $mtime : RICH_BYTES_VERSION;

	return $versions[ $relative_path ];
}

/**
 * Google Fonts stylesheet URL for Instrument Serif and IBM Plex Mono.
 */
function rich_bytes_fonts_url() {
	$families = [
		'Instrument+Serif:ital@0;1',
		'IBM+Plex+Mono:wght@400;500',
	];

	$default = 'https://fonts.googleapis.com/css2?family=' . implode( '&family=', $families ) . '&display=swap';

	/**
	 * Filters the webfont stylesheet URL.
	 */
	$url = (string) apply_filters( 'rich_bytes_fonts_url', $default );

	return $url;
}

/**
 * Enqueue front-end styles and scripts.
 */
function rich_bytes_scripts() {
	$fonts_url  = rich_bytes_fonts_url();
	$style_deps = [];

	if ( '' !== $fonts_url ) {
		wp_enqueue_style(
			'rich-bytes-fonts',
			$fonts_url,
			[],
			null
		);

		$style_deps[] = 'rich-bytes-fonts';
	}

	wp_enqueue_style(
		'rich-bytes-style',
		get_template_directory_uri() . '/assets/css/theme.css',
		$style_deps,
		rich_bytes_asset_version( '/assets/css/theme.css' )
	);

	wp_enqueue_script(
		'rich-bytes-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		[],
		rich_bytes_asset_version( '/assets/js/navigation.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	if ( is_home() || is_front_page() || is_archive() || is_search() || is_404() ) {
		wp_enqueue_script(
			'rich-bytes-desk',
			get_template_directory_uri() . '/assets/js/desk.js',
			[],
			rich_bytes_asset_version( '/assets/js/desk.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
	}

	if ( is_page_template( 'template-pages/template-contact.php' ) ) {
		wp_enqueue_script(
			'rich-bytes-contact-form',
			get_template_directory_uri() . '/assets/js/contact-form.js',
			[],
			rich_bytes_asset_version( '/assets/js/contact-form.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_add_inline_script(
			'rich-bytes-contact-form',
			'window.richBytesContact = ' . wp_json_encode(
				[
					'endpoint' => esc_url_raw( rest_url( 'rich-bytes/v1/contact' ) ),
					'nonce'    => wp_create_nonce( 'wp_rest' ),
					'strings'  => [
						'sending' => __( 'Sending…', 'rich-bytes' ),
						'network' => __( 'The message could not be sent. Please try again, or email directly.', 'rich-bytes' ),
					],
				]
			) . ';',
			'before'
		);
	}
}

/**
 * Preconnect to the Google Fonts hosts.
 */
function rich_bytes_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}

	if ( ! str_contains( rich_bytes_fonts_url(), 'fonts.googleapis.com' ) ) {
		return $urls;
	}

	$urls[] = [
		'href' => 'https://fonts.googleapis.com',
	];

	$urls[] = [
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	];

	return $urls;
}

/**
 * Enqueue the post-editor assets that back the theme's meta boxes.
 */
function rich_bytes_admin_scripts( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, [ 'post.php', 'post-new.php' ], true ) ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen || 'post' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();

	wp_enqueue_script(
		'rich-bytes-admin-metaboxes',
		get_template_directory_uri() . '/assets/js/admin-metaboxes.js',
		[ 'media-editor' ],
		rich_bytes_asset_version( '/assets/js/admin-metaboxes.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_add_inline_script(
		'rich-bytes-admin-metaboxes',
		'window.richBytesAdmin = ' . wp_json_encode(
			[
				'swatches' => rich_bytes_swatches(),
				'strings'  => [
					'chooseFile' => __( 'Choose a download file', 'rich-bytes' ),
					'useFile'    => __( 'Use this file', 'rich-bytes' ),
					'remove'     => __( 'Remove file', 'rich-bytes' ),
					'noFile'     => __( 'No file selected.', 'rich-bytes' ),
					'rowLabel'   => __( 'Feature', 'rich-bytes' ),
				],
			]
		) . ';',
		'before'
	);

	wp_add_inline_style( 'common', rich_bytes_admin_inline_css() );
}

/**
 * Minimal admin CSS for the meta boxes.
 */
function rich_bytes_admin_inline_css() {
	return '.rich-bytes-field{margin:0 0 16px}'
		. '.rich-bytes-field label{display:block;font-weight:600;margin:0 0 4px}'
		. '.rich-bytes-field .description{margin:4px 0 0}'
		. '.rich-bytes-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}'
		. '.rich-bytes-swatches{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 8px}'
		. '.rich-bytes-swatch{width:28px;height:28px;border-radius:50%;border:1px solid #c3c4c7;cursor:pointer;padding:0}'
		. '.rich-bytes-swatch[aria-pressed="true"]{outline:2px solid #2271b1;outline-offset:2px}'
		. '.rich-bytes-row{border:1px solid #dcdcde;border-radius:4px;padding:12px;margin:0 0 12px;background:#fff}'
		. '.rich-bytes-row-head{display:flex;justify-content:space-between;align-items:center;gap:8px;margin:0 0 8px}'
		. '.rich-bytes-row-index{font-weight:600}'
		. '.rich-bytes-file{display:flex;align-items:center;gap:8px;flex-wrap:wrap}'
		. '.rich-bytes-file-name{font-family:monospace}';
}
