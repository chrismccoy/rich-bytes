<?php
/**
 * Helper functions.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Zero-pad a count to at least two digits.
 */
function rich_bytes_pad_count( $count ) {
	return str_pad( (string) absint( $count ), 2, '0', STR_PAD_LEFT );
}

/**
 * URL of the posts listing.
 */
function rich_bytes_posts_page_url() {
	$posts_page_id = (int) get_option( 'page_for_posts' );

	if ( $posts_page_id && 'page' === get_option( 'show_on_front' ) ) {
		return (string) get_permalink( $posts_page_id );
	}

	return home_url( '/' );
}

/**
 * Swatch colour for a position in the palette cycle.
 */
function rich_bytes_get_swatch_by_index( $index ) {
	$swatches = rich_bytes_swatches();

	return $swatches[ absint( $index ) % count( $swatches ) ];
}

/**
 * Accent colour for a post.
 */
function rich_bytes_get_color( $post_id = null, $index = 0 ) {
	static $colors = [];

	$post_id = $post_id ? absint( $post_id ) : (int) get_the_ID();
	$key     = $post_id . ':' . absint( $index );

	if ( isset( $colors[ $key ] ) ) {
		return $colors[ $key ];
	}

	$color = sanitize_hex_color( (string) get_post_meta( $post_id, '_rich_bytes_color', true ) );

	$colors[ $key ] = $color ? $color : rich_bytes_get_swatch_by_index( $index );

	return $colors[ $key ];
}

/**
 * Grid span class for a card at a given loop position.
 */
function rich_bytes_card_span( $index ) {
	$spans = [ 5, 4, 3, 4, 5, 3, 3, 4, 5, 4, 3, 5 ];

	return 'md:col-span-' . $spans[ absint( $index ) % count( $spans ) ];
}

/**
 * Rotation class for a card at a given loop position.
 */
function rich_bytes_card_rotation( $index ) {
	$rotations = [ 1, 2, 3, 2, 1, 3, 1, 2, 3, 1, 2, 3 ];

	return 'rot-' . $rotations[ absint( $index ) % count( $rotations ) ];
}

/**
 * Rotation class for a downloads card.
 */
function rich_bytes_download_rotation( $index ) {
	$rotations = [ 1, 2, 3, 4 ];

	return 'rot-' . $rotations[ absint( $index ) % count( $rotations ) ];
}

/**
 * Primary category of a post.
 */
function rich_bytes_get_primary_category( $post_id = null ) {
	$post_id    = $post_id ? absint( $post_id ) : get_the_ID();
	$categories = get_the_category( $post_id );

	if ( empty( $categories ) || ! is_array( $categories ) ) {
		return null;
	}

	return $categories[0];
}

/**
 * Label used on card headers and single-post chips.
 */
function rich_bytes_get_type_label( $post_id = null ) {
	static $labels = [];

	$post_id = $post_id ? absint( $post_id ) : (int) get_the_ID();

	if ( isset( $labels[ $post_id ] ) ) {
		return $labels[ $post_id ];
	}

	$category = rich_bytes_get_primary_category( $post_id );

	$labels[ $post_id ] = $category ? mb_strtoupper( $category->name ) : '';

	return $labels[ $post_id ];
}

/**
 * Split a title into a lead and a trailing word.
 */
function rich_bytes_split_title( $title ) {
	$title = trim( wp_strip_all_tags( (string) $title ) );
	$space = strrpos( $title, ' ' );

	if ( false === $space ) {
		return [
			'lead' => $title,
			'tail' => '',
		];
	}

	return [
		'lead' => substr( $title, 0, $space ),
		'tail' => substr( $title, $space + 1 ),
	];
}

/**
 * Wrap every occurrence of the search term in a <mark> element.
 */
function rich_bytes_highlight_query( $text, $query ) {
	$text  = (string) $text;
	$query = trim( (string) $query );

	if ( '' === $query || '' === $text ) {
		return esc_html( $text );
	}

	$needle_length = strlen( $query );
	$output        = '';
	$offset        = 0;

	while ( true ) {
		$position = stripos( $text, $query, $offset );

		if ( false === $position ) {
			break;
		}

		$output .= esc_html( substr( $text, $offset, $position - $offset ) );
		$output .= '<mark class="bg-swatch-yellow text-ink">'
			. esc_html( substr( $text, $position, $needle_length ) )
			. '</mark>';

		$offset = $position + $needle_length;
	}

	$output .= esc_html( substr( $text, $offset ) );

	return $output;
}

/**
 * Feature rows saved on a post.
 */
