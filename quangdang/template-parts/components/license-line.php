<?php
/**
 * One line with the operating licence number, linking to the full section on /gioi-thieu/#giay-phep.
 * For pages where a visitor is about to decide. Hidden until a licence number is set.
 *
 * @package QuangDang
 */

defined( 'ABSPATH' ) || exit;

$qd_number = qd_license_number();
if ( ! $qd_number ) {
	return;
}
$qd_issuer = qd_clinic( 'license_issuer' );
?>
<a class="license-line" href="<?php echo esc_url( qd_license_url() ); ?>"><?php qd_the_icon( 'badge-check', array( 'size' => 18 ) ); ?><span>Giấy phép hoạt động số <strong><?php echo esc_html( $qd_number ); ?></strong><?php echo $qd_issuer ? ' do ' . esc_html( $qd_issuer ) . ' cấp' : ''; ?></span></a>
