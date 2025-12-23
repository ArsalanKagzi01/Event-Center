<?php
//* Start the engine
include_once( get_template_directory() . '/lib/init.php' );

//* Setup Theme
include_once( get_stylesheet_directory() . '/lib/theme-defaults.php' );

//* Set Localization (do not remove)
load_child_theme_textdomain( 'parallax', apply_filters( 'child_theme_textdomain', get_stylesheet_directory() . '/languages', 'parallax' ) );

//* Add Image upload to WordPress Theme Customizer
add_action( 'customize_register', 'parallax_customizer' );
function parallax_customizer(){

	require_once( get_stylesheet_directory() . '/lib/customize.php' );

}

/**
 * Adds the post title to post content
 */
add_action( 'genesis_entry_header', 'add_blog_title' );
function add_blog_title() {
	if ( is_single() ) {
		the_title( '<h1>', '</h1>');
	}
}

//* Include Section Image CSS
include_once( get_stylesheet_directory() . '/lib/output.php' );

//* Child theme (do not remove)
define( 'CHILD_THEME_NAME', 'Parallax Pro Theme' );
define( 'CHILD_THEME_URL', 'http://my.studiopress.com/themes/parallax/' );
define( 'CHILD_THEME_VERSION', '1.2.2' );


	//wp_deregister_script('jquery');( 'jquery-ui-core' );
    //wp_deregister_script('jquery');( 'jquery-ui-datepicker' );
	//wp_deregister_script('jquery');( 'jquery-ui-datepicker-local' );

//* Enqueue scripts and styles
add_action( 'wp_enqueue_scripts', 'parallax_enqueue_scripts_styles' );
function parallax_enqueue_scripts_styles() {

	wp_enqueue_script( 'parallax-responsive-menu', get_bloginfo( 'stylesheet_directory' ) . '/js/responsive-menu.js', array( 'jquery' ), '1.0.0' );
	wp_enqueue_style( 'dashicons' );
	wp_enqueue_style( 'customcss', get_bloginfo( 'stylesheet_directory' ) . '/custom.css', array() );
	wp_enqueue_style( 'Source-Sans-Pro', '//fonts.googleapis.com/css?family=Source+Sans+Pro:400,700,900', array(), CHILD_THEME_VERSION );
	wp_enqueue_style( 'robotoslab-google-fonts', '//fonts.googleapis.com/css?family=Roboto+Slab:400,700,300', array(), CHILD_THEME_VERSION );
	wp_enqueue_style( 'greatvibes-google-fonts', '//fonts.googleapis.com/css?family=Great+Vibes', array(), CHILD_THEME_VERSION );
	wp_enqueue_style( 'elsieswashcaps-google-fonts', '//fonts.googleapis.com/css?family=Elsie+Swash+Caps', array(), CHILD_THEME_VERSION );
}


//* Use h1 for site title
function ea_h1_for_site_title( $wrap ) {
if (is_front_page()) {
    return 'h1';
} else {
    return 'p';
  }
}
add_filter( 'genesis_site_title_wrap', 'ea_h1_for_site_title' );


//* Add HTML5 markup structure
add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

//* Add viewport meta tag for mobile browsers
add_theme_support( 'genesis-responsive-viewport' );

//* Reposition the primary navigation menu
remove_action( 'genesis_after_header', 'genesis_do_nav' );
add_action( 'genesis_before_content_sidebar_wrap', 'genesis_do_nav' );

//* Reposition the secondary navigation menu
remove_action( 'genesis_after_header', 'genesis_do_subnav' );
add_action( 'genesis_footer', 'genesis_do_subnav', 7 );

//* Reduce the secondary navigation menu to one level depth
add_filter( 'wp_nav_menu_args', 'parallax_secondary_menu_args' );
function parallax_secondary_menu_args( $args ){

	if( 'secondary' != $args['theme_location'] )
	return $args;

	$args['depth'] = 1;
	return $args;

}

// Genesis Post Widget
add_image_size( 'Genesis-post-thumbnail', 350, 180, true );

//* Unregister layout settings
genesis_unregister_layout( 'content-sidebar-sidebar' );
genesis_unregister_layout( 'sidebar-content-sidebar' );
genesis_unregister_layout( 'sidebar-sidebar-content' );

//* Add support for additional color styles
add_theme_support( 'genesis-style-selector', array(
	'parallax-pro-blue'   => __( 'Parallax Pro Blue', 'parallax' ),
	'parallax-pro-green'  => __( 'Parallax Pro Green', 'parallax' ),
	'parallax-pro-orange' => __( 'Parallax Pro Orange', 'parallax' ),
	'parallax-pro-pink'   => __( 'Parallax Pro Pink', 'parallax' ),
) );

//* Unregister secondary sidebar
unregister_sidebar( 'sidebar-alt' );

//* Add support for custom header
add_theme_support( 'custom-header', array(
	'width'           => 360,
	'height'          => 70,
	'header-selector' => '.site-title a',
	'header-text'     => false,
) );

