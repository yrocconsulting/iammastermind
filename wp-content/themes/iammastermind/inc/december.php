<?php
/**
 * "A December to Remember" — registration for a month of free access to the
 * weekday Club Society classes on Zoom (6 AM English, 7 AM Spanish).
 *
 * Visitors register (name, email, phone, 2027 goal) at /december-to-remember
 * (short links /december and /diciembre). The contact goes to GHL, and the
 * Zoom link for their class is shown on screen and emailed to them.
 *
 * The Zoom links are settings (Settings > I AM Mastermind), not code: the
 * repository is public and the links carry the meeting passcode.
 *
 * @package iammastermind
 */

defined( 'ABSPATH' ) || exit;

const IAM_DTR_TYPE = 'december-to-remember';
const IAM_DTR_SLUG = 'december-to-remember';

/** The two classes: key => [label en, label es, time en, time es, setting]. */
function iam_dtr_classes() {
	return array(
		'en' => array( 'Club Society — English', 'Club Society — Inglés', '6:00 AM', '6:00 AM', 'dtr_zoom_en' ),
		'es' => array( 'Club Society — Spanish', 'Club Society — Español', '7:00 AM', '7:00 AM', 'dtr_zoom_es' ),
	);
}

/** Registration is open through the end date (Central Time, inclusive). */
function iam_dtr_open() {
	$end = iam_opt( 'dtr_end_date', '2026-12-31' );
	try {
		$tz  = new DateTimeZone( 'America/Chicago' );
		$now = new DateTime( 'now', $tz );
		$end = new DateTime( $end . ' 23:59:59', $tz );
	} catch ( Exception $e ) {
		return true;
	}
	return $now <= $end;
}

/** Which class a submission chose (falls back to its language). */
function iam_dtr_class_of( $lead ) {
	$c = strtolower( (string) ( $lead['fields']['class'] ?? '' ) );
	return isset( iam_dtr_classes()[ $c ] ) ? $c : ( 'es' === $lead['lang'] ? 'es' : 'en' );
}

// Goal and class go into the GHL note and the "form message" field.
add_filter( 'iam_lead', function ( $lead ) {
	if ( IAM_DTR_TYPE !== $lead['type'] ) {
		return $lead;
	}
	$c               = iam_dtr_classes()[ iam_dtr_class_of( $lead ) ];
	$lead['source']  = 'A December to Remember';
	$lead['message'] = sprintf( "2027 goal: %s\nClass: %s, %s weekdays (Central Time)", $lead['fields']['goal'] ?? '', $c[0], $c[2] );
	return $lead;
} );

add_filter( 'iam_ghl_tags', function ( $tags, $lead ) {
	if ( IAM_DTR_TYPE === $lead['type'] ) {
		$tags[] = 'event-december-to-remember';
		$tags[] = 'club-society-guest';
		$tags[] = 'es' === iam_dtr_class_of( $lead ) ? 'class-club-society-es-7am' : 'class-club-society-en-6am';
		$tags[] = 'interest-mind';
		if ( ! empty( $lead['fields']['consent'] ) ) {
			$tags[] = 'consent-sms-email';
		}
	}
	return $tags;
}, 10, 2 );

// Give the registrant their Zoom link, on screen and by email.
add_filter( 'iam_submission_response', function ( $body, $lead ) {
	if ( IAM_DTR_TYPE !== $lead['type'] || ! iam_dtr_open() ) {
		return $body;
	}
	$key = iam_dtr_class_of( $lead );
	$c   = iam_dtr_classes()[ $key ];
	$url = iam_opt( $c[4] );
	if ( ! $url ) {
		return $body;
	}
	$es             = 'es' === $lead['lang'];
	$body['access'] = array(
		'url'   => esc_url_raw( $url ),
		'class' => $es ? $c[1] : $c[0],
		'time'  => $es ? $c[3] : $c[2],
	);

	$first   = strtok( (string) $lead['name'], ' ' );
	$subject = $es ? 'Tu acceso: Un Diciembre para Recordar' : 'Your access: A December to Remember';
	$lines   = $es
		? array( "Hola {$first},", '', 'Ya estás dentro. Este es tu enlace de Zoom para las clases de diciembre:', '', $c[1], "Lunes a viernes, {$c[3]} (hora del centro)", $url, '', 'Guarda este correo: usarás el mismo enlace cada mañana durante todo diciembre.', '', 'Tu meta para 2027: ' . ( $lead['fields']['goal'] ?? '' ), '', 'Nos vemos en clase,', 'Abraham Carranza y el equipo de I AM Mastermind' )
		: array( "Hi {$first},", '', "You're in. Here is your Zoom link for the December classes:", '', $c[0], "Monday to Friday, {$c[2]} Central Time", $url, '', "Save this email: you'll use the same link every morning through December.", '', 'Your goal for 2027: ' . ( $lead['fields']['goal'] ?? '' ), '', 'See you in class,', 'Abraham Carranza and the I AM Mastermind team' );
	wp_mail( $lead['email'], $subject, implode( "\n", $lines ) );

	return $body;
}, 10, 2 );

// Short links to share: /december and /diciembre.
add_action( 'parse_request', function () {
	$path = iam_request_path();
	if ( 'december' === $path || 'diciembre' === $path ) {
		$url = home_url( '/' . IAM_DTR_SLUG . '/' );
		wp_safe_redirect( 'diciembre' === $path ? add_query_arg( 'lang', 'es', $url ) : $url, 301 );
		exit;
	}
}, 1 );

// A registration page for people who were sent the link: keep it out of search.
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page( IAM_DTR_SLUG ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}, 20 );
