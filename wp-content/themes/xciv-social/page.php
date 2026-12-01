<?php
/**
 * Default page template.
 *
 * @package XCIV_Social
 */

use XCIV\Theme\Support\WooCommerce as WooTheme;

get_header();

$is_account = function_exists( 'is_account_page' ) && is_account_page();
?>
<main id="main" class="xciv-shell<?php echo $is_account ? ' xciv-account' : ''; ?>">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php if ( $is_account ) : ?>
			<header class="xciv-section-head xciv-section-head--split">
				<div>
					<h1><?php the_title(); ?></h1>
					<p><?php echo esc_html( WooTheme::account_subtitle() ); ?></p>
				</div>
				<div class="xciv-section-head__actions">
					<?php if ( is_user_logged_in() ) : ?>
						<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>"><?php esc_html_e( 'Member dashboard', 'xciv-social' ); ?></a>
						<a class="xciv-btn xciv-btn--ghost" href="<?php echo esc_url( home_url( '/account-settings/' ) ); ?>"><?php esc_html_e( 'Settings', 'xciv-social' ); ?></a>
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
