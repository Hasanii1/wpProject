<?php
/**
 * Footer Template
 * @package Tourism Explorer
 */
?>
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4><?php bloginfo('name'); ?></h4>
                <p><?php bloginfo('description'); ?></p>
            </div>
            
            <div class="footer-section">
                <h4><?php _e('Destinations', 'tourism-explorer'); ?></h4>
                <ul>
                    <?php
                        $args = array(
                            'post_type' => 'post',
                            'posts_per_page' => 5
                        );
                        $destinations = new WP_Query($args);
                        
                        if ($destinations->have_posts()) {
                            while ($destinations->have_posts()) {
                                $destinations->the_post();
                                echo '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
                            }
                            wp_reset_postdata();
                        }
                    ?>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4><?php _e('Quick Links', 'tourism-explorer'); ?></h4>
                <ul>
                    <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'fallback_cb' => function() {
                                echo '<li><a href="#">About Us</a></li>';
                                echo '<li><a href="#">Contact</a></li>';
                                echo '<li><a href="#">Privacy Policy</a></li>';
                                echo '<li><a href="#">Terms</a></li>';
                            },
                            'container' => false,
                            'items_wrap' => '%3$s',
                            'link_before' => '<li>',
                            'link_after' => '</li>'
                        ));
                    ?>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4><?php _e('Contact', 'tourism-explorer'); ?></h4>
                <p>Email: info@tourism.com</p>
                <p>Phone: +1 234 567 890</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
        </div>
    </footer>
    
    <?php wp_footer(); ?>
</body>
</html>
