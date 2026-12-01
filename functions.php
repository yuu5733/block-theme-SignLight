<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SIGNLIGHT_VERSION', '0.1.0' );
define( 'SIGNLIGHT_DIR', get_template_directory() );
define( 'SIGNLIGHT_URI', get_template_directory_uri() );

function signlight_setup(): void {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );

	add_editor_style(
		array(
			'assets/css/kiso.css',
			'style.css',
		)
	);
}
add_action( 'after_setup_theme', 'signlight_setup' );

function signlight_enqueue_assets(): void {
	wp_enqueue_style(
		'signlight-kiso',
		SIGNLIGHT_URI . '/assets/css/kiso.css',
		array(),
		SIGNLIGHT_VERSION
	);

	wp_enqueue_style(
		'signlight-style',
		get_stylesheet_uri(),
		array( 'signlight-kiso' ),
		SIGNLIGHT_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'signlight_enqueue_assets' );

require_once SIGNLIGHT_DIR . '/inc/block-extensions.php';
require_once SIGNLIGHT_DIR . '/inc/custom-post-types.php';