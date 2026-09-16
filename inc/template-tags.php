<?php
/**
 * Template tags.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'rich_bytes_the_pagination' ) ) :
	/**
	 * Print the pill pagination row.
	 */
	function rich_bytes_the_pagination( $query = null ) {
		if ( ! $query instanceof WP_Query ) {
			$query = $GLOBALS['wp_query'];
		}

		$total = max( 1, (int) $query->max_num_pages );

		if ( 2 > $total ) {
			return;
		}

		$current = max( 1, (int) $query->get( 'paged' ) );
		$pages   = rich_bytes_pagination_range( $current, $total );

		$number_classes   = 'w-9 h-9 rounded-full grid place-items-center bg-white border border-line hover:bg-ink hover:text-white transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink';
		$current_classes  = 'w-9 h-9 rounded-full grid place-items-center bg-ink text-white border border-ink';
		$adjacent_classes = 'h-9 px-4 rounded-full bg-white border border-line grid place-items-center hover:bg-ink hover:text-white transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink';
		?>
		<nav class="flex gap-2" aria-label="<?php esc_attr_e( 'Pagination', 'rich-bytes' ); ?>">
			<?php if ( 1 < $current ) : ?>
				<a href="<?php echo esc_url( get_pagenum_link( $current - 1 ) ); ?>" class="<?php echo esc_attr( $adjacent_classes ); ?>" rel="prev">
					<?php echo esc_html__( '← Prev', 'rich-bytes' ); ?>
				</a>
			<?php endif; ?>

			<?php foreach ( $pages as $page ) : ?>
				<?php if ( null === $page ) : ?>
					<span class="w-9 h-9 grid place-items-center text-zinc-600" aria-hidden="true">…</span>
				<?php elseif ( $page === $current ) : ?>
					<span class="<?php echo esc_attr( $current_classes ); ?>" aria-current="page">
						<?php echo esc_html( number_format_i18n( $page ) ); ?>
					</span>
				<?php else : ?>
					<a
						href="<?php echo esc_url( get_pagenum_link( $page ) ); ?>"
						class="<?php echo esc_attr( $number_classes ); ?>"
						aria-label="
						<?php
						printf(
							esc_attr__( 'Go to page %s', 'rich-bytes' ),
							esc_attr( number_format_i18n( $page ) )
						);
						?>
						"
					>
						<?php echo esc_html( number_format_i18n( $page ) ); ?>
					</a>
				<?php endif; ?>
			<?php endforeach; ?>

			<?php if ( $current < $total ) : ?>
				<a href="<?php echo esc_url( get_pagenum_link( $current + 1 ) ); ?>" class="<?php echo esc_attr( $adjacent_classes ); ?>" rel="next">
					<?php echo esc_html__( 'Next →', 'rich-bytes' ); ?>
				</a>
			<?php endif; ?>
		</nav>
		<?php
	}
endif;

if ( ! function_exists( 'rich_bytes_the_result_line' ) ) :
	/**
	 * Print the "SHOWING 1-12 OF 50 — PAGE 1/5" summary beside the pagination.
	 */
	function rich_bytes_the_result_line( $query = null ) {
		$range = rich_bytes_query_range( $query );

		if ( 0 === $range['total'] ) {
			echo '<span class="text-zinc-600">' . esc_html__( 'No results', 'rich-bytes' ) . '</span>';

			return;
		}

		echo '<span class="text-zinc-600">';
		printf(
			esc_html__( 'SHOWING %1$s-%2$s OF %3$s — PAGE %4$s/%5$s', 'rich-bytes' ),
			esc_html( number_format_i18n( $range['first'] ) ),
			esc_html( number_format_i18n( $range['last'] ) ),
			esc_html( number_format_i18n( $range['total'] ) ),
			esc_html( number_format_i18n( $range['page'] ) ),
			esc_html( number_format_i18n( $range['pages'] ) )
		);
		echo '</span>';
	}
endif;

