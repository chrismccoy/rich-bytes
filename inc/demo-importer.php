<?php
/**
 * Demo content importer.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Option key holding the IDs of everything the importer created.
 */
const RICH_BYTES_DEMO_OPTION = 'rich_bytes_demo_content';

/**
 * Add the Demo Content screen under Appearance.
 */
function rich_bytes_demo_menu() {
	add_theme_page(
		esc_html__( 'Demo Content', 'rich-bytes' ),
		esc_html__( 'Demo Content', 'rich-bytes' ),
		'manage_options',
		'rich-bytes-demo',
		'rich_bytes_demo_page'
	);
}

/**
 * Render the Demo Content screen.
 */
function rich_bytes_demo_page() {
	$record    = rich_bytes_demo_record();
	$installed = ! empty( $record['posts'] ) || ! empty( $record['pages'] );

	$notice = isset( $_GET['rich-bytes-demo'] ) ? sanitize_key( wp_unslash( $_GET['rich-bytes-demo'] ) ) : '';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Rich Bytes Demo Content', 'rich-bytes' ); ?></h1>

		<?php if ( 'imported' === $notice ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Demo content imported. Visit the site to see the desk populated.', 'rich-bytes' ); ?></p>
			</div>
		<?php elseif ( 'removed' === $notice ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Demo content removed.', 'rich-bytes' ); ?></p>
			</div>
		<?php endif; ?>

		<p>
			<?php esc_html_e( 'Creates twelve sample apps with every meta box filled, three pages, a primary menu and the Customizer settings, so the theme can be evaluated without writing content first.', 'rich-bytes' ); ?>
		</p>

		<h2><?php esc_html_e( 'What gets created', 'rich-bytes' ); ?></h2>
		<ul class="ul-disc">
			<li><?php esc_html_e( '12 posts: swatch colour, stack, footprint, built, live and repository links, three to four feature rows, a changelog section, a generated screenshot and a downloadable file.', 'rich-bytes' ); ?></li>
			<li><?php esc_html_e( '4 categories and 5 tags, assigned across the posts.', 'rich-bytes' ); ?></li>
			<li><?php esc_html_e( '3 pages: About, Contact and Downloads, each on the right template.', 'rich-bytes' ); ?></li>
			<li><?php esc_html_e( 'A “Rich Bytes Demo” menu assigned to the Primary Pills location.', 'rich-bytes' ); ?></li>
			<li><?php esc_html_e( 'Customizer values for the hero and the contact rows.', 'rich-bytes' ); ?></li>
		</ul>

		<?php if ( $installed ) : ?>
			<p><strong><?php esc_html_e( 'Demo content is currently installed.', 'rich-bytes' ); ?></strong></p>
		<?php endif; ?>

		<div style="display:flex; gap:12px; align-items:center; margin-top:16px;">
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="rich_bytes_import_demo" />
				<?php wp_nonce_field( 'rich_bytes_import_demo' ); ?>
				<button type="submit" class="button button-primary">
					<?php
					echo $installed
						? esc_html__( 'Import again', 'rich-bytes' )
						: esc_html__( 'Import demo content', 'rich-bytes' );
					?>
				</button>
			</form>

			<?php if ( $installed ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="rich_bytes_remove_demo" />
					<?php wp_nonce_field( 'rich_bytes_remove_demo' ); ?>
					<button type="submit" class="button button-secondary">
						<?php esc_html_e( 'Remove demo content', 'rich-bytes' ); ?>
					</button>
				</form>
			<?php endif; ?>
		</div>

		<p class="description" style="margin-top:12px;">
			<?php esc_html_e( 'Removing deletes only what the importer created, tracked by ID. Your own posts, pages, menus and settings are never touched.', 'rich-bytes' ); ?>
		</p>
	</div>
	<?php
}

/**
 * Read the record of imported content.
 */
function rich_bytes_demo_record() {
	$defaults = [
		'posts'       => [],
		'pages'       => [],
		'terms'       => [],
		'attachments' => [],
		'menus'       => [],
		'theme_mods'  => [],
	];

	$record = get_option( RICH_BYTES_DEMO_OPTION, [] );

	return wp_parse_args( is_array( $record ) ? $record : [], $defaults );
}

/**
 * Handle the import request.
 */
function rich_bytes_import_demo() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to import demo content.', 'rich-bytes' ) );
	}

	check_admin_referer( 'rich_bytes_import_demo' );

	$offset = isset( $_REQUEST['rich_bytes_offset'] ) ? absint( $_REQUEST['rich_bytes_offset'] ) : 0;

	$next = rich_bytes_demo_run_import( $offset, rich_bytes_demo_batch_size() );

	if ( $next > 0 ) {
		wp_safe_redirect(
			add_query_arg(
				[
					'action'            => 'rich_bytes_import_demo',
					'rich_bytes_offset' => $next,
					'_wpnonce'          => wp_create_nonce( 'rich_bytes_import_demo' ),
				],
				admin_url( 'admin-post.php' )
			)
		);
		exit;
	}

	wp_safe_redirect(
		add_query_arg(
			[
				'page'            => 'rich-bytes-demo',
				'rich-bytes-demo' => 'imported',
			],
			admin_url( 'themes.php' )
		)
	);
	exit;
}

/**
 * Handle the removal request.
 */
function rich_bytes_remove_demo() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to remove demo content.', 'rich-bytes' ) );
	}

	check_admin_referer( 'rich_bytes_remove_demo' );

	rich_bytes_demo_run_removal();

	wp_safe_redirect(
		add_query_arg(
			[
				'page'            => 'rich-bytes-demo',
				'rich-bytes-demo' => 'removed',
			],
			admin_url( 'themes.php' )
		)
	);
	exit;
}

