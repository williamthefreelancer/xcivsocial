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
			<header class="xciv-section-head xciv-section-head--split">
				<div>
					<h1><?php the_title(); ?></h1>
					<p>
						<?php
						if ( $logged_in && function_exists( 'is_wc_endpoint_url' ) && ! is_wc_endpoint_url() ) {
							$current = wp_get_current_user();
							$first   = $current->first_name ? $current->first_name : $current->display_name;
							printf(
								/* translators: %s: member first name */
								esc_html__( 'Welcome back, %s — orders, addresses, and membership login details.', 'xciv-social' ),
								esc_html( (string) $first )
							);
						} else {
							echo esc_html( WooTheme::account_subtitle() );
						}
						?>
					</p>
				</div>
				<div class="xciv-section-head__actions">
					<?php if ( $logged_in ) : ?>
						<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>"><?php esc_html_e( 'Member dashboard', 'xciv-social' ); ?></a>
						<a class="xciv-btn xciv-btn--primary" href="<?php echo esc_url( home_url( '/messages/' ) ); ?>"><?php esc_html_e( 'Messages', 'xciv-social' ); ?></a>
					<?php else : ?>
						<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/request-admission/' ) ); ?>"><?php esc_html_e( 'Request Admission', 'xciv-social' ); ?></a>
					<?php endif; ?>
				</div>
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
