<?php
/**
 * Landeseiten Design Child Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package LandeseitenDesignChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Enqueue scripts and styles.
 *
 * This function enqueues the parent and child theme stylesheets,
 * and the custom CSS and JavaScript files.
 *
 * @since 1.0.0
 */
function landeseiten_design_child_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );

	// 1. Enqueue the main child theme stylesheet.
	// We add 'hello-elementor-theme-style' as a dependency to ensure the parent styles load first.
	wp_enqueue_style(
		'landeseiten-design-child-style',
		get_stylesheet_uri(),
		[ 'hello-elementor-theme-style' ],
		$theme_version
	);

	// 2. Enqueue your global.css file for custom styles.
	wp_enqueue_style(
		'landeseiten-design-global-style',
		get_stylesheet_directory_uri() . '/assets/css/global.css',
		[ 'landeseiten-design-child-style' ], // Depends on the main child style.
		$theme_version
	);

	// 3. Enqueue the utility JavaScript file.
	wp_enqueue_script(
		'landeseiten-design-utilities-js',
		get_stylesheet_directory_uri() . '/assets/js/utilities.js',
		[], // No dependencies.
		$theme_version,
		true // Load in the footer.
	);

	// 4. Enqueue the main JavaScript file, dependent on jQuery and your utilities.
	wp_enqueue_script(
		'landeseiten-design-main-js',
		get_stylesheet_directory_uri() . '/assets/js/main.js',
		[ 'jquery', 'landeseiten-design-utilities-js' ],
		$theme_version,
		true // Load in the footer.
	);
}
add_action( 'wp_enqueue_scripts', 'landeseiten_design_child_enqueue_assets', 20 );


/**
 * ==========================================================================
 * Custom WordPress Modifications
 * ==========================================================================
 */

/**
 * Enable upload for WebP image files.
 */
function landeseiten_design_webp_upload_mimes( $existing_mimes ) {
	$existing_mimes['webp'] = 'image/webp';
	return $existing_mimes;
}
add_filter( 'mime_types', 'landeseiten_design_webp_upload_mimes' );

/**
 * Enable upload for SVG image files.
 */
function landeseiten_design_svg_upload_mimes( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'landeseiten_design_svg_upload_mimes' );

/**
 * Disable WordPress Emoji scripts and styles for performance.
 */
function landeseiten_design_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'landeseiten_design_disable_emojis' );

/**
 * Disable the confirmation anchor scroll for Gravity Forms.
 */
add_filter( 'gform_confirmation_anchor', '__return_false' );

/**
 * Globally hide the page title for the Hello Elementor theme.
 * This is more reliable than CSS and is the recommended method.
 */
add_filter( 'hello_elementor_page_title', '__return_false' );

