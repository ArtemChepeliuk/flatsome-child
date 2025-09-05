<?php
// Add custom Theme Functions here



// Add custom Theme Functions here
//require_once get_stylesheet_directory() . '/functions/legacy.php';
require_once get_stylesheet_directory() . '/functions/woo.php';
require_once get_stylesheet_directory() . '/functions/theme-hooks.php';
require_once get_stylesheet_directory() . '/functions/easy-login-woo.php';


// 1. Show Licence Key in admin order item
add_action('woocommerce_before_order_itemmeta', 'add_licence_key_to_order_item', 10, 3);
function add_licence_key_to_order_item($item_id, $item, $order) {
    $value = wc_get_order_item_meta($item_id, '_licence_key');
    echo '<p class="form-field form-field-wide">
        <label for="licence_key_' . $item_id . '">Licence Key:</label>
        <input type="text" name="licence_key[' . $item_id . ']" value="' . esc_attr($value) . '">
    </p>';
}


// 2. Save the field value
add_action('woocommerce_before_save_order_item', 'save_licence_key_to_order_item', 10, 2);
function save_licence_key_to_order_item($item, $item_object = null) {
    // Compatibility: sometimes WooCommerce passes only one argument
    if (!is_object($item)) {
        return;
    }

    // Ensure we’re working with a product line item
    if (!is_a($item, 'WC_Order_Item_Product')) {
        return;
    }

    $item_id = $item->get_id();

    if (isset($_POST['licence_key']) && isset($_POST['licence_key'][$item_id])) {
        wc_update_order_item_meta(
            $item_id,
            '_licence_key',
            sanitize_text_field($_POST['licence_key'][$item_id])
        );
    }
}

// 3. (Optional) Show on admin order view
add_filter('woocommerce_display_item_meta', 'display_licence_key_in_admin_order', 10, 3);
function display_licence_key_in_admin_order($html, $item, $args) {
    if ($custom = $item->get_meta('_licence_key')) {
        $html .= '<br><strong>Licence Key:</strong> ' . esc_html($custom);
    }
    return $html;
}

// add_filter( 'woocommerce_widget_cart_is_hidden', function( $hidden ) {
//     return WC()->cart->is_empty() ? true : $hidden;
// });


// Змінюємо порядок елементів у картці товару
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 ); // якщо треба

// Додаємо кастомний порядок
add_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_product_title', 5 );
add_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
add_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_category', 15 );

// WooCommerce не має окремої функції для категорій, тому робимо свою
function woocommerce_template_loop_category() {
    global $product;
    echo wc_get_product_category_list( $product->get_id(), ', ', '<div class="product-categories">', '</div>' );
}

add_filter( 'woocommerce_product_add_to_cart_text', function( $text, $product ) {
    switch ( $product->get_type() ) {
        case 'simple':
            return __( 'Add', 'woocommerce' );
        case 'variable':
            return __( 'Select options', 'woocommerce' );
        default:
            return $text;
    }
}, 10, 2 );
