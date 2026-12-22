<?php
/**
 * Operating licence: the scan (opens full size) with its number and issuer underneath.
 * Hidden until a licence number is set.
 *
 * Args: class (section modifier).
 *
 * @package QuangDang
 */

defined( 'ABSPATH' ) || exit;

$qd_number = qd_license_number();
if ( ! $qd_number ) {
	return;
}
$qd_issuer = qd_clinic( 'license_issuer' );
$qd_img    = qd_asset_image( QD_LICENSE_IMAGE );
$qd_small  = qd_asset_image( QD_LICENSE_IMAGE . '-800' );
$qd_attrs  = array( 'sizes' => '(min-width: 960px) 880px, calc(100vw - 32px)' );
if ( $qd_img && $qd_small ) {
	$qd_attrs['srcset'] = $qd_small['url'] . ' ' . $qd_small['width'] . 'w, ' . $qd_img['url'] . ' ' . $qd_img['width'] . 'w';
}
?>
<section class="section <?php echo esc_attr( $args['class'] ?? '' ); ?>" id="giay-phep" aria-labelledby="license-title">
	<div class="container license">
		<h2 class="section-title" id="license-title">Phòng khám da liễu được Sở Y tế cấp phép</h2>
		<?php if ( $qd_img ) : ?>
			<a class="license__doc" href="<?php echo esc_url( $qd_img['url'] ); ?>" target="_blank" rel="noopener">
				<?php echo qd_asset_img( QD_LICENSE_IMAGE, 'Giấy phép hoạt động khám bệnh, chữa bệnh số ' . $qd_number . ' của Phòng khám chuyên khoa Da liễu Quang Đăng', $qd_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</a>
		<?php endif; ?>
		<dl class="license__facts">
			<div><dt>Số GPHĐ:</dt><dd><?php echo esc_html( $qd_number ); ?></dd></div>
			<?php if ( $qd_issuer ) : ?>
				<div><dt>Cơ quan cấp:</dt><dd><?php echo esc_html( $qd_issuer ); ?></dd></div>
			<?php endif; ?>
		</dl>
	</div>
</section>
