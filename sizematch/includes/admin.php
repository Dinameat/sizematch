<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'SizeMatch charts', 'sizematch' ),
			__( 'SizeMatch', 'sizematch' ),
			'manage_options',
			'sizematch',
			'sizematch_render_admin'
		);
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'sizematch',
			SIZEMATCH_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'sizematch_sanitize_charts',
				'default'           => array(),
			)
		);
		register_setting(
			'sizematch',
			SIZEMATCH_CREDIT_OPTION,
			array(
				'type'              => 'string',
				'sanitize_callback' => function ( $v ) {
					return '1' === (string) $v ? '1' : '0';
				},
				'default'           => '1',
			)
		);
		register_setting(
			'sizematch',
			SIZEMATCH_DISCLAIMER_OPTION,
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'default'           => '',
			)
		);
	}
);

function sizematch_sanitize_charts( $input ) {
	$out = array();
	if ( ! is_array( $input ) ) {
		return $out;
	}
	foreach ( $input as $chart ) {
		if ( ! is_array( $chart ) ) {
			continue;
		}
		$name = sanitize_text_field( $chart['name'] ?? '' );
		$csv  = sanitize_textarea_field( $chart['csv'] ?? '' );
		$slug = sanitize_title( '' !== trim( (string) ( $chart['slug'] ?? '' ) ) ? $chart['slug'] : $name );
		if ( '' === $slug || '' === trim( $csv ) || ! empty( $chart['delete'] ) ) {
			continue;
		}
		$out[ $slug ] = array( 'name' => '' === $name ? $slug : $name, 'csv' => $csv );
		$parsed       = sizematch_parse_chart_csv( $csv );
		foreach ( $parsed['errors'] as $err ) {
			add_settings_error( SIZEMATCH_OPTION, 'sizematch_' . md5( $slug . $err ), $name . ': ' . $err, 'warning' );
		}
	}
	return $out;
}

function sizematch_example_csv() {
	return "size,height_min,height_max,weight_min,weight_max,chest_min,chest_max,waist_min,waist_max\n"
		. "S,155,165,45,57,82,88,66,72\n"
		. "M,163,173,55,68,88,96,72,80\n"
		. "L,170,180,66,80,96,104,80,88\n"
		. "XL,176,188,78,95,104,112,88,96";
}

function sizematch_render_admin() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$charts     = sizematch_get_charts();
	$disclaimer = get_option( SIZEMATCH_DISCLAIMER_OPTION, '' );
	$rows       = array_values(
		array_map(
			function ( $slug, $c ) {
				return array( 'slug' => $slug, 'name' => $c['name'], 'csv' => $c['csv'] );
			},
			array_keys( $charts ),
			$charts
		)
	);
	$rows[]     = array( 'slug' => '', 'name' => '', 'csv' => '' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SizeMatch charts', 'sizematch' ); ?></h1>
		<p><?php esc_html_e( 'Enter your own size chart for each product type. Use the ranges your brand publishes; the helper only compares shopper numbers with these ranges.', 'sizematch' ); ?></p>
		<p><?php esc_html_e( 'Columns: size, then any of height_min/max (cm), weight_min/max (kg), chest_min/max, waist_min/max, hip_min/max (cm). Leave a cell empty when your chart has no value.', 'sizematch' ); ?></p>
		<details><summary><?php esc_html_e( 'Example (fictional)', 'sizematch' ); ?></summary><pre><?php echo esc_html( sizematch_example_csv() ); ?></pre></details>
		<form method="post" action="options.php">
			<?php settings_fields( 'sizematch' ); ?>
			<?php foreach ( $rows as $i => $c ) : ?>
				<fieldset style="margin:1.5em 0;padding:1em;border:1px solid #ccd0d4;">
					<legend><?php echo '' === $c['slug'] ? esc_html__( 'Add a chart', 'sizematch' ) : esc_html( $c['name'] ); ?></legend>
					<p>
						<label><?php esc_html_e( 'Chart name', 'sizematch' ); ?>
							<input type="text" name="<?php echo esc_attr( SIZEMATCH_OPTION . "[$i][name]" ); ?>" value="<?php echo esc_attr( $c['name'] ); ?>" class="regular-text">
						</label>
						<input type="hidden" name="<?php echo esc_attr( SIZEMATCH_OPTION . "[$i][slug]" ); ?>" value="<?php echo esc_attr( $c['slug'] ); ?>">
						<?php if ( '' !== $c['slug'] ) : ?>
							<code>[sizematch chart="<?php echo esc_html( $c['slug'] ); ?>"]</code>
							<label><input type="checkbox" name="<?php echo esc_attr( SIZEMATCH_OPTION . "[$i][delete]" ); ?>" value="1"> <?php esc_html_e( 'Delete', 'sizematch' ); ?></label>
						<?php endif; ?>
					</p>
					<textarea name="<?php echo esc_attr( SIZEMATCH_OPTION . "[$i][csv]" ); ?>" rows="7" class="large-text code" dir="ltr"><?php echo esc_textarea( $c['csv'] ); ?></textarea>
				</fieldset>
			<?php endforeach; ?>
			<h2><?php esc_html_e( 'Note shown under every result', 'sizematch' ); ?></h2>
			<textarea name="<?php echo esc_attr( SIZEMATCH_DISCLAIMER_OPTION ); ?>" rows="3" class="large-text" placeholder="<?php echo esc_attr( sizematch_default_disclaimer() ); ?>"><?php echo esc_textarea( $disclaimer ); ?></textarea>
			<p>
				<input type="hidden" name="<?php echo esc_attr( SIZEMATCH_CREDIT_OPTION ); ?>" value="0">
				<label><input type="checkbox" name="<?php echo esc_attr( SIZEMATCH_CREDIT_OPTION ); ?>" value="1" <?php checked( '1', get_option( SIZEMATCH_CREDIT_OPTION, '1' ) ); ?>> <?php esc_html_e( 'Show "by dinacloset.com" under the size helper', 'sizematch' ); ?></label>
			</p>
			<?php submit_button(); ?>
			<p class="description">
				<?php
				/* translators: %s: link to dinacloset.com */
				printf( esc_html__( 'SizeMatch is made by %s.', 'sizematch' ), '<a href="' . esc_url( SIZEMATCH_CREDIT_URL ) . '" target="_blank" rel="noopener">dinacloset.com</a>' );
				?>
			</p>
		</form>
	</div>
	<?php
}
