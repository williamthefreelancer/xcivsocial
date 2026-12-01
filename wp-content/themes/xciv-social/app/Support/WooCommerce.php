<?php
/**
 * WooCommerce theme integration.
 *
 * @package XCIV_Social
 */

declare(strict_types=1);

namespace XCIV\Theme\Support;

final class WooCommerce {

	public static function init(): void {
		add_action( 'after_setup_theme', array( self::class, 'setup' ) );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
	}

	public static function setup(): void {
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}

	/**
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public static function body_class( array $classes ): array {
		if ( function_exists( 'is_account_page' ) && is_account_page() ) {
			$classes[] = 'xciv-is-account';
		}

		return $classes;
	}

	/**
	 * Subtitle copy for the current account endpoint.
	 */
	public static function account_subtitle(): string {
		if ( ! function_exists( 'is_wc_endpoint_url' ) ) {
			return __( 'Orders, addresses, and login details for XCIV Social.', 'xciv-social' );
		}

		if ( is_wc_endpoint_url( 'orders' ) || is_wc_endpoint_url( 'view-order' ) ) {
			return __( 'Purchase history and order status.', 'xciv-social' );
		}

		if ( is_wc_endpoint_url( 'downloads' ) ) {
			return __( 'Files available with your membership purchases.', 'xciv-social' );
		}

		if ( is_wc_endpoint_url( 'edit-address' ) ) {
			return __( 'Billing and shipping destinations on file.', 'xciv-social' );
		}

		if ( is_wc_endpoint_url( 'edit-account' ) ) {
			return __( 'Name, email, and password for this membership.', 'xciv-social' );
		}

		if ( is_wc_endpoint_url( 'lost-password' ) ) {
			return __( 'Reset access to your XCIV Social membership.', 'xciv-social' );
		}

		if ( ! is_user_logged_in() ) {
			return __( 'Sign in to manage orders and membership details.', 'xciv-social' );
		}

		return __( 'Orders, addresses, and login details for XCIV Social.', 'xciv-social' );
	}
}
