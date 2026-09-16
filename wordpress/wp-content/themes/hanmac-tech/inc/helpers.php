<?php
/**
 * Shared template helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Parse "label|value" spec lines into array pairs.
 */
function hmt_spec_pairs( $raw ) {
	$pairs = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line || false === strpos( $line, '|' ) ) {
			continue;
		}
		list( $label, $value ) = array_map( 'trim', explode( '|', $line, 2 ) );
		$pairs[] = array( $label, $value );
	}
	return $pairs;
}

/**
 * Fallback card image by accent color.
 */
function hmt_product_image( $post_id, $accent ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail_url( $post_id, 'large' );
	}
	$map = array(
		'sky'   => 'hybrid_boiler_hero.jpg',
		'teal'  => 'bldc_motor_product.jpg',
		'amber' => 'heavy_steel_oem.jpg',
	);
	return HMT_URI . '/assets/images/' . ( $map[ $accent ] ?? 'hybrid_boiler_hero.jpg' );
}

/**
 * Accent color class map (card border / chip / CTA button).
 */
function hmt_accent_classes( $accent ) {
	$map = array(
		'sky'   => array( 'border' => 'border-sky-200', 'text' => 'text-sky-800', 'chip_bg' => 'bg-sky-50/95', 'chip_border' => 'border-sky-200', 'btn_bg' => 'bg-sky-50', 'btn_hover' => 'hover:bg-sky-100', 'btn_text' => 'text-sky-700', 'btn_border' => 'border-sky-200' ),
		'teal'  => array( 'border' => 'border-teal-200', 'text' => 'text-teal-800', 'chip_bg' => 'bg-teal-50/95', 'chip_border' => 'border-teal-200', 'btn_bg' => 'bg-teal-50', 'btn_hover' => 'hover:bg-teal-100', 'btn_text' => 'text-teal-700', 'btn_border' => 'border-teal-200' ),
		'amber' => array( 'border' => 'border-amber-200', 'text' => 'text-amber-900', 'chip_bg' => 'bg-amber-50/95', 'chip_border' => 'border-amber-200', 'btn_bg' => 'bg-amber-50', 'btn_hover' => 'hover:bg-amber-100', 'btn_text' => 'text-amber-800', 'btn_border' => 'border-amber-200' ),
	);
	return $map[ $accent ] ?? $map['sky'];
}

/**
 * Badge chip tone class map (independent from card accent).
 */
function hmt_badge_tone_classes( $tone ) {
	$map = array(
		'sky'     => 'text-sky-800 bg-sky-50/95 border-sky-200',
		'teal'    => 'text-teal-800 bg-teal-50/95 border-teal-200',
		'emerald' => 'text-emerald-800 bg-emerald-50/95 border-emerald-200',
		'amber'   => 'text-amber-800 bg-amber-50/95 border-amber-200',
	);
	return $map[ $tone ] ?? $map['sky'];
}
