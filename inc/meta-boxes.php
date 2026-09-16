<?php
/**
 * Post meta: registration, meta boxes and saving.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta keys handled by this file, mapped to their sanitiser.
 */
function rich_bytes_meta_keys() {
	return [
		'_rich_bytes_color'            => 'sanitize_hex_color',
		'_rich_bytes_stack'            => 'sanitize_textarea_field',
		'_rich_bytes_footprint'        => 'sanitize_textarea_field',
		'_rich_bytes_built'            => 'sanitize_textarea_field',
		'_rich_bytes_live_url'         => 'esc_url_raw',
		'_rich_bytes_live_label'       => 'sanitize_text_field',
		'_rich_bytes_repo_url'         => 'esc_url_raw',
		'_rich_bytes_repo_label'       => 'sanitize_text_field',
		'_rich_bytes_download_version' => 'sanitize_text_field',
		'_rich_bytes_download_note'    => 'sanitize_text_field',
	];
}

/**
 * Register every meta key so revisions
 */
function rich_bytes_register_post_meta() {
	foreach ( rich_bytes_meta_keys() as $key => $sanitizer ) {
		register_post_meta(
			'post',
			$key,
			[
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'sanitize_callback' => $sanitizer,
				'show_in_rest'      => false,
				'auth_callback'     => 'rich_bytes_meta_auth',
			]
		);
	}

	register_post_meta(
		'post',
		'_rich_bytes_download_file',
		[
			'type'              => 'integer',
			'single'            => true,
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'show_in_rest'      => false,
			'auth_callback'     => 'rich_bytes_meta_auth',
		]
	);

	register_post_meta(
		'post',
		'_rich_bytes_features',
		[
			'type'              => 'array',
			'single'            => true,
			'default'           => [],
			'sanitize_callback' => 'rich_bytes_sanitize_features',
			'show_in_rest'      => false,
			'auth_callback'     => 'rich_bytes_meta_auth',
		]
	);
}

/**
 * Capability check for editing this theme's meta.
 */
function rich_bytes_meta_auth( $allowed, $meta_key, $post_id ) {
	unset( $allowed, $meta_key );

	return current_user_can( 'edit_post', $post_id );
}

/**
 * Sanitise the repeatable feature rows.
 */
function rich_bytes_sanitize_features( $rows ) {
	if ( ! is_array( $rows ) ) {
		return [];
	}

	$clean = [];

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$title = isset( $row['title'] ) ? sanitize_text_field( $row['title'] ) : '';

		if ( '' === trim( $title ) ) {
			continue;
		}

		$clean[] = [
			'title'       => $title,
			'description' => isset( $row['description'] ) ? sanitize_text_field( $row['description'] ) : '',
		];
	}

	return $clean;
}

/**
 * Register the post editor meta boxes.
 */
function rich_bytes_register_meta_boxes() {
	add_meta_box(
		'rich-bytes-details',
		esc_html__( 'App Details', 'rich-bytes' ),
		'rich_bytes_render_details_box',
		'post',
		'normal',
		'high'
	);

	add_meta_box(
		'rich-bytes-links',
		esc_html__( 'Links', 'rich-bytes' ),
		'rich_bytes_render_links_box',
		'post',
		'normal',
		'default'
	);

	add_meta_box(
		'rich-bytes-features',
		esc_html__( 'Features', 'rich-bytes' ),
		'rich_bytes_render_features_box',
		'post',
		'normal',
		'default'
	);

	add_meta_box(
		'rich-bytes-download',
		esc_html__( 'Download File', 'rich-bytes' ),
		'rich_bytes_render_download_box',
		'post',
		'side',
		'default'
	);
}

/**
 * Print the shared nonce field, once per editor screen.
 */
function rich_bytes_meta_nonce_field() {
	static $printed = false;

	if ( $printed ) {
		return;
	}

	wp_nonce_field( 'rich_bytes_save_meta', 'rich_bytes_meta_nonce' );
	$printed = true;
}

/**
 * Render a labelled text input.
 */
