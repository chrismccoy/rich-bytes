<?php
/**
 * Transient cached lookups.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cache lifetime shared by every transient in this file.
 */
function rich_bytes_cache_ttl() {
	/**
	 * Filters the lifetime of the theme's cached lookups.
	 */
	return (int) apply_filters( 'rich_bytes_cache_ttl', 12 * HOUR_IN_SECONDS );
}

/**
 * Transient holding every cached section this file writes.
 */
const RICH_BYTES_CACHE_KEY = 'rich_bytes_cache';

/**
 * Every cached section, and where each one lives.
 */
function rich_bytes_cache_sections() {
	return [
		'post_total'      => false,
		'term_counts'     => false,
		'hero_ctas'       => false,
		'download_totals' => true,
	];
}

/**
 * Whether a section is stored outside the bundle.
 */
function rich_bytes_cache_is_standalone( $section ) {
	$sections = rich_bytes_cache_sections();

	return ! empty( $sections[ $section ] );
}

/**
 * Transient key for a section stored outside the bundle.
 */
function rich_bytes_cache_section_key( $section ) {
	return RICH_BYTES_CACHE_KEY . '_' . $section;
}

/**
 * Read, replace or forget the cached bundle.
 */
function rich_bytes_cache_bundle( $write = null ) {
	static $bundle = null;

	if ( 'reset' === $write ) {
		$bundle = null;

		return [];
	}

	if ( is_array( $write ) ) {
		$bundle = $write;

		set_transient( RICH_BYTES_CACHE_KEY, $bundle, rich_bytes_cache_ttl() * 2 );

		return $bundle;
	}

	if ( null === $bundle ) {
		$stored = get_transient( RICH_BYTES_CACHE_KEY );
		$bundle = is_array( $stored ) ? $stored : [];

		if ( ! isset( $bundle['version'] ) ) {
			$bundle['version'] = time();
		}
	}

	return $bundle;
}

/**
 * Identifier for the current generation of cached data.
 */
function rich_bytes_cache_version() {
	$bundle = rich_bytes_cache_bundle();

	return (int) $bundle['version'];
}

/**
 * Read a cached section, building it only when it is missing or stale.
 */
function rich_bytes_cache_get( $section, $builder ) {
	$standalone = rich_bytes_cache_is_standalone( $section );
	$bundle     = $standalone ? [] : rich_bytes_cache_bundle();

	if ( $standalone ) {
		$entry = get_transient( rich_bytes_cache_section_key( $section ) );
	} else {
		$entry = isset( $bundle[ $section ] ) ? $bundle[ $section ] : null;
	}

	$stored = is_array( $entry ) && array_key_exists( 'data', $entry ) && isset( $entry['expires'] );

	if ( $stored ) {
		if ( $entry['expires'] > time() ) {
			return $entry['data'];
		}

		if ( ! rich_bytes_cache_claim( $section ) ) {
			return $entry['data'];
		}
	}

	$data = call_user_func( $builder );

	$entry = [
		'data'    => $data,
		'expires' => time() + rich_bytes_cache_ttl(),
	];

	if ( $standalone ) {
		set_transient( rich_bytes_cache_section_key( $section ), $entry, rich_bytes_cache_ttl() * 2 );

		return $data;
	}

	$bundle[ $section ] = $entry;

	rich_bytes_cache_bundle( $bundle );

	return $data;
}

/**
 * Try to claim the rebuild lock for a cache key.
 */
function rich_bytes_cache_claim( $key ) {
	$lock = RICH_BYTES_CACHE_KEY . '_' . $key . '_lock';

	if ( false !== get_transient( $lock ) ) {
		return false;
	}

	set_transient( $lock, 1, MINUTE_IN_SECONDS );

	return true;
}

/**
 * Total number of published posts.
 */
function rich_bytes_get_post_total() {
	return (int) rich_bytes_cache_get(
		'post_total',
		static function () {
			$counts = wp_count_posts( 'post' );

			return isset( $counts->publish ) ? (int) $counts->publish : 0;
		}
	);
}

/**
 * Position of a post within the published set, newest first.
 */
function rich_bytes_get_post_index( $post_id = null ) {
	static $positions = [];

	$post_id = $post_id ? absint( $post_id ) : (int) get_the_ID();

	if ( ! $post_id ) {
		return 0;
	}

	if ( isset( $positions[ $post_id ] ) ) {
		return $positions[ $post_id ];
	}

	$post = get_post( $post_id );

	if ( ! $post instanceof WP_Post || 'post' !== $post->post_type || 'publish' !== $post->post_status ) {
		$positions[ $post_id ] = 0;

		return 0;
	}

	$cache_key = 'post_index_' . rich_bytes_cache_version() . '_' . $post_id;
	$cached    = wp_cache_get( $cache_key, 'rich_bytes' );

	if ( false !== $cached ) {
		$positions[ $post_id ] = (int) $cached;

		return $positions[ $post_id ];
	}

	global $wpdb;

	$newer = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM {$wpdb->posts}
			WHERE post_type = 'post'
			AND post_status = 'publish'
			AND ( post_date > %s OR ( post_date = %s AND ID > %d ) )",
			$post->post_date,
			$post->post_date,
			$post_id
		)
	);

	$positions[ $post_id ] = $newer + 1;

	wp_cache_set( $cache_key, $positions[ $post_id ], 'rich_bytes', rich_bytes_cache_ttl() );

	return $positions[ $post_id ];
}

/**
 * Published post counts for every category and tag, keyed by term ID.
 */
function rich_bytes_get_term_counts() {
	return (array) rich_bytes_cache_get(
		'term_counts',
		static function () {
			$counts = [];

			$terms = get_terms(
				[
					'taxonomy'   => [ 'category', 'post_tag' ],
					'hide_empty' => false,
				]
			);

			if ( ! is_wp_error( $terms ) ) {
				foreach ( $terms as $term ) {
					$counts[ (int) $term->term_id ] = (int) $term->count;
				}
			}

			return $counts;
		}
	);
}