function rich_bytes_get_features( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	$rows    = get_post_meta( $post_id, '_rich_bytes_features', true );

	if ( ! is_array( $rows ) ) {
		return [];
	}

	$features = [];

	foreach ( $rows as $row ) {
		$title = isset( $row['title'] ) ? (string) $row['title'] : '';

		if ( '' === trim( $title ) ) {
			continue;
		}

		$features[] = [
			'title'       => $title,
			'description' => isset( $row['description'] ) ? (string) $row['description'] : '',
		];
	}

	return $features;
}

/**
 * Read a plain-text meta value.
 */
function rich_bytes_get_meta( $key, $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();

	return (string) get_post_meta( $post_id, '_rich_bytes_' . sanitize_key( $key ), true );
}

/**
 * Host portion of a URL, without the leading www.
 */
function rich_bytes_get_host( $url ) {
	$host = wp_parse_url( (string) $url, PHP_URL_HOST );

	if ( ! is_string( $host ) || '' === $host ) {
		return '';
	}

	if ( str_starts_with( $host, 'www.' ) ) {
		$host = substr( $host, 4 );
	}

	return $host;
}

/**
 * Display URL for a post: its live app host, falling back to the permalink host
 * plus path.
 */
function rich_bytes_get_display_url( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	$live    = rich_bytes_get_meta( 'live_url', $post_id );
	$host    = rich_bytes_get_host( $live );

	if ( '' !== $host ) {
		return $host;
	}

	$permalink = (string) get_permalink( $post_id );
	$path      = (string) wp_parse_url( $permalink, PHP_URL_PATH );

	return rich_bytes_get_host( $permalink ) . untrailingslashit( $path );
}

/**
 * Size of an attachment's file in bytes.
 */
function rich_bytes_get_attachment_bytes( $attachment_id ) {
	$attachment_id = absint( $attachment_id );

	$metadata = wp_get_attachment_metadata( $attachment_id );

	if ( is_array( $metadata ) && ! empty( $metadata['filesize'] ) ) {
		return (int) $metadata['filesize'];
	}

	$path = get_attached_file( $attachment_id );

	if ( ! $path || ! file_exists( $path ) ) {
		return 0;
	}

	return (int) filesize( $path );
}

/**
 * Format a byte count the way the mockups do ("4.2 MB", "124 MB").
 */
function rich_bytes_format_bytes( $bytes ) {
	$bytes = absint( $bytes );

	if ( $bytes < 1024 ) {
		return sprintf(
			__( '%s B', 'rich-bytes' ),
			number_format_i18n( $bytes )
		);
	}

	$kilobytes = $bytes / 1024;

	if ( $kilobytes < 1024 ) {
		return sprintf(
			__( '%s KB', 'rich-bytes' ),
			number_format_i18n( $kilobytes, 1 )
		);
	}

	$megabytes = $kilobytes / 1024;

	if ( $megabytes < 1024 ) {
		return sprintf(
			__( '%s MB', 'rich-bytes' ),
			number_format_i18n( $megabytes, ( $megabytes < 10 ) ? 1 : 0 )
		);
	}

	return sprintf(
		__( '%s GB', 'rich-bytes' ),
		number_format_i18n( $megabytes / 1024, 1 )
	);
}

/**
 * Uppercase file-type badge for an attachment ("ZIP", "FIG", "PDF").
 */
function rich_bytes_get_file_badge( $attachment_id ) {
	$path = get_attached_file( absint( $attachment_id ) );

	if ( ! $path ) {
		return '';
	}

	$extension = pathinfo( $path, PATHINFO_EXTENSION );

	return is_string( $extension ) ? mb_strtoupper( $extension ) : '';
}

/**
 * Attachment ID of a post's download file.
 */
function rich_bytes_get_download_id( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();

	return absint( get_post_meta( $post_id, '_rich_bytes_download_file', true ) );
}

/**
 * Headings in a rendered content string, for the page template's table of
 * contents.
 */
function rich_bytes_get_toc_items( $content ) {
	$content = trim( (string) $content );

	if ( '' === $content || ! rich_bytes_has_headings( $content ) ) {
		return [];
	}

	$stored = rich_bytes_toc_memo( $content );

	if ( null !== $stored ) {
		return $stored;
	}

	$document = new DOMDocument();
	$previous = libxml_use_internal_errors( true );

	$document->loadHTML(
		'<?xml encoding="utf-8" ?><div>' . $content . '</div>',
		LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
	);

	libxml_clear_errors();
	libxml_use_internal_errors( $previous );

	$items = [];

	$xpath = new DOMXPath( $document );
	$nodes = $xpath->query( '//h2|//h3' );

	if ( false === $nodes ) {
		return [];
	}

	foreach ( $nodes as $node ) {
		$text = trim( (string) $node->textContent );

		if ( '' === $text ) {
			continue;
		}

		$id = $node->getAttribute( 'id' );

		if ( '' === $id ) {
			$id = sanitize_title( $text );
		}

		$items[] = [
			'id'    => $id,
			'text'  => $text,
			'level' => ( 'h2' === strtolower( $node->nodeName ) ) ? 2 : 3,
		];
	}

	rich_bytes_toc_memo( $content, $items );

	return $items;
}