if ( ! function_exists( 'rich_bytes_the_card_data_attributes' ) ) :
	/**
	 * Print the data attributes the modal viewer reads from a paper card.
	 */
	function rich_bytes_the_card_data_attributes( $index = 0, $excerpt = null ) {
		$post_id   = get_the_ID();
		$color     = rich_bytes_get_color( $post_id, $index );
		$repo_url  = rich_bytes_get_meta( 'repo_url', $post_id );
		$repo_text = rich_bytes_get_meta( 'repo_label', $post_id );
		$thumbnail = get_the_post_thumbnail_url( $post_id, 'rich-bytes-card' );
		$excerpt   = ( null === $excerpt ) ? get_the_excerpt() : (string) $excerpt;

		if ( '' === trim( $repo_text ) ) {
			$repo_text = __( 'GitHub', 'rich-bytes' );
		}

		printf( ' data-title="%s"', esc_attr( get_the_title() ) );
		printf( ' data-desc="%s"', esc_attr( wp_strip_all_tags( $excerpt ) ) );
		printf( ' data-type="%s"', esc_attr( rich_bytes_get_type_label( $post_id ) ) );
		printf( ' data-year="%s"', esc_attr( get_the_date( 'Y' ) ) );
		printf( ' data-color="%s"', esc_attr( $color ) );
		printf( ' data-slug="%s"', esc_attr( get_post_field( 'post_name', $post_id ) ) );
		printf( ' data-url="%s"', esc_attr( rich_bytes_get_display_url( $post_id ) ) );
		printf( ' data-permalink="%s"', esc_url( get_permalink( $post_id ) ) );
		printf( ' data-repo="%s"', esc_url( $repo_url ) );
		printf( ' data-repo-label="%s"', esc_attr( $repo_text ) );

		if ( $thumbnail ) {
			printf( ' data-shot="%s"', esc_url( $thumbnail ) );
		}
	}
endif;

if ( ! function_exists( 'rich_bytes_the_card_preview' ) ) :
	/**
	 * Print a card's preview area: the featured image, or the dashed placeholder
	 * from the mockups when the post has none.
	 */
	function rich_bytes_the_card_preview( $height_class = 'h-[140px]', $size = 'rich-bytes-card' ) {
		$classes = 'mt-10 ' . $height_class . ' rounded-lg overflow-hidden border border-dashed border-line bg-paper grid place-items-center text-[11px] text-zinc-600';

		if ( has_post_thumbnail() ) {
			echo '<div class="' . esc_attr( $classes ) . '">';
			the_post_thumbnail(
				$size,
				[
					'class'   => 'w-full h-full object-cover',
					'loading' => 'lazy',
					'alt'     => '',
				]
			);
			echo '</div>';

			return;
		}

		echo '<div class="' . esc_attr( $classes ) . '">';
		printf(
			esc_html__( '/ %s /preview', 'rich-bytes' ),
			esc_html( get_post_field( 'post_name', get_the_ID() ) )
		);
		echo '</div>';
	}
endif;

if ( ! function_exists( 'rich_bytes_the_split_heading' ) ) :
	/**
	 * Print a heading with its final word set in italic grey.
	 */
	function rich_bytes_the_split_heading( $title, $tag = 'h1', $classes = '', $tail_classes = 'italic font-normal text-zinc-500' ) {
		$tag   = in_array( $tag, [ 'h1', 'h2', 'h3' ], true ) ? $tag : 'h1';
		$parts = rich_bytes_split_title( $title );

		printf( '<%1$s class="%2$s">', esc_html( $tag ), esc_attr( $classes ) );

		if ( '' === $parts['tail'] ) {
			echo esc_html( $parts['lead'] );
		} else {
			echo esc_html( $parts['lead'] );
			echo '<br /><span class="' . esc_attr( $tail_classes ) . '">' . esc_html( $parts['tail'] ) . '</span>';
		}

		printf( '</%s>', esc_html( $tag ) );
	}
endif;

