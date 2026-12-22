<?php
/**
 * Operating licence: the scan (opens full size) next to its number, issuer, date and licensed name.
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
$qd_attrs  = array( 'sizes' => '(min-width: 900px) 560px, calc(100vw - 48px)' );
if ( $qd_img && $qd_small ) {
	$qd_attrs['srcset'] = $qd_small['url'] . ' ' . $qd_small['width'] . 'w, ' . $qd_img['url'] . ' ' . $qd_img['width'] . 'w';
}
$qd_rows = array_filter(
	array(
		'Số giấy phép'      => $qd_number,
		'Cơ quan cấp'       => $qd_issuer,
		'Ngày cấp'          => qd_clinic( 'license_date' ),
		'Tên trên giấy phép' => qd_clinic( 'license_name' ),
	)
);
?>
<section class="section <?php echo esc_attr( $args['class'] ?? '' ); ?>" id="giay-phep" aria-labelledby="license-title">
	<div class="container license<?php echo $qd_img ? '' : ' license--text'; ?>">
		<?php if ( $qd_img ) : ?>
			<a class="license__scan" href="<?php echo esc_url( $qd_img['url'] ); ?>" target="_blank" rel="noopener">
				<?php echo qd_asset_img( QD_LICENSE_IMAGE, 'Giấy phép hoạt động khám bệnh, chữa bệnh số ' . $qd_number . ' của Phòng khám chuyên khoa Da liễu Quang Đăng', $qd_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="license__zoom"><?php qd_the_icon( 'search', array( 'size' => 16 ) ); ?>Xem ảnh lớn</span>
			</a>
		<?php endif; ?>
		<div>
			<h2 class="section-title" id="license-title">Phòng khám được <?php echo esc_html( $qd_issuer ? $qd_issuer : 'Sở Y tế' ); ?> cấp phép hoạt động</h2>
			<p class="lead license__lead">Quang Đăng là phòng khám chuyên khoa da liễu có giấy phép hoạt động khám bệnh, chữa bệnh.</p>
			<dl class="license__facts">
				<?php foreach ( $qd_rows as $qd_label => $qd_value ) : ?>
					<div><dt><?php echo esc_html( $qd_label ); ?></dt><dd><?php echo esc_html( $qd_value ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		</div>
	</div>
</section>
