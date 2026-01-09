<div class="offcanvas offcanvas-end offcanvas-nav" tabindex="-1" id="offcanvasNav" aria-labelledby="offcanvasNavLabel">
    <div class="offcanvas-body">
        <?php $args = array( 
                'menu' 			=> 'Desktop Header Navigation', 
                'menu_class' 		=> 'list-inline',
                'container_class' 	=> 'links',
                'container' => 'ul',
                'echo' => true
            );
            wp_nav_menu( $args );
        ?>
        <ul class="list-inline">
            <li><a href="tel:5555555555">555-555-5555</a></li>
            <li><a href="mailto:info@client.com">info@client.com</a></li>
        </ul>
        
    </div>
</div>