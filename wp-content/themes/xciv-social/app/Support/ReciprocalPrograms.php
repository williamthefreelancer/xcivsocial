<?php
/**
 * Club Circuit reciprocal membership programs.
 *
 * @package XCIV_Social
 */

declare(strict_types=1);

namespace XCIV\Theme\Support;

final class ReciprocalPrograms {

	public const META_CLUB   = 'xciv_reciprocal_club';
	public const META_STATUS = 'xciv_reciprocal_status';

	public const CIRCUIT_HOME    = 'https://www.thesuperninetyfoureventscompany.com/';
	public const CIRCUIT_INQUIRE = 'https://www.thesuperninetyfoureventscompany.com/inquire/';
	public const CIRCUIT_PATH    = 'https://www.thesuperninetyfoureventscompany.com/get-qualified/';

	public static function init(): void {
		add_action( 'init', array( self::class, 'capture_club_selection' ) );
	}

	/**
	 * @return array<int, array{id:string,short:string,label:string,region:string,blurb:string}>
	 */
	public static function clubs(): array {
		return array(
			array(
				'id'     => 'badlands-bra',
				'short'  => __( 'Badlands Bra', 'xciv-social' ),
				'label'  => __( 'The Badlands Bra Club', 'xciv-social' ),
				'region' => __( 'Private members circuit', 'xciv-social' ),
				'blurb'  => __( 'Private members-only gatherings with road travel and adventurous vibes.', 'xciv-social' ),
			),
			array(
				'id'     => 'back-creek',
				'short'  => __( 'Back Creek', 'xciv-social' ),
				'label'  => __( 'The Clubs at Back Creek', 'xciv-social' ),
				'region' => __( 'North Carolina only', 'xciv-social' ),
				'blurb'  => __( 'Charlotte ↔ outside Boston. Credentials that travel the backway.', 'xciv-social' ),
			),
			array(
				'id'     => 'wyoma-square',
				'short'  => __( 'Wyoma Square', 'xciv-social' ),
				'label'  => __( 'The Clubs at Wyoma Square', 'xciv-social' ),
				'region' => __( 'Massachusetts North Shore & New Hampshire only', 'xciv-social' ),
				'blurb'  => __( 'Plaza hospitality without the plaza crowd.', 'xciv-social' ),
			),
			array(
				'id'     => 'city-clubs',
				'short'  => __( 'City Clubs', 'xciv-social' ),
				'label'  => __( 'The City Clubs at SUPER NINETY FOUR', 'xciv-social' ),
				'region' => __( 'City-to-city interstate corridor', 'xciv-social' ),
				'blurb'  => __( 'City to city. Coach, not chaos.', 'xciv-social' ),
			),
		);
	}

	/**
	 * @return array{id:string,short:string,label:string,region:string,blurb:string}|null
	 */
	public static function club( string $id ): ?array {
		$id = sanitize_key( $id );
		foreach ( self::clubs() as $club ) {
			if ( $club['id'] === $id ) {
				return $club;
			}
		}

		return null;
	}

	public static function inquire_url( string $club_id = '' ): string {
		$url = self::CIRCUIT_INQUIRE;
		if ( $club_id !== '' && self::club( $club_id ) ) {
			$url = add_query_arg( 'club', sanitize_key( $club_id ), $url );
		}

		return $url;
	}

	public static function services_url( string $club_id = '' ): string {
		$base = home_url( '/services/' );
		if ( $club_id === '' || ! self::club( $club_id ) ) {
			return $base;
		}

		$club_id = sanitize_key( $club_id );

		return add_query_arg( 'club', $club_id, $base ) . '#' . $club_id;
	}

	public static function backways_waitlist_url(): string {
		return add_query_arg(
			array(
				'waitlist' => 'township-backways-route',
				'from'     => 'services-reciprocal',
			),
			home_url( '/events/' )
		);
	}

	/**
	 * Persist club selection from checkout / account deep links William sends.
	 */
	public static function capture_club_selection(): void {
		if ( ! is_user_logged_in() ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- deep-link selection from membership desk.
		$raw = isset( $_GET['club'] ) ? sanitize_key( wp_unslash( (string) $_GET['club'] ) ) : '';
		if ( $raw === '' || ! self::club( $raw ) ) {
			return;
		}

		$user_id = get_current_user_id();
		update_user_meta( $user_id, self::META_CLUB, $raw );

		$status = (string) get_user_meta( $user_id, self::META_STATUS, true );
		if ( $status === '' ) {
			update_user_meta( $user_id, self::META_STATUS, 'checkout' );
		}
	}

	public static function selected_club_id( int $user_id = 0 ): string {
		$user_id = $user_id > 0 ? $user_id : get_current_user_id();
		if ( $user_id <= 0 ) {
			return '';
		}

		$club_id = sanitize_key( (string) get_user_meta( $user_id, self::META_CLUB, true ) );
		return self::club( $club_id ) ? $club_id : '';
	}

	/**
	 * @return array{id:string,short:string,label:string,region:string,blurb:string}|null
	 */
	public static function selected_club( int $user_id = 0 ): ?array {
		$club_id = self::selected_club_id( $user_id );
		return $club_id !== '' ? self::club( $club_id ) : null;
	}

	public static function status( int $user_id = 0 ): string {
		$user_id = $user_id > 0 ? $user_id : get_current_user_id();
		if ( $user_id <= 0 ) {
			return '';
		}

		$status = sanitize_key( (string) get_user_meta( $user_id, self::META_STATUS, true ) );
		$allowed = array( 'inquiry', 'discussion', 'checkout', 'active' );

		return in_array( $status, $allowed, true ) ? $status : '';
	}

	public static function status_label( string $status ): string {
		$labels = array(
			'inquiry'    => __( 'Inquiry started', 'xciv-social' ),
			'discussion' => __( 'Call / video in progress', 'xciv-social' ),
			'checkout'   => __( 'Checkout details sent', 'xciv-social' ),
			'active'     => __( 'Active reciprocal member', 'xciv-social' ),
		);

		return $labels[ $status ] ?? __( 'Not started', 'xciv-social' );
	}

	/**
	 * Prefer a club when opening Services from the sidebar.
	 */
	public static function remember_preference( string $club_id ): void {
		if ( ! is_user_logged_in() || ! self::club( $club_id ) ) {
			return;
		}

		$user_id = get_current_user_id();
		update_user_meta( $user_id, self::META_CLUB, sanitize_key( $club_id ) );

		if ( self::status( $user_id ) === '' ) {
			update_user_meta( $user_id, self::META_STATUS, 'inquiry' );
		}
	}
}
