<?php 
$across = $args['across'] ?? 4; // note this refers to bootstrap columns and not the actual count so 4 = 3 across and 3 = 4 across
$full = $args['full'] ?? null;
$width = [3,9];
if( $full == true ) {
    $width = [12,12];
    $full = 'full';
}
?>

<div class="col col-12 col-md-<?php echo $across; ?> mb-3 story">
    <a href="<?php echo get_permalink(); ?>">
        <div class="row p-0">
            <div class="col col-<?php echo $width[0]; ?>  col-md-12 h-100 mh-200 <?php if( $full ) echo 'full' ?> mb-md-3">
                <?php echo mg_featured_image(get_the_ID(), null, true ); ?>
            </div>
            <div class="col col-<?php echo $width[1]; ?> col-md-12 align-middle">
                <span class="date"><?php echo get_the_date( 'F m, Y' ); ?></span>
                <h3><?php echo the_title(); ?></h3>
            </div>
        </div>
    </a>
</div>