/**
 * Published post count for a single term.
 */
function rich_bytes_get_term_count( $term_id ) {
	$counts  = rich_bytes_get_term_counts();
	$term_id = absint( $term_id );

	return isset( $counts[ $term_id ] ) ? (int) $counts[ $term_id ] : 0;
}

/**
 * How many download posts the totals may cover.
 */
function rich_bytes_download_totals_limit() {
	/**
	 * Filters the number of posts included in the Downloads page totals.
	 */
	return max( 1, (int) apply_filters( 'rich_bytes_download_totals_limit', 200 ) );
}

/**
 * Attachment IDs held by the download meta of the given posts.
 */
function rich_bytes_download_attachment_ids( $post_ids ) {
	global $wpdb;

	$post_ids = array_filter( array_map( 'absint', (array) $post_ids ) );

	if ( empty( $post_ids ) ) {
		return [];
	}

	$placeholders = implode( ',', array_fill( 0, count( $post_ids ), '%d' ) );

	$values = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s AND post_id IN ( {$placeholders} )",
			array_merge( [ '_rich_bytes_download_file' ], $post_ids )
		)
	);

	return array_values( array_filter( array_map( 'absint', (array) $values ) ) );
}

/**
 * File count and combined byte size of every post carrying a download.
 */
function rich_bytes_get_download_totals() {
	return (array) rich_bytes_cache_get(
		'download_totals',
		static function () {
			$totals = [
				'count' => 0,
				'bytes' => 0,
				'types' => [],
			];

			$query = new WP_Query(
				[
					'post_type'              => 'post',
					'post_status'            => 'publish',
					'posts_per_page'         => rich_bytes_download_totals_limit(),
					'fields'                 => 'ids',
					'no_found_rows'          => true,
					'update_post_term_cache' => false,
					'meta_query'             => [
						[
							'key'     => '_rich_bytes_download_file',
							'value'   => 0,
							'compare' => '>',
							'type'    => 'NUMERIC',
						],
					],
				]
			);

			if ( empty( $query->posts ) ) {
				return $totals;
			}

			$attachment_ids = rich_bytes_download_attachment_ids( $query->posts );

			if ( empty( $attachment_ids ) ) {
				return $totals;
			}

			foreach ( array_chunk( $attachment_ids, 100 ) as $chunk ) {
				$unique = array_values( array_unique( $chunk ) );

				update_meta_cache( 'post', $unique );

				foreach ( $chunk as $attachment_id ) {
					$path = get_attached_file( $attachment_id );

					if ( ! $path ) {
						continue;
					}

					++$totals['count'];

					$totals['bytes'] += rich_bytes_get_attachment_bytes( $attachment_id );

					$extension = pathinfo( $path, PATHINFO_EXTENSION );
					$badge     = is_string( $extension ) ? mb_strtoupper( $extension ) : '';

					if ( '' !== $badge ) {
						$totals['types'][ $badge ] = isset( $totals['types'][ $badge ] )
							? $totals['types'][ $badge ] + 1
							: 1;
					}
				}

				foreach ( $unique as $attachment_id ) {
					wp_cache_delete( $attachment_id, 'post_meta' );
				}
			}

			arsort( $totals['types'] );

			return $totals;
		}
	);
}

/**
 * Automatic hero pills: the two busiest categories plus the busiest tag.
 */
function rich_bytes_get_auto_hero_ctas() {
	return (array) rich_bytes_cache_get(
		'hero_ctas',
		static function () {
			$pills = [];

			$categories = get_categories(
				[
					'orderby'    => 'count',
					'order'      => 'DESC',
					'number'     => 2,
					'hide_empty' => true,
				]
			);

			foreach ( $categories as $category ) {
				$pills[] = [
					'label' => $category->name,
					'url'   => get_category_link( $category->term_id ),
				];
			}

			$tags = get_tags(
				[
					'orderby'    => 'count',
					'order'      => 'DESC',
					'number'     => 1,
					'hide_empty' => true,
				]
			);

			foreach ( $tags as $tag ) {
				$pills[] = [
					'label' => '#' . $tag->name,
					'url'   => get_tag_link( $tag->term_id ),
				];
			}

			return $pills;
		}
	);
}

/**
 * Delete every transient this theme writes, rebuild locks included.
 */
function rich_bytes_flush_caches() {
	delete_transient( RICH_BYTES_CACHE_KEY );

	foreach ( rich_bytes_cache_sections() as $section => $standalone ) {
		delete_transient( RICH_BYTES_CACHE_KEY . '_' . $section . '_lock' );

		if ( $standalone ) {
			delete_transient( rich_bytes_cache_section_key( $section ) );
		}
	}

	rich_bytes_cache_bundle( 'reset' );
}

/**
 * Drop only the Downloads totals.
 */
function rich_bytes_flush_download_totals() {
	delete_transient( rich_bytes_cache_section_key( 'download_totals' ) );
	delete_transient( RICH_BYTES_CACHE_KEY . '_download_totals_lock' );
}

/**
 * Flush the caches after a post change that can actually alter them.
 */
function rich_bytes_flush_post_caches( $post_id, $post = null ) {
	$post_id = absint( $post_id );

	if ( ! $post_id || wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	$post_type = ( $post instanceof WP_Post ) ? $post->post_type : get_post_type( $post_id );

	if ( 'attachment' === $post_type ) {
		rich_bytes_flush_download_totals();

		return;
	}

	if ( 'post' !== $post_type ) {
		return;
	}

	rich_bytes_flush_caches();
}