/**
 * The twelve sample apps.
 */
function rich_bytes_demo_apps() {
	return [
		[
			'title'     => 'Flowtype',
			'excerpt'   => 'Typing that ripples like water. Verlet physics on a canvas.',
			'category'  => 'Visual',
			'tags'      => [ 'canvas', 'wasm' ],
			'color'     => '#FFE45E',
			'stack'     => "Vanilla JS\nCanvas + Workers",
			'footprint' => "8.4kb gzipped\n60fps",
			'built'     => "3 days in\nMar 2025",
			'version'   => 'v1.2',
			'note'      => 'MIT',
			'summary'   => 'Every glyph is a soft-body joint. Type fast and the line tightens; drag the cursor and the letters trail behind it like weed in a current.',
			'mechanics' => 'A Verlet integrator runs on an OffscreenCanvas inside a worker, so the main thread only ever paints. Constraint solving is capped at four iterations per frame, which is enough to look like cloth and cheap enough to hold sixty frames on a mid-range phone.',
			'notes'     => 'Nothing is stored server-side. The last document sits in localStorage and nowhere else.',
			'features'  => [
				[ 'Verlet physics letters', 'Drag is wind, fast typing is tension.' ],
				[ 'OffscreenCanvas worker', '60fps on mobile, the main thread only draws.' ],
				[ 'Local-first', 'No trackers, saved to localStorage.' ],
				[ 'Keyboard as instrument', 'Space is gravity, Shift freezes.' ],
			],
			'changelog' => [
				'v1.2 — Worker rewrite: physics moved off the main thread.',
				'v1.1 — Added Shift-to-freeze and a share-by-URL document format.',
				'v1.0 — First release.',
			],
		],
		[
			'title'     => 'Chroma Extractor',
			'excerpt'   => 'Drop an image, get a perfect palette. Uses WASM and workers.',
			'category'  => 'Tool',
			'tags'      => [ 'wasm' ],
			'color'     => '#B5E1FF',
			'stack'     => "Rust to WASM\nWeb Workers",
			'footprint' => "31kb wasm\n120ms per image",
			'built'     => "A weekend\nNov 2024",
			'version'   => 'v1.1',
			'note'      => '2.1k stars',
			'summary'   => 'Median-cut quantisation compiled from Rust, running against the raw pixel buffer instead of a downsampled thumbnail, so thin accents survive.',
			'mechanics' => 'The image is decoded with createImageBitmap, handed to a worker as a transferable, and reduced in WASM. Results come back as a flat Uint8Array the page turns into swatches.',
			'notes'     => 'Exports to CSS custom properties, Tailwind config fragments or a plain hex list.',
			'features'  => [
				[ 'Median cut in WASM', 'Full-resolution pass, no thumbnail shortcut.' ],
				[ 'Transferable buffers', 'Zero-copy handoff between page and worker.' ],
				[ 'Three export formats', 'CSS variables, Tailwind tokens, hex list.' ],
			],
			'changelog' => [
				'v1.1 — Tailwind export and keyboard swatch navigation.',
				'v1.0 — First release.',
			],
		],
		[
			'title'     => 'Grid.fm',
			'excerpt'   => 'A 16-step drum machine that lives in a URL.',
			'category'  => 'Audio',
			'tags'      => [ 'webaudio' ],
			'color'     => '#FFC4D6',
			'stack'     => "WebAudio\nAudioWorklet",
			'footprint' => "12kb total\n0 dependencies",
			'built'     => "Two weeks\nJan 2025",
			'version'   => 'v2.0',
			'note'      => 'CC0 samples',
			'summary'   => 'The whole pattern is encoded in the fragment identifier, so a track is a link. Paste it anywhere and it plays exactly as written.',
			'mechanics' => 'Scheduling runs in an AudioWorklet against the audio clock rather than setTimeout, so the groove does not drift when the tab is throttled.',
			'notes'     => 'Sixteen steps, eight voices, swing in one-percent increments.',
			'features'  => [
				[ 'Pattern in the URL', 'The link is the file format.' ],
				[ 'AudioWorklet clock', 'No drift under tab throttling.' ],
				[ 'Swing control', 'One-percent increments, live.' ],
			],
			'changelog' => [
				'v2.0 — Moved scheduling into an AudioWorklet.',
				'v1.3 — Swing control and per-voice mute.',
				'v1.0 — First release.',
			],
		],
		[
			'title'     => 'Pixel Courier',
			'excerpt'   => 'Deliver packages in a tiny city. A* pathfinding, very cozy.',
			'category'  => 'Game',
			'tags'      => [ 'canvas' ],
			'color'     => '#C3FF95',
			'stack'     => "Canvas 2D\nTyped arrays",
			'footprint' => "44kb with art\n60fps",
			'built'     => "A month\nAug 2024",
			'version'   => 'v1.4',
			'note'      => 'MIT',
			'summary'   => 'A courier sim with no fail state. Roads are a flow field, traffic is emergent, and the only pressure is a package going cold.',
			'mechanics' => 'Pathfinding is A* over a grid packed into a single Int16Array. The city regenerates from a seed, so a good map can be shared as six characters.',
			'notes'     => 'Gamepad and keyboard both work. No mouse required.',
			'features'  => [
				[ 'Seeded cities', 'Six characters rebuild the whole map.' ],
				[ 'Flow-field traffic', 'Cars route around you, not through you.' ],
				[ 'No fail state', 'Late deliveries cost tips, never the run.' ],
			],
			'changelog' => [
				'v1.4 — Gamepad support and seed sharing.',
				'v1.2 — Traffic rewritten as a flow field.',
				'v1.0 — First release.',
			],
		],
		[
			'title'     => 'Data Veil',
			'excerpt'   => 'Analytics with no backend. Everything stays in your browser.',
			'category'  => 'Tool',
			'tags'      => [ 'wasm' ],
			'color'     => '#FFFFFF',
			'stack'     => "SQLite in WASM\nOPFS storage",
			'footprint' => "critical path 9kb\n1.2mb lazy",
			'built'     => "Six weeks\nFeb 2025",
			'version'   => 'v0.9',
			'note'      => 'Beta',
			'summary'   => 'Load a CSV, get a queryable database that never leaves the machine. Charts are rendered from query results, not from an upload.',
			'mechanics' => 'SQLite compiled to WASM, persisted to the Origin Private File System, so a session survives a reload without a server round trip.',
			'notes'     => 'Import is streamed, so a two-hundred-megabyte export does not blow the heap.',
			'features'  => [
				[ 'SQLite in the tab', 'Real SQL against your own file.' ],
				[ 'OPFS persistence', 'Reload without re-importing.' ],
				[ 'Streamed import', 'Large exports never buffer in memory.' ],
			],
			'changelog' => [
				'v0.9 — OPFS persistence and streamed CSV import.',
				'v0.5 — First public beta.',
			],
		],
		[
			'title'     => 'MinMax 2048',
			'excerpt'   => 'You versus an unbeatable 2048 bot. Minimax with alpha-beta pruning.',
			'category'  => 'Game',
			'tags'      => [ 'wasm' ],
			'color'     => '#FFD4A8',
			'stack'     => "Vanilla JS\nWASM solver",
			'footprint' => "17kb\ndepth 8 search",
			'built'     => "Ten days\nJun 2023",
			'version'   => 'v1.0',
			'note'      => 'MIT',
			'summary'   => 'The board is a bitboard, the solver searches eight plies deep, and it will not let you win. The interesting part is watching where it disagrees with you.',
			'mechanics' => 'Alpha-beta pruning over a 64-bit board representation, with a transposition table sized to fit comfortably in cache.',
			'notes'     => 'Toggle the overlay to see the evaluated score of every candidate move.',
			'features'  => [
				[ 'Bitboard state', 'The whole grid in one 64-bit value.' ],
				[ 'Depth-8 search', 'Alpha-beta with a transposition table.' ],
				[ 'Move overlay', 'See what the solver thought of your move.' ],
			],
			'changelog' => [
				'v1.0 — First release.',
			],
		],
		[
			'title'     => 'Sprt Paint',
			'excerpt'   => '1-bit sprite painter with a dithering engine.',
			'category'  => 'Visual',
			'tags'      => [ 'canvas' ],
			'color'     => '#D8C5FF',
			'stack'     => "Canvas 2D\nImageData",
			'footprint' => "6kb\ninstant load",
			'built'     => "Four days\nSep 2024",
			'version'   => 'v1.1',
			'note'      => 'MIT',
			'summary'   => 'Draw at 32×32, export at any multiple. Five dither patterns, no anti-aliasing anywhere in the pipeline.',
			'mechanics' => 'Everything is written straight into an ImageData buffer, so exporting is a canvas call rather than a re-render.',
			'notes'     => 'Palette-swappable output: the sprite is stored as indices, not colours.',
			'features'  => [
				[ 'Five dither patterns', 'Bayer, blue noise and three hand-made.' ],
				[ 'Index-based sprites', 'Recolour without repainting.' ],
				[ 'Any-multiple export', 'Crisp at 1×, 8× or 32×.' ],
			],
			'changelog' => [
				'v1.1 — Blue-noise dither and palette swapping.',
				'v1.0 — First release.',
			],
		],
		[
			'title'     => 'Loop Tape',
			'excerpt'   => 'Cassette looper in WebAudio, tape hiss included.',
			'category'  => 'Audio',
			'tags'      => [ 'webaudio' ],
			'color'     => '#FFA8A8',
			'stack'     => "WebAudio\nConvolver + noise",
			'footprint' => "22kb\n4 tracks",
			'built'     => "Three weeks\nApr 2025",
			'version'   => 'v1.3',
			'note'      => 'MIT',
			'summary'   => 'Four tracks, one loop length, and a wow-and-flutter model that makes overdubs drift the way real tape does.',
			'mechanics' => 'Pitch wobble comes from a slow random walk on the playback rate; the hiss is filtered noise mixed under the bus, not a sample.',
			'notes'     => 'Bounce to WAV happens offline, faster than real time.',
			'features'  => [
				[ 'Wow and flutter', 'A random walk on playback rate.' ],
				[ 'Modelled hiss', 'Filtered noise, not a loop.' ],
				[ 'Offline bounce', 'Export faster than real time.' ],
			],
			'changelog' => [
				'v1.3 — Offline bounce to WAV.',
				'v1.0 — First release.',
			],
		],
		[
			'title'     => 'Var Fonts Lab',
			'excerpt'   => 'A playground for variable font axes.',
			'category'  => 'Tool',
			'tags'      => [ 'wasm' ],
			'color'     => '#A8F0E3',
			'stack'     => "WASM font parser\nCSS custom properties",
			'footprint' => "28kb\nany .ttf",
			'built'     => "Two weeks\nOct 2024",
			'version'   => 'v1.2',
			'note'      => 'MIT',
			'summary'   => 'Drop in a variable font and every axis becomes a slider, read from the font table rather than a hardcoded list.',
			'mechanics' => 'The fvar table is parsed in WASM; named instances become presets, and the current state exports as a ready-to-paste font-variation-settings rule.',
			'notes'     => 'Nothing is uploaded. The font stays in the tab.',
			'features'  => [
				[ 'Axes read from fvar', 'Works with fonts it has never seen.' ],
				[ 'Named instances', 'Presets straight from the font.' ],
				[ 'CSS export', 'Copy a working font-variation-settings rule.' ],
			],
			'changelog' => [
				'v1.2 — Named instance presets.',
				'v1.0 — First release.',
			],
		],
		[
			'title'     => 'Clay Icons',
			'excerpt'   => 'Generate 3D clay icons on a canvas.',
			'category'  => 'Visual',
			'tags'      => [ 'webgl' ],
			'color'     => '#FFDBA8',
			'stack'     => "WebGL2\nSDF shapes",
			'footprint' => "19kb\n120 presets",
			'built'     => "Three weeks\nMay 2025",
			'version'   => 'v1.0',
			'note'      => 'CC0',
			'summary'   => 'Soft-shadowed icons built from signed distance fields, lit by a two-light rig, exported as PNG at whatever size you need.',
			'mechanics' => 'Shapes are composed with smooth-minimum blending, which is what gives the pressed-clay silhouette instead of hard boolean edges.',
			'notes'     => 'Every preset is a URL, so a set can be handed to a teammate as links.',
			'features'  => [
				[ 'SDF composition', 'Smooth-minimum blending, no hard seams.' ],
				[ 'Two-light rig', 'Consistent shading across a whole set.' ],
				[ 'PNG export', 'Any size, transparent background.' ],
			],
			'changelog' => [
				'v1.0 — First release.',
			],
		],
		[
			'title'     => 'Ray March',
			'excerpt'   => 'An SDF raymarcher running in a single div.',
			'category'  => 'Visual',
			'tags'      => [ 'webgl', 'wasm' ],
			'color'     => '#C5D1FF',
			'stack'     => "WebGL2\nFragment shader",
			'footprint' => "11kb\n60fps at 1080p",
			'built'     => "A weekend\nJul 2025",
			'version'   => 'v1.1',
			'note'      => 'MIT',
			'summary'   => 'One full-screen quad, one fragment shader, no geometry at all. The scene is a distance function you can edit live.',
			'mechanics' => 'Sphere tracing with a cheap ambient-occlusion approximation and a soft-shadow term, resolution-scaled to hold the frame budget.',
			'notes'     => 'Editing the distance function recompiles the shader without reloading the page.',
			'features'  => [
				[ 'Live shader editing', 'Recompiles without a reload.' ],
				[ 'Adaptive resolution', 'Holds 60fps by scaling, not dropping.' ],
				[ 'Soft shadows', 'One extra march, no shadow maps.' ],
			],
			'changelog' => [
				'v1.1 — Adaptive resolution scaling.',
				'v1.0 — First release.',
			],
		],
		[
			'title'     => 'Tape Echo',
			'excerpt'   => 'Dub delay with a canvas visualisation.',
			'category'  => 'Audio',
			'tags'      => [ 'webaudio', 'canvas' ],
			'color'     => '#F0E6A8',
			'stack'     => "WebAudio\nCanvas 2D",
			'footprint' => "15kb\n3 delay heads",
			'built'     => "Nine days\nDec 2024",
			'version'   => 'v1.2',
			'note'      => 'MIT',
			'summary'   => 'Three delay heads with independent feedback, and a canvas readout that draws the echo tail as it decays.',
			'mechanics' => 'Feedback runs through a one-pole filter per repeat, so each pass loses top end the way a tape loop does.',
			'notes'     => 'Drop the mix to zero and it works as a plain filtered delay.',
			'features'  => [
				[ 'Three heads', 'Independent time and feedback.' ],
				[ 'Filtered feedback', 'Each repeat loses top end.' ],
				[ 'Canvas readout', 'Watch the tail decay.' ],
			],
			'changelog' => [
				'v1.2 — Third delay head and per-head filtering.',
				'v1.0 — First release.',
			],
		],
	];
}

