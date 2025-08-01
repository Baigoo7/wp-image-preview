<?php
/**
 * Plugin Name: WP Lightbox Plugin
 * Description: A lightweight WordPress plugin to display images in a lightbox overlay with a close button.
 * Version: 1.0
 * Author: Asghir Baig
 */

defined( 'ABSPATH' ) or die( 'No script kiddies please!' );

// Enqueue scripts and styles
function wp_lightbox_enqueue_scripts() {
    wp_enqueue_style( 'lightbox-css', plugin_dir_url( __FILE__ ) . 'assets/lightbox.css' );
    wp_enqueue_script( 'lightbox-js', plugin_dir_url( __FILE__ ) . 'assets/lightbox.js', array('jquery'), null, true );
}
add_action( 'wp_enqueue_scripts', 'wp_lightbox_enqueue_scripts' );

// Initialize lightbox functionality
function wp_lightbox_init() {
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('img').on('click', function() {
                var imgSrc = $(this).attr('src');
                var lightboxHtml = '<div class="lightbox-overlay"><div class="lightbox-content"><img src="' + imgSrc + '" alt="Image"/><button class="close-lightbox">Close</button></div></div>';
                $('body').append(lightboxHtml);
            });

            $(document).on('click', '.close-lightbox, .lightbox-overlay', function() {
                $('.lightbox-overlay').remove();
            });
        });
    </script>
    <?php
}
add_action( 'wp_footer', 'wp_lightbox_init' );
?>