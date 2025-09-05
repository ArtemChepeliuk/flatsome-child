<?php
/**
 * Template name: WooCommerce - My Account
 *
 * This template adds My account to the sidebar.
 *
 * @package          Flatsome\Templates
 * @flatsome-version 3.16.0
 */

get_header(); ?>

<?php do_action( 'flatsome_before_page' ); ?>

<?php wc_get_template( 'myaccount/header.php' ); ?>

<div class="page-wrapper my-account mb">
	<div class="container" role="main">

		<?php if ( is_user_logged_in() ) { ?>

			<div class="row tabbed-content">
				<div class="large-12 col">
					

					<?php do_action( 'woocommerce_before_account_navigation' ); ?>

					<ul id="my-account-nav" class="account-nav nav nav-line-bottom nav-normal nav-size-large nav-left">
						<?php wc_get_template( 'myaccount/account-links.php' ); ?>
					</ul>

					<?php do_action( 'woocommerce_after_account_navigation' ); ?>
				</div>

				<div class="large-12 col">
					<?php if (is_wc_endpoint_url('edit-account')): ?>


								<div class="row">

                                <div class="my-account-content__intro col large-4">
									<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Tellus diam porttitor diam mollis mauris odio Lorem ipsum dolor sit amet, consectetur adipiscing elit. Tellus diam porttitor diam mollis mauris odio ing elit. Tellus diam porttitor </p>
                                </div>

                                <div class="my-account-content__main my-account-content__main-edit-account col large-8">
                                    
                                    <div class="my-account-content__main-inner">
                                        
                                            <div class="my-account-content__main-inner-item">
                                                <?php while (have_posts()) : the_post(); ?>
                                                    <?php the_content(); ?>
                                                <?php endwhile; ?>
                                            </div>
                                        
                                    </div>

                                </div>

								</div>

                            <?php else: ?>

							<?php while ( have_posts() ) : the_post(); ?>
								<?php the_content(); ?>
							<?php endwhile; // end of the loop. ?>

					<?php endif; ?>
				</div>
			</div>
			

		<?php } else { ?>

			<?php while ( have_posts() ) : the_post(); ?>

				<?php the_content(); ?>

			<?php endwhile; // end of the loop. ?>

		<?php } ?>

	</div>
	<style>
		/* hardcoded in theme */

		.row-section-title {
			display: none;
		}
	</style>
	<?php echo do_shortcode('[block id="block-features-2"]');?>
</div>

<?php do_action( 'flatsome_after_page' ); ?>

<?php get_footer(); ?>
