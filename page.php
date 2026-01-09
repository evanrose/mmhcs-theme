<?php 
	get_header();
?>

<!-- <div class="container-fluid home-hero mb-3">
	<div class="row hero" style="background-image: url(<?php echo mg_featured_image( $post, true ); ?>); background-repeat: no-repeat; background-size: cover;">
		<div class="col col-7 offset-1 col-md-4 offset-md-1 px-0 py-5"></div>
	</div>
</div> -->

<div class="container mb-3">
	<div class="row mt-5 mb-3">
		<div class="col">
			<?php mm_breadcrumb(); ?>
			<h1 class="mb-3"><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</div>
	</div>
</div>

<?php get_footer(); ?>