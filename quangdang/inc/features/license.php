<?php
/**
 * Area: operating licence (Giấy phép hoạt động khám bệnh, chữa bệnh).
 *
 * The number, issuer and date live in Customize → Thông tin phòng khám; the scan is a theme image.
 * The full section shows on the home page and on /gioi-thieu/#giay-phep; everything else links there.
 *
 * @package QuangDang
 */

defined( 'ABSPATH' ) || exit;

/** Theme image key of the licence scan (a "-800" version next to it serves phones). */
const QD_LICENSE_IMAGE = 'about/giay-phep-hoat-dong-phong-kham-da-lieu-quang-dang';

/**
 * Licence number, or '' while it is empty or still the old "[cần điền]" placeholder.
 */
function qd_license_number() {
	$number = trim( qd_clinic( 'license' ) );
	return str_starts_with( $number, '[' ) ? '' : $number;
}

/**
 * URL of the main licence section.
 */
function qd_license_url() {
	return qd_about_url() . '#giay-phep';
}

add_filter(
	'qd_page_styles',
	function ( $styles ) {
		$styles['qd-license'] = array( 'assets/css/pages/license.css', fn() => is_front_page() || is_page( 'gioi-thieu' ) );
		return $styles;
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( qd_license_number() && ( is_front_page() || is_page( 'gioi-thieu' ) ) ) {
			wp_enqueue_script(
				'qd-license',
				QD_URI . '/assets/js/license.js',
				array(),
				qd_asset_ver( 'assets/js/license.js' ),
				array(
					'strategy'  => 'defer',
					'in_footer' => true,
				)
			);
		}
	}
);

/**
 * Schema.org Certification for the clinic node, or null without a number.
 */
function qd_schema_license() {
	$number = qd_license_number();
	if ( ! $number ) {
		return null;
	}
	$node = array(
		'@type'                       => 'Certification',
		'name'                        => 'Giấy phép hoạt động khám bệnh, chữa bệnh',
		'certificationIdentification' => $number,
		'url'                         => qd_license_url(),
	);
	if ( qd_clinic( 'license_issuer' ) ) {
		$node['issuedBy'] = array(
			'@type' => 'GovernmentOrganization',
			'name'  => qd_clinic( 'license_issuer' ),
		);
	}
	$date = DateTime::createFromFormat( '!d/m/Y', qd_clinic( 'license_date' ) );
	if ( $date ) {
		$node['validFrom'] = $date->format( 'Y-m-d' );
	}
	$img = qd_asset_image( QD_LICENSE_IMAGE );
	if ( $img ) {
		$node['image'] = $img['url'];
	}
	return $node;
}
