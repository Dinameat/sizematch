<?php
/**
 * Size chart storage and parsing.
 *
 * A chart is CSV text written by the store. First column is the size label, the rest are
 * optional min/max ranges in cm and kg:
 * size,height_min,height_max,weight_min,weight_max,chest_min,chest_max,waist_min,waist_max,hip_min,hip_max
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sizematch_measures() {
	return array( 'height', 'weight', 'chest', 'waist', 'hip' );
}

/**
 * @return array{rows: array, errors: string[]}
 */
function sizematch_parse_chart_csv( $csv ) {
	$rows   = array();
	$errors = array();
	$lines  = preg_split( '/\r\n|\r|\n/', trim( (string) $csv ) );
	if ( empty( $lines ) || '' === $lines[0] ) {
		return array( 'rows' => array(), 'errors' => array( __( 'Chart is empty.', 'sizematch' ) ) );
	}
	$header  = array_map( 'trim', array_map( 'strtolower', str_getcsv( array_shift( $lines ) ) ) );
	if ( 'size' !== ( $header[0] ?? '' ) ) {
		$errors[] = __( 'The first column must be named "size".', 'sizematch' );
		return array( 'rows' => array(), 'errors' => $errors );
	}
	$allowed = array();
	foreach ( sizematch_measures() as $m ) {
		$allowed[] = $m . '_min';
		$allowed[] = $m . '_max';
	}
	foreach ( array_slice( $header, 1 ) as $col ) {
		if ( ! in_array( $col, $allowed, true ) ) {
			/* translators: %s: column name */
			$errors[] = sprintf( __( 'Unknown column "%s" was ignored.', 'sizematch' ), $col );
		}
	}
	foreach ( $lines as $n => $line ) {
		if ( '' === trim( $line ) ) {
			continue;
		}
		$cells = array_map( 'trim', str_getcsv( $line ) );
		$size  = sanitize_text_field( $cells[0] ?? '' );
		if ( '' === $size ) {
			/* translators: %d: line number */
			$errors[] = sprintf( __( 'Line %d has no size label and was skipped.', 'sizematch' ), $n + 2 );
			continue;
		}
		$row = array( 'size' => $size, 'ranges' => array() );
		foreach ( sizematch_measures() as $m ) {
			$i_min = array_search( $m . '_min', $header, true );
			$i_max = array_search( $m . '_max', $header, true );
			$min   = ( false !== $i_min && isset( $cells[ $i_min ] ) && '' !== $cells[ $i_min ] ) ? $cells[ $i_min ] : null;
			$max   = ( false !== $i_max && isset( $cells[ $i_max ] ) && '' !== $cells[ $i_max ] ) ? $cells[ $i_max ] : null;
			if ( null === $min && null === $max ) {
				continue;
			}
			if ( null === $min || null === $max || ! is_numeric( $min ) || ! is_numeric( $max ) || (float) $min > (float) $max ) {
				/* translators: 1: measure, 2: size */
				$errors[] = sprintf( __( '%1$s range for size %2$s needs two numbers, min not above max. Skipped.', 'sizematch' ), $m, $size );
				continue;
			}
			$row['ranges'][ $m ] = array( (float) $min, (float) $max );
		}
		if ( empty( $row['ranges'] ) ) {
			/* translators: %s: size */
			$errors[] = sprintf( __( 'Size %s has no usable ranges and was skipped.', 'sizematch' ), $size );
			continue;
		}
		$rows[] = $row;
	}
	return array( 'rows' => $rows, 'errors' => $errors );
}

/** @return array slug => array{name, csv} */
function sizematch_get_charts() {
	$charts = get_option( SIZEMATCH_OPTION, array() );
	return is_array( $charts ) ? $charts : array();
}

function sizematch_get_chart_rows( $slug ) {
	$charts = sizematch_get_charts();
	if ( empty( $charts[ $slug ] ) ) {
		return null;
	}
	$parsed = sizematch_parse_chart_csv( $charts[ $slug ]['csv'] );
	return $parsed['rows'];
}

function sizematch_default_disclaimer() {
	return __( 'This compares your numbers with our size chart only. It is an estimate, not a guarantee of fit. Fit also depends on the style, fabric and how you like to wear it.', 'sizematch' );
}
