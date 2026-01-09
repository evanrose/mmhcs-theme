<?php 
	$text = $args['text'] ?? 'Default Header';
	$h = $args['heading'] ?? 'h1';
?>

<div class="row mb-3 row-header">
	<div class="col col-12">
		<<?php echo $h; ?> class="border-bottom border-3"><?php echo $text; ?></<?php echo $h; ?>>
	</div>
</div>