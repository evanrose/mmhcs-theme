<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="<?php if( class_exists( 'WPSEO_Meta' ) ) echo WPSEO_Meta::get_value("metadesc"); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php $colors = get_field('colors', 'option'); ?>

	<style>

	:root {
		--mg_white: <?php echo $colors['white'] ?>;
	}
	:root {
		--mg_light: <?php echo $colors['light'] ?>;
	}
	:root {
		--mg_dark: <?php echo $colors['dark'] ?>;
	}
</style>
<!-- Google tag (gtag.js) --> <script async src="https://www.googletagmanager.com/gtag/js?id=G-0H6GLBE39R"></script> <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'G-0H6GLBE39R'); </script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<nav class="container-fluid shadow">
	<div class="row">
		<div class="col col-6 col-lg-2 py-3 px-3">
		<a href="/"
			><img class="logo" 
			src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png"
			alt="Logo"
		/></a>
		</div>
		<div class="col col-6 text-end col-lg-10 align-middle-right">
			<a class="d-block d-lg-none" data-bs-toggle="offcanvas"
			href="#offcanvasNav"
			role="button"
			href="#" 
			aria-controls="offcanvasNav"><i class="bi bi-list"></i></a>

			<div class="row d-none d-lg-block">
				<div class="col col-12 pe-0">
					
					<div class="blue-background p-0 m-0" style="">
						<div class="bb-content">
						<img style="width: 20px; height: auto" src="<?php echo get_template_directory_uri(); ?>/assets/images/phone.png" class="icon"> <a href="tel:5555555555">555-555-5555</a> | 
						
						<!-- <img style="width: 20px; height: auto" src="<?php echo get_template_directory_uri(); ?>/assets/images/top-email.png" class="icon">  -->
						
						<a href="mailto:info@client.com">info@client.com</a>
						</div>
					</div>
				</div>
				<div class="col col-12 py-3">
					<?php $args = array( 
							'menu' 			=> 'Desktop Header Navigation', 
							'menu_class' 		=> 'list-inline',
							'container_class' 	=> 'links',
							'container' => 'ul',
							'echo' => true
						);
						wp_nav_menu( $args );
					?>
				</div>
			</div>

		</div>
	</div>
</nav>