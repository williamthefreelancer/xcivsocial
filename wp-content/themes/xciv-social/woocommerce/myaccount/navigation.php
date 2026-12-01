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

<section class="xciv-panel xciv-account__identity">
	<div class="xciv-panel__body xciv-settings__identity">
		<span class="xciv-avatar xciv-avatar--lg" aria-hidden="true"><span><?php echo esc_html( $initial ); ?></span></span>
		<div>
			<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'Signed in', 'xciv-social' ); ?></p>
			<strong><?php echo esc_html( $display_name ); ?></strong>
			<?php if ( $email !== '' ) : ?>
				<small class="xciv-muted"><?php echo esc_html( $email ); ?></small>
			<?php endif; ?>
		</div>
	</div>
</section>

<nav class="woocommerce-MyAccount-navigation xciv-panel xciv-account__nav-panel" aria-label="<?php esc_attr_e( 'Account pages', 'woocommerce' ); ?>">
	<header class="xciv-panel__head">
		<h2 class="xciv-panel__title"><?php esc_html_e( 'Account menu', 'xciv-social' ); ?></h2>
		<p class="xciv-panel__desc"><?php esc_html_e( 'Commerce and login controls.', 'xciv-social' ); ?></p>
	</header>
	<div class="xciv-panel__body">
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
	</div>
</nav>

<section class="xciv-panel xciv-dashboard__actions xciv-account__actions">
	<header class="xciv-panel__head">
		<h2 class="xciv-panel__title"><?php esc_html_e( 'Quick actions', 'xciv-social' ); ?></h2>
		<p class="xciv-panel__desc"><?php esc_html_e( 'Jump back into the network.', 'xciv-social' ); ?></p>
	</header>
	<div class="xciv-panel__body">
		<div class="xciv-action-row">
			<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>"><?php esc_html_e( 'Member dashboard', 'xciv-social' ); ?></a>
			<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php esc_html_e( 'Browse events', 'xciv-social' ); ?></a>
			<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/account-settings/' ) ); ?>"><?php esc_html_e( 'Settings', 'xciv-social' ); ?></a>
		</div>
	</div>
</section>

<?php do_action( 'woocommerce_after_account_navigation' ); ?>
