<?php
/**
 * Template Name: Services — Reciprocal Clubs
 *
 * @package XCIV_Social
 */

use XCIV\Theme\Support\ReciprocalPrograms;

get_template_part( 'template-parts/member/require', 'member' );
get_header();

$clubs         = ReciprocalPrograms::clubs();
$selected      = ReciprocalPrograms::selected_club();
$selected_id   = $selected['id'] ?? '';
$status        = ReciprocalPrograms::status();
$inquire_url   = ReciprocalPrograms::inquire_url( $selected_id );
$backways_url  = ReciprocalPrograms::backways_waitlist_url();
$circuit_home  = ReciprocalPrograms::CIRCUIT_HOME;
$qualify_url   = ReciprocalPrograms::CIRCUIT_PATH;
$account_home  = function_exists( 'wc_get_page_permalink' )
	? (string) wc_get_page_permalink( 'myaccount' )
	: home_url( '/my-account/' );
if ( $account_home === '' ) {
	$account_home = home_url( '/my-account/' );
}
?>
<main id="main" class="xciv-shell xciv-services">
	<header class="xciv-section-head xciv-section-head--split">
		<div>
			<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'Club Circuit services', 'xciv-social' ); ?></p>
			<h1><?php esc_html_e( 'Reciprocal programs', 'xciv-social' ); ?></h1>
			<p>
				<?php esc_html_e( 'Four reciprocal clubs on The Super Ninety Four Events Company circuit. Attend The Township Backways Route, inquire with your name and phone, then talk membership with the desk before checkout lands in My Account.', 'xciv-social' ); ?>
			</p>
		</div>
		<div class="xciv-section-head__actions">
			<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( $circuit_home ); ?>" rel="noopener noreferrer"><?php esc_html_e( 'Open Club Circuit', 'xciv-social' ); ?></a>
			<a class="xciv-btn xciv-btn--primary" href="<?php echo esc_url( $inquire_url ); ?>" rel="noopener noreferrer"><?php esc_html_e( 'Start inquiry', 'xciv-social' ); ?></a>
		</div>
	</header>

	<section class="xciv-panel xciv-services__path">
		<header class="xciv-panel__head">
			<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'Membership path', 'xciv-social' ); ?></p>
			<h2 class="xciv-panel__title"><?php esc_html_e( 'How reciprocal membership starts', 'xciv-social' ); ?></h2>
			<p class="xciv-panel__desc"><?php esc_html_e( 'Inquiry is invite-ready after Backways attendance. High-fit conversations lead to checkout on your account for the club you select.', 'xciv-social' ); ?></p>
		</header>
		<div class="xciv-panel__body">
			<ol class="xciv-services__steps">
				<li>
					<strong><?php esc_html_e( 'Attend The Township Backways Route', 'xciv-social' ); ?></strong>
					<span class="xciv-muted"><?php esc_html_e( 'Join the waiting list and show up. Attendance unlocks the membership desk.', 'xciv-social' ); ?></span>
					<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( $backways_url ); ?>"><?php esc_html_e( 'Join Backways waitlist', 'xciv-social' ); ?></a>
				</li>
				<li>
					<strong><?php esc_html_e( 'Inquire with name & phone', 'xciv-social' ); ?></strong>
					<span class="xciv-muted"><?php esc_html_e( 'Use the Club Circuit inquiry page to start your application with your name and phone number.', 'xciv-social' ); ?></span>
					<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( $inquire_url ); ?>" rel="noopener noreferrer"><?php esc_html_e( 'Open inquiry page', 'xciv-social' ); ?></a>
				</li>
				<li>
					<strong><?php esc_html_e( 'Call or video with the desk', 'xciv-social' ); ?></strong>
					<span class="xciv-muted"><?php esc_html_e( 'When interest and fit are clear, William walks membership options and confirms the right reciprocal club.', 'xciv-social' ); ?></span>
					<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( $qualify_url ); ?>" rel="noopener noreferrer"><?php esc_html_e( 'View qualification path', 'xciv-social' ); ?></a>
				</li>
				<li>
					<strong><?php esc_html_e( 'Checkout in My Account', 'xciv-social' ); ?></strong>
					<span class="xciv-muted"><?php esc_html_e( 'After a strong fit, checkout details are sent to your My Account dashboard for the selected club reciprocal.', 'xciv-social' ); ?></span>
					<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( $account_home ); ?>"><?php esc_html_e( 'Open My Account', 'xciv-social' ); ?></a>
				</li>
			</ol>
		</div>
	</section>

	<?php if ( $selected ) : ?>
		<section class="xciv-panel xciv-services__selected">
			<header class="xciv-panel__head">
				<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'Your selection', 'xciv-social' ); ?></p>
				<h2 class="xciv-panel__title"><?php echo esc_html( $selected['label'] ); ?></h2>
				<p class="xciv-panel__desc">
					<?php echo esc_html( ReciprocalPrograms::status_label( $status ) ); ?>
					·
					<?php echo esc_html( $selected['region'] ); ?>
				</p>
			</header>
			<div class="xciv-panel__body">
				<p class="xciv-muted" style="margin:0 0 1rem;"><?php echo esc_html( $selected['blurb'] ); ?></p>
				<div class="xciv-action-row">
					<a class="xciv-btn xciv-btn--primary" href="<?php echo esc_url( ReciprocalPrograms::inquire_url( $selected['id'] ) ); ?>" rel="noopener noreferrer"><?php esc_html_e( 'Continue inquiry', 'xciv-social' ); ?></a>
					<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( $account_home ); ?>"><?php esc_html_e( 'Club dashboard', 'xciv-social' ); ?></a>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="xciv-panel xciv-services__clubs">
		<header class="xciv-panel__head">
			<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'The circuit', 'xciv-social' ); ?></p>
			<h2 class="xciv-panel__title"><?php esc_html_e( 'Four reciprocal clubs', 'xciv-social' ); ?></h2>
			<p class="xciv-panel__desc"><?php esc_html_e( 'Credentials that travel across the SUPER NINETY FOUR circuit — strictly these programs only.', 'xciv-social' ); ?></p>
		</header>
		<div class="xciv-panel__body">
			<div class="xciv-services__grid">
				<?php foreach ( $clubs as $club ) : ?>
					<?php
					$is_selected = $selected_id === $club['id'];
					$club_inquire = ReciprocalPrograms::inquire_url( $club['id'] );
					$account_url  = add_query_arg( 'club', $club['id'], $account_home );
					?>
					<article
						id="<?php echo esc_attr( $club['id'] ); ?>"
						class="xciv-services__card<?php echo $is_selected ? ' is-selected' : ''; ?>"
					>
						<p class="xciv-services__kicker"><?php echo esc_html( strtoupper( $club['short'] ) ); ?></p>
						<h3><?php echo esc_html( $club['label'] ); ?></h3>
						<p class="xciv-services__region"><?php echo esc_html( $club['region'] ); ?></p>
						<p class="xciv-muted"><?php echo esc_html( $club['blurb'] ); ?></p>
						<div class="xciv-action-row">
							<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( $club_inquire ); ?>" rel="noopener noreferrer"><?php esc_html_e( 'Inquire', 'xciv-social' ); ?></a>
							<a class="xciv-btn xciv-btn--primary" href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'Select for My Account', 'xciv-social' ); ?></a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
