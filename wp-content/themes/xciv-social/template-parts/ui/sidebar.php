<?php
/**
 * Member app sidebar navigation.
 *
 * @package XCIV_Social
 */

use XCIV\Theme\Support\ReciprocalPrograms;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = array(
	array(
		'slug'  => 'dashboard',
		'url'   => home_url( '/dashboard/' ),
		'label' => __( 'Dashboard', 'xciv-social' ),
		'icon'  => 'dashboard',
	),
	array(
		'slug'  => 'member-feed',
		'url'   => home_url( '/member-feed/' ),
		'label' => __( 'Feed', 'xciv-social' ),
		'icon'  => 'feed',
	),
	array(
		'slug'  => 'events',
		'url'   => home_url( '/events/' ),
		'label' => __( 'Events', 'xciv-social' ),
		'icon'  => 'events',
		'also'  => array( 'event-calendar' ),
	),
	array(
		'slug'     => 'services',
		'url'      => home_url( '/services/' ),
		'label'    => __( 'Services', 'xciv-social' ),
		'icon'     => 'services',
		'dropdown' => true,
	),
	array(
		'slug'  => 'people',
		'url'   => home_url( '/people/' ),
		'label' => __( 'People', 'xciv-social' ),
		'icon'  => 'people',
		'also'  => array( 'directory' ),
	),
	array(
		'slug'  => 'messages',
		'url'   => home_url( '/messages/' ),
		'label' => __( 'Messages', 'xciv-social' ),
		'icon'  => 'messages',
	),
	array(
		'slug'  => 'profile',
		'url'   => home_url( '/profile/' ),
		'label' => __( 'Profile', 'xciv-social' ),
		'icon'  => 'profile',
	),
);

$current = '';
if ( is_page() ) {
	$current = get_post_field( 'post_name', get_queried_object_id() );
}

$reciprocal_clubs   = ReciprocalPrograms::clubs();
$selected_club_id   = ReciprocalPrograms::selected_club_id();
$services_is_active = in_array( $current, array( 'services' ), true );

/**
 * Render a simple line icon.
 *
 * @param string $name Icon key.
 */
$render_icon = static function ( string $name ): void {
	$icons = array(
		'dashboard' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>',
		'feed'      => '<path d="M4 6h16M4 12h16M4 18h10"/>',
		'events'    => '<rect x="3" y="5" width="18" height="16" rx="1"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'services'  => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
		'people'    => '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 19c0-3 2.5-5 6-5s6 2 6 5"/><path d="M15 19c.3-1.8 1.6-3 3.5-3 1.4 0 2.5.7 3 1.8"/>',
		'messages'  => '<path d="M4 5h16v11H8l-4 3V5z"/>',
		'profile'   => '<circle cx="12" cy="8" r="4"/><path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6"/>',
	);
	$path = $icons[ $name ] ?? $icons['dashboard'];
	echo '<svg class="xciv-sidebar__svg" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup.
};
?>
<aside class="xciv-sidebar" id="xciv-sidebar-drawer" data-xciv-sidebar aria-label="<?php esc_attr_e( 'Primary', 'xciv-social' ); ?>">
	<nav class="xciv-sidebar__nav">
		<?php foreach ( $items as $item ) : ?>
			<?php
			$active_slugs = array_merge( array( $item['slug'] ), $item['also'] ?? array() );
			$is_active    = in_array( $current, $active_slugs, true );
			$has_dropdown = ! empty( $item['dropdown'] );
			?>
			<?php if ( $has_dropdown ) : ?>
				<div class="xciv-sidebar__item xciv-sidebar__item--dropdown<?php echo $services_is_active ? ' is-active' : ''; ?>" data-xciv-sidebar-dropdown>
					<button
						type="button"
						class="xciv-sidebar__link xciv-sidebar__trigger<?php echo $services_is_active ? ' is-active' : ''; ?>"
						data-xciv-sidebar-dropdown-trigger
						aria-expanded="false"
						aria-haspopup="menu"
						aria-controls="xciv-sidebar-services-menu"
						aria-label="<?php echo esc_attr( $item['label'] ); ?>"
						title="<?php echo esc_attr( $item['label'] ); ?>"
					>
						<span class="xciv-sidebar__icon"><?php $render_icon( $item['icon'] ); ?></span>
						<span class="xciv-sidebar__label"><?php echo esc_html( $item['label'] ); ?></span>
					</button>
					<div
						id="xciv-sidebar-services-menu"
						class="xciv-sidebar__menu"
						data-xciv-sidebar-dropdown-menu
						role="menu"
						aria-label="<?php esc_attr_e( 'Reciprocal programs', 'xciv-social' ); ?>"
						hidden
					>
						<a
							class="xciv-sidebar__menu-link"
							role="menuitem"
							href="<?php echo esc_url( $item['url'] ); ?>"
						>
							<span class="xciv-sidebar__menu-label"><?php esc_html_e( 'All reciprocal programs', 'xciv-social' ); ?></span>
							<span class="xciv-sidebar__menu-blurb"><?php esc_html_e( 'Path, clubs & inquiry', 'xciv-social' ); ?></span>
						</a>
						<?php foreach ( $reciprocal_clubs as $club ) : ?>
							<?php $is_selected = $selected_club_id === $club['id']; ?>
							<a
								class="xciv-sidebar__menu-link<?php echo $is_selected ? ' is-current' : ''; ?>"
								role="menuitem"
								href="<?php echo esc_url( ReciprocalPrograms::services_url( $club['id'] ) ); ?>"
								<?php echo $is_selected ? 'aria-current="true"' : ''; ?>
							>
								<span class="xciv-sidebar__menu-label"><?php echo esc_html( $club['label'] ); ?></span>
								<span class="xciv-sidebar__menu-blurb"><?php echo esc_html( $club['region'] ); ?></span>
							</a>
						<?php endforeach; ?>
						<a
							class="xciv-sidebar__menu-link xciv-sidebar__menu-link--accent"
							role="menuitem"
							href="<?php echo esc_url( ReciprocalPrograms::inquire_url( $selected_club_id ) ); ?>"
							rel="noopener noreferrer"
						>
							<span class="xciv-sidebar__menu-label"><?php esc_html_e( 'Start inquiry', 'xciv-social' ); ?></span>
							<span class="xciv-sidebar__menu-blurb"><?php esc_html_e( 'Name & phone on Club Circuit', 'xciv-social' ); ?></span>
						</a>
					</div>
				</div>
			<?php else : ?>
				<a
					class="xciv-sidebar__link<?php echo $is_active ? ' is-active' : ''; ?>"
					href="<?php echo esc_url( $item['url'] ); ?>"
					aria-label="<?php echo esc_attr( $item['label'] ); ?>"
					<?php echo $is_active ? ' aria-current="page"' : ''; ?>
					title="<?php echo esc_attr( $item['label'] ); ?>"
				>
					<span class="xciv-sidebar__icon"><?php $render_icon( $item['icon'] ); ?></span>
					<span class="xciv-sidebar__label"><?php echo esc_html( $item['label'] ); ?></span>
				</a>
			<?php endif; ?>
		<?php endforeach; ?>
	</nav>
</aside>
