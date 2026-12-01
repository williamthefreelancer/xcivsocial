<?php
/**
 * Member profile + account settings persistence.
 *
 * @package XCIV_Social
 */

declare(strict_types=1);

namespace XCIV\Theme\Support;

final class MemberProfile {

	private const META = array(
		'headline'           => 'xciv_headline',
		'vertical'           => 'xciv_vertical',
		'city'               => 'xciv_city',
		'company'            => 'xciv_company',
		'markets'            => 'xciv_markets',
		'languages'          => 'xciv_languages',
		'about'              => 'xciv_about',
		'bring'              => 'xciv_bring',
		'seek'               => 'xciv_seek',
		'show_in_directory'  => 'xciv_show_in_directory',
		'allow_messages'     => 'xciv_allow_messages',
		'show_events'        => 'xciv_show_events',
		'notify_messages'    => 'xciv_notify_messages',
		'notify_events'      => 'xciv_notify_events',
		'notify_connections' => 'xciv_notify_connections',
		'notify_digest'      => 'xciv_notify_digest',
	);

	public static function init(): void {
		add_action( 'rest_api_init', array( self::class, 'register_routes' ) );
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get( int $user_id ): array {
		$user = get_userdata( $user_id );
		if ( ! $user instanceof \WP_User ) {
			return array();
		}

		$defaults = array(
			'display_name'       => $user->display_name ?: $user->user_login,
			'email'              => $user->user_email,
			'headline'           => __( 'Network operator · Strategy & introductions', 'xciv-social' ),
			'vertical'           => 'consulting',
			'city'               => '',
			'company'            => '',
			'markets'            => '',
			'languages'          => '',
			'about'              => '',
			'bring'              => '',
			'seek'               => '',
			'show_in_directory'  => true,
			'allow_messages'     => true,
			'show_events'        => true,
			'notify_messages'    => true,
			'notify_events'      => true,
			'notify_connections' => false,
			'notify_digest'      => false,
		);

		foreach ( self::META as $key => $meta_key ) {
			$raw = get_user_meta( $user_id, $meta_key, true );
			if ( '' === $raw || null === $raw ) {
				continue;
			}
			if ( in_array( $key, array( 'show_in_directory', 'allow_messages', 'show_events', 'notify_messages', 'notify_events', 'notify_connections', 'notify_digest' ), true ) ) {
				$defaults[ $key ] = (bool) (int) $raw;
			} else {
				$defaults[ $key ] = (string) $raw;
			}
		}

		return $defaults;
	}

	public static function register_routes(): void {
		register_rest_route(
			'xciv/v1',
			'/member/account',
			array(
				'methods'             => 'POST',
				'callback'            => array( self::class, 'rest_update_account' ),
				'permission_callback' => static function (): bool {
					return is_user_logged_in();
				},
			)
		);

		register_rest_route(
			'xciv/v1',
			'/member/profile',
			array(
				'methods'             => 'POST',
				'callback'            => array( self::class, 'rest_update_profile' ),
				'permission_callback' => static function (): bool {
					return is_user_logged_in();
				},
			)
		);
	}

	/**
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function rest_update_account( \WP_REST_Request $request ) {
		$user_id = get_current_user_id();
		$action  = sanitize_key( (string) $request->get_param( 'action' ) );

		if ( 'email' === $action ) {
			$email = sanitize_email( (string) $request->get_param( 'email' ) );
			if ( ! is_email( $email ) ) {
				return new \WP_Error( 'xciv_email', __( 'Enter a valid email address.', 'xciv-social' ), array( 'status' => 400 ) );
			}
			$existing = email_exists( $email );
			if ( $existing && (int) $existing !== $user_id ) {
				return new \WP_Error( 'xciv_email_taken', __( 'That email is already in use.', 'xciv-social' ), array( 'status' => 400 ) );
			}
			$result = wp_update_user(
				array(
					'ID'         => $user_id,
					'user_email' => $email,
				)
			);
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			return rest_ensure_response(
				array(
					'ok'      => true,
					'message' => __( 'Email saved.', 'xciv-social' ),
					'email'   => $email,
				)
			);
		}

		if ( 'password' === $action ) {
			$current = (string) $request->get_param( 'current_password' );
			$new     = (string) $request->get_param( 'new_password' );
			$confirm = (string) $request->get_param( 'new_password_confirm' );
			$user    = get_userdata( $user_id );
			if ( ! $user instanceof \WP_User ) {
				return new \WP_Error( 'xciv_user', __( 'User not found.', 'xciv-social' ), array( 'status' => 404 ) );
			}
			if ( ! wp_check_password( $current, $user->user_pass, $user_id ) ) {
				return new \WP_Error( 'xciv_password', __( 'Current password is incorrect.', 'xciv-social' ), array( 'status' => 400 ) );
			}
			if ( strlen( $new ) < 8 ) {
				return new \WP_Error( 'xciv_password_short', __( 'New password must be at least 8 characters.', 'xciv-social' ), array( 'status' => 400 ) );
			}
			if ( $new !== $confirm ) {
				return new \WP_Error( 'xciv_password_match', __( 'New passwords do not match.', 'xciv-social' ), array( 'status' => 400 ) );
			}
			wp_set_password( $new, $user_id );
			wp_set_auth_cookie( $user_id, true, is_ssl() );
			return rest_ensure_response(
				array(
					'ok'      => true,
					'message' => __( 'Password updated.', 'xciv-social' ),
				)
			);
		}

		if ( 'notifications' === $action ) {
			$keys = array( 'notify_messages', 'notify_events', 'notify_connections', 'notify_digest' );
			foreach ( $keys as $key ) {
				$meta = self::META[ $key ];
				$on   = filter_var( $request->get_param( $key ), FILTER_VALIDATE_BOOLEAN );
				update_user_meta( $user_id, $meta, $on ? '1' : '0' );
			}
			return rest_ensure_response(
				array(
					'ok'      => true,
					'message' => __( 'Notification preferences saved.', 'xciv-social' ),
				)
			);
		}

		return new \WP_Error( 'xciv_action', __( 'Unknown account action.', 'xciv-social' ), array( 'status' => 400 ) );
	}

	/**
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function rest_update_profile( \WP_REST_Request $request ) {
		$user_id = get_current_user_id();
		$action  = sanitize_key( (string) $request->get_param( 'action' ) );

		if ( 'basics' === $action ) {
			$display = sanitize_text_field( (string) $request->get_param( 'display_name' ) );
			if ( '' === $display ) {
				return new \WP_Error( 'xciv_name', __( 'Display name is required.', 'xciv-social' ), array( 'status' => 400 ) );
			}
			wp_update_user(
				array(
					'ID'           => $user_id,
					'display_name' => $display,
					'nickname'     => $display,
				)
			);
			update_user_meta( $user_id, self::META['headline'], sanitize_text_field( (string) $request->get_param( 'headline' ) ) );
			update_user_meta( $user_id, self::META['vertical'], sanitize_key( (string) $request->get_param( 'vertical' ) ) );
			update_user_meta( $user_id, self::META['city'], sanitize_text_field( (string) $request->get_param( 'city' ) ) );
			update_user_meta( $user_id, self::META['company'], sanitize_text_field( (string) $request->get_param( 'company' ) ) );
			return rest_ensure_response(
				array(
					'ok'      => true,
					'message' => __( 'Basics saved.', 'xciv-social' ),
					'profile' => self::get( $user_id ),
				)
			);
		}

		if ( 'story' === $action ) {
			update_user_meta( $user_id, self::META['about'], sanitize_textarea_field( (string) $request->get_param( 'about' ) ) );
			update_user_meta( $user_id, self::META['bring'], sanitize_textarea_field( (string) $request->get_param( 'bring' ) ) );
			update_user_meta( $user_id, self::META['seek'], sanitize_textarea_field( (string) $request->get_param( 'seek' ) ) );
			update_user_meta( $user_id, self::META['markets'], sanitize_text_field( (string) $request->get_param( 'markets' ) ) );
			update_user_meta( $user_id, self::META['languages'], sanitize_text_field( (string) $request->get_param( 'languages' ) ) );
			return rest_ensure_response(
				array(
					'ok'      => true,
					'message' => __( 'Story saved.', 'xciv-social' ),
					'profile' => self::get( $user_id ),
				)
			);
		}

		if ( 'visibility' === $action ) {
			foreach ( array( 'show_in_directory', 'allow_messages', 'show_events' ) as $key ) {
				$on = filter_var( $request->get_param( $key ), FILTER_VALIDATE_BOOLEAN );
				update_user_meta( $user_id, self::META[ $key ], $on ? '1' : '0' );
			}
			return rest_ensure_response(
				array(
					'ok'      => true,
					'message' => __( 'Visibility saved.', 'xciv-social' ),
					'profile' => self::get( $user_id ),
				)
			);
		}

		return new \WP_Error( 'xciv_action', __( 'Unknown profile action.', 'xciv-social' ), array( 'status' => 400 ) );
	}
}
