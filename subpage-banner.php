<?php
     $header_image = get_field('banner_image');
		  if( !empty($header_image) ) {
		  $header_image_url = $header_image['url'];
      }else{
		  $header_image_url = random_hero_img('sub');
	  }
?>

<section class="subpage-container" id="subpage" style="background-image: url(<?php echo $header_image_url; ?>); display:block;">
	 <div class="wrap">
		 <article>
                <header>
                	<p class="headline">
					<?php
                    if ( is_home() ) {
                       echo 'Blog';
                    }else if ( is_404() ) {
                       echo 'Page Not Found!';
                    }else if ( is_singular( 'project' ) ) {
                       echo 'Projects';
                    }else if ( is_singular( 'gallery' ) ) {
                       the_title();
                    }else if ( is_single() ) {
                       echo "Blog";
                    }else if ( is_search() ) {
                        echo 'Search Results For: '; echo the_search_query();
                    }else if ( is_archive('tax-gallery') ) {
						$term = get_term_by( 'slug', get_query_var( 'term' ), get_query_var( 'taxonomy' ) ); echo $term->name;
					}else if ( is_archive() ) {
                          the_title('');
                    }else {
                         the_title();
                    }
                    ?>
                  </p>
                </header>
		 </article>
	 </div>
	</section>
<!--Home-Top  ENDS HERE-->

<script>
jQuery(function( jQuery ){

	jQuery(".site-header").after('<div class="bumper"></div>');

	jQuery(window).scroll(function () {
	  if (jQuery(document).scrollTop() > 1 ) {
	    jQuery('.site-header').addClass('shrink');
	  } else {
	    jQuery('.site-header').removeClass('shrink');
	  }
	});

});
</script>