/**
 * Whether a content string has an h2 or h3 in it at all.
 */
function rich_bytes_has_headings( $content ) {
	return stripos( $content, '<h2' ) !== false || stripos( $content, '<h3' ) !== false;
}

/**
 * Remember, or recall, the headings found in a content string.
 */
function rich_bytes_toc_memo( $content, $items = null ) {
	static $last = [
		'content' => null,
		'items'   => [],
	];

	$content = trim( (string) $content );

	if ( is_array( $items ) ) {
		$last = [
			'content' => $content,
			'items'   => $items,
		];

		return $items;
	}

	return ( null !== $last['content'] && $content === $last['content'] ) ? $last['items'] : null;
}

/**
 * Add ids to the headings in rendered content so the table of contents can link
 * to them.
 */
function rich_bytes_add_heading_ids( $content ) {
	$content = (string) $content;

	if ( ! is_page() || '' === trim( $content ) || ! rich_bytes_has_headings( $content ) ) {
		return $content;
	}

	$document = new DOMDocument();
	$previous = libxml_use_internal_errors( true );

	$document->loadHTML(
		'<?xml encoding="utf-8" ?><div>' . $content . '</div>',
		LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
	);

	libxml_clear_errors();
	libxml_use_internal_errors( $previous );

	$xpath = new DOMXPath( $document );
	$nodes = $xpath->query( '//h2|//h3' );

	if ( false === $nodes ) {
		return $content;
	}

	$changed = false;
	$items   = [];

	foreach ( $nodes as $node ) {
		$text = trim( (string) $node->textContent );

		if ( '' === $text ) {
			continue;
		}

		$id = $node->getAttribute( 'id' );

		if ( '' === $id ) {
			$id = sanitize_title( $text );

			$node->setAttribute( 'id', $id );
			$changed = true;
		}

		$items[] = [
			'id'    => $id,
			'text'  => $text,
			'level' => ( 'h2' === strtolower( $node->nodeName ) ) ? 2 : 3,
		];
	}

	if ( ! $changed ) {
		rich_bytes_toc_memo( $content, $items );

		return $content;
	}

	$wrapper = $document->documentElement;
	$inner   = '';

	if ( $wrapper instanceof DOMElement ) {
		foreach ( $wrapper->childNodes as $child ) {
			$inner .= $document->saveHTML( $child );
		}
	}

	if ( '' === $inner ) {
		rich_bytes_toc_memo( $content, $items );

		return $content;
	}

	rich_bytes_toc_memo( $inner, $items );

	return $inner;
}
add_filter( 'the_content', 'rich_bytes_add_heading_ids', 20 );

/**
 * Page numbers to render in the pagination pill row.
 */
function rich_bytes_pagination_range( $current, $total, $mid_size = 2 ) {
	$current  = max( 1, absint( $current ) );
	$total    = max( 1, absint( $total ) );
	$mid_size = max( 1, absint( $mid_size ) );

	$pages    = [];
	$previous = 0;

	for ( $page = 1; $page <= $total; $page++ ) {
		$is_edge = ( 1 === $page || $total === $page );
		$is_near = ( abs( $page - $current ) <= $mid_size );

		if ( ! $is_edge && ! $is_near ) {
			continue;
		}

		if ( $previous && $page - $previous > 1 ) {
			$pages[] = null;
		}

		$pages[]  = $page;
		$previous = $page;
	}

	return $pages;
}

/**
 * Range figures for the "SHOWING 1-12 OF 50 — PAGE 1/5" line.
 */
function rich_bytes_query_range( $query = null ) {
	if ( ! $query instanceof WP_Query ) {
		$query = $GLOBALS['wp_query'];
	}

	$total    = (int) $query->found_posts;
	$per_page = (int) $query->get( 'posts_per_page' );
	$pages    = max( 1, (int) $query->max_num_pages );
	$page     = max( 1, (int) $query->get( 'paged' ) );

	if ( $per_page < 1 ) {
		$per_page = $total;
	}

	$first = ( 0 === $total ) ? 0 : ( ( $page - 1 ) * $per_page ) + 1;
	$last  = min( $total, $page * $per_page );

	return [
		'first' => $first,
		'last'  => $last,
		'total' => $total,
		'page'  => $page,
		'pages' => $pages,
	];
}

/**
 * Project types offered by the contact form.
 */
function rich_bytes_contact_project_types() {
	return [
		'experiment' => __( 'Small JS toy / experiment', 'rich-bytes' ),
		'tool'       => __( 'Tool / Utility', 'rich-bytes' ),
		'game'       => __( 'Game', 'rich-bytes' ),
		'other'      => __( 'Other', 'rich-bytes' ),
	];
}