/**
 * Build the post body for one demo app.
 */
function rich_bytes_demo_content( $app ) {
	$content = '<p>' . $app['summary'] . '</p>' . "\n\n";
	$content .= '<h2>How it works</h2>' . "\n";
	$content .= '<p>' . $app['mechanics'] . '</p>' . "\n\n";
	$content .= '<h2>Notes</h2>' . "\n";
	$content .= '<p>' . $app['notes'] . '</p>' . "\n\n";
	$content .= '<h2>Changelog</h2>' . "\n<ul>\n";

	foreach ( $app['changelog'] as $entry ) {
		$content .= "\t<li>" . $entry . "</li>\n";
	}

	$content .= "</ul>\n";

	return $content;
}

/**
 * How many apps one import request handles.
 */
function rich_bytes_demo_batch_size() {
	/**
	 * Filters the number of demo apps imported per request.
	 */
	return max( 1, (int) apply_filters( 'rich_bytes_demo_batch_size', 4 ) );
}

/**
 * Create everything, one batch of apps at a time.
 */
function rich_bytes_demo_run_import( $offset = 0, $limit = 0 ) {
	$record = rich_bytes_demo_record();
	$apps   = rich_bytes_demo_apps();

	$offset = max( 0, absint( $offset ) );
	$limit  = $limit ? absint( $limit ) : count( $apps );

	$batch = array_slice( $apps, $offset, $limit, true );

	foreach ( $batch as $index => $app ) {
		$existing = get_page_by_path( sanitize_title( $app['title'] ), OBJECT, 'post' );

		if ( $existing instanceof WP_Post ) {
			continue;
		}

		$post_id = wp_insert_post(
			[
				'post_title'   => $app['title'],
				'post_name'    => sanitize_title( $app['title'] ),
				'post_excerpt' => $app['excerpt'],
				'post_content' => rich_bytes_demo_content( $app ),
				'post_status'  => 'publish',
				'post_type'    => 'post',
				'post_date'    => gmdate( 'Y-m-d H:i:s', time() - ( ( $index + 1 ) * DAY_IN_SECONDS ) ),
			],
			true
		);

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		$record['posts'][] = (int) $post_id;

		$category_id = rich_bytes_demo_term( $app['category'], 'category', $record );

		if ( $category_id ) {
			wp_set_post_terms( $post_id, [ $category_id ], 'category' );
		}

		$tag_ids = [];

		foreach ( $app['tags'] as $tag_name ) {
			$tag_id = rich_bytes_demo_term( $tag_name, 'post_tag', $record );

			if ( $tag_id ) {
				$tag_ids[] = $tag_id;
			}
		}

		if ( ! empty( $tag_ids ) ) {
			wp_set_post_terms( $post_id, $tag_ids, 'post_tag' );
		}

		$slug = sanitize_title( $app['title'] );

		update_post_meta( $post_id, '_rich_bytes_color', $app['color'] );
		update_post_meta( $post_id, '_rich_bytes_stack', $app['stack'] );
		update_post_meta( $post_id, '_rich_bytes_footprint', $app['footprint'] );
		update_post_meta( $post_id, '_rich_bytes_built', $app['built'] );
		update_post_meta( $post_id, '_rich_bytes_live_url', 'https://' . $slug . '.example.dev' );
		update_post_meta( $post_id, '_rich_bytes_live_label', 'Run Live ↗' );
		update_post_meta( $post_id, '_rich_bytes_repo_url', 'https://github.com/example/' . $slug );
		update_post_meta( $post_id, '_rich_bytes_repo_label', 'GitHub' );
		update_post_meta( $post_id, '_rich_bytes_download_version', $app['version'] );
		update_post_meta( $post_id, '_rich_bytes_download_note', $app['note'] );

		$features = [];

		foreach ( $app['features'] as $feature ) {
			$features[] = [
				'title'       => $feature[0],
				'description' => $feature[1],
			];
		}

		update_post_meta( $post_id, '_rich_bytes_features', $features );

		$screenshot_id = rich_bytes_demo_screenshot( $app, $post_id );

		if ( $screenshot_id ) {
			set_post_thumbnail( $post_id, $screenshot_id );
			$record['attachments'][] = $screenshot_id;
		}

		$file_id = rich_bytes_demo_file( $app, $post_id );

		if ( $file_id ) {
			update_post_meta( $post_id, '_rich_bytes_download_file', $file_id );
			$record['attachments'][] = $file_id;
		}
	}

	$next = $offset + $limit;

	if ( $next < count( $apps ) ) {
		update_option( RICH_BYTES_DEMO_OPTION, $record, false );

		return $next;
	}

	rich_bytes_demo_pages( $record );
	rich_bytes_demo_menu_setup( $record );
	rich_bytes_demo_theme_mods( $record );

	update_option( RICH_BYTES_DEMO_OPTION, $record, false );

	rich_bytes_flush_caches();

	return 0;
}

