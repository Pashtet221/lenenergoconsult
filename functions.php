<?php
/**
 * Theme setup, resources, and shared template functions.
 */

defined( 'ABSPATH' ) || exit;

$recaptcha_config = __DIR__ . '/recaptcha.local.php';
if ( is_readable( $recaptcha_config ) ) {
	require_once $recaptcha_config;
}

require_once __DIR__ . '/inc/settings.php';
$amocrm_config = __DIR__ . '/amocrm.local.php';
if ( is_readable( $amocrm_config ) ) {
	require_once $amocrm_config;
}

require_once __DIR__ . '/inc/amocrm.php';
require_once __DIR__ . '/inc/leads.php';

function lec_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'caption', 'gallery', 'comment-form', 'comment-list', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => 'Главное меню',
			'footer'  => 'Меню в подвале',
		)
	);
}
add_action( 'after_setup_theme', 'lec_setup' );

function lec_assets() {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_style( 'lec-site', lec_asset( 'styles.css' ), array(), $version );
	$dependencies = array();
	$recaptcha_key = lec_recaptcha_site_key();
	if ( $recaptcha_key ) {
		wp_enqueue_script(
			'lec-recaptcha',
			add_query_arg( 'render', $recaptcha_key, 'https://www.google.com/recaptcha/api.js' ),
			array(),
			null,
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
		$dependencies[] = 'lec-recaptcha';
	}
	wp_enqueue_script( 'lec-site', lec_asset( 'script.js' ), $dependencies, $version, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	wp_localize_script(
		'lec-site',
		'LENENERGO_CONFIG',
		array(
			'leadEndpoint' => admin_url( 'admin-ajax.php' ),
			'nonce'        => wp_create_nonce( 'lec_lead' ),
			'recaptchaSiteKey' => $recaptcha_key,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'lec_assets' );

function lec_asset( $file ) {
	return get_theme_file_uri( $file );
}

function lec_section_url( $section ) {
	return is_front_page() ? '#' . $section : home_url( '/#' . $section );
}

function lec_nav_links( $location ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'depth'          => 1,
				'menu_class'     => 'lec-menu',
				'menu_id'        => $location . '-links-' . wp_unique_id(),
				'fallback_cb'    => false,
			)
		);
		return;
	}

	$sections = array(
		'services' => 'Услуги',
		'about'    => 'О компании',
		'faq'      => 'footer' === $location ? 'Ответы на вопросы' : 'Вопросы и ответы',
		'reviews'  => 'Отзывы',
		'contacts' => 'Контакты',
	);

	foreach ( $sections as $section => $label ) {
		printf( '<a href="%s">%s</a>', esc_url( lec_section_url( $section ) ), esc_html( $label ) );
	}
}

function lec_phone_url( $key ) {
	$digits = preg_replace( '/[^0-9]/', '', lec_setting( $key ) );
	if ( 11 === strlen( $digits ) && '8' === $digits[0] ) {
		$digits = '7' . substr( $digits, 1 );
	}
	return 'tel:+' . $digits;
}
