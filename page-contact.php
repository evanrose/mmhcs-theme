<?php 
/*
Template Name: Contact Us
*/
	get_header();
	$home = get_page_by_path( 'home' );
	$git = get_field('get_in_touch', $home->ID );
?>

<div class="container">
    <div class="row mb-3 mt-5">
        <div id="" class="col-12">
			<?php mm_breadcrumb(); ?>
            <h1 class="mb-3"><?php the_title(); ?>
        </div>
    </div>
</div>
<!-- force push -->

<div class="container get-in-touch mb-3" style="">
	<div class="row" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/get-in-touch-background.png); background-repeat: no-repeat; background-size: 100% auto;">
		<div class="col-12 py-3" style="">
            <?php if( get_query_var('sent') ) { ?>
                <h2 class="">Message Sent</h3>
                <p>We'll be in touch soon!</p>
            <?php } else { ?>
			    <h2><?php echo $git['title']; ?></h2>
			<?php echo $git['content']; ?>
            <?php } ?>
			<div class="container">
				<div class="row " style="">
					<div class="col-12 offset-md-2 col-md-4 p-4 rounded-top-3 rounded-start-3 rounded-bottom-3 rounded-end-0 shadow background-white">
                        <p class="text-center strong text-blue">Contact Now</p>
                            <?php get_template_part('parts/form', null, 
								array( 
									'page' => 'Contact Us', 
									'redirect' => '/contact-us/?sent=true&time=' . time() 
								)
							); ?>
					</div>
					<div class="col-12 col-md-4 rounded-top-3 rounded-end-3 rounded-bottom-3 rounded-start-0 shadow background-white p-4">
						<?php the_content(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>