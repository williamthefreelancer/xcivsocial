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

$menu_icons = array(
	'dashboard'       => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>',
	'orders'          => '<path d="M6 2h12l1 5H5L6 2z"/><path d="M5 7h14v13H5z"/><path d="M9 11h6"/>',
	'downloads'       => '<path d="M12 3v12"/><path d="M7 11l5 5 5-5"/><path d="M5 19h14"/>',
	'edit-address'    => '<path d="M12 21s-7-5.2-7-11a7 7 0 0 1 14 0c0 5.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
	'edit-account'    => '<circle cx="12" cy="8" r="4"/><path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6"/>',
	'payment-methods' => '<rect x="3" y="6" width="18" height="12" rx="1.5"/><path d="M3 10h18"/><path d="M7 15h4"/>',
	'customer-logout' => '<path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4"/><path d="M15 16l4-4-4-4"/><path d="M10 12h9"/>',
);

/**
 * Render account nav icon.
 *
 * @param string $endpoint Menu endpoint key.
 */
$render_menu_icon = static function ( string $endpoint ) use ( $menu_icons ): void {
	$path = $menu_icons[ $endpoint ] ?? $menu_icons['dashboard'];
	echo '<svg class="xciv-account__menu-svg" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup.
};

$menu_items = wc_get_account_menu_items();
$logout_key = isset( $menu_items['customer-logout'] ) ? 'customer-logout' : null;
$logout_label = $logout_key ? $menu_items[ $logout_key ] : null;
if ( $logout_key ) {
	unset( $menu_items[ $logout_key ] );
}
?>

<div class="xciv-account-rail">
	<section class="xciv-panel xciv-account__shell" aria-label="<?php esc_attr_e( 'Account', 'xciv-social' ); ?>">
		<div class="xciv-account__identity">
			<span class="xciv-avatar xciv-avatar--lg xciv-account__avatar" aria-hidden="true">
				<span class="xciv-account__avatar-mark"><?php echo esc_html( $initial ); ?></span>
			</span>
			<div class="xciv-account__identity-copy">
				<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'Signed in', 'xciv-social' ); ?></p>
				<strong class="xciv-account__name"><?php echo esc_html( $display_name ); ?></strong>
				<?php if ( $email !== '' ) : ?>
					<small class="xciv-muted xciv-account__email"><?php echo esc_html( $email ); ?></small>
				<?php endif; ?>
			</div>
		</div>

		<nav class="woocommerce-MyAccount-navigation xciv-account__nav" aria-label="<?php esc_attr_e( 'Account pages', 'woocommerce' ); ?>">
			<ul class="xciv-account__menu">
				<?php foreach ( $menu_items as $endpoint => $label ) : ?>
					<?php
					$is_current = function_exists( 'wc_is_current_account_menu_item' )
						? wc_is_current_account_menu_item( $endpoint )
						: false;
					?>
					<li class="<?php echo esc_attr( wc_get_account_menu_item_classes( $endpoint ) ); ?>">
						<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" <?php echo $is_current ? 'aria-current="page"' : ''; ?>>
							<span class="xciv-account__menu-icon"><?php $render_menu_icon( (string) $endpoint ); ?></span>
							<span class="xciv-account__menu-label"><?php echo esc_html( $label ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<?php if ( $logout_key && $logout_label ) : ?>
			<div class="xciv-account__logout">
				<ul class="xciv-account__menu xciv-account__menu--logout">
					<li class="<?php echo esc_attr( wc_get_account_menu_item_classes( $logout_key ) ); ?>">
						<a href="<?php echo esc_url( wc_get_account_endpoint_url( $logout_key ) ); ?>">
							<span class="xciv-account__menu-icon"><?php $render_menu_icon( $logout_key ); ?></span>
							<span class="xciv-account__menu-label"><?php echo esc_html( $logout_label ); ?></span>
						</a>
					</li>
				</ul>
			</div>
		<?php endif; ?>
	</section>

	<nav class="xciv-account-rail__links" aria-label="<?php esc_attr_e( 'Quick links', 'xciv-social' ); ?>">
		<a class="xciv-account-rail__link" href="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>"><?php esc_html_e( 'Member dashboard', 'xciv-social' ); ?></a>
		<a class="xciv-account-rail__link" href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php esc_html_e( 'Browse events', 'xciv-social' ); ?></a>
		<a class="xciv-account-rail__link" href="<?php echo esc_url( home_url( '/account-settings/' ) ); ?>"><?php esc_html_e( 'Settings', 'xciv-social' ); ?></a>
	</nav>
</div>

<?php do_action( 'woocommerce_after_account_navigation' ); ?>
