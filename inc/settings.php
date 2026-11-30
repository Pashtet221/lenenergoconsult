<?php
/**
 * Editable theme settings and their fallbacks.
 */

defined( 'ABSPATH' ) || exit;

function lec_setting_fields() {
	return array(
		'lec_hero' => array(
			'title'  => 'Первый экран',
			'fields' => array(
				'hero_region' => array( 'Регион', 'text', 'Санкт-Петербург и Ленинградская область' ),
				'hero_title'  => array( 'Заголовок (переносы задаются новой строкой)', 'textarea', "Подключение к\nэлектросетям и\nувеличение мощности" ),
				'hero_intro'  => array( 'Подзаголовок', 'textarea', 'Оформим документы и сопроводим работы до подключения объекта.' ),
			),
		),
		'lec_contacts' => array(
			'title'  => 'Контакты и заявки',
			'fields' => array(
				'phone_main'    => array( 'Основной телефон', 'text', '+7 (911) 925-21-10' ),
				'phone_extra'   => array( 'Второй телефон', 'text', '+7 (812) 925-21-10' ),
				'public_email'  => array( 'Почта на сайте', 'email', 'info@lenenergoconsult.ru' ),
				'lead_email'    => array( 'Почта для заявок', 'email', 'iamkost@yandex.ru' ),
				'address'       => array( 'Адрес', 'text', 'Санкт-Петербург, Киевская улица, 6' ),
				'map_url'       => array( 'Карта проезда', 'url', 'https://yandex.ru/maps/org/lenenergokonsalt/154634449466/?ll=30.320266%2C59.902898&z=17.09' ),
				'reviews_url'   => array( 'Отзывы на Яндекс Картах', 'url', 'https://yandex.ru/maps/org/lenenergokonsalt/154634449466/reviews/' ),
				'telegram_url'  => array( 'Telegram', 'url', 'https://t.me/LenEnergyConsult' ),
				'max_url'       => array( 'MAX', 'url', 'https://max.ru/id782001101206_bot' ),
				'dzen_url'      => array( 'Дзен', 'url', 'https://dzen.ru/id/69b41675a6d85b0fd2605148?share_to=link' ),
			),
		),
	);
}

function lec_setting( $key ) {
	foreach ( lec_setting_fields() as $section ) {
		if ( isset( $section['fields'][ $key ] ) ) {
			return get_theme_mod( 'lec_' . $key, $section['fields'][ $key ][2] );
		}
	}
	return '';
}

function lec_update_lead_email() {
	if ( get_theme_mod( 'lec_lead_email_updated_20261130' ) ) {
		return;
	}

	set_theme_mod( 'lec_lead_email', 'iamkost@yandex.ru' );
	set_theme_mod( 'lec_lead_email_updated_20261130', true );
}
add_action( 'after_setup_theme', 'lec_update_lead_email' );

function lec_services() {
	return array(
		array( 'Договор энергоснабжения', 'Подготовим документы и сопроводим заключение договора энергоснабжения со сбытовой компанией.', 'service-energy-contract.jpg', '' ),
		array( 'Технологическое присоединение', 'Подготовим заявку и поможем получить технические условия от сетевой организации, включая «Ленэнерго», «ЛОЭСК» и «Оборонэнерго». Сопроводим подключение объекта к электросетям.', 'service-grid-connection.jpg', 'service-image-connection' ),
		array( 'Увеличение мощности', 'Подготовим пакет документов, при необходимости запросим их у управляющей компании и сопроводим увеличение выделенной мощности объекта.', 'service-power-increase.jpg', '' ),
		array( 'Нарушение сроков и спорные ситуации', 'Проверим условия договора и сроки. При необходимости подготовим обращения в ФАС, прокуратуру или Минэнерго. Поможем оспорить отказ сетевой компании в выдаче технических условий или заключении договора.', 'service-disputes.jpg', '' ),
		array( 'Установка ЭПУ', 'Выполним технические условия сетевой компании. Соберём щит под нужную мощность и смонтируем трубостойку высотой 2, 4,5 или 6 м. Выполним работы под ключ.', 'service-metering.jpg', 'service-image-metering' ),
		array( 'Подключение 150 кВт', 'Подберём условия подключения и рассчитаем стоимость. Поможем учесть действующие тарифы, чтобы сократить расходы. Работаем с физическими и юридическими лицами.', 'service-150-kw.jpg', '' ),
	);
}

function lec_customize_register( WP_Customize_Manager $customizer ) {
	$sections = lec_setting_fields();
	$sections['lec_services'] = array( 'title' => 'Карточки услуг', 'fields' => array() );
	foreach ( lec_services() as $index => $service ) {
		$number = $index + 1;
		$prefix = 'service_' . $number . '_';
		$sections['lec_services']['fields'][ $prefix . 'title' ] = array( 'Услуга ' . $number . ' — заголовок', 'text', $service[0] );
		$sections['lec_services']['fields'][ $prefix . 'description' ] = array( 'Услуга ' . $number . ' — описание', 'textarea', $service[1] );
		$sections['lec_services']['fields'][ $prefix . 'image' ] = array( 'Услуга ' . $number . ' — изображение', 'image', '' );
	}

	$sanitizers = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'email'    => 'sanitize_email',
		'url'      => static function ( $value ) {
			return esc_url_raw( $value, array( 'http', 'https' ) );
		},
		'image'    => 'absint',
	);

	foreach ( $sections as $section_id => $section ) {
		$customizer->add_section( $section_id, array( 'title' => $section['title'] ) );
		foreach ( $section['fields'] as $key => $field ) {
			list( $label, $type, $default ) = $field;
			$id = 'lec_' . $key;
			$customizer->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => $sanitizers[ $type ] ) );
			$args = array( 'label' => $label, 'section' => $section_id, 'type' => $type );

			if ( 'image' === $type ) {
				$args['mime_type'] = 'image';
				$customizer->add_control( new WP_Customize_Media_Control( $customizer, $id, $args ) );
			} else {
				$customizer->add_control( $id, $args );
			}
		}
	}
}
add_action( 'customize_register', 'lec_customize_register' );
