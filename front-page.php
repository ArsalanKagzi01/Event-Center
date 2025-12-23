<?php
/**
 * This file adds the Home Page to the Parallax Pro Theme.
 *
 * @author StudioPress
 * @package Parallax
 * @subpackage Customizations
 */

//* Force full width content layout
add_filter( 'genesis_pre_get_option_site_layout', '__genesis_return_full_width_content' );

//* Add parallax-home body class
add_filter( 'body_class', 'parallax_body_class' );
function parallax_body_class( $classes ) {

	$classes[] = 'home';
	return $classes;
	
}
 
remove_action( 'genesis_loop', 'genesis_do_loop' );
add_action( 'genesis_loop', 'custom_homepage' );
 
function custom_homepage() { 
global $blogurl;
?>
<style>
.home .site-inner {
	padding: 0px 0px 0px 0px;
	max-width: 100%;
	margin-top: -15px;
}
.home .content {
	padding: 0px !important; /*margin-top: -199px;*/
	width: 100% !important;
}
</style>

<!-- Owl Stylesheets -->
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri() ?>/css/owl.carousel.min.css">

<!--Home-Top  ENDS HERE-->

<?php 
     $header_image = get_field('banner_image'); 
		  if( !empty($header_image) ) {
		  $header_image_url = $header_image['url'];
      }else{
		  $header_image_url = random_hero_img('home'); 	   
	  }
?>
<section class="homepage-container" id="home" style="background-image: url(<?php echo $header_image_url; ?>); display:block;">

	<div class="wrap">
       <article>
              <header>
                  <h2>a timeless backdrop for your</h2>
                  <h3>Special Day</h3>
                  <a href="/contact/schedule-tour/" class="hero-button">SCHEDULE A TOUR</a>
              </header>
       </article>
   </div>
		
</section>
<!--Home-Top  ENDS HERE-->

<section class="hill-services">
	<div class="wrap">
    	<div class="one-third first">
        	<a href="<?php the_field("eventlink1"); ?>"><img alt="wedding" src="<?php the_field("event_image1"); ?>" /></a>
            <a class="wedding-btn" href="<?php the_field("eventlink1"); ?>"><?php the_field("event_heading1"); ?></a>
        </div>
        <div class="one-third">
        	<a href="<?php the_field("link2"); ?>"><img alt="corporate" src="<?php the_field("event_image2"); ?>" /></a>
        	<a class="corporate-btn" href="<?php the_field("link2"); ?>"><?php the_field("event_heading2"); ?></a>
        </div>
        <div class="one-third">
        	<a href="<?php the_field("link3"); ?>"><img alt="Special Events" src="<?php the_field("event_image3"); ?>" /></a>
            <a class="special-btn" href="<?php the_field("link3"); ?>"><?php the_field("event_heading3"); ?></a>
        </div>
    </div>
</section>

<section class="hill-paradise">
	<div class="wrap">
    	<div class="one-half first video">
            <?php the_field("add_embed_video_code"); ?>
        </div>
        <div class="one-half paradise-txt">
        	<h2><?php the_field("main_heading"); ?></h2>
            <?php the_field("main_text"); ?>
        </div>
        <div class="hr-line"><img src="<?php echo get_stylesheet_directory_uri() ?>/images/hr-line.jpg" /></div>
    </div>
    <div class="wrap">
    
    	
        <?php echo do_shortcode( '[print_gllr cat_id=5]' ); ?>
        
    
    </div>
    <div class="wrap gallery">
    	<a href="/gallery/photo-gallery/" class="full-gallery-button">View Full Gallery</a>
    </div>
</section>

<section class="hill-happycustomers">
	<div class="wrap">
    	<h2>Our <span>Happy Clients</span></h2>
        <div class="hr-line"><img src="<?php echo get_stylesheet_directory_uri() ?>/images/happy-hr.png" /></div>
        
        <?php if( have_rows('happy_customers') ):	?>
        <ul class="testimonials">
            <?php while ( have_rows('happy_customers') ) : the_row(); ?>
        	<li>
                <?php if( get_sub_field('upload_customer_image') ): ?>
                <img src="<?php the_sub_field('upload_customer_image'); ?>" alt="customer image" />
                <?php endif; ?>
                <h3><?php the_sub_field('customer_name'); ?></h3>
                <div class="ratings"></div>
        <div class="review-container"><div class="review-top"></div><div class="reviews"><?php the_sub_field('write_testimonial'); ?></div><div class="review-bottom"></div></div>
            </li>
            <?php endwhile; ?>
        </ul>
        <?php else : endif; ?>
        
        <a href="/about/testimonials/" class="customer-button">View More</a>

    </div>
</section>

<section class="hill-awards">
	<div class="wrap">
    
    
     <!--Slider Starts Here--> 
		 <?php if( have_rows('upload_logo') ):	?>
         <ul class="awards-slider">
		  <?php while ( have_rows('upload_logo') ) : the_row(); ?> 
              <li>
              		<?php if( get_sub_field('logo') ): ?>
                    	<a href="<?php the_sub_field('award_link'); ?>" target="_blank"><img alt="Awards" src="<?php the_sub_field('logo'); ?>" /></a>
                    <?php endif; ?>
             </li>
           <?php endwhile; ?>
          </ul>
		  <?php else : endif; ?>
       <!--Slider Ends Here-->
    	
    </div>
</section>

<section class="hill-news">
	<div class="wrap">
    	<div class="one-half first about">
        	<h2><?php the_field("main_heading-features"); ?></h2>
            <?php the_field("main_text_features"); ?>
        </div>
        <div class="one-half latestblog">
        	<h2>Latest <span>News</span></h2>
            <?php dynamic_sidebar( 'genesis-featured-posts' ); ?>
             <a href="/about/blog/" class="viewmore">View More &rarr;</a>
        </div>
    </div>
</section>


<script src='<?php echo get_stylesheet_directory_uri() ?>/js/jquery.min.js'></script>
<script src="<?php echo get_stylesheet_directory_uri() ?>/js/owl.carousel.js"></script>


<script>
	
		$(document).ready(function() {
               $('.awards-slider').owlCarousel({
	  items:5,
	  nav:true,
	  loop: true,
	  dots: true,
	  navText: [
		  "<i class='icon-chevron-left icon-white'><img src='<?php echo get_stylesheet_directory_uri() ?>/images/brand-left-arrow.jpg' /></i>",
		  "<i class='icon-chevron-right icon-white'><img src='<?php echo get_stylesheet_directory_uri() ?>/images/brand-right-arrow.jpg' /></i>"
	   ],
	   responsiveClass: true,
		responsive: {
		  0: {
			items: 2,
			nav: true,
			dots: true
		  },
		  600: {
			items: 2,
			nav: true,
			dots: true
		  },
		  1000: {
			items: 5,
			nav: true,
			dots: true
		  }
		}
 })
})
</script>



<script>
$(document).ready(function() {
               $('.hill-happycustomers .testimonials').owlCarousel({
				items:2,
				nav:true,
				loop: true,
				dots: true,
				navText: [
				   "<i class='icon-chevron-left icon-white'><img src='<?php echo get_stylesheet_directory_uri() ?>/images/happy-arrow-left.png' /></i>",
      			   "<i class='icon-chevron-right icon-white'><img src='<?php echo get_stylesheet_directory_uri() ?>/images/happy-arrow-right.png' /></i>"
				 ],
                responsiveClass: true,
                responsive: {
                  0: {
                    items: 1,
                    nav: true,
					dots: true
                  },
                  600: {
                    items: 1,
                    nav: true,
					dots: true
                  },
                  1000: {
                    items: 2,
                    nav: true,
					dots: true
                  }
                }
              })
})

</script>


<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/jquery.slick/1.5.7/slick.css"/>
<script type="text/javascript" src="//cdn.jsdelivr.net/jquery.slick/1.5.7/slick.min.js"></script>

<script>
$('.gallery_box ul').slick({
  dots: true,
  infinite: false,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        infinite: true,
        dots: true
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ]
});
</script>

<script>
jQuery(function( $ ){

	$(".site-header").after('<div class="bumper"></div>');

	$(window).scroll(function () {
	  if ($(document).scrollTop() > 1 ) {
	    $('.site-header').addClass('shrink');
	  } else {
	    $('.site-header').removeClass('shrink');
	  }
	});
	
});
</script>

<?php }
 
//* Run the Genesis loop
genesis();