if ( ! function_exists( 'rich_bytes_the_stat_grid' ) ) :
	/**
	 * Print the Stack / Footprint / Built trio on a single post.
	 */
	function rich_bytes_the_stat_grid( $post_id = null ) {
		$post_id = $post_id ? absint( $post_id ) : get_the_ID();

		$stats = [
			'stack'     => [
				'label' => __( 'Stack', 'rich-bytes' ),
				'value' => rich_bytes_get_meta( 'stack', $post_id ),
			],
			'footprint' => [
				'label' => __( 'Footprint', 'rich-bytes' ),
				'value' => rich_bytes_get_meta( 'footprint', $post_id ),
			],
			'built'     => [
				'label' => __( 'Built', 'rich-bytes' ),
				'value' => rich_bytes_get_meta( 'built', $post_id ),
			],
		];

		$filled = array_filter(
			$stats,
			static function ( $stat ) {
				return '' !== trim( $stat['value'] );
			}
		);

		if ( empty( $filled ) ) {
			return;
		}
		?>
		<dl class="mt-8 grid grid-cols-3 gap-4 border-y border-line py-6 text-xs">
			<?php foreach ( $filled as $stat ) : ?>
				<div>
					<dt class="text-zinc-600 text-[10px] uppercase tracking-widest"><?php echo esc_html( $stat['label'] ); ?></dt>
					<dd class="mt-2 leading-[1.4] m-0"><?php echo nl2br( esc_html( $stat['value'] ) ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
		<?php
	}
endif;

if ( ! function_exists( 'rich_bytes_the_app_links' ) ) :
	/**
	 * Print the "Run Live" and repository buttons on a single post.
	 */
	function rich_bytes_the_app_links( $post_id = null ) {
		$post_id = $post_id ? absint( $post_id ) : get_the_ID();

		$live_url  = rich_bytes_get_meta( 'live_url', $post_id );
		$live_text = rich_bytes_get_meta( 'live_label', $post_id );
		$repo_url  = rich_bytes_get_meta( 'repo_url', $post_id );
		$repo_text = rich_bytes_get_meta( 'repo_label', $post_id );

		if ( '' === trim( $live_url ) && '' === trim( $repo_url ) ) {
			return;
		}

		if ( '' === trim( $live_text ) ) {
			$live_text = __( 'Run Live ↗', 'rich-bytes' );
		}

		if ( '' === trim( $repo_text ) ) {
			$repo_text = __( 'GitHub', 'rich-bytes' );
		}
		?>
		<div class="mt-6 flex flex-wrap gap-3">
			<?php if ( '' !== trim( $live_url ) ) : ?>
				<a
					href="<?php echo esc_url( $live_url ); ?>"
					class="h-12 px-7 rounded-full bg-vermillon text-ink text-sm grid place-items-center hover:bg-ink hover:text-paper transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
					rel="noopener"
					target="_blank"
				>
					<?php echo esc_html( $live_text ); ?>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'rich-bytes' ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( '' !== trim( $repo_url ) ) : ?>
				<a
					href="<?php echo esc_url( $repo_url ); ?>"
					class="h-12 px-7 rounded-full border border-line bg-white text-sm grid place-items-center hover:bg-paper transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
					rel="noopener"
					target="_blank"
				>
					<?php echo esc_html( $repo_text ); ?>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'rich-bytes' ); ?></span>
				</a>
			<?php endif; ?>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'rich_bytes_the_swatch_chips' ) ) :
	/**
	 * Print the colour chip and type chip above a single post's title.
	 */
	function rich_bytes_the_swatch_chips( $post_id = null ) {
		$post_id = $post_id ? absint( $post_id ) : get_the_ID();
		$color   = rich_bytes_get_color( $post_id, rich_bytes_get_post_index( $post_id ) );
		$type    = rich_bytes_get_type_label( $post_id );
		?>
		<div class="flex flex-wrap gap-2 mb-6">
			<span
				class="px-3 py-1 rounded-full border border-line text-[11px]"
				style="background: <?php echo esc_attr( $color ); ?>"
			><?php echo esc_html( mb_strtoupper( $color ) ); ?></span>
			<?php if ( '' !== $type ) : ?>
				<span class="px-3 py-1 rounded-full border border-line text-[11px]">
					<?php
					printf(
						esc_html__( 'TYPE: %s', 'rich-bytes' ),
						esc_html( $type )
					);
					?>
				</span>
			<?php endif; ?>
		</div>
		<?php
	}
endif;
