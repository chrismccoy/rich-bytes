<?php
/**
 * Primary navigation: pill styling, cached count badges and the no-menu fallback.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shared classes for every navigation pill.
 */
function rich_bytes_pill_base_classes() {
	return 'px-3 py-1.5 rounded-full transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink';
}

/**
 * Classes for the inactive and active pill states.
 */
function rich_bytes_pill_state_classes( $is_current ) {
	return $is_current
		? 'bg-ink text-paper'
		: 'border border-line bg-white hover:bg-paper';
}

/**
 * Add pill classes to primary menu links.
 */
function rich_bytes_nav_menu_link_attributes( $atts, $item, $args, $depth ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $atts;
	}

	$classes = isset( $item->classes ) ? (array) $item->classes : [];

	$is_current = in_array( 'current-menu-item', $classes, true )
		|| in_array( 'current_page_item', $classes, true )
		|| in_array( 'current-menu-parent', $classes, true )
		|| in_array( 'current-menu-ancestor', $classes, true );

	$atts['class'] = trim(
		rich_bytes_pill_base_classes() . ' ' . rich_bytes_pill_state_classes( $is_current )
	);

	if ( $is_current ) {
		$atts['aria-current'] = 'page';
	}

	unset( $depth );

	return $atts;
}

/**
 * Append a cached post count to category and tag pills.
 */
function rich_bytes_nav_menu_item_title( $title, $item, $args, $depth ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $title;
	}

	$count = null;

	if ( 'taxonomy' === $item->type && in_array( $item->object, [ 'category', 'post_tag' ], true ) ) {
		$count = rich_bytes_get_term_count( $item->object_id );
	}

	if ( 'post_type_archive' === $item->type && 'post' === $item->object ) {
		$count = rich_bytes_get_post_total();
	}

	if ( null === $count ) {
		return $title;
	}

	unset( $depth );

	return sprintf(
		esc_html__( '%1$s [%2$s]', 'rich-bytes' ),
		$title,
		rich_bytes_pad_count( $count )
	);
}

/**
 * Render the primary menu, or a category-driven fallback when none is assigned.
 */
function rich_bytes_primary_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			[
				'theme_location' => 'primary',
				'container'      => 'nav',
				'container_class' => 'hidden lg:block',
				'container_aria_label' => esc_attr__( 'Primary', 'rich-bytes' ),
				'menu_class'     => 'flex gap-1 text-[11px] uppercase list-none m-0 p-0',
				'depth'          => 1,
				'fallback_cb'    => false,
			]
		);

		return;
	}

	rich_bytes_primary_menu_fallback();
}

/**
 * The four largest categories, for the no-menu fallback.
 */
function rich_bytes_fallback_categories() {
	static $categories = null;

	if ( null === $categories ) {
		$categories = get_categories(
			[
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => 4,
				'hide_empty' => true,
			]
		);
	}

	return $categories;
}

/**
 * Fallback pill row: an "All" link plus the four largest categories.
 */
function rich_bytes_primary_menu_fallback() {
	$categories = rich_bytes_fallback_categories();

	$posts_page = rich_bytes_posts_page_url();
	$is_listing = is_home() || is_front_page();
	?>
	<nav class="hidden lg:block" aria-label="<?php esc_attr_e( 'Primary', 'rich-bytes' ); ?>">
		<ul class="flex gap-1 text-[11px] uppercase list-none m-0 p-0">
			<li>
				<a
					href="<?php echo esc_url( $posts_page ); ?>"
					class="<?php echo esc_attr( rich_bytes_pill_base_classes() . ' ' . rich_bytes_pill_state_classes( $is_listing ) ); ?>"
					<?php if ( $is_listing ) : ?>aria-current="page"<?php endif; ?>
				>
					<?php
					printf(
						esc_html__( 'All [%s]', 'rich-bytes' ),
						esc_html( rich_bytes_pad_count( rich_bytes_get_post_total() ) )
					);
					?>
				</a>
			</li>
			<?php foreach ( $categories as $category ) : ?>
				<?php $is_current = is_category( $category->term_id ); ?>
				<li>
					<a
						href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
						class="<?php echo esc_attr( rich_bytes_pill_base_classes() . ' ' . rich_bytes_pill_state_classes( $is_current ) ); ?>"
						<?php if ( $is_current ) : ?>aria-current="page"<?php endif; ?>
					>
						<?php
						printf(
							esc_html__( '%1$s [%2$s]', 'rich-bytes' ),
							esc_html( $category->name ),
							esc_html( rich_bytes_pad_count( rich_bytes_get_term_count( $category->term_id ) ) )
						);
						?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
}

/**
 * Render the same pill list inside the mobile panel.
 */
function rich_bytes_mobile_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			[
				'theme_location'       => 'primary',
				'container'            => 'nav',
				'container_class'      => 'lg:hidden',
				'container_aria_label' => esc_attr__( 'Primary mobile', 'rich-bytes' ),
				'menu_class'           => 'flex flex-wrap gap-2 text-[11px] uppercase list-none m-0 p-0',
				'depth'                => 1,
				'fallback_cb'          => false,
			]
		);

		return;
	}

	$categories = rich_bytes_fallback_categories();
	?>
	<nav class="lg:hidden" aria-label="<?php esc_attr_e( 'Primary mobile', 'rich-bytes' ); ?>">
		<ul class="flex flex-wrap gap-2 text-[11px] uppercase list-none m-0 p-0">
			<li>
				<a
					href="<?php echo esc_url( rich_bytes_posts_page_url() ); ?>"
					class="<?php echo esc_attr( rich_bytes_pill_base_classes() . ' ' . rich_bytes_pill_state_classes( is_home() || is_front_page() ) ); ?>"
				>
					<?php
					printf(
						esc_html__( 'All [%s]', 'rich-bytes' ),
						esc_html( rich_bytes_pad_count( rich_bytes_get_post_total() ) )
					);
					?>
				</a>
			</li>
			<?php foreach ( $categories as $category ) : ?>
				<li>
					<a
						href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
						class="<?php echo esc_attr( rich_bytes_pill_base_classes() . ' ' . rich_bytes_pill_state_classes( is_category( $category->term_id ) ) ); ?>"
					>
						<?php
						printf(
							esc_html__( '%1$s [%2$s]', 'rich-bytes' ),
							esc_html( $category->name ),
							esc_html( rich_bytes_pad_count( rich_bytes_get_term_count( $category->term_id ) ) )
						);
						?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
}
