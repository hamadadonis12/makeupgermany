<?php 
/*** Redux Framework ***/
require_once get_template_directory().'/admin/init.php';

/*** Theme Framework ***/
require_once get_template_directory().'/framework/init.php';
add_action('init', function () {

    /**
     * Remove the hover add-to-cart (usually injected inside the thumbnail area)
     */
    remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_add_to_cart', 10);
    remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_add_to_cart', 20);
    remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_add_to_cart', 30);

    remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_add_to_cart', 10);
    remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_add_to_cart', 20);

    /**
     * Keep the bottom add-to-cart in meta-wrapper (your template calls this hook there)
     */
    add_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
});
add_action('wp_loaded', function () {
    // Remove the hover/image add-to-cart button
    remove_action('woocommerce_after_shop_loop_item_title', 'loobek_template_loop_add_to_cart', 10004);

    // Keep bottom add-to-cart (meta-wrapper uses woocommerce_after_shop_loop_item)
    add_action('woocommerce_after_shop_loop_item', 'loobek_template_loop_add_to_cart', 70);
}, 99);


?>