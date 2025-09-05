<?php

/*
 * Add Custom Header in Login/Register Popup
 */
add_action('xoo_el_before_form', 'cs2_easy_login_form_header', 10, 2);

function cs2_easy_login_form_header($form, $args) {

  if ( $form === 'login' ) { ?>

    <div class="xoo-el-form-header">
      <!-- <div class="tf-logo">

      </div> -->
      <h4 class="xoo-el-form-title"><?php esc_html_e('Log in', 'cs2') ?></h4>
    </div>
    
  <?php }

  if ( $form === 'register' ) { ?>

    <div class="xoo-el-form-header">
      <!-- <div class="tf-logo">
        
        </div> -->

      <h4 class="xoo-el-form-title"><?php esc_html_e('Sign up', 'cs2') ?></h4>
    </div>

  <?php }

}



add_action('xoo_el_form_end', 'cs2_easy_login_steam_auth', 10, 2);

function cs2_easy_login_steam_auth($form, $args) {

  if ( $form === 'login' ) { ?>

    <a 
      class="button xoo-el-steam-button"
      aria-label="<?php esc_attr_e('Log in with Steam', 'cs2') ?>" 
      href="<?php echo do_shortcode('[steam_auth]') ?>" 
      rel="nofollow" 
      data-plugin="nsl" 
      data-action="connect" 
      data-provider="steam" 
      data-popupwidth="600" 
      data-popupheight="600"
    >
      <div class="nsl-button nsl-button-default nsl-button-steam">
        <div class="nsl-button-svg-container">
          <?php esc_html_e('Log in with Steam', 'cs2') ?>
        </div>
      </div>
    </a>
    
  <?php }

  if ( $form === 'register' ) { ?>

    <a 
      class="button xoo-el-steam-button"
      aria-label="<?php esc_attr_e('Continue with Steam', 'cs2') ?>" 
      href="<?php echo do_shortcode('[steam_auth]') ?>" 
      rel="nofollow" 
      data-plugin="nsl" 
      data-action="connect" 
      data-provider="steam" 
      data-popupwidth="600" 
      data-popupheight="600"
    >
      <div class="nsl-button nsl-button-default nsl-button-steam">
        <div class="nsl-button-svg-container">
          <?php esc_html_e('Continue with Steam', 'cs2') ?>
        </div>
      </div>
    </a>

  <?php }

}


// Remove the original plugin callback
remove_action( 'xoo_el_after_form', 'xoo_el_nav_footer_links', 10 );

// Add your custom version
add_action( 'xoo_el_after_form', 'my_custom_xoo_el_nav_footer_links', 10, 2 );

function my_custom_xoo_el_nav_footer_links( $form, $args ) {

	if( $form === 'login' && in_array( 'register', $args['tabs'] ) && isset( $args['navstyle'] ) && $args['navstyle'] === 'links' ) {
		echo '<span class="xoo-el-reg-tgr xoo-el-nav-ft">' . __( "Don't have an account? <span>Register here</span>", 'easy-login-woocommerce' ) . '</span>';
	}

	if( $form === 'register' && in_array( 'login', $args['tabs'] ) && isset( $args['navstyle'] ) && $args['navstyle'] === 'links' ) {
    echo '<span class="xoo-el-login-tgr xoo-el-nav-ft">' . __( "Already a member? <span>Login now</span>", 'easy-login-woocommerce' ) . '</span>';
  }

	if( $form === 'lostpw' && isset( $args['navstyle'] ) && $args['navstyle'] === 'links' ) {
		echo '<span class="xoo-el-login-tgr xoo-el-nav-ft"><i class="xoo-el-icon-arrow-left2"></i> ' . __( "<span>Back to login</span>", 'easy-login-woocommerce' ) . '</span>';
	}
}
