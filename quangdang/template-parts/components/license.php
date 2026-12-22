<?php
/**
 * Operating licence: the scan next to its number, issuer, date and licensed name.
 * With JS, choosing a fact zooms the scan to the place where it is printed (assets/js/license.js).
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
$qd_attrs  = array( 'sizes' => '(min-width: 900px) 660px, calc(100vw - 56px)' );
if ( $qd_img && $qd_small ) {
	$qd_attrs['srcset'] = $qd_small['url'] . ' ' . $qd_small['width'] . 'w, ' . $qd_img['url'] . ' ' . $qd_img['width'] . 'w';
}

// key => [label, value, where it is on the scan: x, y, width, height in % of the image].
// Re-measure the boxes when the scan is replaced.
$qd_rows = array_filter(
	array(
		'number' => array( 'Số giấy phép', $qd_number, '7,15.6,20,4.2' ),
		'issuer' => array( 'Cơ quan cấp', $qd_issuer, '8.6,8.8,17.4,6.4' ),
		'date'   => array( 'Ngày cấp', qd_clinic( 'license_date' ), '62.8,67.4,28.4,4.2' ),
		'name'   => array( 'Tên trên giấy phép', qd_clinic( 'license_name' ), '26.8,46.8,32.8,4.2' ),
	),
	fn( $r ) => '' !== $r[1]
);
?>
<section class="section <?php echo esc_attr( $args['class'] ?? '' ); ?>" id="giay-phep" aria-labelledby="license-title">
	<div class="container" data-license>
		<div class="license__head">
			<h2 class="section-title" id="license-title">Phòng khám được <?php echo esc_html( str_replace( ' ', "\u{00A0}", $qd_issuer ? $qd_issuer : 'Sở Y tế' ) ); ?> cấp phép hoạt động</h2>
			<p class="lead">Giấy phép hoạt động khám bệnh, chữa bệnh của Quang Đăng.<?php if ( $qd_img ) : ?> <span data-license-hint hidden>Chọn một dòng để xem đúng chỗ đó trên bản chụp.</span><?php endif; ?></p>
		</div>
		<div class="license<?php echo $qd_img ? '' : ' license--text'; ?>">
			<?php if ( $qd_img ) : ?>
				<figure class="license__doc">
					<div class="license__view">
						<div class="license__sheet">
							<?php echo qd_asset_img( QD_LICENSE_IMAGE, 'Giấy phép hoạt động khám bệnh, chữa bệnh số ' . $qd_number . ' của Phòng khám chuyên khoa Da liễu Quang Đăng', $qd_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<span class="license__spot" aria-hidden="true"></span>
						</div>
					</div>
					<figcaption class="license__bar">
						<a href="<?php echo esc_url( $qd_img['url'] ); ?>" target="_blank" rel="noopener"><?php qd_the_icon( 'external-link', array( 'size' => 18 ) ); ?>Mở ảnh lớn</a>
						<button type="button" data-license-reset hidden>Xem toàn bộ giấy phép</button>
					</figcaption>
				</figure>
			<?php endif; ?>
			<dl class="license__facts">
				<?php foreach ( $qd_rows as $qd_key => list( $qd_label, $qd_value, $qd_box ) ) : ?>
					<div class="license__row license__row--<?php echo esc_attr( $qd_key ); ?>">
						<dt><?php echo esc_html( $qd_label ); ?></dt>
						<dd>
							<?php echo esc_html( $qd_value ); ?>
							<?php if ( $qd_img ) : ?>
								<button class="license__find" type="button" data-box="<?php echo esc_attr( $qd_box ); ?>" aria-pressed="false" aria-label="<?php echo esc_attr( $qd_label . ': xem trên bản chụp giấy phép' ); ?>" hidden><?php qd_the_icon( 'search', array( 'size' => 20 ) ); ?></button>
							<?php endif; ?>
						</dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	</div>
</section>
