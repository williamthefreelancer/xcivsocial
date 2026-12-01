<?php
/**
 * Template Name: Member Profile
 *
 * @package XCIV_Social
 */

use XCIV\Theme\Support\MemberProfile;

get_template_part( 'template-parts/member/require', 'member' );
get_header();

$current_user = wp_get_current_user();
$profile      = MemberProfile::get( (int) $current_user->ID );
$display_name = (string) ( $profile['display_name'] ?? ( $current_user->display_name ?: __( 'Member', 'xciv-social' ) ) );
$initial      = strtoupper( substr( $display_name, 0, 1 ) );
$headline     = (string) ( $profile['headline'] ?? '' );
$city         = (string) ( $profile['city'] ?? '' );
$vertical     = (string) ( $profile['vertical'] ?? '' );
$company      = (string) ( $profile['company'] ?? '' );
$markets      = (string) ( $profile['markets'] ?? '' );
$languages    = (string) ( $profile['languages'] ?? '' );
$about        = (string) ( $profile['about'] ?? '' );
$bring        = (string) ( $profile['bring'] ?? '' );
$seek         = (string) ( $profile['seek'] ?? '' );
$since        = $current_user->user_registered ? gmdate( 'Y', strtotime( $current_user->user_registered ) ) : '';

$vertical_labels = array(
	'mfo'         => __( 'Multi-family office', 'xciv-social' ),
	'hospitality' => __( 'Hospitality', 'xciv-social' ),
	'club_event'  => __( 'Club & event', 'xciv-social' ),
	'nightlife'   => __( 'Nightlife', 'xciv-social' ),
	'marketplace' => __( 'Marketplace', 'xciv-social' ),
	'property'    => __( 'Property', 'xciv-social' ),
	'consulting'  => __( 'Consulting', 'xciv-social' ),
	'other'       => __( 'Other', 'xciv-social' ),
);
$vertical_label = $vertical_labels[ $vertical ] ?? ( $vertical ? ucfirst( $vertical ) : '' );
$meta_bits      = array_filter( array( $vertical_label, $city ) );
?>
<main id="main" class="xciv-shell xciv-profile" data-xciv-profile>
	<section class="xciv-profile-hero">
		<div class="xciv-profile-hero__banner" aria-hidden="true"></div>
		<div class="xciv-profile-hero__inner">
			<div class="xciv-avatar xciv-avatar--xl" aria-hidden="true">
				<span><?php echo esc_html( $initial ); ?></span>
			</div>
			<div class="xciv-profile-hero__copy">
				<p class="xciv-profile-hero__eyebrow xciv-muted"><?php esc_html_e( 'Approved member', 'xciv-social' ); ?></p>
				<h1><?php echo esc_html( $display_name ); ?></h1>
				<?php if ( $headline ) : ?>
					<p class="xciv-profile-hero__headline"><?php echo esc_html( $headline ); ?></p>
				<?php endif; ?>
				<?php if ( $meta_bits ) : ?>
					<p class="xciv-muted"><?php echo esc_html( implode( ' · ', $meta_bits ) ); ?></p>
				<?php endif; ?>
				<div class="xciv-action-row">
					<?php if ( ! empty( $profile['allow_messages'] ) ) : ?>
						<a class="xciv-btn xciv-btn--primary" href="<?php echo esc_url( home_url( '/messages/' ) ); ?>"><?php esc_html_e( 'Message', 'xciv-social' ); ?></a>
					<?php endif; ?>
					<button type="button" class="xciv-btn" data-connect><?php esc_html_e( 'Connect', 'xciv-social' ); ?></button>
					<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/profile-settings/' ) ); ?>"><?php esc_html_e( 'Edit profile', 'xciv-social' ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<div class="xciv-profile__layout">
		<aside class="xciv-profile__aside">
			<section class="xciv-panel">
				<header class="xciv-panel__head">
					<h2 class="xciv-panel__title"><?php esc_html_e( 'Details', 'xciv-social' ); ?></h2>
				</header>
				<div class="xciv-panel__body">
					<dl class="xciv-detail-list">
						<?php if ( $company ) : ?>
							<div>
								<dt><?php esc_html_e( 'Company', 'xciv-social' ); ?></dt>
								<dd><?php echo esc_html( $company ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( $markets ) : ?>
							<div>
								<dt><?php esc_html_e( 'Markets', 'xciv-social' ); ?></dt>
								<dd><?php echo esc_html( $markets ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( $languages ) : ?>
							<div>
								<dt><?php esc_html_e( 'Languages', 'xciv-social' ); ?></dt>
								<dd><?php echo esc_html( $languages ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( $city ) : ?>
							<div>
								<dt><?php esc_html_e( 'City', 'xciv-social' ); ?></dt>
								<dd><?php echo esc_html( $city ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( $since ) : ?>
							<div>
								<dt><?php esc_html_e( 'Member since', 'xciv-social' ); ?></dt>
								<dd><?php echo esc_html( $since ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( ! $company && ! $markets && ! $languages && ! $city ) : ?>
							<p class="xciv-muted"><?php esc_html_e( 'Add company, markets, and languages in profile settings.', 'xciv-social' ); ?></p>
						<?php endif; ?>
					</dl>
				</div>
			</section>

			<?php if ( $vertical_label ) : ?>
				<section class="xciv-panel">
					<header class="xciv-panel__head">
						<h2 class="xciv-panel__title"><?php esc_html_e( 'Focus', 'xciv-social' ); ?></h2>
					</header>
					<div class="xciv-panel__body">
						<ul class="xciv-tag-row">
							<li><?php echo esc_html( $vertical_label ); ?></li>
						</ul>
					</div>
				</section>
			<?php endif; ?>
		</aside>

		<div class="xciv-profile__main">
			<section class="xciv-panel">
				<header class="xciv-panel__head">
					<h2 class="xciv-panel__title"><?php esc_html_e( 'About', 'xciv-social' ); ?></h2>
					<p class="xciv-panel__desc"><?php esc_html_e( 'How this member operates and what they bring.', 'xciv-social' ); ?></p>
				</header>
				<div class="xciv-panel__body xciv-profile-about">
					<?php if ( $about ) : ?>
						<p><?php echo esc_html( $about ); ?></p>
					<?php else : ?>
						<p class="xciv-muted"><?php esc_html_e( 'No about text yet. Add your story in profile settings.', 'xciv-social' ); ?></p>
					<?php endif; ?>
					<div class="xciv-profile-split">
						<div>
							<h3><?php esc_html_e( 'What I bring', 'xciv-social' ); ?></h3>
							<p class="xciv-muted"><?php echo $bring ? esc_html( $bring ) : esc_html__( 'Not set yet.', 'xciv-social' ); ?></p>
						</div>
						<div>
							<h3><?php esc_html_e( 'What I seek', 'xciv-social' ); ?></h3>
							<p class="xciv-muted"><?php echo $seek ? esc_html( $seek ) : esc_html__( 'Not set yet.', 'xciv-social' ); ?></p>
						</div>
					</div>
				</div>
			</section>

			<section class="xciv-panel">
				<header class="xciv-panel__head">
					<h2 class="xciv-panel__title"><?php esc_html_e( 'Activity', 'xciv-social' ); ?></h2>
					<p class="xciv-panel__desc"><?php esc_html_e( 'Feed posts and hosted events will appear here when those features go live.', 'xciv-social' ); ?></p>
				</header>
				<div class="xciv-panel__body">
					<p class="xciv-muted"><?php esc_html_e( 'No public activity yet.', 'xciv-social' ); ?></p>
					<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php esc_html_e( 'Browse events', 'xciv-social' ); ?></a>
				</div>
			</section>
		</div>
	</div>
</main>
<?php
get_footer();
