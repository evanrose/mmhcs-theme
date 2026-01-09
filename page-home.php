<?php 
	get_header();
?>

<!-- test: <?php echo $_GET['test']; ?> -->

<div class="container-fluid home-hero mb-3">
	<div class="row hero" style="background-image: url(<?php echo mg_featured_image( $post, true ); ?>); background-repeat: no-repeat; background-size: cover;">
		<div class="col col-7 offset-1 col-md-4 offset-md-1 px-0 py-5" >
			<?php the_content(); ?>
		</div>
	</div>
</div>

<?php $au = get_field('about_us');?>

<div class="container about-us">
	<div class="row mb-3 mt-5">
		<div class="col col-12 col-md-6">
			<img src="<?php echo $au['image']['url']; ?>" alt="About Us Image">
		</div>
		<div class="col col-12 col-md-6 px-5 py-5">
			<div style="display: inline-block;">
				<h2><?php echo $au['title']; ?></h2>
				<?php echo $au['content']; ?>
			</div>
		</div>
	</div>
</div>

<!-- Our Services -->

<?php $os = get_field('our_services'); ?>

<?php 

$posts = get_posts([
	'post_type' => 'service',
	'post_status' => 'publish',
	'numberposts' => -1,
	'order'    => 'ASC'
  ]);
?>

<div class="container-fluid our-services">
	<div class="row py-3">
		<div class="col col-12 text-center">
			<h2><?php echo $os['title']; ?></h2>
			<div class="container">
				<div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 py-3 d-flex">
					<?php foreach( $posts as $p ) {?>
						<a class="col mb-4 mb-lg-4" href="/services/#<?php echo $p->post_name; ?>">
							<div class="text-center m-2 p-2 py-5 border rounded border-3 h-100 flex-fill hero-link">
								<div class="mb-3">
									<img src="<?php echo get_field('icon', $p)['url']; ?>" alt="<?php echo get_the_title($p); ?> Icon">
								</div>
								<div class="smallest pb-sm-5 pb-md-0"><?php echo get_the_title($p); ?></div>
							</div>
						</a>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="container">
	<div class="row">
		<div class="col-12 mb-5">
			<img src="<?php echo get_template_directory_uri(); ?>/assets/images/why-choose-us.png" alt="Why Choose Us">
		</div>
	</div>
</div>

<?php $git = get_field('get_in_touch'); ?>

<!-- get in touch -->
<div id="email" class="container get-in-touch mb-3">
	<div class="row" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/get-in-touch-background.png); background-repeat: no-repeat; background-size: 100% auto;">
		<div class="col-12 py-3">
			<h2><?php echo $git['title']; ?></h2>
			<?php echo $git['content']; ?>
			<div class="container">
				<div class="row">
					<div class="d-none d-lg-block col-4 offset-2 p-0 rounded-top-3 rounded-start-3 rounded-bottom-3 rounded-end-0 shadow">
					<img src="<?php echo get_template_directory_uri(); ?>/assets/images/git-left.png" alt="About Us Image">
					</div>
					<div class="col-12 col-lg-4 background-white p-4 rounded-top-3 rounded-end-3 rounded-bottom-3 rounded-start-0 shadow">
						<?php if( get_query_var('sent') ) { ?>
							<p class="text-center strong text-blue">Your email has been sent!</p>
						<?php } else { ?>
							<?php get_template_part('parts/form', null, 
								array( 
									'page' => 'Home', 
									'redirect' => '/contact-us/?sent=true&time=' . time() 
								)
							); ?>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
