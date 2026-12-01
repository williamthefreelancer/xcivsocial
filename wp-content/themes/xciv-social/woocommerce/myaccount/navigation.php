<?php
/**
 * My Account navigation.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_navigation' );

$current_user = wp_get_current_user();
$display_name = $current_user->display_name ? (string) $current_user->display_name : __( 'Member', 'xciv-social' );
$initial      = strtoupper( substr( $display_name, 0, 1 ) );
$email        = (string) $current_user->user_email;
?>

<nav class="woocommerce-MyAccount-navigation xciv-account__side" aria-label="<?php esc_attr_e( 'Account pages', 'woocommerce' ); ?>">
	<div class="xciv-settings__identity">
		<span class="xciv-avatar xciv-avatar--lg" aria-hidden="true"><span><?php echo esc_html( $initial ); ?></span></span>
		<div>
			<strong><?php echo esc_html( $display_name ); ?></strong>
			<?php if ( $email !== '' ) : ?>
				<small class="xciv-muted"><?php echo esc_html( $email ); ?></small>
			<?php endif; ?>
		</div>
	</div>

	<ul class="xciv-account__menu">
		<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
			<?php
			$is_current = function_exists( 'wc_is_current_account_menu_item' )
				? wc_is_current_account_menu_item( $endpoint )
				: false;
			?>
			<li class="<?php echo esc_attr( wc_get_account_menu_item_classes( $endpoint ) ); ?>">
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" <?php echo $is_current ? 'aria-current="page"' : ''; ?>>
					<?php echo esc_html( $label ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>

<?php do_action( 'woocommerce_after_account_navigation' ); ?>