/**
 * Find or create a demo term, recording it only when it is newly created.
 */
function rich_bytes_demo_term( $name, $taxonomy, &$record ) {
	$existing = get_term_by( 'name', $name, $taxonomy );

	if ( $existing instanceof WP_Term ) {
		return (int) $existing->term_id;
	}

	$created = wp_insert_term( $name, $taxonomy );

	if ( is_wp_error( $created ) ) {
		return 0;
	}

	$record['terms'][] = (int) $created['term_id'];

	return (int) $created['term_id'];
}

/**
 * Generate a flat screenshot for a demo app.
 */
function rich_bytes_demo_screenshot( $app, $post_id ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) || ! function_exists( 'imagepng' ) ) {
		return 0;
	}

	wp_raise_memory_limit( 'image' );

	$width  = 1280;
	$height = 880;
	$image  = imagecreatetruecolor( $width, $height );

	list( $red, $green, $blue ) = rich_bytes_demo_hex_to_rgb( $app['color'] );

	$background = imagecolorallocate( $image, $red, $green, $blue );
	$ink        = imagecolorallocate( $image, 20, 20, 19 );
	$paper      = imagecolorallocate( $image, 245, 241, 235 );

	imagefilledrectangle( $image, 0, 0, $width, $height, $background );
	imagefilledrectangle( $image, 0, $height - 220, $width, $height, $paper );
	imagefilledrectangle( $image, 0, $height - 224, $width, $height - 220, $ink );

	$label = strtoupper( $app['title'] );
	$scale = 6;
	$strip = imagecreatetruecolor( imagefontwidth( 5 ) * strlen( $label ), imagefontheight( 5 ) );
	$strip_bg = imagecolorallocate( $strip, $red, $green, $blue );
	$strip_ink = imagecolorallocate( $strip, 20, 20, 19 );

	imagefilledrectangle( $strip, 0, 0, imagesx( $strip ), imagesy( $strip ), $strip_bg );
	imagestring( $strip, 5, 0, 0, $label, $strip_ink );
	imagecopyresized(
		$image,
		$strip,
		80,
		( $height / 2 ) - ( imagesy( $strip ) * $scale / 2 ),
		0,
		0,
		imagesx( $strip ) * $scale,
		imagesy( $strip ) * $scale,
		imagesx( $strip ),
		imagesy( $strip )
	);
	imagedestroy( $strip );

	ob_start();
	imagepng( $image );
	$binary = ob_get_clean();
	imagedestroy( $image );

	if ( ! $binary ) {
		return 0;
	}

	return rich_bytes_demo_attach(
		sanitize_title( $app['title'] ) . '-screenshot.png',
		$binary,
		$post_id,
		sprintf( 'Screenshot of %s', $app['title'] )
	);
}

