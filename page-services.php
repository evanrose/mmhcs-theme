<?php 
/*
Template Name: Services
*/
get_header(); ?>

<?php 
$posts = get_posts([
	'post_type' => 'service',
	'post_status' => 'publish',
	'numberposts' => -1,
	'order'    => 'ASC'
  ]);
?>

<div class="container">
	<div class="row mb-3 mt-5">
        <div class="col-12">
            <?php mm_breadcrumb(); ?>
            <h1 class="mb-3"><?php the_title(); ?>
        </div>
        <?php foreach( $posts as $p ) { ?>
		    <div id="<?php echo $p->post_name; ?>" class="col col-12 col-md-2 text-center d-md-flex justify-content-center align-middle mb-3">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services/<?php echo $p->post_name; ?>.svg" alt="<?php echo get_the_title($p); ?> Icon">
            </div>
            <div class="col-12 col-md-10 mb-3">
                <h2><?php echo get_the_title($p); ?></h2>
                <?php echo get_the_content(null, null, $p); ?>
            </div>
        <?php } ?>
    </div>
</div>
<?php get_footer(); ?>
