<?php
/**
 * My Account Dashboard.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.4.0
 */

defined( 'ABSPATH' ) || exit;

$allowed_html = array(
	'a' => array(
		'href' => array(),
	),
);

$cards = array(
	array(
		'title' => __( 'Orders', 'xciv-social' ),
		'desc'  => __( 'View recent purchases and track fulfillment.', 'xciv-social' ),
		'url'   => wc_get_endpoint_url( 'orders' ),
		'cta'   => __( 'View orders', 'xciv-social' ),
	),
	array(
		'title' => __( 'Addresses', 'xciv-social' ),
		'desc'  => wc_shipping_enabled()
			? __( 'Manage shipping and billing destinations.', 'xciv-social' )
			: __( 'Manage your billing address.', 'xciv-social' ),
		'url'   => wc_get_endpoint_url( 'edit-address' ),
		'cta'   => __( 'Edit addresses', 'xciv-social' ),
	),
	array(
		'title' => __( 'Account details', 'xciv-social' ),
		'desc'  => __( 'Update your name, email, and password.', 'xciv-social' ),
		'url'   => wc_get_endpoint_url( 'edit-account' ),
		'cta'   => __( 'Edit details', 'xciv-social' ),
	),
	array(
		'title' => __( 'Downloads', 'xciv-social' ),
		'desc'  => __( 'Access digital files tied to your purchases.', 'xciv-social' ),
		'url'   => wc_get_endpoint_url( 'downloads' ),
		'cta'   => __( 'Open downloads', 'xciv-social' ),
	),
);
?>

<section class="xciv-panel xciv-account-welcome">
	<header class="xciv-panel__head">
		<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'Membership desk', 'xciv-social' ); ?></p>
		<h2 class="xciv-panel__title">
			<?php
			printf(
				/* translators: %s: member display name */
				esc_html__( 'Welcome back, %s', 'xciv-social' ),
				esc_html( $current_user->display_name )
			);
			?>
		</h2>
		<p class="xciv-panel__desc">
			<?php
			printf(
				/* translators: 1: logout url */
				wp_kses( __( 'Not you? <a href="%1$s">Log out</a> of this session.', 'xciv-social' ), $allowed_html ),
				esc_url( wc_logout_url() )
			);
			?>
		</p>
	</header>
	<div class="xciv-panel__body">
		<p class="xciv-muted" style="margin:0;">
			<?php esc_html_e( 'Use the panels below for commerce details, or open the member dashboard for network activity.', 'xciv-social' ); ?>
		</p>
	</div>
</section>

<div class="xciv-account-cards">
	<?php foreach ( $cards as $card ) : ?>
		<a class="xciv-account-card" href="<?php echo esc_url( $card['url'] ); ?>">
			<strong><?php echo esc_html( $card['title'] ); ?></strong>
			<span class="xciv-muted"><?php echo esc_html( $card['desc'] ); ?></span>
			<span class="xciv-account-card__cta"><?php echo esc_html( $card['cta'] ); ?></span>
		</a>
	<?php endforeach; ?>
</div>

<?php
/**
 * My Account dashboard.
 *
 * @since 2.6.0
 */
do_action( 'woocommerce_account_dashboard' );

/**
 * Deprecated woocommerce_before_my_account action.
 *
 * @deprecated 2.6.0
 */
do_action( 'woocommerce_before_my_account' );

/**
 * Deprecated woocommerce_after_my_account action.
 *
 * @deprecated 2.6.0
 */
do_action( 'woocommerce_after_my_account' );
