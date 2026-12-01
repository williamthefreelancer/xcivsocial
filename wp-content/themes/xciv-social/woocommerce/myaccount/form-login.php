<?php
/**
 * Login Form.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.9.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_customer_login_form' );

$registration_enabled = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
?>

<div class="xciv-account-auth<?php echo $registration_enabled ? ' xciv-account-auth--split' : ''; ?>" id="customer_login">
	<section class="xciv-panel xciv-account-auth__panel">
		<header class="xciv-panel__head">
			<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'Members only', 'xciv-social' ); ?></p>
			<h2 class="xciv-panel__title"><?php esc_html_e( 'Log in', 'xciv-social' ); ?></h2>
			<p class="xciv-panel__desc"><?php esc_html_e( 'Access orders, addresses, and membership details.', 'xciv-social' ); ?></p>
		</header>
		<div class="xciv-panel__body">
			<form class="woocommerce-form woocommerce-form-login login xciv-form xciv-form--flush" method="post" novalidate>

				<?php do_action( 'woocommerce_login_form_start' ); ?>

				<label for="username">
					<span><?php esc_html_e( 'Username or email address', 'woocommerce' ); ?> <abbr class="required" title="<?php esc_attr_e( 'Required', 'woocommerce' ); ?>">*</abbr></span>
					<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" /><?php // phpcs:ignore WordPress.Security.NonceVerification.Missing ?>
				</label>

				<label for="password">
					<span><?php esc_html_e( 'Password', 'woocommerce' ); ?> <abbr class="required" title="<?php esc_attr_e( 'Required', 'woocommerce' ); ?>">*</abbr></span>
					<input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" />
				</label>

				<?php do_action( 'woocommerce_login_form' ); ?>

				<div class="xciv-account-auth__row">
					<label class="xciv-check woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
						<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" />
						<span><?php esc_html_e( 'Remember me', 'woocommerce' ); ?></span>
					</label>
					<a class="xciv-account-auth__lost" href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Lost your password?', 'woocommerce' ); ?></a>
				</div>

				<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
				<button type="submit" class="woocommerce-button button woocommerce-form-login__submit xciv-btn xciv-btn--primary" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>"><?php esc_html_e( 'Log in', 'woocommerce' ); ?></button>

				<?php do_action( 'woocommerce_login_form_end' ); ?>
			</form>
		</div>
	</section>

	<?php if ( $registration_enabled ) : ?>
		<section class="xciv-panel xciv-account-auth__panel">
			<header class="xciv-panel__head">
				<p class="xciv-dashboard__eyebrow xciv-muted"><?php esc_html_e( 'New here', 'xciv-social' ); ?></p>
				<h2 class="xciv-panel__title"><?php esc_html_e( 'Register', 'woocommerce' ); ?></h2>
				<p class="xciv-panel__desc"><?php esc_html_e( 'Create an account if registration is open for your invite.', 'xciv-social' ); ?></p>
			</header>
			<div class="xciv-panel__body">
				<form method="post" class="woocommerce-form woocommerce-form-register register xciv-form xciv-form--flush" <?php do_action( 'woocommerce_register_form_tag' ); ?>>

					<?php do_action( 'woocommerce_register_form_start' ); ?>

					<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
						<label for="reg_username">
							<span><?php esc_html_e( 'Username', 'woocommerce' ); ?> <abbr class="required" title="<?php esc_attr_e( 'Required', 'woocommerce' ); ?>">*</abbr></span>
							<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" /><?php // phpcs:ignore WordPress.Security.NonceVerification.Missing ?>
						</label>
					<?php endif; ?>

					<label for="reg_email">
						<span><?php esc_html_e( 'Email address', 'woocommerce' ); ?> <abbr class="required" title="<?php esc_attr_e( 'Required', 'woocommerce' ); ?>">*</abbr></span>
						<input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) && is_string( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" required aria-required="true" /><?php // phpcs:ignore WordPress.Security.NonceVerification.Missing ?>
					</label>

					<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
						<label for="reg_password">
							<span><?php esc_html_e( 'Password', 'woocommerce' ); ?> <abbr class="required" title="<?php esc_attr_e( 'Required', 'woocommerce' ); ?>">*</abbr></span>
							<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
						</label>
					<?php else : ?>
						<p class="xciv-muted"><?php esc_html_e( 'A link to set your password will be sent to your email address.', 'woocommerce' ); ?></p>
					<?php endif; ?>

					<?php do_action( 'woocommerce_register_form' ); ?>

					<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
					<button type="submit" class="woocommerce-Button woocommerce-button button woocommerce-form-register__submit xciv-btn xciv-btn--primary" name="register" value="<?php esc_attr_e( 'Register', 'woocommerce' ); ?>"><?php esc_html_e( 'Register', 'woocommerce' ); ?></button>

					<?php do_action( 'woocommerce_register_form_end' ); ?>
				</form>
			</div>
		</section>
	<?php endif; ?>
</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