/**
 * Generate the downloadable source file for a demo app.
 */
function rich_bytes_demo_file( $app, $post_id ) {
	$slug = sanitize_title( $app['title'] );

	$readme = $app['title'] . ' ' . $app['version'] . "\n";
	$readme .= str_repeat( '=', strlen( $app['title'] ) + strlen( $app['version'] ) + 1 ) . "\n\n";
	$readme .= $app['summary'] . "\n\n";
	$readme .= "Stack\n-----\n" . $app['stack'] . "\n\n";
	$readme .= "Footprint\n---------\n" . $app['footprint'] . "\n\n";
	$readme .= "Features\n--------\n";

	foreach ( $app['features'] as $feature ) {
		$readme .= '- ' . $feature[0] . ': ' . $feature[1] . "\n";
	}

	$readme .= "\nChangelog\n---------\n";

	foreach ( $app['changelog'] as $entry ) {
		$readme .= '- ' . $entry . "\n";
	}

	$readme .= "\nDemo content. Licence: " . $app['note'] . "\n";

	return rich_bytes_demo_attach(
		$slug . '-source.txt',
		$readme,
		$post_id,
		$app['title'] . ' source'
	);
}

/**
 * Write a file into the uploads directory and register it as an attachment.
 */
function rich_bytes_demo_attach( $filename, $contents, $post_id, $title ) {
	$upload = wp_upload_bits( $filename, null, $contents );

	if ( ! empty( $upload['error'] ) || empty( $upload['file'] ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $upload['file'], null );

	$attachment_id = wp_insert_attachment(
		[
			'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'application/octet-stream',
			'post_title'     => $title,
			'post_content'   => '',
			'post_status'    => 'inherit',
		],
		$upload['file'],
		$post_id,
		true
	);

	if ( is_wp_error( $attachment_id ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	wp_update_attachment_metadata(
		$attachment_id,
		wp_generate_attachment_metadata( $attachment_id, $upload['file'] )
	);

	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $title );

	return (int) $attachment_id;
}

/**
 * Convert a hex colour to its RGB components without pattern matching.
 */
function rich_bytes_demo_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( 6 !== strlen( $hex ) ) {
		return [ 245, 241, 235 ];
	}

	return [
		(int) hexdec( substr( $hex, 0, 2 ) ),
		(int) hexdec( substr( $hex, 2, 2 ) ),
		(int) hexdec( substr( $hex, 4, 2 ) ),
	];
}

/**
 * Create the About, Contact and Downloads pages.
 */
function rich_bytes_demo_pages( &$record ) {
	$pages = [
		'about'     => [
			'title'    => 'About',
			'template' => '',
			'content'  => "<p>Rich Bytes is a desk of small JavaScript things that feel alive. No dashboards, no onboarding flows. Toys built for speed and curiosity.</p>\n\n<h2>Intent</h2>\n<p>Every app here is vanilla or under twenty kilobytes, local-first, and ships as something you can read in an afternoon.</p>\n\n<h2>Stack</h2>\n<p>Canvas and WebGL for pixels, WASM and workers for speed, WebAudio for the noisy ones.</p>\n\n<h2>Colophon</h2>\n<p>Set in Instrument Serif and IBM Plex Mono. Paper, ink and vermillon, plus sixteen browser-top shades.</p>",
		],
		'contact'   => [
			'title'    => 'Contact',
			'template' => 'template-pages/template-contact.php',
			'content'  => '<p>Open to collaborations, odd JavaScript ideas and tiny tools. Replies usually land within a day. No newsletter.</p>',
		],
		'downloads' => [
			'title'    => 'Downloads',
			'template' => 'template-pages/template-downloads.php',
			'content'  => '<p>Source files for every app on the desk. Each archive ships with a readme and a licence. Free for personal and commercial use.</p>',
		],
	];

	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );

		if ( $existing instanceof WP_Post ) {
			continue;
		}

		$page_id = wp_insert_post(
			[
				'post_title'   => $page['title'],
				'post_name'    => $slug,
				'post_content' => $page['content'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
			],
			true
		);

		if ( is_wp_error( $page_id ) ) {
			continue;
		}

		if ( '' !== $page['template'] ) {
			update_post_meta( $page_id, '_wp_page_template', $page['template'] );
		}

		$record['pages'][] = (int) $page_id;
	}
}

