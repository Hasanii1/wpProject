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
                    <li><a href="#">Mountains</a></li>
                    <li><a href="#">Beaches</a></li>
                    <li><a href="#">Cities</a></li>
                    <li><a href="#">Resorts</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4><?php _e('Quick Links', 'tourism-explorer'); ?></h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms</a></li>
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