function rich_bytes_render_text_field( $key, $label, $value, $description = '', $type = 'text' ) {
	$field_id = str_replace( '_', '-', ltrim( $key, '_' ) );
	?>
	<p class="rich-bytes-field">
		<label for="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_html( $label ); ?></label>
		<input
			type="<?php echo esc_attr( $type ); ?>"
			id="<?php echo esc_attr( $field_id ); ?>"
			name="<?php echo esc_attr( $key ); ?>"
			value="<?php echo esc_attr( $value ); ?>"
			class="widefat"
		/>
		<?php if ( '' !== $description ) : ?>
			<span class="description"><?php echo esc_html( $description ); ?></span>
		<?php endif; ?>
	</p>
	<?php
}

/**
 * Render a labelled textarea.
 */
function rich_bytes_render_textarea_field( $key, $label, $value, $description = '' ) {
	$field_id = str_replace( '_', '-', ltrim( $key, '_' ) );
	?>
	<p class="rich-bytes-field">
		<label for="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_html( $label ); ?></label>
		<textarea
			id="<?php echo esc_attr( $field_id ); ?>"
			name="<?php echo esc_attr( $key ); ?>"
			rows="2"
			class="widefat"
		><?php echo esc_textarea( $value ); ?></textarea>
		<?php if ( '' !== $description ) : ?>
			<span class="description"><?php echo esc_html( $description ); ?></span>
		<?php endif; ?>
	</p>
	<?php
}

/**
 * Render the App Details meta box.
 */