/**
 * Default values for every Customizer setting.
 */
function rich_bytes_customizer_defaults() {
	return [
		'rich_bytes_hero_line_one'      => __( 'Small apps', 'rich-bytes' ),
		'rich_bytes_hero_line_two'      => __( 'that feel', 'rich-bytes' ),
		'rich_bytes_hero_line_three'    => __( 'alive.', 'rich-bytes' ),
		'rich_bytes_hero_intro'         => __( 'No dashboards. No SaaS boilerplate. Just pure JavaScript toys — built for speed, feel, and curiosity. Click any paper.', 'rich-bytes' ),
		'rich_bytes_hero_cta_one_label' => '',
		'rich_bytes_hero_cta_one_url'   => '',
		'rich_bytes_hero_cta_two_label' => '',
		'rich_bytes_hero_cta_two_url'   => '',
		'rich_bytes_hero_cta_three_label' => '',
		'rich_bytes_hero_cta_three_url' => '',
		'rich_bytes_contact_row_one_label'   => __( 'Email', 'rich-bytes' ),
		'rich_bytes_contact_row_one_value'   => '',
		'rich_bytes_contact_row_two_label'   => __( 'GitHub', 'rich-bytes' ),
		'rich_bytes_contact_row_two_value'   => '',
		'rich_bytes_contact_row_three_label' => __( 'Based', 'rich-bytes' ),
		'rich_bytes_contact_row_three_value' => '',
	];
}

/**
 * Read a Customizer value, falling back to the shared default.
 */
function rich_bytes_get_option( $setting ) {
	$defaults = rich_bytes_customizer_defaults();
	$default  = isset( $defaults[ $setting ] ) ? $defaults[ $setting ] : '';

	return (string) get_theme_mod( $setting, $default );
}

/**
 * Whether the quick-look modal is switched on.
 */
function rich_bytes_modal_enabled() {
	return (bool) get_theme_mod( 'rich_bytes_enable_modal', true );
}

/**
 * Which elements on a card open the quick-look modal.
 */
function rich_bytes_modal_trigger() {
	$trigger = (string) get_theme_mod( 'rich_bytes_modal_trigger', 'arrow' );

	return isset( rich_bytes_modal_triggers()[ $trigger ] ) ? $trigger : 'arrow';
}

/**
 * The available modal trigger choices.
 */
function rich_bytes_modal_triggers() {
	return [
		'arrow'       => __( 'The ↗ badge only', 'rich-bytes' ),
		'arrow_title' => __( 'The ↗ badge and the post title', 'rich-bytes' ),
	];
}

/**
 * Restrict the modal trigger setting to a known choice.
 */
function rich_bytes_sanitize_modal_trigger( $value ) {
	$value = sanitize_key( $value );

	return isset( rich_bytes_modal_triggers()[ $value ] ) ? $value : 'arrow';
}

/**
 * Cast a Customizer checkbox value to a clean boolean.
 */
function rich_bytes_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Hero call-to-action pills.
 */
function rich_bytes_get_hero_ctas() {
	$slots  = [ 'one', 'two', 'three' ];
	$manual = [];
	$used   = [];

	foreach ( $slots as $slot ) {
		$label = trim( rich_bytes_get_option( 'rich_bytes_hero_cta_' . $slot . '_label' ) );
		$url   = trim( rich_bytes_get_option( 'rich_bytes_hero_cta_' . $slot . '_url' ) );

		if ( '' === $label || '' === $url ) {
			$manual[ $slot ] = null;

			continue;
		}

		$manual[ $slot ] = [
			'label' => $label,
			'url'   => $url,
		];

		$used[] = untrailingslashit( $url );
	}

	$automatic = array_values(
		array_filter(
			rich_bytes_get_auto_hero_ctas(),
			static function ( $pill ) use ( $used ) {
				return ! in_array( untrailingslashit( $pill['url'] ), $used, true );
			}
		)
	);

	$pills = [];

	foreach ( $slots as $slot ) {
		if ( null !== $manual[ $slot ] ) {
			$pills[] = $manual[ $slot ];

			continue;
		}

		$next = array_shift( $automatic );

		if ( $next ) {
			$pills[] = $next;
		}
	}

	return $pills;
}

/**
 * Contact detail rows that have both a label and a value.
 */
function rich_bytes_get_contact_rows() {
	$rows = [];

	foreach ( [ 'one', 'two', 'three' ] as $slot ) {
		$label = rich_bytes_get_option( 'rich_bytes_contact_row_' . $slot . '_label' );
		$value = rich_bytes_get_option( 'rich_bytes_contact_row_' . $slot . '_value' );

		if ( '' === trim( $label ) || '' === trim( $value ) ) {
			continue;
		}

		$rows[] = [
			'label' => $label,
			'value' => $value,
		];
	}

	return $rows;
}