/**
 * Build the demo menu and assign it to the Primary Pills location.
 */
function rich_bytes_demo_menu_setup( &$record ) {
	$menu_name = 'Rich Bytes Demo';
	$existing  = wp_get_nav_menu_object( $menu_name );

	if ( $existing ) {
		return;
	}

	$menu_id = wp_create_nav_menu( $menu_name );

	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	$record['menus'][] = (int) $menu_id;

	wp_update_nav_menu_item(
		$menu_id,
		0,
		[
			'menu-item-title'  => 'All',
			'menu-item-url'    => home_url( '/' ),
			'menu-item-status' => 'publish',
			'menu-item-type'   => 'custom',
		]
	);

	foreach ( [ 'Visual', 'Tool', 'Audio' ] as $category_name ) {
		$term = get_term_by( 'name', $category_name, 'category' );

		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			[
				'menu-item-title'     => $term->name,
				'menu-item-object'    => 'category',
				'menu-item-object-id' => $term->term_id,
				'menu-item-type'      => 'taxonomy',
				'menu-item-status'    => 'publish',
			]
		);
	}

	foreach ( [ 'downloads', 'about' ] as $slug ) {
		$page = get_page_by_path( $slug );

		if ( ! $page instanceof WP_Post ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			[
				'menu-item-title'     => $page->post_title,
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page->ID,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			]
		);
	}

	$locations            = get_theme_mod( 'nav_menu_locations', [] );
	$locations['primary'] = (int) $menu_id;

	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Pre-fill the Customizer settings, leaving any the site already set alone.
 */
