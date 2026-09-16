<?php
/**
 * Contact form endpoint.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the contact route.
 */
function rich_bytes_register_contact_route() {
	register_rest_route(
		'rich-bytes/v1',
		'/contact',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'rich_bytes_handle_contact_request',
			'permission_callback' => '__return_true',
			'args'                => [
				'name'         => [
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'email'        => [
					'required'          => true,
					'type'              => 'string',
					'format'            => 'email',
					'sanitize_callback' => 'sanitize_email',
				],
				'project_type' => [
					'required'          => false,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_key',
				],
				'message'      => [
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_textarea_field',
				],
				'website'      => [
					'required'          => false,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
			],
		]
	);
}

/**
 * Handle a REST contact submission.
 */
function rich_bytes_handle_contact_request( $request ) {
	$result = rich_bytes_process_contact(
		[
			'name'         => (string) $request->get_param( 'name' ),
			'email'        => (string) $request->get_param( 'email' ),
			'project_type' => (string) $request->get_param( 'project_type' ),
			'message'      => (string) $request->get_param( 'message' ),
			'website'      => (string) $request->get_param( 'website' ),
		]
	);

	if ( is_wp_error( $result ) ) {
		$status = ( 'rich_bytes_throttled' === $result->get_error_code() ) ? 429 : 400;

		return new WP_Error(
			$result->get_error_code(),
			$result->get_error_message(),
			[
				'status' => $status,
				'fields' => (array) $result->get_error_data(),
			]
		);
	}

	return new WP_REST_Response(
		[
			'sent'    => true,
			'message' => __( 'Message sent. I reply within a day.', 'rich-bytes' ),
		],
		200
	);
}

/**
 * Validate, throttle and mail one contact submission.
 */
function rich_bytes_process_contact( $input ) {
	if ( '' !== trim( $input['website'] ) ) {
		return new WP_Error(
			'rich_bytes_rejected',
			__( 'The message could not be sent.', 'rich-bytes' ),
			[]
		);
	}

	$errors = [];

	if ( '' === trim( $input['name'] ) ) {
		$errors['name'] = __( 'Please add your name.', 'rich-bytes' );
	}

	if ( ! is_email( $input['email'] ) ) {
		$errors['email'] = __( 'Please add a valid email address.', 'rich-bytes' );
	}

	if ( '' === trim( $input['message'] ) ) {
		$errors['message'] = __( 'Please add a message.', 'rich-bytes' );
	}

	$types = rich_bytes_contact_project_types();

	if ( '' !== $input['project_type'] && ! isset( $types[ $input['project_type'] ] ) ) {
		$errors['project_type'] = __( 'Please pick a project type from the list.', 'rich-bytes' );
	}

	if ( ! empty( $errors ) ) {
		return new WP_Error(
			'rich_bytes_invalid',
			__( 'Please check the highlighted fields.', 'rich-bytes' ),
			$errors
		);
	}

	$throttle_key = 'rich_bytes_contact_' . md5( rich_bytes_client_ip() );

	if ( rich_bytes_throttle_active( $throttle_key ) ) {
		return new WP_Error(
			'rich_bytes_throttled',
			__( 'One message per minute, please. Try again shortly.', 'rich-bytes' ),
			[]
		);
	}

	$type_label = isset( $types[ $input['project_type'] ] )
		? $types[ $input['project_type'] ]
		: __( 'Not specified', 'rich-bytes' );

	$subject = sprintf(
		__( '[%1$s] New message from %2$s', 'rich-bytes' ),
		wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
		$input['name']
	);

	$body = sprintf(
		__( "Name: %1\$s\nEmail: %2\$s\nProject type: %3\$s\n\n%4\$s", 'rich-bytes' ),
		$input['name'],
		$input['email'],
		$type_label,
		$input['message']
	);

	$headers = [
		'Reply-To: ' . $input['name'] . ' <' . $input['email'] . '>',
	];

	/**
	 * Filters the address contact messages are delivered to.
	 */
	$recipient = apply_filters( 'rich_bytes_contact_recipient', get_option( 'admin_email' ) );

	$sent = wp_mail( $recipient, $subject, $body, $headers );

	if ( ! $sent ) {
		return new WP_Error(
			'rich_bytes_mail_failed',
			__( 'The message could not be sent. Please email directly instead.', 'rich-bytes' ),
			[]
		);
	}

	rich_bytes_throttle_start( $throttle_key );

	return true;
}

/**
 * Whether the given throttle key is still holding.
 */
function rich_bytes_throttle_active( $key ) {
	if ( wp_using_ext_object_cache() ) {
		return false !== wp_cache_get( $key, 'rich_bytes_throttle' );
	}

	return false !== get_transient( $key );
}

/**
 * Start the throttle window for a key.
 */
function rich_bytes_throttle_start( $key ) {
	if ( wp_using_ext_object_cache() ) {
		wp_cache_set( $key, time(), 'rich_bytes_throttle', MINUTE_IN_SECONDS );

		return;
	}

	set_transient( $key, time(), MINUTE_IN_SECONDS );
}

/**
 * Best-effort client IP for throttling.
 */
function rich_bytes_client_ip() {
	if ( empty( $_SERVER['REMOTE_ADDR'] ) ) {
		return 'unknown';
	}

	$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );

	return rest_is_ip_address( $ip ) ? $ip : 'unknown';
}

/**
 * Handle the no-JavaScript form post.
 */
function rich_bytes_handle_contact_fallback() {
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
		return;
	}

	if ( ! isset( $_POST['rich_bytes_contact_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['rich_bytes_contact_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'rich_bytes_contact' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'rich-bytes' ) );
	}

	$result = rich_bytes_process_contact(
		[
			'name'         => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
			'email'        => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
			'project_type' => isset( $_POST['project_type'] ) ? sanitize_key( wp_unslash( $_POST['project_type'] ) ) : '',
			'message'      => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
			'website'      => isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '',
		]
	);

	$redirect = add_query_arg(
		'rich-bytes-contact',
		is_wp_error( $result ) ? 'error' : 'sent',
		wp_get_referer() ? wp_get_referer() : home_url( '/' )
	);

	wp_safe_redirect( $redirect );
	exit;
}

/**
 * Status of the most recent no-JavaScript submission, read from the URL.
 */
function rich_bytes_contact_fallback_status() {
	if ( empty( $_GET['rich-bytes-contact'] ) ) {
		return '';
	}

	$status = sanitize_key( wp_unslash( $_GET['rich-bytes-contact'] ) );

	return in_array( $status, [ 'sent', 'error' ], true ) ? $status : '';
}