//* Add support for structural wraps
add_theme_support( 'genesis-structural-wraps', array(
	'header',
	'nav',
	'subnav',
	'footer-widgets',
	'footer',
) );

//* Modify the size of the Gravatar in the author box
add_filter( 'genesis_author_box_gravatar_size', 'parallax_author_box_gravatar' );
function parallax_author_box_gravatar( $size ) {

	return 176;

}

//* Modify the size of the Gravatar in the entry comments
add_filter( 'genesis_comment_list_args', 'parallax_comments_gravatar' );
function parallax_comments_gravatar( $args ) {

	$args['avatar_size'] = 120;

	return $args;

}

//* Include Custom banner for home and subpages
add_action( 'genesis_after_header', 'banner' );

function banner() {

 if (is_front_page()) {
		require(CHILD_DIR.'/home-banner.php');
	 }
  // If it's the About page, display subpage banner
	elseif ( is_page()) {
		require(CHILD_DIR.'/subpage-banner.php');
	}
	elseif ( is_single()) {
		require(CHILD_DIR.'/subpage-banner.php');
	}
	elseif ( is_archive()) {
		require(CHILD_DIR.'/subpage-banner.php');
	}
	elseif(is_home()) {
		require(CHILD_DIR.'/subpage-banner.php');
	}
	elseif(is_404()) {
		require(CHILD_DIR.'/subpage-banner.php');
	}
	elseif(is_search()) {
		require(CHILD_DIR.'/subpage-banner.php');
	}


}


// Add Read More Link to Excerpts

add_filter('excerpt_more', 'get_read_more_link');

add_filter( 'the_content_more_link', 'get_read_more_link' );

function get_read_more_link() {

   return '...&nbsp;<a class="readmore" href="' . get_permalink() . '">[Read&nbsp;More]</a>';

}

// Customize the post info function
add_filter( 'genesis_post_info', 'post_info_filter' );
function post_info_filter($post_info) {
	$post_info = 'Posted on: [post_date]';
	return $post_info;
}

// Button Shortcode
function download_button($atts, $content = null) {
 extract( shortcode_atts( array(
          'url' => '#'
), $atts ) );
return '<a href="'.$url.'" class="wpbutton"><span>' . do_shortcode($content) . '</span></a>';
}
add_shortcode('button', 'download_button');


//* Add support for 3-column footer widgets
add_theme_support( 'genesis-footer-widgets', 3 );

remove_action( 'genesis_before_footer', 'genesis_footer_widget_areas' );
add_action( 'genesis_footer', 'genesis_footer_widget_areas', 5 );

/* Genesis - Remove breadcrumbs */
remove_action( 'genesis_before_loop', 'genesis_do_breadcrumbs' );

/** Remove page/post/attachment titles */
add_action( 'get_header', 'remove_titles_all_single_pages' );
function remove_titles_all_single_pages() {
    if ( is_singular('page') ) {
        remove_action( 'genesis_entry_header', 'genesis_do_post_title' );
    }
}
remove_action( 'genesis_entry_header', 'genesis_entry_header_markup_open', 5 );
remove_action( 'genesis_entry_header', 'genesis_entry_header_markup_close', 15 );

//Changing the Copyright text
function genesischild_footer_creds_text () {
 echo '<div class="footer-credits"><p class="copyright">Copyright © '. date('Y') .' - All rights reserved  &nbsp;|&nbsp; <a href="/site-map/">Site Map</a> &nbsp;|&nbsp; <a href="/privacy-policy/">Privacy Policy</a> &nbsp;|&nbsp; Site by <a target="_blank" href="https://thriveagency.com"><img class="svg" src="https://www.hollowhilleventcenter.com/wp-content/themes/hollow-hill/images/thrive-logo.png"></a></p></div>';
}
add_filter( 'genesis_footer_creds_text', 'genesischild_footer_creds_text' );

//* Add support for after entry widget
add_theme_support( 'genesis-after-entry-widget-area' );

//* Relocate after entry widget
remove_action( 'genesis_after_entry', 'genesis_after_entry_widget_area' );
add_action( 'genesis_after_entry', 'genesis_after_entry_widget_area', 5 );


// Widget - Latest News on home page
genesis_register_sidebar( array(
	'id'			=> 'genesis-featured-posts',
	'name'			=> __( 'Latest News on Home Page', 'timothy' ),
	'description'	=> __( 'This is home page widget', 'timothy' ),
));


//* Rotate image using Sub Tag
function random_hero_img($tag) {

	$args = array( 'post_type' => 'attachment',
				// 'post_status' => 'publish',
				'orderby' => 'rand',
				'post_mime_type' => 'image',
				'post_status' => 'inherit',
				'tax_query' => array(
					array(
						'taxonomy' => 'media_tag',
						'field' => 'slug',
						'terms' => $tag
					)

						));
    $loop = new WP_Query( $args );
        while ( $loop->have_posts() ) : $loop->the_post();
		  $image = wp_get_attachment_image_src('', $size, false);

		endwhile;
		wp_reset_query();
		$header_url = $image[0];
  return $header_url;

}

