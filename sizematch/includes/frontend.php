<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$base = plugin_dir_url( SIZEMATCH_FILE ) . 'assets/';
		wp_register_style( 'sizematch', $base . 'sizematch.css', array(), SIZEMATCH_VERSION );
		wp_register_script( 'sizematch-core', $base . 'sizematch-core.js', array(), SIZEMATCH_VERSION, true );
		wp_register_script( 'sizematch', $base . 'sizematch.js', array( 'sizematch-core' ), SIZEMATCH_VERSION, true );
		wp_localize_script(
			'sizematch',
			'SizeMatchI18n',
			array(
				'height'      => __( 'Height', 'sizematch' ),
				'weight'      => __( 'Weight', 'sizematch' ),
				'chest'       => __( 'Chest', 'sizematch' ),
				'waist'       => __( 'Waist', 'sizematch' ),
				'hip'         => __( 'Hip', 'sizematch' ),
				'needInput'   => __( 'Enter at least one number.', 'sizematch' ),
				'match'       => __( 'Your numbers fall within size %s on our chart.', 'sizematch' ),
				'between'     => __( 'Your numbers fall between sizes %s on our chart.', 'sizematch' ),
				'closest'     => __( 'No size on our chart fits all your numbers. Closest: %s.', 'sizematch' ),
				'outside'     => __( 'Your numbers are outside our chart. Please contact us before ordering.', 'sizematch' ),
				'inRange'     => __( 'within %1$s to %2$s', 'sizematch' ),
				'below'       => __( '%s below the range', 'sizematch' ),
				'above'       => __( '%s above the range', 'sizematch' ),
				'notOnChart'  => __( 'not on this chart', 'sizematch' ),
				'weakOnly'    => __( 'Based on height and weight only. Adding chest, waist or hip makes this more reliable.', 'sizematch' ),
				'bodyFirst'   => __( 'Chosen by your body measurements, which count first. Your height and weight fall outside this size\'s range on our chart.', 'sizematch' ),
				'cm'          => __( 'cm', 'sizematch' ),
				'kg'          => __( 'kg', 'sizematch' ),
				'line'        => __( '%1$s: %2$s', 'sizematch' ),
				'or'          => __( ' or ', 'sizematch' ),
			)
		);
	}
);

add_shortcode( 'sizematch', 'sizematch_shortcode' );

function sizematch_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'chart' => '' ), $atts, 'sizematch' );
	$slug = sanitize_title( $atts['chart'] );
	$rows = sizematch_get_chart_rows( $slug );
	if ( empty( $rows ) ) {
		return current_user_can( 'manage_options' )
			? '<p class="sizematch-admin-note">' . esc_html__( 'SizeMatch: chart not found. Check Settings > SizeMatch.', 'sizematch' ) . '</p>'
			: '';
	}
	wp_enqueue_style( 'sizematch' );
	wp_enqueue_script( 'sizematch' );

	$present = array();
	foreach ( $rows as $r ) {
		$present = array_merge( $present, array_keys( $r['ranges'] ) );
	}
	$present = array_values( array_intersect( sizematch_measures(), array_unique( $present ) ) );
	$cm      = __( 'cm', 'sizematch' );
	$units   = array( 'height' => $cm, 'weight' => __( 'kg', 'sizematch' ), 'chest' => $cm, 'waist' => $cm, 'hip' => $cm );
	$labels  = array(
		'height' => __( 'Height', 'sizematch' ),
		'weight' => __( 'Weight', 'sizematch' ),
		'chest'  => __( 'Chest', 'sizematch' ),
		'waist'  => __( 'Waist', 'sizematch' ),
		'hip'    => __( 'Hip', 'sizematch' ),
	);
	$disclaimer = get_option( SIZEMATCH_DISCLAIMER_OPTION, '' );
	if ( '' === trim( (string) $disclaimer ) ) {
		$disclaimer = sizematch_default_disclaimer();
	}
	$uid = wp_unique_id( 'sizematch-' );

	ob_start();
	?>
	<div class="sizematch" id="<?php echo esc_attr( $uid ); ?>" data-chart="<?php echo esc_attr( wp_json_encode( $rows ) ); ?>">
		<form class="sizematch-form" novalidate>
			<p class="sizematch-intro"><?php esc_html_e( 'Enter what you know. Nothing you type leaves this page or is saved.', 'sizematch' ); ?></p>
			<div class="sizematch-fields">
			<?php foreach ( $present as $m ) : ?>
				<label class="sizematch-field">
					<span><?php echo esc_html( $labels[ $m ] ); ?> (<?php echo esc_html( $units[ $m ] ); ?>)</span>
					<input type="number" inputmode="decimal" step="0.1" min="0" name="<?php echo esc_attr( $m ); ?>" autocomplete="off">
				</label>
			<?php endforeach; ?>
			</div>
			<button type="submit" class="sizematch-btn"><?php esc_html_e( 'Find my size', 'sizematch' ); ?></button>
		</form>
		<div class="sizematch-result" aria-live="polite" hidden></div>
		<p class="sizematch-disclaimer"><?php echo esc_html( $disclaimer ); ?></p>
		<?php if ( '1' === (string) get_option( SIZEMATCH_CREDIT_OPTION, '1' ) ) : ?>
			<p class="sizematch-credit">
				<?php
				/* translators: %s: link to dinacloset.com */
				printf( esc_html__( 'Size helper by %s', 'sizematch' ), '<a href="' . esc_url( SIZEMATCH_CREDIT_URL ) . '" target="_blank" rel="noopener">dinacloset.com</a>' );
				?>
			</p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
