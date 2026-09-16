<?php
/**
 * Theme functions and definitions.
 */

defined( 'ABSPATH' ) || exit;

define( 'RICH_BYTES_VERSION', '1.0.0' );

if ( ! isset( $content_width ) ) {
	$content_width = 1600;
}

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/cache.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/navigation.php';
require get_template_directory() . '/inc/meta-boxes.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/rest-contact.php';
require get_template_directory() . '/inc/enqueue.php';

if ( is_admin() ) {
	require get_template_directory() . '/inc/demo-importer.php';
}

add_action( 'after_setup_theme', 'rich_bytes_setup' );
add_action( 'wp_enqueue_scripts', 'rich_bytes_scripts' );
add_action( 'admin_enqueue_scripts', 'rich_bytes_admin_scripts' );
add_action( 'customize_register', 'rich_bytes_customize_register' );
add_action( 'init', 'rich_bytes_register_post_meta' );
add_action( 'add_meta_boxes', 'rich_bytes_register_meta_boxes' );
add_action( 'save_post', 'rich_bytes_save_meta_boxes', 10, 2 );
add_action( 'rest_api_init', 'rich_bytes_register_contact_route' );
add_action( 'template_redirect', 'rich_bytes_handle_contact_fallback' );

if ( is_admin() ) {
	add_action( 'admin_menu', 'rich_bytes_demo_menu' );
	add_action( 'admin_post_rich_bytes_import_demo', 'rich_bytes_import_demo' );
	add_action( 'admin_post_rich_bytes_remove_demo', 'rich_bytes_remove_demo' );
}

add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'get_comments_number', '__return_zero', 20 );

add_filter( 'nav_menu_link_attributes', 'rich_bytes_nav_menu_link_attributes', 10, 4 );
add_filter( 'nav_menu_item_title', 'rich_bytes_nav_menu_item_title', 10, 4 );

add_filter( 'wp_resource_hints', 'rich_bytes_resource_hints', 10, 2 );

add_action( 'save_post', 'rich_bytes_flush_post_caches', 10, 2 );
add_action( 'deleted_post', 'rich_bytes_flush_post_caches', 10, 2 );
add_action( 'trashed_post', 'rich_bytes_flush_post_caches' );
add_action( 'untrashed_post', 'rich_bytes_flush_post_caches' );
add_action( 'edited_term', 'rich_bytes_flush_caches' );
add_action( 'created_term', 'rich_bytes_flush_caches' );
add_action( 'delete_term', 'rich_bytes_flush_caches' );
add_action( 'switch_theme', 'rich_bytes_flush_caches' );