function rich_bytes_render_details_box( $post ) {
	rich_bytes_meta_nonce_field();

	$color = (string) get_post_meta( $post->ID, '_rich_bytes_color', true );
	?>
	<div class="rich-bytes-field">
		<label for="rich-bytes-color"><?php esc_html_e( 'Swatch colour', 'rich-bytes' ); ?></label>
		<div class="rich-bytes-swatches" role="group" aria-label="<?php esc_attr_e( 'Palette swatches', 'rich-bytes' ); ?>">
			<?php foreach ( rich_bytes_swatches() as $swatch ) : ?>
				<button
					type="button"
					class="rich-bytes-swatch"
					style="background: <?php echo esc_attr( $swatch ); ?>"
					data-color="<?php echo esc_attr( $swatch ); ?>"
					aria-pressed="<?php echo esc_attr( strtolower( $color ) === strtolower( $swatch ) ? 'true' : 'false' ); ?>"
				>
					<span class="screen-reader-text"><?php echo esc_html( $swatch ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>
		<input
			type="color"
			id="rich-bytes-color"
			name="_rich_bytes_color"
			value="<?php echo esc_attr( '' !== $color ? $color : '#FFE45E' ); ?>"
		/>
		<span class="description"><?php esc_html_e( 'Colours the paper card header, the modal chrome and the feature badges. Defaults to a palette colour when left untouched.', 'rich-bytes' ); ?></span>
	</div>

	<div class="rich-bytes-grid">
		<div>
			<?php
			rich_bytes_render_textarea_field(
				'_rich_bytes_stack',
				__( 'Stack', 'rich-bytes' ),
				(string) get_post_meta( $post->ID, '_rich_bytes_stack', true ),
				__( 'One item per line, e.g. "Vanilla JS" then "Canvas + Workers".', 'rich-bytes' )
			);
			?>
		</div>
		<div>
			<?php
			rich_bytes_render_textarea_field(
				'_rich_bytes_footprint',
				__( 'Footprint', 'rich-bytes' ),
				(string) get_post_meta( $post->ID, '_rich_bytes_footprint', true ),
				__( 'e.g. "8.4kb gzipped" then "60fps".', 'rich-bytes' )
			);
			?>
		</div>
		<div>
			<?php
			rich_bytes_render_textarea_field(
				'_rich_bytes_built',
				__( 'Built', 'rich-bytes' ),
				(string) get_post_meta( $post->ID, '_rich_bytes_built', true ),
				__( 'e.g. "3 days in" then "Mar 2025".', 'rich-bytes' )
			);
			?>
		</div>
	</div>

	<p class="description">
		<?php esc_html_e( 'The browser panel on the single post shows this post’s featured image as the app screenshot. Set one under Featured image.', 'rich-bytes' ); ?>
	</p>
	<?php
}

/**
 * Render the Links meta box.
 */
function rich_bytes_render_links_box( $post ) {
	rich_bytes_meta_nonce_field();
	?>
	<div class="rich-bytes-grid">
		<div>
			<?php
			rich_bytes_render_text_field(
				'_rich_bytes_live_url',
				__( 'Run live URL', 'rich-bytes' ),
				(string) get_post_meta( $post->ID, '_rich_bytes_live_url', true ),
				'',
				'url'
			);
			rich_bytes_render_text_field(
				'_rich_bytes_live_label',
				__( 'Run live button text', 'rich-bytes' ),
				(string) get_post_meta( $post->ID, '_rich_bytes_live_label', true ),
				__( 'Defaults to "Run Live ↗".', 'rich-bytes' )
			);
			?>
		</div>
		<div>
			<?php
			rich_bytes_render_text_field(
				'_rich_bytes_repo_url',
				__( 'Repository URL', 'rich-bytes' ),
				(string) get_post_meta( $post->ID, '_rich_bytes_repo_url', true ),
				'',
				'url'
			);
			rich_bytes_render_text_field(
				'_rich_bytes_repo_label',
				__( 'Repository button text', 'rich-bytes' ),
				(string) get_post_meta( $post->ID, '_rich_bytes_repo_label', true ),
				__( 'Defaults to "GitHub".', 'rich-bytes' )
			);
			?>
		</div>
	</div>
	<?php
}

/**
 * Render the repeatable Features meta box.
 */
function rich_bytes_render_features_box( $post ) {
	rich_bytes_meta_nonce_field();

	$rows = rich_bytes_get_features( $post->ID );
	?>
	<div id="rich-bytes-features" data-next-index="<?php echo esc_attr( (string) count( $rows ) ); ?>">
		<div class="rich-bytes-rows">
			<?php foreach ( $rows as $index => $row ) : ?>
				<?php rich_bytes_render_feature_row( $index, $row['title'], $row['description'] ); ?>
			<?php endforeach; ?>
		</div>

		<template id="rich-bytes-feature-template">
			<?php rich_bytes_render_feature_row( '__index__', '', '' ); ?>
		</template>

		<button type="button" class="button button-secondary" data-rich-bytes-add-row>
			<?php esc_html_e( 'Add feature', 'rich-bytes' ); ?>
		</button>
		<p class="description">
			<?php esc_html_e( 'Rows appear in order under the app description on the single post, numbered automatically.', 'rich-bytes' ); ?>
		</p>
	</div>
	<?php
}

/**
 * Render one feature row.
 */
function rich_bytes_render_feature_row( $index, $title, $description ) {
	$name_base = '_rich_bytes_features[' . $index . ']';
	$field_id  = 'rich-bytes-feature-' . $index;
	?>
	<div class="rich-bytes-row" data-rich-bytes-row>
		<div class="rich-bytes-row-head">
			<span class="rich-bytes-row-index" data-rich-bytes-row-number><?php esc_html_e( 'Feature', 'rich-bytes' ); ?></span>
			<button type="button" class="button-link delete" data-rich-bytes-remove-row>
				<?php esc_html_e( 'Remove', 'rich-bytes' ); ?>
			</button>
		</div>
		<p class="rich-bytes-field">
			<label for="<?php echo esc_attr( $field_id . '-title' ); ?>"><?php esc_html_e( 'Title', 'rich-bytes' ); ?></label>
			<input
				type="text"
				id="<?php echo esc_attr( $field_id . '-title' ); ?>"
				name="<?php echo esc_attr( $name_base . '[title]' ); ?>"
				value="<?php echo esc_attr( $title ); ?>"
				class="widefat"
			/>
		</p>
		<p class="rich-bytes-field">
			<label for="<?php echo esc_attr( $field_id . '-description' ); ?>"><?php esc_html_e( 'Description', 'rich-bytes' ); ?></label>
			<input
				type="text"
				id="<?php echo esc_attr( $field_id . '-description' ); ?>"
				name="<?php echo esc_attr( $name_base . '[description]' ); ?>"
				value="<?php echo esc_attr( $description ); ?>"
				class="widefat"
			/>
		</p>
	</div>
	<?php
}

/**
 * Render the Download File meta box.
 */
function rich_bytes_render_download_box( $post ) {
	rich_bytes_meta_nonce_field();

	$attachment_id = rich_bytes_get_download_id( $post->ID );
	$file_name     = $attachment_id ? basename( (string) get_attached_file( $attachment_id ) ) : '';
	$file_size     = $attachment_id ? rich_bytes_format_bytes( rich_bytes_get_attachment_bytes( $attachment_id ) ) : '';
	?>
	<div class="rich-bytes-field" id="rich-bytes-download">
		<input
			type="hidden"
			id="rich-bytes-download-file"
			name="_rich_bytes_download_file"
			value="<?php echo esc_attr( (string) $attachment_id ); ?>"
		/>
		<div class="rich-bytes-file">
			<button type="button" class="button" data-rich-bytes-select-file>
				<?php esc_html_e( 'Select file', 'rich-bytes' ); ?>
			</button>
			<button
				type="button"
				class="button-link delete"
				data-rich-bytes-clear-file
				<?php disabled( 0, $attachment_id ); ?>
			>
				<?php esc_html_e( 'Remove', 'rich-bytes' ); ?>
			</button>
		</div>
		<p class="rich-bytes-file-name" data-rich-bytes-file-name>
			<?php if ( '' !== $file_name ) : ?>
				<?php
				printf(
					esc_html__( '%1$s (%2$s)', 'rich-bytes' ),
					esc_html( $file_name ),
					esc_html( $file_size )
				);
				?>
			<?php else : ?>
				<?php esc_html_e( 'No file selected.', 'rich-bytes' ); ?>
			<?php endif; ?>
		</p>
		<p class="description">
			<?php esc_html_e( 'Posts with a file here appear on any page using the Downloads template, titled from the post.', 'rich-bytes' ); ?>
		</p>
	</div>

	<?php
	rich_bytes_render_text_field(
		'_rich_bytes_download_version',
		__( 'Version chip', 'rich-bytes' ),
		(string) get_post_meta( $post->ID, '_rich_bytes_download_version', true ),
		__( 'e.g. "v1.2". Optional.', 'rich-bytes' )
	);

	rich_bytes_render_text_field(
		'_rich_bytes_download_note',
		__( 'Badge text', 'rich-bytes' ),
		(string) get_post_meta( $post->ID, '_rich_bytes_download_note', true ),
		__( 'Shown beside the download button, e.g. "MIT" or "2.1k ★". Optional.', 'rich-bytes' )
	);
}

/**
 * Save every meta box field.
 */
function rich_bytes_save_meta_boxes( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! isset( $post->post_type ) || 'post' !== $post->post_type ) {
		return;
	}

	if ( ! isset( $_POST['rich_bytes_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['rich_bytes_meta_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'rich_bytes_save_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( rich_bytes_meta_keys() as $key => $sanitizer ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			delete_post_meta( $post_id, $key );

			continue;
		}

		$value = call_user_func( $sanitizer, wp_unslash( $_POST[ $key ] ) );

		if ( null === $value || '' === $value ) {
			delete_post_meta( $post_id, $key );

			continue;
		}

		update_post_meta( $post_id, $key, $value );
	}

	$attachment_id = isset( $_POST['_rich_bytes_download_file'] )
		? absint( wp_unslash( $_POST['_rich_bytes_download_file'] ) )
		: 0;

	if ( $attachment_id && 'attachment' === get_post_type( $attachment_id ) ) {
		update_post_meta( $post_id, '_rich_bytes_download_file', $attachment_id );
	} else {
		delete_post_meta( $post_id, '_rich_bytes_download_file' );
	}

	$features = isset( $_POST['_rich_bytes_features'] )
		? rich_bytes_sanitize_features( wp_unslash( $_POST['_rich_bytes_features'] ) )
		: [];

	if ( empty( $features ) ) {
		delete_post_meta( $post_id, '_rich_bytes_features' );
	} else {
		update_post_meta( $post_id, '_rich_bytes_features', $features );
	}
}
