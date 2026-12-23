<?php
/**
 * Optional WooCommerce integration: pick a chart per product, shown as a product tab.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Own product-data tab so the chart picker shows for every product type
// (simple, variable, external, grouped), not only where "General" is visible.
add_filter(
	'woocommerce_product_data_tabs',
	function ( $tabs ) {
		$tabs['sizematch'] = array(
			'label'    => 'SizeMatch',
			'target'   => 'sizematch_product_data',
			'class'    => array(),
			'priority' => 80,
		);
		return $tabs;
	}
);

add_action(
	'woocommerce_product_data_panels',
	function () {
		$options = array( '' => __( 'None', 'sizematch' ) );
		foreach ( sizematch_get_charts() as $slug => $c ) {
			$options[ $slug ] = $c['name'];
		}
		echo '<div id="sizematch_product_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
		woocommerce_wp_select(
			array(
				'id'      => '_sizematch_chart',
				'label'   => __( 'SizeMatch chart', 'sizematch' ),
				'options' => $options,
			)
		);
		echo '</div></div>';
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		// WooCommerce has already verified the product edit nonce at this point.
		if ( ! isset( $_POST['_sizematch_chart'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return; // Field not on this form: keep the saved chart.
		}
		$slug = sanitize_title( wp_unslash( $_POST['_sizematch_chart'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$product->update_meta_data( '_sizematch_chart', $slug );
	}
);

add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		global $product;
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			return $tabs;
		}
		$slug = $product->get_meta( '_sizematch_chart' );
		if ( '' === $slug || null === sizematch_get_chart_rows( $slug ) ) {
			return $tabs;
		}
		$tabs['sizematch'] = array(
			'title'    => __( 'Find your size', 'sizematch' ),
			'priority' => 25,
			'callback' => function () use ( $slug ) {
				echo sizematch_shortcode( array( 'chart' => $slug ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			},
		);
		return $tabs;
	}
);
