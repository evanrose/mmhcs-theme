<?php

add_theme_support( 'post-thumbnails' );
add_image_size( 'mg-thumb', 500, 500 );
register_nav_menus(); 

/**
@ ACF JSON
*/

add_filter('acf/settings/save_json', function ($path) {
	return get_stylesheet_directory() . '/assets/acf-json';
  });
  
  add_filter('acf/settings/load_json', function ($paths) {
	// Remove the original path (optional)
	unset($paths[0]);
  
	// Append the new path and return it
	$paths[] = get_stylesheet_directory() . '/assets/acf-json';
  
	return $paths;
  }); 

/**
@ Enqueue Styles
*/

function mg_enqueue_styles() {

	if( ! empty( $hcss ) ) {
		wp_enqueue_style( 'hcss-url', $hcss['url'] );
	}

	if( ! empty( $bcss ) ) {
		wp_enqueue_style( 'bcss-url', $bcss['url'] );
	}

	$ver = time();

	wp_enqueue_style( 'bootstrap-styles', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' );

	wp_enqueue_style( 'bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css' );

	wp_enqueue_style( 'marriweather', 'https://fonts.googleapis.com/css2?family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&display=swap' );

	wp_enqueue_style( 'poppins', 'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap' );
	
	wp_enqueue_style( 'mg-styles', get_template_directory_uri() . '/assets/css/styles.css', null, $ver );
	
	wp_enqueue_script( 'bootstrap-scripts', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', null, null, true );
	
	wp_enqueue_script( 'mg-scripts', get_template_directory_uri() . '/assets/js/scripts.js', ['jquery'], time(), true );
}
add_action( 'wp_enqueue_scripts', 'mg_enqueue_styles' );

/** 
@ Remove Emojis
*/

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

/**
 @ Get Query String
 */

add_action('init','mm_get_sent');
function mm_get_sent() { 
	global $wp; 
	$wp->add_query_var('sent');
}

/**
 @ Send Email
 */

 function my_handle_form_submit() {

	foreach( $_POST as $key => $value ) {
		$a[$key] = sanitize_text_field( $value );
	}

	$headers = array(
		'From: ' . $a['firstName'] . ' ' . $a['lastName'] . ' <' . $a['email'] . '>'
	);
	$headers = implode( PHP_EOL, $headers );

	$message = "Name: " . $a['firstName'] . " " . $a['lastName'] . "\nPhone: " . $a['phoneNumber'] . "\nEmail: " . $a['email'] . "\n\n" . $a['message'];

	wp_mail(
		'info@client.com',
		$a['page'] .' Page Form Submission',
		$message,
		$headers,
	);

	wp_redirect($a['redirect']);
	
}

add_action( 'admin_post_nopriv_my_simple_form', 'my_handle_form_submit' );
add_action( 'admin_post_my_simple_form', 'my_handle_form_submit' );

/**
 @ Yoast
 */

add_theme_support( 'title-tag' );

function mm_breadcrumb() {
	if( function_exists( 'yoast_breadcrumb' ) ) {
		yoast_breadcrumb( '<p id="breadcrumbs" class="small">','</p>' );
	}
}

/**
@ Header Nav
*/

function mg_nav_menu() {

	$args = array();
	$args = array( 
		'menu' 			=> 'Navigation', 
		'menu_class' 		=> '',
		'container_class' 	=> 'links',
    );
	
	return $nav_menu = wp_nav_menu( $args );
}

/**
@ Post title to body class
*/

function mg_body_classes( $classes ) {

	global $post;
	if ( isset( $post ) ) {
		
		$classes[] = $post->post_type . '-' . $post->post_name;
	}
	
	return $classes;
}
add_filter( 'body_class', 'mg_body_classes' );

/**
@ Featured Image
*/

 function mg_featured_image( $post, $url = null, $card = null ) {
	
	if( has_post_thumbnail( $post ) ) {

		if( isset( $url ) )	return get_the_post_thumbnail_url( $post, 'mg-thumb' );
		else return get_the_post_thumbnail( $post, 'mg-thumb' );
	}
	else {

		if( $card == null ) {

			$image_path = get_field( 'default_featured_image', 'option' );
			
				if( isset( $url ) )	return $image_path;
				else return '<img loading="lazy" src="' . $image_path . '" alt="Default Image">';
			
		}
		else {

			error_log( 'card is not null' );

			return '<img loading="lazy" src="' . get_field('category_icon', 'category_'.wp_get_post_categories(get_the_ID($post))[0]) . '" alt="Category Icon">';
		}
	}
 }

/**
@ Get Categories
*/

function mg_get_categories() {
  $args = array(
    'orderby' => 'name',
    'parent' => 0,
	'exclude' => 1
  );
  $categories = get_categories( $args );
  return $categories;
}
