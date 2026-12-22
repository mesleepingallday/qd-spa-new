<?php
/**
 * Clinic info (Appearance → Customize → Thông tin phòng khám).
 * Every phone number, link and address on the site reads from here.
 *
 * @package QuangDang
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions: key => [label, default, type].
 * Defaults marked [cần điền] are placeholders — replace before launch.
 *
 * @return array<string,array{0:string,1:string,2:string}>
 */
function qd_clinic_fields() {
	return array(
		'name'          => array( 'Tên phòng khám', 'Phòng khám Da liễu Thẩm mỹ Quang Đăng', 'text' ),
		'brand'         => array( 'Tên ngắn (logo chữ)', 'Quang Đăng', 'text' ),
		'tagline'       => array( 'Dòng phụ dưới logo', 'Viện thẩm mỹ quốc tế', 'text' ),
		'hotline'       => array( 'Hotline (hiển thị)', '098 161 85 49', 'text' ),
		'zalo'          => array( 'Link Zalo', 'https://zalo.me/0981618549', 'url' ),
		'facebook'      => array( 'Link Facebook fanpage', 'https://www.facebook.com/thammyquangdang', 'url' ),
		'messenger'     => array( 'Link Messenger (m.me/...)', '', 'url' ),
		'email'         => array( 'Email nhận lịch hẹn', '', 'email' ),
		'address'       => array( 'Địa chỉ đầy đủ', 'Khối 4, xã Quỳnh Lưu, tỉnh Nghệ An', 'text' ),
		'address_short' => array( 'Địa chỉ ngắn (thanh trên cùng)', 'Khối 4, xã Quỳnh Lưu, Nghệ An', 'text' ),
		'map_url'       => array( 'Link Google Maps (nút Chỉ đường)', 'https://share.google/iX31koaJ3w2VwyZyz', 'url' ),
		'gbp_url'       => array( 'Link hồ sơ Google (Maps)', '', 'url' ),
		'review_url'    => array( 'Link viết đánh giá Google', 'https://g.page/r/Cc96eKtXme8qEBM/review', 'url' ),
		'map_embed'     => array( 'Link nhúng bản đồ (src của iframe)', '', 'url' ),
		'lat'           => array( 'Vĩ độ (Google Maps, vd 19.0912)', '', 'text' ),
		'lng'           => array( 'Kinh độ (Google Maps, vd 105.6731)', '', 'text' ),
		'price_range'   => array( 'Khoảng giá (vd 300.000đ – 15.000.000đ)', '', 'text' ),
		'hours'         => array( 'Giờ làm việc', '18:00 – 21:00, tất cả các ngày', 'text' ),
		'license'       => array( 'Số giấy phép hoạt động', '01579/NA-GPHĐ', 'text' ),
		'license_issuer' => array( 'Cơ quan cấp giấy phép', 'Sở Y tế Nghệ An', 'text' ),
		'license_date'  => array( 'Ngày cấp giấy phép (dd/mm/yyyy)', '18/12/2026', 'text' ),
		'announcement'  => array( 'Thông báo đầu trang (để trống để ẩn)', 'Phòng khám làm việc xuyên lễ – đặt lịch trước để được ưu tiên.', 'text' ),
		'announce_url'  => array( 'Link của thông báo', '/dat-lich/', 'text' ),
		'booking_url'   => array( 'Link đặt lịch chính (SalonHero). Để trống để dùng trang /dat-lich/', 'https://vienthammyquangdang.salonhero.vn/dat-lich', 'url' ),
	);
}

/**
 * Read a clinic field.
 *
 * @param string $key Field key.
 */
function qd_clinic( $key ) {
	$fields = qd_clinic_fields();
	$value  = get_theme_mod( 'qd_' . $key, $fields[ $key ][1] ?? '' );
	return is_string( $value ) ? $value : '';
}

/**
 * tel: href from the hotline.
 */
function qd_tel_href() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', qd_clinic( 'hotline' ) );
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_section(
			'qd_clinic',
			array(
				'title'    => __( 'Thông tin phòng khám', 'quangdang' ),
				'priority' => 30,
			)
		);
		foreach ( qd_clinic_fields() as $key => list( $label, $default, $type ) ) {
			$sanitize = array(
				'url'   => 'esc_url_raw',
				'email' => 'sanitize_email',
			)[ $type ] ?? 'sanitize_text_field';
			$wp_customize->add_setting(
				'qd_' . $key,
				array(
					'default'           => $default,
					'sanitize_callback' => $sanitize,
				)
			);
			$wp_customize->add_control(
				'qd_' . $key,
				array(
					'label'   => $label,
					'section' => 'qd_clinic',
					'type'    => 'url' === $type ? 'url' : ( 'email' === $type ? 'email' : 'text' ),
				)
			);
		}
	}
);
