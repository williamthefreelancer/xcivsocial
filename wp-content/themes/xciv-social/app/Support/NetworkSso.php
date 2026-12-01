<?php
/**
 * XCIV network SSO — consume partner tokens and issue handoffs to Club Circuit.
 *
 * Shared secret: prefer SNFCC_XCIV_SSO_SECRET in wp-config, else AUTH_KEY.
 *
 * @package XCIV_Social
 */

declare(strict_types=1);

namespace XCIV\Theme\Support;

final class NetworkSso {

	private const AUDIENCE      = 'xcivsocial';
	private const REWRITE_VER   = '1.1.0';
	private const NONCE_OPTION  = 'xciv_sso_used_nonces';
	private const SOURCE_META   = '_xciv_sso_source';
	private const EXTERNAL_META = '_xciv_sso_external_sub';

	/**
	 * Partner audiences Social can issue tokens for.
	 *
	 * @return array<string, array{label:string,consume_url:string}>
	 */
	private static function partners(): array {
		$partners = array(
			'snf-club-circuit' => array(
				'label'       => __( 'Club Circuit', 'xciv-social' ),
				'consume_url' => 'https://www.thesuperninetyfoureventscompany.com/sso/consume/',
			),
			'clubcircuit'      => array(
				'label'       => __( 'Club Circuit', 'xciv-social' ),
				'consume_url' => 'https://www.thesuperninetyfoureventscompany.com/sso/consume/',
			),
		);

		/**
		 * Filter outbound SSO partner audiences.
		 *
		 * @param array<string, array{label:string,consume_url:string}> $partners Partners.
		 */
		return apply_filters( 'xciv_sso_partners', $partners );
	}

	public static function init(): void {
		add_action( 'init', array( self::class, 'register_rewrite' ) );
		add_action( 'init', array( self::class, 'maybe_flush_rewrites' ), 99 );
		add_filter( 'query_vars', array( self::class, 'query_vars' ) );
		add_action( 'template_redirect', array( self::class, 'maybe_consume' ), 1 );
		add_action( 'template_redirect', array( self::class, 'maybe_handoff' ), 1 );
	}

	public static function register_rewrite(): void {
		add_rewrite_rule( '^sso/consume/?$', 'index.php?xciv_sso_consume=1', 'top' );
		add_rewrite_rule( '^sso/handoff/?$', 'index.php?xciv_sso_handoff=1', 'top' );
	}

	public static function maybe_flush_rewrites(): void {
		if ( get_option( 'xciv_sso_rewrite_flushed' ) === self::REWRITE_VER ) {
			return;
		}
		flush_rewrite_rules( false );
		update_option( 'xciv_sso_rewrite_flushed', self::REWRITE_VER, false );
	}

	/**
	 * @param array<int, string> $vars Query vars.
	 * @return array<int, string>
	 */
	public static function query_vars( array $vars ): array {
		$vars[] = 'xciv_sso_consume';
		$vars[] = 'xciv_sso_handoff';
		return $vars;
	}

