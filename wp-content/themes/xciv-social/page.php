<?php
/**
 * Default page template.
 *
 * @package XCIV_Social
 */

use XCIV\Theme\Support\WooCommerce as WooTheme;

get_header();

$is_account = function_exists( 'is_account_page' ) && is_account_page();
$logged_in  = is_user_logged_in();
?>
<main id="main" class="xciv-shell<?php echo $is_account ? ' xciv-account' : ''; ?><?php echo ( $is_account && $logged_in ) ? ' xciv-dashboard' : ''; ?>">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php if ( $is_account ) : ?>
			<header class="xciv-section-head xciv-account__head">
				<div>
					<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'Membership', 'xciv-social' ); ?></p>
					<h1><?php the_title(); ?></h1>
					<p>
						<?php
						if ( $logged_in && function_exists( 'is_wc_endpoint_url' ) && ! is_wc_endpoint_url() ) {
							esc_html_e( 'Reciprocal club hold, orders, and login details.', 'xciv-social' );
						} else {
							echo esc_html( WooTheme::account_subtitle() );
						}
						?>
					</p>
				</div>
				<?php if ( ! $logged_in ) : ?>
					<div class="xciv-section-head__actions">
						<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/request-admission/' ) ); ?>"><?php esc_html_e( 'Request Admission', 'xciv-social' ); ?></a>
					</div>
				<?php endif; ?>
			</header>
			<div class="xciv-account__body">
				<?php the_content(); ?>
			</div>
		<?php else : ?>
			<article <?php post_class( 'xciv-article' ); ?>>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
