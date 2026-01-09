<?php 
  get_header();
  $fields = get_field('404_not_found', 'option');
?>
<div class="container mb-5 mt-5">
    <div class="row mb-3 mt-3">
        <div class="col">
            <?php mm_breadcrumb(); ?>
            <h1 class="mb-3"><?php echo $fields['title']; ?></h1>
            <?php echo $fields['content']; ?>
        </div>
    </div>
</div>
<?php get_footer(); ?>