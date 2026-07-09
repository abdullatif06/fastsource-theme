<?php
/**
 * Footer Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php bloginfo('name'); ?></h3>
                    <p><?php bloginfo('description'); ?></p>
                </div>

                <div class="footer-section">
                    <h3><?php esc_html_e('Product', 'fastsource'); ?></h3>
                    <ul>
                        <li><a href="#products"><?php esc_html_e('Features', 'fastsource'); ?></a></li>
                        <li><a href="#pricing"><?php esc_html_e('Pricing', 'fastsource'); ?></a></li>
                        <li><a href="#"><?php esc_html_e('Docs', 'fastsource'); ?></a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3><?php esc_html_e('Company', 'fastsource'); ?></h3>
                    <ul>
                        <li><a href="#"><?php esc_html_e('About', 'fastsource'); ?></a></li>
                        <li><a href="#"><?php esc_html_e('Blog', 'fastsource'); ?></a></li>
                        <li><a href="#"><?php esc_html_e('Careers', 'fastsource'); ?></a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3><?php esc_html_e('Legal', 'fastsource'); ?></h3>
                    <ul>
                        <li><a href="#"><?php esc_html_e('Privacy', 'fastsource'); ?></a></li>
                        <li><a href="#"><?php esc_html_e('Terms', 'fastsource'); ?></a></li>
                        <li><a href="#"><?php esc_html_e('Contact', 'fastsource'); ?></a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'fastsource'); ?></p>
                <p><?php esc_html_e('Made with ❤️', 'fastsource'); ?></p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