	public static function maybe_consume(): void {
		$flag = get_query_var( 'xciv_sso_consume' );
		$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
		$is_path = is_string( $path ) && (bool) preg_match( '#/sso/consume/?$#', $path );

		if ( ! $flag && ! $is_path ) {
			return;
		}

		$token = isset( $_GET['token'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['token'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$token = rawurldecode( $token );

		$result = self::consume_token( $token );
		if ( is_wp_error( $result ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'xciv_sso' => 'error',
						'reason'   => $result->get_error_code(),
					),
					wp_login_url( home_url( '/dashboard/' ) )
				)
			);
			exit;
		}

		wp_safe_redirect( home_url( '/dashboard/' ) );
		exit;
	}

	/**
	 * Issue a signed handoff token to a partner site for the logged-in Social user.
	 */
	public static function maybe_handoff(): void {
		$flag = get_query_var( 'xciv_sso_handoff' );
		$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
		$is_path = is_string( $path ) && (bool) preg_match( '#/sso/handoff/?$#', $path );

		if ( ! $flag && ! $is_path ) {
			return;
		}

		$aud = isset( $_GET['aud'] ) ? sanitize_key( wp_unslash( (string) $_GET['aud'] ) ) : 'snf-club-circuit'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$partners = self::partners();
		if ( ! isset( $partners[ $aud ] ) ) {
			wp_safe_redirect( home_url( '/dashboard/' ) );
			exit;
		}

		$requested = isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( (string) $_GET['redirect_to'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$consume   = $partners[ $aud ]['consume_url'];
		if ( $requested && self::is_allowed_partner_redirect( $requested, $aud ) ) {
			$consume = $requested;
		}

		if ( ! is_user_logged_in() ) {
			$handoff = add_query_arg(
				array(
					'aud'         => $aud,
					'redirect_to' => $consume,
				),
				home_url( '/sso/handoff/' )
			);
			wp_safe_redirect( wp_login_url( $handoff ) );
			exit;
		}

		$user  = wp_get_current_user();
		$token = self::create_token( $user, $aud );
		if ( is_wp_error( $token ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'xciv_sso' => 'error',
						'reason'   => $token->get_error_code(),
					),
					home_url( '/dashboard/' )
				)
			);
			exit;
		}

		$target = add_query_arg(
			array(
				'token'  => $token,
				'source' => 'xcivsocial',
			),
			$consume
		);

		wp_safe_redirect( $target );
		exit;
	}

	/**
	 * @return true|\WP_Error
	 */
	public static function consume_token( string $token ) {
		$payload = self::verify_token( $token );
		if ( is_wp_error( $payload ) ) {
			return $payload;
		}

		$email = sanitize_email( (string) ( $payload['email'] ?? '' ) );
		$name  = sanitize_text_field( (string) ( $payload['name'] ?? '' ) );
		$sub   = sanitize_text_field( (string) ( $payload['sub'] ?? '' ) );
		$iss   = sanitize_key( (string) ( $payload['iss'] ?? '' ) );

		if ( ! is_email( $email ) ) {
			return new \WP_Error( 'xciv_sso_email', __( 'SSO token is missing a valid email.', 'xciv-social' ) );
		}

		$user = get_user_by( 'email', $email );
		if ( ! $user ) {
			$user = self::create_user( $email, $name );
			if ( is_wp_error( $user ) ) {
				return $user;
			}
		}

		update_user_meta( $user->ID, self::SOURCE_META, $iss ?: 'snf-club-circuit' );
		if ( $sub !== '' ) {
			update_user_meta( $user->ID, self::EXTERNAL_META, $sub );
		}

		if ( ! in_array( 'xciv_member', (array) $user->roles, true )
			&& ! user_can( $user, 'manage_options' )
			&& ! in_array( 'administrator', (array) $user->roles, true )
		) {
			$user->set_role( 'xciv_member' );
		}

		wp_set_current_user( $user->ID );
		wp_set_auth_cookie( $user->ID, true );
		do_action( 'wp_login', $user->user_login, $user );

		return true;
	}

	/**
	 * Create a short-lived signed handoff token for a partner audience.
	 *
	 * @return string|\WP_Error
	 */
	public static function create_token( \WP_User $user, string $audience ) {
		$partners = self::partners();
		if ( ! isset( $partners[ $audience ] ) ) {
			return new \WP_Error( 'xciv_sso_aud', __( 'Unknown SSO audience.', 'xciv-social' ) );
		}
		if ( ! is_email( $user->user_email ) ) {
			return new \WP_Error( 'xciv_sso_email', __( 'User is missing a valid email for SSO.', 'xciv-social' ) );
		}

		$payload = array(
			'iss'   => self::AUDIENCE,
			'aud'   => $audience,
			'sub'   => (string) $user->ID,
			'email' => $user->user_email,
			'name'  => $user->display_name,
			'iat'   => time(),
			'exp'   => time() + 5 * MINUTE_IN_SECONDS,
			'nonce' => wp_generate_password( 16, false, false ),
		);

		$body = wp_json_encode( $payload );
		if ( ! is_string( $body ) || $body === '' ) {
			return new \WP_Error( 'xciv_sso_encode', __( 'Unable to encode SSO token.', 'xciv-social' ) );
		}

		$sig = hash_hmac( 'sha256', $body, self::secret() );
		return self::b64url_encode( $body ) . '.' . $sig;
	}

	/**
	 * @return array<string, mixed>|\WP_Error
	 */
	public static function verify_token( string $token ) {
		$token = trim( $token );
		if ( $token === '' || ! str_contains( $token, '.' ) ) {
			return new \WP_Error( 'xciv_sso_missing', __( 'SSO token is missing.', 'xciv-social' ) );
		}

		[ $body_b64, $sig ] = array_pad( explode( '.', $token, 2 ), 2, '' );
		if ( $body_b64 === '' || $sig === '' ) {
			return new \WP_Error( 'xciv_sso_format', __( 'SSO token is malformed.', 'xciv-social' ) );
		}

		$body = self::b64url_decode( $body_b64 );
		if ( $body === null || $body === '' ) {
			return new \WP_Error( 'xciv_sso_payload', __( 'SSO token payload could not be decoded.', 'xciv-social' ) );
		}

		$expected = hash_hmac( 'sha256', $body, self::secret() );
		if ( ! hash_equals( $expected, $sig ) ) {
			return new \WP_Error( 'xciv_sso_sig', __( 'SSO token signature is invalid.', 'xciv-social' ) );
		}

		$payload = json_decode( $body, true );
		if ( ! is_array( $payload ) ) {
			return new \WP_Error( 'xciv_sso_json', __( 'SSO token payload is invalid.', 'xciv-social' ) );
		}

		$aud = (string) ( $payload['aud'] ?? '' );
		if ( $aud !== self::AUDIENCE ) {
			return new \WP_Error( 'xciv_sso_aud', __( 'SSO token is for a different site.', 'xciv-social' ) );
		}

		$exp = (int) ( $payload['exp'] ?? 0 );
		if ( $exp < time() ) {
			return new \WP_Error( 'xciv_sso_expired', __( 'SSO token has expired.', 'xciv-social' ) );
		}

		$nonce = sanitize_text_field( (string) ( $payload['nonce'] ?? '' ) );
		if ( $nonce === '' ) {
			return new \WP_Error( 'xciv_sso_nonce', __( 'SSO token nonce is missing.', 'xciv-social' ) );
		}
		if ( self::nonce_was_used( $nonce ) ) {
			return new \WP_Error( 'xciv_sso_replay', __( 'SSO token was already used.', 'xciv-social' ) );
		}
		self::mark_nonce_used( $nonce, $exp );

		return $payload;
	}

	/**
	 * @return \WP_User|\WP_Error
	 */
	private static function create_user( string $email, string $name ) {
		$login = sanitize_user( current( explode( '@', $email ) ), true );
		if ( $login === '' ) {
			$login = 'xciv';
		}
		$base = $login;
		$n    = 1;
		while ( username_exists( $login ) ) {
			$login = $base . $n;
			++$n;
		}

		$user_id = wp_create_user( $login, wp_generate_password( 24, true, true ), $email );
		if ( is_wp_error( $user_id ) ) {
			return $user_id;
		}

		$display = $name !== '' ? $name : $login;
		wp_update_user(
			array(
				'ID'           => $user_id,
				'display_name' => $display,
				'nickname'     => $display,
			)
		);

		$user = get_user_by( 'id', $user_id );
		return $user instanceof \WP_User ? $user : new \WP_Error( 'xciv_sso_user', __( 'Unable to create SSO user.', 'xciv-social' ) );
	}

	private static function is_allowed_partner_redirect( string $url, string $audience ): bool {
		$host = wp_parse_url( $url, PHP_URL_HOST );
		$path = (string) wp_parse_url( $url, PHP_URL_PATH );
		if ( ! is_string( $host ) || $host === '' ) {
			return false;
		}

		$allowed_hosts = array(
			'www.thesuperninetyfoureventscompany.com',
			'thesuperninetyfoureventscompany.com',
		);

		/**
		 * Filter allowed redirect hosts for outbound SSO.
		 *
		 * @param string[] $allowed_hosts Hosts.
		 * @param string   $audience      Audience id.
		 */
		$allowed_hosts = apply_filters( 'xciv_sso_allowed_redirect_hosts', $allowed_hosts, $audience );

		if ( ! in_array( strtolower( $host ), array_map( 'strtolower', $allowed_hosts ), true ) ) {
			return false;
		}

		return (bool) preg_match( '#/sso/consume/?$#', $path );
	}

	private static function secret(): string {
		if ( defined( 'SNFCC_XCIV_SSO_SECRET' ) && SNFCC_XCIV_SSO_SECRET ) {
			return (string) SNFCC_XCIV_SSO_SECRET;
		}
		$env = getenv( 'SNFCC_XCIV_SSO_SECRET' );
		if ( is_string( $env ) && $env !== '' ) {
			return $env;
		}
		if ( defined( 'AUTH_KEY' ) && AUTH_KEY ) {
			return (string) AUTH_KEY;
		}
		return wp_salt( 'auth' );
	}

	private static function b64url_encode( string $data ): string {
		return rtrim( strtr( base64_encode( $data ), '+/', '-_' ), '=' );
	}

	private static function b64url_decode( string $data ): ?string {
		$remainder = strlen( $data ) % 4;
		if ( $remainder > 0 ) {
			$data .= str_repeat( '=', 4 - $remainder );
		}
		$decoded = base64_decode( strtr( $data, '-_', '+/' ), true );
		return false === $decoded ? null : $decoded;
	}

	private static function nonce_was_used( string $nonce ): bool {
		$used = get_option( self::NONCE_OPTION, array() );
		if ( ! is_array( $used ) ) {
			return false;
		}
		$exp = isset( $used[ $nonce ] ) ? (int) $used[ $nonce ] : 0;
		return $exp >= time();
	}

	private static function mark_nonce_used( string $nonce, int $exp ): void {
		$used = get_option( self::NONCE_OPTION, array() );
		if ( ! is_array( $used ) ) {
			$used = array();
		}
		$now = time();
		foreach ( $used as $key => $until ) {
			if ( (int) $until < $now ) {
				unset( $used[ $key ] );
			}
		}
		$used[ $nonce ] = max( $exp, $now + 5 * MINUTE_IN_SECONDS );
		update_option( self::NONCE_OPTION, $used, false );
	}
}
