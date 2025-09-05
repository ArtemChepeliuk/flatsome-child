<?php 

/* Change the add to cart labels  */

add_filter( 'woocommerce_product_add_to_cart_text', 'custom_variable_add_to_cart_text' );
function custom_variable_add_to_cart_text( $add_to_cart_text ) {
    global $product;
    $add_to_cart_text = __( 'Add to Basket', 'woocommerce' );
    return $add_to_cart_text;
}

/* Update single product layout */


function custom_single_product_layout_changes() {
    // 1. Move meta above title
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
    add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 4 );

    // 2. Move price below excerpt
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
    add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 21 );

    // 3. Remove stock status (usually displayed via availability in meta)
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_availability', 20 ); // failsafe
    //add_filter( 'woocommerce_get_stock_html', '__return_empty_string' ); // hides availability text
}
add_action( 'woocommerce_before_single_product', 'custom_single_product_layout_changes' );


function custom_output_wishlist_shortcode_after_cart_button() {
    if ( is_product() ) {
        echo do_shortcode('[yith_wcwl_add_to_wishlist]'); // Replace with your actual shortcode
    }
}
add_action( 'woocommerce_after_add_to_cart_quantity', 'custom_output_wishlist_shortcode_after_cart_button' );
add_action( 'woocommerce_before_variations_form', 'custom_output_wishlist_shortcode_after_cart_button' );



// Show product attributes 
add_action( 'flatsome_custom_single_product_1', 'custom_display_product_attributes' );
function custom_display_product_attributes() {
    global $product;

    // Get the product attributes
    $attributes = $product->get_attributes();

    echo '<div class="product-attributes product-attributes--tf"><ul>';

    // Display attributes if they exist
    if ( $attributes ) {
        foreach ( $attributes as $attribute ) {
            // Skip non-visible attributes
            if ( ! $attribute->get_visible() ) {
                continue;
            }

            $name = wc_attribute_label( $attribute->get_name() );

            if ( $attribute->is_taxonomy() ) {
                $terms = wp_get_post_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) );
                $value = implode( ', ', $terms );
            } else {
                $value = $attribute->get_options();
                $value = implode( ', ', $value );
            }

            echo '<li class="product-attribute product-attribute--' . strtolower(esc_html( $name )) . '">' . esc_html( $value ) . '</li>';
        }
    }

    // Display product categories
    $categories = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
    if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
        echo '<li class="product-attribute product-attribute--category">' . esc_html( implode( ', ', $categories ) ) . '</li>';
    }

    echo '</ul></div>';
}

// Custom Hide/Show for filters
add_action('wp_footer', 'custom_wishlist_icon_script');
function custom_wishlist_icon_script()
{
?>
    <script>
        jQuery(document).ready(function($) {
            $('.woof_container_inner h4, .woof_container_inner_productbrands h4').on('click', function() {
                const $currentBlock = $(this).next('.woof_block_html_items');
                if ($currentBlock.hasClass('open')) {
                    $currentBlock.removeClass('open');
                } else {
                    $('.woof_block_html_items').removeClass('open');
                    $currentBlock.addClass('open');
                }
            });
        });
    </script>
<?php
}

// Woo pagination to add where we need it
function shortcode_wc_pagination() {
    ob_start();

    // Output WooCommerce pagination
    if (function_exists('woocommerce_pagination')) {
        ?>

        <div class="tf-woo-pagintaion">

            <?php woocommerce_pagination(); ?>

        </div>

        <?php 
    }

    return ob_get_clean();
}
add_shortcode('wc_pagination', 'shortcode_wc_pagination');

// Add placeholders to checkout fields and remove unnecessary
add_filter( 'woocommerce_checkout_fields' , 'override_billing_checkout_fields', 20, 1 );
function override_billing_checkout_fields( $fields ) {
    $fields['billing']['billing_first_name']['placeholder'] = 'First Name';
    $fields['billing']['billing_last_name']['placeholder'] = 'Last Name';
    $fields['billing']['billing_city']['placeholder'] = 'City';
    $fields['billing']['billing_postcode']['placeholder'] = 'Postcode (zip)';
    $fields['billing']['billing_phone']['placeholder'] = 'Phone';
    $fields['billing']['billing_email']['placeholder'] = 'E-mail';
    $fields['billing']['billing_state']['placeholder'] = 'Region';
    
    

    unset( $fields['order']['order_comments'] );
    unset( $fields['billing']['billing_company'] );
    return $fields;
}


// Remove autocomplete for checkout fields
add_filter('woocommerce_checkout_fields', 'disable_autofill_all_checkout_fields');
function disable_autofill_all_checkout_fields($fields) {
    foreach ( $fields as $fieldset_key => $fieldset ) {
        foreach ( $fieldset as $field_key => $field ) {
            $fields[$fieldset_key][$field_key]['autocomplete'] = 'off';
        }
    }
    return $fields;
}

// Remove pages from being searched
function my_remove_pages_from_flatsome_ajax_search($post_types) {
    // Remove 'page' from the list of searchable post types
    return array_filter($post_types, function($type) {
        return $type !== 'page';
    });
}
add_filter('flatsome_ajax_search_post_type', 'my_remove_pages_from_flatsome_ajax_search');

/*
 * Set default page to be "Account Details" on /my-account
 */
add_action( 'template_redirect', 'cs2_redirect_my_account_to_account_details' );

function cs2_redirect_my_account_to_account_details() {
  if ( is_account_page() && empty( $_GET ) && !is_user_logged_in() ) {
    return;
  }

  if ( is_account_page() && is_user_logged_in() && !is_wc_endpoint_url() ) {
    wp_safe_redirect( wc_get_account_endpoint_url( 'orders' ) );
    exit;
  }
}


/*
 * Remove unesseccary buttons from the navigation
 */
add_filter( 'woocommerce_account_menu_items', 'cs2_remove_my_account_links' );

function cs2_remove_my_account_links( $items ) {

  $items['edit-account'] = __('Profile', 'cs2');

  unset( $items['dashboard'] );
  unset( $items['downloads'] );

  return $items;
}


/*
 * Log out user without confirmation
 */
add_action( 'template_redirect', 'skip_logout_confirmation' );

function skip_logout_confirmation() {
    global $wp;

    if ( isset( $wp->query_vars['customer-logout'] ) ) {
        wp_redirect( str_replace( '&amp;', '&', wp_logout_url( home_url() ) ) );
        exit;
    }
}
