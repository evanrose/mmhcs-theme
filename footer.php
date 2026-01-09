<?php $footer = get_field( 'footer', 'option' ); ?>

<footer class="container-fluid pt-5 pb-1">
	<div class="row">
		<div class="col">
			<div class="container">
				<div class="row">
				<div class="col-12 col-md-4 mb-3">
						<img style="width: 260px; height: auto"  class="footer-logo mb-3" 
							src="<?php echo get_template_directory_uri(); ?>/assets/images/footer-logo.svg"
							alt="Logo"
						/>
						<div class="footer-content mb-3"><?php echo $footer['content']; ?></div>
						<a target="_blank" href="https://www.facebook.com/p/Client"><img style="width: 50px; height: auto"  class="me-3" 
							src="<?php echo get_template_directory_uri(); ?>/assets/images/facebook.svg"
							alt="Facebook"
						/></a>
						<a target="_blank" href="https://www.instagram.com/client/"><img style="width: 50px; height: auto"  class="me-3" 
							src="<?php echo get_template_directory_uri(); ?>/assets/images/instagram.svg"
							alt="Instagram"
						/></a>
					</div>
					<div class="col-12 col-md-2 offset-md-2">
						<span class="yellow-text">Quick Links</span>
						<!-- <ul class="list-inline">
							<?php 
								$categories = mg_get_categories(); 
								foreach( $categories as $cat ) { ?>
									<li><a href="<?php echo get_category_link( $cat->term_id ); ?>"><?php echo  $cat->name; ?><i class=""></i></a></li>
								<?php }
							?>
						</ul> -->
						<?php $args = array( 
								'menu' 			=> 'Desktop Header Navigation', 
								'menu_class' 		=> 'list-inline',
								'container' => 'ul',
								'echo' => true
							);
							wp_nav_menu( $args );
						?>
					</div>
					<!-- <div class="col-12 col-md-2">
						<span class="yellow-text">Legal Notice</span>
						<?php $args = array( 
								'menu' 			=> 'Footer Legal Links', 
								'menu_class' 		=> 'list-inline',
								'container' => 'ul',
								'echo' => true
							);
							wp_nav_menu( $args );
						?>
					</div> -->
					<div class="col-12 col-md-4 contact-details">
						<span class="yellow-text">Contact Details</span>

						<?php foreach( $footer['contact_details'] as $c ) {?>

							<div class="row mb-3">
								<div class="col-2 text-center">
									<img src="<?php echo $c['image']['url']; ?>" alt="<?php echo $c['image']['title']; ?> Icon">
								</div>
								<div class="col-10 align-middle">
									<?php echo $c['content']; ?>
								</div>
							</div>
						
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row p-3">
		<div class="col-md-12 text-center border-top pt-3">
			<span class="copyright">&copy; <script>document.write(new Date().getFullYear())</script> All Rights Reserved
		</div>
	</div>
</footer>
<?php get_template_part('parts/offcanvas-search'); ?>
<?php get_template_part('parts/offcanvas-nav'); ?>
<?php wp_footer(); ?>
</body>
</html>