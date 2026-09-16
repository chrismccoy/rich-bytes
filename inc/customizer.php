<?php
/**
 * Customizer settings.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register sections, settings and controls.
 */
function rich_bytes_customize_register( $wp_customize ) {
	$defaults = rich_bytes_customizer_defaults();

	$wp_customize->add_section(
		'rich_bytes_desk',
		[
			'title'       => esc_html__( 'Desk Behaviour', 'rich-bytes' ),
			'description' => esc_html__( 'How the paper cards behave on listing pages.', 'rich-bytes' ),
			'priority'    => 29,
		]
	);

	$wp_customize->add_setting(
		'rich_bytes_enable_modal',
		[
			'default'           => true,
			'sanitize_callback' => 'rich_bytes_sanitize_checkbox',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'rich_bytes_enable_modal',
		[
			'label'       => esc_html__( 'Quick-look modal', 'rich-bytes' ),
			'description' => esc_html__( 'On: clicking a card opens a preview dialog, and its View button goes to the post. Off: the card and its ↗ badge link straight to the post.', 'rich-bytes' ),
			'section'     => 'rich_bytes_desk',
			'type'        => 'checkbox',
		]
	);

	$wp_customize->add_setting(
		'rich_bytes_modal_trigger',
		[
			'default'           => 'arrow',
			'sanitize_callback' => 'rich_bytes_sanitize_modal_trigger',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'rich_bytes_modal_trigger',
		[
			'label'           => esc_html__( 'What opens the modal', 'rich-bytes' ),
			'description'     => esc_html__( 'Clicking the card itself always opens it. This chooses whether the post title opens the modal too, or navigates to the post.', 'rich-bytes' ),
			'section'         => 'rich_bytes_desk',
			'type'            => 'radio',
			'choices'         => rich_bytes_modal_triggers(),
			'active_callback' => 'rich_bytes_modal_enabled',
		]
	);

	$wp_customize->add_section(
		'rich_bytes_hero',
		[
			'title'       => esc_html__( 'Home Hero', 'rich-bytes' ),
			'description' => esc_html__( 'The oversized heading, intro paragraph and pill links at the top of the posts listing.', 'rich-bytes' ),
			'priority'    => 30,
		]
	);

	$hero_text_controls = [
		'rich_bytes_hero_line_one'   => esc_html__( 'Heading line 1', 'rich-bytes' ),
		'rich_bytes_hero_line_two'   => esc_html__( 'Heading line 2 (italic)', 'rich-bytes' ),
		'rich_bytes_hero_line_three' => esc_html__( 'Heading line 3', 'rich-bytes' ),
	];

	foreach ( $hero_text_controls as $setting => $label ) {
		$wp_customize->add_setting(
			$setting,
			[
				'default'           => $defaults[ $setting ],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			]
		);

		$wp_customize->add_control(
			$setting,
			[
				'label'   => $label,
				'section' => 'rich_bytes_hero',
				'type'    => 'text',
			]
		);
	}

	$wp_customize->add_setting(
		'rich_bytes_hero_intro',
		[
			'default'           => $defaults['rich_bytes_hero_intro'],
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'rich_bytes_hero_intro',
		[
			'label'       => esc_html__( 'Intro paragraph', 'rich-bytes' ),
			'description' => esc_html__( 'Sits to the right of the heading. Basic inline HTML is allowed.', 'rich-bytes' ),
			'section'     => 'rich_bytes_hero',
			'type'        => 'textarea',
		]
	);

	$cta_labels = [
		'one'   => esc_html__( 'Pill 1', 'rich-bytes' ),
		'two'   => esc_html__( 'Pill 2', 'rich-bytes' ),
		'three' => esc_html__( 'Pill 3', 'rich-bytes' ),
	];

	foreach ( $cta_labels as $slot => $label ) {
		$label_setting = 'rich_bytes_hero_cta_' . $slot . '_label';
		$url_setting   = 'rich_bytes_hero_cta_' . $slot . '_url';

		$wp_customize->add_setting(
			$label_setting,
			[
				'default'           => $defaults[ $label_setting ],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			]
		);

		$wp_customize->add_control(
			$label_setting,
			[
				'label'       => sprintf( esc_html__( '%s text', 'rich-bytes' ), $label ),
				'description' => esc_html__( 'Leave this slot empty to fill it automatically from the busiest categories and tag.', 'rich-bytes' ),
				'section'     => 'rich_bytes_hero',
				'type'        => 'text',
			]
		);

		$wp_customize->add_setting(
			$url_setting,
			[
				'default'           => $defaults[ $url_setting ],
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			]
		);

		$wp_customize->add_control(
			$url_setting,
			[
				'label'       => sprintf( esc_html__( '%s link', 'rich-bytes' ), $label ),
				'description' => esc_html__( 'Both text and link are needed to override the automatic pill.', 'rich-bytes' ),
				'section'     => 'rich_bytes_hero',
				'type'        => 'url',
			]
		);
	}

	$wp_customize->add_section(
		'rich_bytes_contact',
		[
			'title'       => esc_html__( 'Contact Details', 'rich-bytes' ),
			'description' => esc_html__( 'The three rows beside the form on any page using the Contact template.', 'rich-bytes' ),
			'priority'    => 31,
		]
	);

	$contact_rows = [
		'one'   => esc_html__( 'Row 1', 'rich-bytes' ),
		'two'   => esc_html__( 'Row 2', 'rich-bytes' ),
		'three' => esc_html__( 'Row 3', 'rich-bytes' ),
	];

	foreach ( $contact_rows as $slot => $label ) {
		$label_setting = 'rich_bytes_contact_row_' . $slot . '_label';
		$value_setting = 'rich_bytes_contact_row_' . $slot . '_value';

		$wp_customize->add_setting(
			$label_setting,
			[
				'default'           => $defaults[ $label_setting ],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			]
		);

		$wp_customize->add_control(
			$label_setting,
			[
				'label'   => sprintf( esc_html__( '%s label', 'rich-bytes' ), $label ),
				'section' => 'rich_bytes_contact',
				'type'    => 'text',
			]
		);

		$wp_customize->add_setting(
			$value_setting,
			[
				'default'           => $defaults[ $value_setting ],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			]
		);

		$wp_customize->add_control(
			$value_setting,
			[
				'label'       => sprintf( esc_html__( '%s value', 'rich-bytes' ), $label ),
				'description' => esc_html__( 'The row is hidden unless both its label and value are filled in.', 'rich-bytes' ),
				'section'     => 'rich_bytes_contact',
				'type'        => 'text',
			]
		);
	}

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'rich_bytes_hero_intro',
			[
				'selector'        => '[data-rich-bytes-hero-intro]',
				'render_callback' => 'rich_bytes_render_hero_intro',
			]
		);
	}
}

/**
 * Selective refresh callback for the hero intro paragraph.
 */
function rich_bytes_render_hero_intro() {
	return wp_kses_post( rich_bytes_get_option( 'rich_bytes_hero_intro' ) );
}
