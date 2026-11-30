<?php
/**
 * Receives public application forms over WordPress AJAX.
 */

defined( 'ABSPATH' ) || exit;

function lec_lead_post( $key ) {
	if ( ! isset( $_POST[ $key ] ) || ! is_string( $_POST[ $key ] ) ) {
		return '';
	}
	return sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
}

function lec_lead_nonce() {
	nocache_headers();
	wp_send_json_success( array( 'nonce' => wp_create_nonce( 'lec_lead' ) ) );
}
add_action( 'wp_ajax_lec_lead_nonce', 'lec_lead_nonce' );
add_action( 'wp_ajax_nopriv_lec_lead_nonce', 'lec_lead_nonce' );

function lec_object_types() {
	return array( 'Земельный участок', 'Частный дом', 'Объект в СНТ', 'Коммерческий объект', 'Производственный объект', 'Другое' );
}

function lec_recaptcha_site_key() {
	if ( ! defined( 'MY_RECAPTCHA_SECRET_KEY' ) || ! MY_RECAPTCHA_SECRET_KEY ) {
		return '';
	}
	return defined( 'MY_RECAPTCHA_SITE_KEY' ) ? MY_RECAPTCHA_SITE_KEY : '6LfSs10tAAAAAODgMKwJp-RfhajUZUzPl5byADvM';
}

function lec_verify_recaptcha( $kind ) {
	if ( ! lec_recaptcha_site_key() ) {
		return;
	}

	$token = lec_lead_post( 'recaptcha_token' );
	if ( '' === $token || strlen( $token ) > 8192 ) {
		wp_send_json_error( array( 'message' => 'Не удалось пройти проверку reCAPTCHA. Обновите страницу и повторите отправку.' ), 422 );
	}

	$response = wp_remote_post(
		'https://www.google.com/recaptcha/api/siteverify',
		array(
			'timeout' => 5,
			'body'    => array(
				'secret'   => MY_RECAPTCHA_SECRET_KEY,
				'response' => $token,
			),
		)
	);
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		wp_send_json_error( array( 'message' => 'Проверка reCAPTCHA временно недоступна. Повторите попытку или позвоните нам.' ), 503 );
	}

	$result = json_decode( wp_remote_retrieve_body( $response ), true );
	$hostname = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	if ( true !== ( $result['success'] ?? false )
		|| ! empty( $result['error-codes'] )
		|| 'lead_' . $kind !== ( $result['action'] ?? '' )
		|| $hostname !== strtolower( $result['hostname'] ?? '' )
		|| ! is_numeric( $result['score'] ?? null )
		|| (float) $result['score'] < 0.5 ) {
		wp_send_json_error( array( 'message' => 'Не удалось пройти проверку reCAPTCHA. Повторите попытку или позвоните нам.' ), 422 );
	}
}

function lec_handle_lead() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_send_json_error( array( 'message' => 'Для отправки используйте форму на сайте.' ), 405 );
	}
	if ( ! wp_verify_nonce( lec_lead_post( 'nonce' ), 'lec_lead' ) ) {
		wp_send_json_error( array( 'code' => 'expired_nonce' ), 403 );
	}

	$kind  = lec_lead_post( 'kind' );
	$name  = lec_lead_post( 'name' );
	$phone = preg_replace( '/[^0-9]/', '', lec_lead_post( 'phone' ) );

	if ( ! in_array( $kind, array( 'estimate', 'callback' ), true )
		|| ! preg_match( '/^.{1,100}$/usD', $name )
		|| ! preg_match( '/^7[0-9]{10}$/D', $phone )
		|| '1' !== lec_lead_post( 'consent' )
		|| '' !== lec_lead_post( 'company_website' ) ) {
		wp_send_json_error( array( 'message' => 'Проверьте имя, телефон и согласие на обработку данных.' ), 422 );
	}

	$phone = sprintf( '+7 (%s) %s-%s-%s', substr( $phone, 1, 3 ), substr( $phone, 4, 3 ), substr( $phone, 7, 2 ), substr( $phone, 9, 2 ) );
	$lines = array( 'Имя: ' . $name, 'Телефон: ' . $phone );

	$email = isset( $_POST['email'] ) && is_string( $_POST['email'] ) ? trim( wp_unslash( $_POST['email'] ) ) : '';
	if ( '' !== $email ) {
		if ( strlen( $email ) > 254 || ! is_email( $email ) ) {
			wp_send_json_error( array( 'message' => 'Проверьте адрес электронной почты.' ), 422 );
		}
		$lines[] = 'Электронная почта: ' . $email;
	}

	if ( 'estimate' === $kind ) {
		$subject = 'Заявка на расчёт стоимости';
		$object  = lec_lead_post( 'object_type' );
		$power   = lec_lead_post( 'power' );
		if ( ! in_array( $object, lec_object_types(), true )
			|| ! is_numeric( $power ) || (float) $power < 0.01 || (float) $power > 1000000 ) {
			wp_send_json_error( array( 'message' => 'Укажите тип объекта и мощность в кВт.' ), 422 );
		}
		$lines[] = 'Тип объекта: ' . $object;
		$lines[] = 'Мощность, кВт: ' . $power;
		$crm_title = $subject . ' — ' . $object . ', ' . $power . ' кВт';
	} else {
		$subject = 'Заявка на обратный звонок';
		$topic   = lec_lead_post( 'topic' );
		$crm_title = $subject;
		if ( preg_match( '/^.{1,150}$/usD', $topic ) ) {
			$lines[] = 'Тема: ' . $topic;
			$crm_title .= ' — ' . $topic;
		}
	}

	$recipient = lec_setting( 'lead_email' ) ?: get_option( 'admin_email' );

	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
	$rate_key = 'lec_lead_' . hash_hmac( 'sha256', $ip . '|' . $phone . '|' . $kind, wp_salt( 'nonce' ) );
	if ( get_transient( $rate_key ) ) {
		wp_send_json_error( array( 'message' => 'Эта заявка уже обработана. Повторите попытку чуть позже.' ), 429 );
	}

	lec_verify_recaptcha( $kind );

	set_transient( $rate_key, 1, 30 );
	$mail_sent = is_email( $recipient ) && wp_mail( $recipient, 'ЛенЭнергоКонсалт — ' . $subject, implode( "\n", $lines ) );
	$crm_sent  = lec_send_amocrm_lead( $crm_title, $name, $phone, $email );
	if ( ! $mail_sent && ! $crm_sent ) {
		delete_transient( $rate_key );
		wp_send_json_error( array( 'message' => 'Не удалось отправить заявку. Попробуйте ещё раз или позвоните нам.' ), 502 );
	}

	wp_send_json_success();
}
add_action( 'wp_ajax_lec_send_lead', 'lec_handle_lead' );
add_action( 'wp_ajax_nopriv_lec_send_lead', 'lec_handle_lead' );
