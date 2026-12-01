<?php
/**
 * Template Name: Event Listings
 *
 * Meetup-inspired discovery layout within XCIV tokens.
 *
 * @package XCIV_Social
 */

use XCIV\Theme\Support\EventsCatalog;

get_template_part( 'template-parts/member/require', 'member' );
get_header();

$occurrences  = EventsCatalog::occurrences( 12 );
$current_user = wp_get_current_user();
$display_name = $current_user->display_name ? $current_user->display_name : __( 'Member', 'xciv-social' );
$initial      = strtoupper( substr( $display_name, 0, 1 ) );
?>
<main id="main" class="xciv-shell xciv-events xciv-events--discover" data-xciv-events-list>
	<header class="xciv-section-head xciv-section-head--split">
		<div>
			<h1><?php esc_html_e( 'Events', 'xciv-social' ); ?></h1>
			<p><?php esc_html_e( 'Paid member trips and Super Ninety Four Experiences.', 'xciv-social' ); ?></p>
		</div>
		<div class="xciv-section-head__actions">
			<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/event-calendar/' ) ); ?>"><?php esc_html_e( 'Calendar', 'xciv-social' ); ?></a>
			<button type="button" class="xciv-btn xciv-btn--primary" data-create-event title="<?php esc_attr_e( 'Hosting tools coming soon', 'xciv-social' ); ?>">
				<?php esc_html_e( 'Create event', 'xciv-social' ); ?>
			</button>
		</div>
	</header>

	<div class="xciv-events-discover">
		<aside class="xciv-events-discover__rail" aria-label="<?php esc_attr_e( 'Your events', 'xciv-social' ); ?>">
			<div class="xciv-panel xciv-events-rail-card">
				<div class="xciv-events-rail-card__identity">
					<span class="xciv-avatar" aria-hidden="true"><span><?php echo esc_html( $initial ); ?></span></span>
					<div>
						<strong><?php echo esc_html( $display_name ); ?></strong>
						<small class="xciv-muted"><?php esc_html_e( 'Approved member', 'xciv-social' ); ?></small>
					</div>
				</div>
			</div>

			<nav class="xciv-panel xciv-events-rail-card" data-event-tabs aria-label="<?php esc_attr_e( 'Event views', 'xciv-social' ); ?>">
				<p class="xciv-wc-eyebrow xciv-muted" style="margin:0 0 0.65rem;font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;"><?php esc_html_e( 'Going / saved', 'xciv-social' ); ?></p>
				<div class="xciv-events-rail-card__tabs">
					<button type="button" class="xciv-feed-filters__btn is-active" data-event-scope="upcoming" aria-pressed="true"><?php esc_html_e( 'Upcoming', 'xciv-social' ); ?></button>
					<button type="button" class="xciv-feed-filters__btn" data-event-scope="going" aria-pressed="false"><?php esc_html_e( 'Going', 'xciv-social' ); ?></button>
					<button type="button" class="xciv-feed-filters__btn" data-event-scope="hosting" aria-pressed="false"><?php esc_html_e( 'Hosting', 'xciv-social' ); ?></button>
					<button type="button" class="xciv-feed-filters__btn" data-event-scope="past" aria-pressed="false"><?php esc_html_e( 'Past', 'xciv-social' ); ?></button>
				</div>
				<p class="xciv-muted" style="margin:0.85rem 0 0;font-size:0.88rem;"><?php esc_html_e( 'Filter the discovery feed. RSVP state syncs when you purchase or join a waitlist.', 'xciv-social' ); ?></p>
			</nav>
		</aside>

		<div class="xciv-events-discover__main">
			<section class="xciv-panel xciv-filters" data-event-filters>
				<div class="xciv-panel__body">
					<form class="xciv-filter-row xciv-events-search" action="#" method="get">
						<label>
							<span class="screen-reader-text"><?php esc_html_e( 'Search events', 'xciv-social' ); ?></span>
							<input type="search" name="q" placeholder="<?php esc_attr_e( 'Search events…', 'xciv-social' ); ?>" data-event-search>
						</label>
						<label>
							<span class="screen-reader-text"><?php esc_html_e( 'City', 'xciv-social' ); ?></span>
							<input type="text" name="city" placeholder="<?php esc_attr_e( 'City', 'xciv-social' ); ?>" data-event-city>
						</label>
						<label>
							<span class="screen-reader-text"><?php esc_html_e( 'Vertical', 'xciv-social' ); ?></span>
							<select name="vertical" data-event-vertical>
								<option value=""><?php esc_html_e( 'All verticals', 'xciv-social' ); ?></option>
								<option value="hospitality"><?php esc_html_e( 'Hospitality', 'xciv-social' ); ?></option>
								<option value="nightlife"><?php esc_html_e( 'Nightlife', 'xciv-social' ); ?></option>
								<option value="club_event"><?php esc_html_e( 'Club & event', 'xciv-social' ); ?></option>
								<option value="marketplace"><?php esc_html_e( 'Marketplace', 'xciv-social' ); ?></option>
								<option value="fintech"><?php esc_html_e( 'Fintech', 'xciv-social' ); ?></option>
							</select>
						</label>
						<button type="submit" class="xciv-btn"><?php esc_html_e( 'Apply', 'xciv-social' ); ?></button>
					</form>
				</div>
			</section>

			<section class="xciv-events-section" aria-labelledby="xciv-events-for-you">
				<header class="xciv-events-section__head">
					<h2 id="xciv-events-for-you"><?php esc_html_e( 'For you', 'xciv-social' ); ?></h2>
					<span class="xciv-muted"><?php esc_html_e( 'Member experiences', 'xciv-social' ); ?></span>
				</header>

				<div class="xciv-event-grid" data-event-list>
					<?php foreach ( $occurrences as $trip ) : ?>
						<?php
						$is_paid        = ! empty( $trip['paid'] );
						$is_waitlist    = ! empty( $trip['presale_waitlist'] );
						$vertical_label = 'nightlife' === $trip['vertical']
							? __( 'Nightlife', 'xciv-social' )
							: __( 'Club & event', 'xciv-social' );
						?>
						<article
							class="xciv-event-tile"
							data-event-id="<?php echo esc_attr( (string) $trip['id'] ); ?>"
							data-series-id="<?php echo esc_attr( (string) $trip['series_id'] ); ?>"
							data-scope="<?php echo esc_attr( (string) $trip['scope'] ); ?>"
							data-vertical="<?php echo esc_attr( (string) $trip['vertical'] ); ?>"
							data-city="<?php echo esc_attr( (string) $trip['city'] ); ?>"
							data-paid="<?php echo $is_paid ? 'true' : 'false'; ?>"
							data-waitlist="<?php echo $is_waitlist ? 'true' : 'false'; ?>"
						>
							<div class="xciv-event-tile__media" aria-hidden="true">
								<span class="xciv-event-tile__date">
									<span class="xciv-event-tile__month"><?php echo esc_html( (string) $trip['month'] ); ?></span>
									<span class="xciv-event-tile__day"><?php echo esc_html( (string) $trip['day'] ); ?></span>
								</span>
							</div>
							<div class="xciv-event-tile__body">
								<p class="xciv-event-tile__meta xciv-muted"><?php echo esc_html( (string) $trip['meta'] ); ?></p>
								<h3 class="xciv-event-tile__title">
									<?php echo esc_html( (string) $trip['title'] ); ?>
								</h3>
								<p class="xciv-event-tile__desc"><?php echo esc_html( (string) $trip['description'] ); ?></p>
								<div class="xciv-event-tile__tags">
									<span class="xciv-event-card__badge"><?php echo esc_html( (string) $trip['badge'] ); ?></span>
									<?php if ( ! empty( $trip['price_label'] ) ) : ?>
										<span class="xciv-event-card__badge xciv-event-card__badge--price"><?php echo esc_html( (string) $trip['price_label'] ); ?></span>
									<?php endif; ?>
								</div>
								<?php if ( $is_waitlist ) : ?>
									<p class="xciv-event-card__waitlist-note xciv-muted"><?php esc_html_e( 'Pre-sale waitlist open — get early access when tickets drop.', 'xciv-social' ); ?></p>
								<?php endif; ?>
								<div class="xciv-event-tile__people">
									<span class="xciv-avatar xciv-avatar--sm" aria-hidden="true"><span>S</span></span>
									<span class="xciv-muted">
										<?php
										printf(
											/* translators: 1: host, 2: vertical */
											esc_html__( 'by %1$s · %2$s', 'xciv-social' ),
											esc_html( (string) $trip['host_short'] ),
											esc_html( $vertical_label )
										);
										?>
									</span>
								</div>
								<div class="xciv-event-tile__actions">
									<a
										class="xciv-btn xciv-btn--ghost"
										href="<?php echo esc_url( home_url( '/messages/?chat=' . rawurlencode( (string) $trip['series_id'] ) ) ); ?>"
									><?php esc_html_e( 'Attendees', 'xciv-social' ); ?></a>
									<?php if ( $is_waitlist ) : ?>
										<button
											type="button"
											class="xciv-btn xciv-btn--primary"
											data-waitlist-join
											data-series-id="<?php echo esc_attr( (string) $trip['series_id'] ); ?>"
											data-occurrence-id="<?php echo esc_attr( (string) $trip['id'] ); ?>"
											data-event-title="<?php echo esc_attr( (string) $trip['title'] ); ?>"
											aria-pressed="false"
										><?php esc_html_e( 'Join waitlist', 'xciv-social' ); ?></button>
									<?php elseif ( $is_paid ) : ?>
										<button type="button" class="xciv-btn xciv-btn--primary" data-purchase aria-pressed="false"><?php esc_html_e( 'Purchase', 'xciv-social' ); ?></button>
									<?php else : ?>
										<button type="button" class="xciv-btn xciv-btn--primary" data-rsvp aria-pressed="false"><?php esc_html_e( 'RSVP', 'xciv-social' ); ?></button>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endforeach; ?>

					<p class="xciv-feed-empty xciv-muted" data-event-empty <?php echo $occurrences ? 'hidden' : ''; ?>>
						<?php esc_html_e( 'No events in this view. Try another filter.', 'xciv-social' ); ?>
					</p>
				</div>
			</section>
		</div>
	</div>

	<?php get_template_part( 'template-parts/ui/waitlist', 'modal' ); ?>
</main>
<?php
get_footer();
