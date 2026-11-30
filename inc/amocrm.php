<?php
/**
 * Sends validated website leads to amoCRM.
 */

defined( 'ABSPATH' ) || exit;

function lec_send_amocrm_lead( $title, $name, $phone, $email ) {
	if ( ! defined( 'LEC_AMOCRM_ACCOUNT' ) || ! defined( 'LEC_AMOCRM_TOKEN' ) ) {
		return false;
	}

	$account = strtolower( trim( LEC_AMOCRM_ACCOUNT ) );
	$token   = trim( LEC_AMOCRM_TOKEN );
	if ( ! preg_match( '/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/D', $account ) || '' === $token ) {
		error_log( 'LenEnergoConsult: invalid amoCRM configuration.' );
		return false;
	}

	$fields = array(
		array( 'field_code' => 'PHONE', 'values' => array( array( 'value' => $phone ) ) ),
	);
	if ( '' !== $email ) {
		$fields[] = array( 'field_code' => 'EMAIL', 'values' => array( array( 'value' => $email ) ) );
	}

	$lead = array(
		'name'      => $title,
		'_embedded' => array(
			'contacts' => array(
				array( 'name' => $name, 'custom_fields_values' => $fields ),
			),
		),
	);

	$response = wp_remote_post(
		'https://' . $account . '.amocrm.ru/api/v4/leads/complex',
		array(
			'timeout'     => 5,
			'redirection' => 0,
			'headers'     => array(
				'Authorization' => 'Bearer ' . $token,
				'Content-Type'  => 'application/json',
			),
			'body'        => wp_json_encode( array( $lead ) ),
		)
	);
	$status = is_wp_error( $response ) ? 0 : wp_remote_retrieve_response_code( $response );
	$result = $status >= 200 && $status < 300 ? json_decode( wp_remote_retrieve_body( $response ), true ) : array();
	if ( empty( $result[0]['id'] ) ) {
		error_log( 'LenEnergoConsult: amoCRM lead delivery failed (HTTP ' . (int) $status . ').' );
		return false;
	}
	return true;
}
