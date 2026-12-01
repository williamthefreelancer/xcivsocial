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

$first_name = $current_user->first_name
	? (string) $current_user->first_name
	: (string) $current_user->display_name;

$reciprocal_club   = \XCIV\Theme\Support\ReciprocalPrograms::selected_club( (int) $current_user->ID );
$reciprocal_status = \XCIV\Theme\Support\ReciprocalPrograms::status( (int) $current_user->ID );
$reciprocal_clubs  = \XCIV\Theme\Support\ReciprocalPrograms::clubs();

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

$customer_orders = array();
if ( function_exists( 'wc_get_orders' ) ) {
	$customer_orders = wc_get_orders(
		array(
			'customer' => (int) $current_user->ID,
			'limit'    => 4,
			'orderby'  => 'date',
			'order'    => 'DESC',
			'status'   => array_keys( wc_get_order_statuses() ),
			'return'   => 'objects',
		)
	);
}
?>

<section class="xciv-panel xciv-dashboard__feature xciv-account-welcome">
	<header class="xciv-panel__head">
		<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'Membership desk', 'xciv-social' ); ?></p>
		<h2 class="xciv-panel__title">
			<?php
			printf(
				/* translators: %s: member first name */
				esc_html__( 'Welcome back, %s', 'xciv-social' ),
				esc_html( $first_name )
			);
			?>
		</h2>
		<p class="xciv-panel__desc">
			<?php esc_html_e( 'Your commerce desk for orders, addresses, downloads, and login details.', 'xciv-social' ); ?>
		</p>
	</header>
	<div class="xciv-panel__body">
		<p class="xciv-muted" style="margin:0 0 1rem;">
			<?php
			printf(
				/* translators: 1: logout url */
				wp_kses( __( 'Not you? <a href="%1$s">Log out</a> of this session.', 'xciv-social' ), $allowed_html ),
				esc_url( wc_logout_url() )
			);
			?>
		</p>
		<div class="xciv-action-row">
			<a class="xciv-btn xciv-btn--primary" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'View orders', 'xciv-social' ); ?></a>
			<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>"><?php esc_html_e( 'Open member dashboard', 'xciv-social' ); ?></a>
		</div>
	</div>
</section>

<section class="xciv-panel xciv-account-reciprocal">
	<header class="xciv-panel__head xciv-dashboard__panel-head">
		<div>
			<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'Club reciprocal', 'xciv-social' ); ?></p>
			<h2 class="xciv-panel__title">
				<?php
				echo $reciprocal_club
					? esc_html( $reciprocal_club['label'] )
					: esc_html__( 'Select your reciprocal club', 'xciv-social' );
				?>
			</h2>
			<p class="xciv-panel__desc">
				<?php
				if ( $reciprocal_club ) {
					echo esc_html( \XCIV\Theme\Support\ReciprocalPrograms::status_label( $reciprocal_status ) );
					echo ' · ';
					echo esc_html( $reciprocal_club['region'] );
				} else {
					esc_html_e( 'After The Township Backways Route and your inquiry call, checkout details for your selected club land here.', 'xciv-social' );
				}
				?>
			</p>
		</div>
		<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'View services', 'xciv-social' ); ?></a>
	</header>
	<div class="xciv-panel__body">
		<?php if ( $reciprocal_club ) : ?>
			<p class="xciv-muted" style="margin:0 0 1rem;"><?php echo esc_html( $reciprocal_club['blurb'] ); ?></p>
			<div class="xciv-action-row">
				<a class="xciv-btn xciv-btn--primary" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'Checkout & orders', 'xciv-social' ); ?></a>
				<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( \XCIV\Theme\Support\ReciprocalPrograms::inquire_url( $reciprocal_club['id'] ) ); ?>" rel="noopener noreferrer"><?php esc_html_e( 'Inquiry desk', 'xciv-social' ); ?></a>
			</div>
		<?php else : ?>
			<div class="xciv-account-cards xciv-account-cards--clubs">
				<?php foreach ( $reciprocal_clubs as $club ) : ?>
					<a class="xciv-account-card" href="<?php echo esc_url( add_query_arg( 'club', $club['id'] ) ); ?>">
						<strong><?php echo esc_html( $club['label'] ); ?></strong>
						<span class="xciv-muted"><?php echo esc_html( $club['region'] ); ?></span>
						<span class="xciv-account-card__cta"><?php esc_html_e( 'Select club', 'xciv-social' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="xciv-panel xciv-account-panels">
	<header class="xciv-panel__head xciv-dashboard__panel-head">
		<div>
			<h2 class="xciv-panel__title"><?php esc_html_e( 'Account panels', 'xciv-social' ); ?></h2>
			<p class="xciv-panel__desc"><?php esc_html_e( 'Shortcuts into the parts of your membership you manage here.', 'xciv-social' ); ?></p>
		</div>
	</header>
	<div class="xciv-panel__body">
		<div class="xciv-account-cards">
			<?php foreach ( $cards as $card ) : ?>
				<a class="xciv-account-card" href="<?php echo esc_url( $card['url'] ); ?>">
					<strong><?php echo esc_html( $card['title'] ); ?></strong>
					<span class="xciv-muted"><?php echo esc_html( $card['desc'] ); ?></span>
					<span class="xciv-account-card__cta"><?php echo esc_html( $card['cta'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="xciv-panel xciv-account-orders">
	<header class="xciv-panel__head xciv-dashboard__panel-head">
		<div>
			<h2 class="xciv-panel__title"><?php esc_html_e( 'Recent orders', 'xciv-social' ); ?></h2>
			<p class="xciv-panel__desc"><?php esc_html_e( 'Latest purchases tied to this membership.', 'xciv-social' ); ?></p>
		</div>
		<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'View all', 'xciv-social' ); ?></a>
	</header>
	<div class="xciv-panel__body">
		<?php if ( ! empty( $customer_orders ) ) : ?>
			<ul class="xciv-account-order-list">
				<?php foreach ( $customer_orders as $order ) : ?>
					<?php
					if ( ! $order instanceof WC_Order ) {
						continue;
					}
					$item_count = $order->get_item_count();
					$status     = wc_get_order_status_name( $order->get_status() );
					?>
					<li>
						<a class="xciv-account-order-row" href="<?php echo esc_url( $order->get_view_order_url() ); ?>">
							<span class="xciv-account-order-row__main">
								<strong>
									<?php
									printf(
										/* translators: %s: order number */
										esc_html__( 'Order #%s', 'xciv-social' ),
										esc_html( $order->get_order_number() )
									);
									?>
								</strong>
								<small class="xciv-muted">
									<?php
									echo esc_html(
										sprintf(
											/* translators: 1: order date 2: item count */
											_n( '%1$s · %2$d item', '%1$s · %2$d items', $item_count, 'xciv-social' ),
											wc_format_datetime( $order->get_date_created() ),
											$item_count
										)
									);
									?>
								</small>
							</span>
							<span class="xciv-account-order-row__meta">
								<span class="xciv-pill"><?php echo esc_html( $status ); ?></span>
								<strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="xciv-muted" style="margin:0;">
				<?php esc_html_e( 'No orders yet. When you purchase an event or product, it will show up here.', 'xciv-social' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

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
