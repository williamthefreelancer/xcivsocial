<?php
/**
 * Brand WordPress login / lost-password screens.
 *
 * @package XCIV_Social
 */

declare(strict_types=1);

namespace XCIV\Theme\Support;

final class LoginBrand {

	public static function init(): void {
		add_action( 'login_enqueue_scripts', array( self::class, 'enqueue' ) );
		add_action( 'login_head', array( self::class, 'logo_styles' ), 20 );
		add_filter( 'login_headerurl', array( self::class, 'header_url' ) );
		add_filter( 'login_headertext', array( self::class, 'header_text' ) );
		add_filter( 'login_message', array( self::class, 'message' ) );
	}

	public static function enqueue(): void {
		wp_enqueue_style(
			'xciv-login',
			XCIV_THEME_URI . '/assets/css/login.css',
			array(),
			XCIV_THEME_VERSION
		);
	}

	/**
	 * Point the login logo at the XCIV mark.
	 */
	public static function logo_styles(): void {
		$logo = XCIV_THEME_URI . '/assets/img/xciv-logo.svg';
		printf(
			'<style id="xciv-login-logo">#login h1 a{background-image:url(%s)!important}</style>' . "\n",
			esc_url( $logo )
		);
	}

	public static function header_url(): string {
		return home_url( '/' );
	}

	public static function header_text(): string {
		return __( 'XCIV Social', 'xciv-social' );
	}

	/**
	 * Members-only line above the login form only.
	 *
	 * @param string $message Existing login message HTML.
	 */
	public static function message( string $message ): string {
		$action = isset( $_REQUEST['action'] ) ? sanitize_key( (string) wp_unslash( $_REQUEST['action'] ) ) : 'login'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( $action !== '' && $action !== 'login' ) {
			return $message;
		}

		$intro = '<p class="xciv-login-intro">' . esc_html__( 'Members only. Sign in to access the private network.', 'xciv-social' ) . '</p>';

		return $intro . $message;
	}
}
