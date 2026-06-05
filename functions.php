<?php
/**
 * Astra Child Theme Functions
 * eGovtSchemes.com - Government Schemes Platform
 *
 * @package Astra Child Theme
 * @subpackage eGovtSchemes
 */

/**
 * Define the child theme version
 */
if ( ! defined( 'EGOV_CHILD_VERSION' ) ) {
	define( 'EGOV_CHILD_VERSION', '1.0.0' );
}

/**
 * Enqueue Parent Theme Stylesheet
 */
function egov_child_enqueue_styles() {
	$parent_style = 'astra-theme-css';
	wp_enqueue_style( $parent_style, get_template_directory_uri() . '/style.css' );
	
	// Enqueue child theme styles
	wp_enqueue_style(
		'astra-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		array( $parent_style ),
		EGOV_CHILD_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'egov_child_enqueue_styles' );

/**
 * Enqueue Font Awesome Icons
 */
function egov_enqueue_font_awesome() {
	wp_enqueue_style(
		'font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
		array(),
		'6.4.0'
	);
}
add_action( 'wp_enqueue_scripts', 'egov_enqueue_font_awesome' );

/**
 * Enqueue Google Fonts
 */
function egov_enqueue_google_fonts() {
	wp_enqueue_style(
		'google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'egov_enqueue_google_fonts' );

/**
 * Enqueue Homepage JavaScript
 */
function egov_enqueue_homepage_scripts() {
	if ( is_front_page() ) {
		wp_enqueue_script(
			'egov-homepage-script',
			get_stylesheet_directory_uri() . '/assets/js/homepage.js',
			array(),
			EGOV_CHILD_VERSION,
			true
		);

		// Add inline script for animations and interactions
		$homepage_script = "
		document.addEventListener('DOMContentLoaded', function() {
			// Tabs functionality
			const tabBtns = document.querySelectorAll('.tab-btn');
			const tabContents = document.querySelectorAll('.tab-content');

			tabBtns.forEach(btn => {
				btn.addEventListener('click', function() {
					const tabId = this.getAttribute('data-tab');
					
					// Remove active class from all buttons and contents
					tabBtns.forEach(b => b.classList.remove('active'));
					tabContents.forEach(c => c.style.display = 'none');
					
					// Add active class to clicked button and show content
					this.classList.add('active');
					document.getElementById('tab-' + tabId).style.display = 'block';
				});
			});

			// Animated counters
			const counterElements = document.querySelectorAll('.trust-number');
			const observerOptions = {
				threshold: 0.5
			};

			const observer = new IntersectionObserver(function(entries) {
				entries.forEach(entry => {
					if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
						const target = entry.target;
						const countValue = parseInt(target.getAttribute('data-count')) || 0;
						const duration = 2000;
						const increment = countValue / (duration / 16);
						let current = 0;

						const counter = setInterval(function() {
							current += increment;
							if (current >= countValue) {
								target.textContent = countValue + (target.textContent.includes('+') ? '+' : '');
								clearInterval(counter);
								target.classList.add('counted');
							} else {
								target.textContent = Math.floor(current) + (target.textContent.includes('+') ? '+' : '');
							}
						}, 16);
					}
				});
			}, observerOptions);

			counterElements.forEach(element => {
				observer.observe(element);
			});

			// Eligibility form handler
			const eligibilityForm = document.getElementById('eligibility-form');
			if (eligibilityForm) {
				eligibilityForm.addEventListener('submit', function(e) {
					e.preventDefault();
					alert('This is a demo. In production, this would show results based on your selections.');
				});
			}
		});
		";

		wp_add_inline_script( 'egov-homepage-script', $homepage_script );
	}
}
add_action( 'wp_enqueue_scripts', 'egov_enqueue_homepage_scripts' );

/**
 * Register Custom Image Sizes
 */
function egov_register_custom_image_sizes() {
	// Medium image for cards (16:9 ratio)
	add_image_size( 'egov-medium', 400, 225, true );
	
	// Large image for hero section (20:9 ratio)
	add_image_size( 'egov-large', 800, 360, true );
	
	// Small thumbnail
	add_image_size( 'egov-small', 200, 200, true );
}
add_action( 'after_setup_theme', 'egov_register_custom_image_sizes' );

/**
 * Add image sizes to media library
 */
function egov_add_custom_image_sizes( $sizes ) {
	return array_merge(
		$sizes,
		array(
			'egov-medium' => 'eGovt Medium (400x225)',
			'egov-large'  => 'eGovt Large (800x360)',
			'egov-small'  => 'eGovt Small (200x200)',
		)
	);
}
add_filter( 'image_size_names_choose', 'egov_add_custom_image_sizes' );

/**
 * Support Featured Images
 */
function egov_theme_support() {
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'egov_theme_support' );

/**
 * Create Homepage Assets Directory
 */
function egov_create_assets_directory() {
	$stylesheet_dir = get_stylesheet_directory();
	$assets_dirs = array(
		$stylesheet_dir . '/assets',
		$stylesheet_dir . '/assets/js',
		$stylesheet_dir . '/assets/css',
		$stylesheet_dir . '/assets/images',
	);

	foreach ( $assets_dirs as $dir ) {
		if ( ! is_dir( $dir ) ) {
			wp_mkdir_p( $dir );
		}
	}
}
register_activation_hook( __FILE__, 'egov_create_assets_directory' );

/**
 * Create homepage.js if it doesn't exist
 */
function egov_create_homepage_js() {
	$js_file = get_stylesheet_directory() . '/assets/js/homepage.js';
	
	if ( ! file_exists( $js_file ) ) {
		$js_content = <<<'JS'
/**
 * Homepage JavaScript
 * eGovtSchemes.com
 */

document.addEventListener('DOMContentLoaded', function() {
	console.log('eGovtSchemes homepage loaded');
});
JS;

		$filesystem_check = wp_safe_remote_post( add_query_arg( 'action', 'create_homepage_js', admin_url( 'admin-ajax.php' ) ) );
	}
}
add_action( 'wp_loaded', 'egov_create_homepage_js' );

/**
 * Remove WordPress Version from Header
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * Custom Query for Latest Posts
 */
function egov_get_latest_posts( $count = 6, $category = '' ) {
	$args = array(
		'posts_per_page' => $count,
		'post_type'      => 'post',
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( ! empty( $category ) ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'category',
				'field'    => 'slug',
				'terms'    => $category,
			),
		);
	}

	return new WP_Query( $args );
}

/**
 * Add Astra Hook Support
 */
function egov_astra_hooks_support() {
	// This function ensures Astra child theme hooks work properly
	do_action( 'astra_header_top' );
	do_action( 'astra_header_bottom' );
	do_action( 'astra_footer_top' );
	do_action( 'astra_footer_bottom' );
}
add_action( 'wp', 'egov_astra_hooks_support' );

/**
 * Sanitize HTML Output
 */
function egov_sanitize_html_class( $class = '' ) {
	// Remove any invalid characters from class names
	$classes = explode( ' ', $class );
	$sanitized = array();

	foreach ( $classes as $cls ) {
		$sanitized[] = sanitize_html_class( $cls );
	}

	return implode( ' ', $sanitized );
}

/**
 * WP_Query Wrapper for Safe Output
 */
function egov_safe_the_excerpt( $excerpt = '' ) {
	if ( empty( $excerpt ) ) {
		$excerpt = get_the_excerpt();
	}
	return wp_kses_post( $excerpt );
}

/**
 * Prevent Direct Access to Child Theme Functions
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'No direct access to this file' );
}