// Add Section above footer
add_action( 'genesis_before_footer', 'section_before_footer' );
function section_before_footer() {

	if (is_front_page()) {
		require(CHILD_DIR.'/before-footer.php');
	}
	elseif ( is_page() ) {
		require(CHILD_DIR.'/before-footer.php');
	}
	elseif ( is_home() ) {
		require(CHILD_DIR.'/before-footer.php');
	}
	elseif ( is_single() ) {
		require(CHILD_DIR.'/before-footer.php');
	}
	elseif ( is_archive() ) {
		require(CHILD_DIR.'/before-footer.php');
	}
	elseif ( is_search() ) {
		require(CHILD_DIR.'/before-footer.php');
	}
	elseif ( is_404() ) {
		require(CHILD_DIR.'/before-footer.php');
	}
}


// Previous / Next Post Navigation Filter
add_filter( 'genesis_prev_link_text', 'gt_review_prev_link_text' );
function gt_review_prev_link_text() {
        $prevlink = '&laquo;';
        return $prevlink;
}
add_filter( 'genesis_next_link_text', 'gt_review_next_link_text' );
function gt_review_next_link_text() {
        $nextlink = '&raquo;';
        return $nextlink;
}

// Home Post Featured Image
add_image_size( 'home-post-featured', 167, 111, true );

add_image_size( '200x200cropped', 200, 200, true );

// Add custom image sizes to Media insertion dropdown menu
add_filter( 'image_size_names_choose', 'hh_image_size_names_choose');
/**
 * @param array $sizes
 * @return array
 */
function hh_image_size_names_choose($sizes) {
	return array_merge( $sizes, array(
		'200x200cropped' => __( '200x200 (cropped)' ),
	) );
}

// remove "Protected" from pw protected page titles
add_filter('protected_title_format', 'blank');
function blank($title) {
       return '%s';
}

/* Site Optimization - Removing several assets from Home page that we dont need */

// Remove Assets from HOME page only
function remove_home_assets() {
  if (is_front_page()) {
      
	  wp_dequeue_style('jetpack_css');
	  wp_dequeue_style('yoast-seo-adminbar');
	  wp_dequeue_style('ultralight_css');
	  wp_dequeue_style('gllr_stylesheet');
	  wp_dequeue_style('gllr_fancybox_stylesheet');
	  wp_dequeue_style('widgetopts-styles');
	  wp_dequeue_style('jetpack_likes');
	  
  }
};
add_action( 'wp_enqueue_scripts', 'remove_home_assets', 999 );

function wpfiles_dequeue() {
	if (current_user_can( 'update_core' )) {
		return;
	}
	wp_deregister_style('dashicons');
	wp_deregister_script('wp-embed');
	wp_dequeue_style('wp-pagenavi');
	wp_dequeue_script( 'devicepx' );
}
add_action( 'wp_enqueue_scripts', 'wpfiles_dequeue', 999 );

add_action('wp_footer', function() {
    wp_dequeue_style('gravityformsmailchimp_form_settings');
});

// Remove jetpack.css from frontend
add_filter( 'jetpack_implode_frontend_css', '__return_false' );

//Removing unused Default Wordpress Emoji Script - Performance Enhancer
function disable_emoji_dequeue_script() {
    wp_dequeue_script( 'emoji' );
}
add_action( 'wp_print_scripts', 'disable_emoji_dequeue_script', 100 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 ); 
remove_action( 'wp_print_styles', 'print_emoji_styles' );

// Removes Emoji Scripts 
add_action('init', 'remheadlink');
function remheadlink() {
	remove_action('wp_head', 'rsd_link');
	remove_action('wp_head', 'wp_generator');
	remove_action('wp_head', 'index_rel_link');
	remove_action('wp_head', 'wlwmanifest_link');
	remove_action('wp_head', 'feed_links', 2);
	remove_action('wp_head', 'feed_links_extra', 3);
	remove_action('wp_head', 'parent_post_rel_link', 10, 0);
	remove_action('wp_head', 'start_post_rel_link', 10, 0);
	remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);
	remove_action('wp_head', 'wp_shortlink_header', 10, 0);
	remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
}

// Mailchimp image size
add_image_size( 'mailchimp', 564, 9999, false );

// Enable Featured Images in RSS Feed and apply Custom image size so it doesn't generate large images in emails
function featuredtoRSS($content) {
global $post;
if ( has_post_thumbnail( $post->ID ) ){
$content = '<div>' . get_the_post_thumbnail( $post->ID, 'mailchimp', array( 'style' => 'margin-bottom: 15px;' ) ) . '</div>' . $content;
}
return $content;
}

/* Added a new widget for Sticky footer buttons with name "Sticky Footer Buttons" */
add_action( 'widgets_init', 'genesis_widgets_init' );
function genesis_widgets_init() {
	register_sidebar( array(
			'name'          => __( 'Sticky Footer Buttons', 'genesis' ),
			'id'            => 'footer-sticky-btn',
			'description'   => __( 'Appears in Mobile Footer ', 'genesis' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		) );
}