function rich_bytes_demo_theme_mods( &$record ) {
	$values = [
		'rich_bytes_hero_line_one'         => 'Small apps',
		'rich_bytes_hero_line_two'         => 'that feel',
		'rich_bytes_hero_line_three'       => 'alive.',
		'rich_bytes_hero_intro'            => 'No dashboards. No SaaS boilerplate. Just small JavaScript toys, built for speed, feel and curiosity. Click any paper.',
		'rich_bytes_contact_row_one_label' => 'Email',
		'rich_bytes_contact_row_one_value' => 'hello@example.dev',
		'rich_bytes_contact_row_two_label' => 'GitHub',
		'rich_bytes_contact_row_two_value' => 'github.com/example',
		'rich_bytes_contact_row_three_label' => 'Based',
		'rich_bytes_contact_row_three_value' => 'Toronto — EST',
	];

	foreach ( $values as $setting => $value ) {
		if ( '' !== (string) get_theme_mod( $setting, '' ) ) {
			continue;
		}

		set_theme_mod( $setting, $value );
		$record['theme_mods'][] = $setting;
	}
}

/**
 * Delete everything the importer created, and nothing else.
 */
function rich_bytes_demo_run_removal() {
	$record = rich_bytes_demo_record();

	foreach ( $record['attachments'] as $attachment_id ) {
		wp_delete_attachment( (int) $attachment_id, true );
	}

	foreach ( array_merge( $record['posts'], $record['pages'] ) as $post_id ) {
		wp_delete_post( (int) $post_id, true );
	}

	foreach ( $record['menus'] as $menu_id ) {
		wp_delete_nav_menu( (int) $menu_id );
	}

	foreach ( $record['terms'] as $term_id ) {
		$term = get_term( (int) $term_id );

		if ( $term instanceof WP_Term ) {
			wp_delete_term( (int) $term_id, $term->taxonomy );
		}
	}

	foreach ( $record['theme_mods'] as $setting ) {
		remove_theme_mod( $setting );
	}

	delete_option( RICH_BYTES_DEMO_OPTION );

	rich_bytes_flush_caches();
}
