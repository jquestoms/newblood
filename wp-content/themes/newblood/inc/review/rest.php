<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function nb_review_register_routes() {
    $key = '(?P<key>[a-z0-9][a-z0-9-]{15,63})';
    register_rest_route( 'newblood/v1', '/review/' . $key . '/notes', array(
        array( 'methods' => 'GET',  'callback' => 'nb_review_rest_list',  'permission_callback' => '__return_true' ),
        array( 'methods' => 'POST', 'callback' => 'nb_review_rest_note',  'permission_callback' => '__return_true' ),
    ) );
    register_rest_route( 'newblood/v1', '/review/' . $key . '/favorite', array(
        'methods' => 'POST', 'callback' => 'nb_review_rest_favorite', 'permission_callback' => '__return_true',
    ) );
    register_rest_route( 'newblood/v1', '/review/' . $key . '/notes/(?P<id>\d+)/hide', array(
        'methods' => 'POST', 'callback' => 'nb_review_rest_hide',
        'permission_callback' => function () { return current_user_can( 'manage_options' ); },
    ) );
}
add_action( 'rest_api_init', 'nb_review_register_routes' );

function nb_review_rest_respond( $data, int $status = 200 ) {
    $res = new WP_REST_Response( $data, $status );
    // Notes must show up at once: no page cache, CDN or browser may hold a copy.
    $res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private' );
    $res->header( 'X-Robots-Tag', 'noindex, nofollow' );
    if ( ! defined( 'DONOTCACHEPAGE' ) ) define( 'DONOTCACHEPAGE', true );
    return $res;
}

function nb_review_rest_missing() {
    return nb_review_rest_respond( array( 'ok' => false, 'message' => 'This review page was not found.' ), 404 );
}

/** At most 30 writes per address per review in 10 minutes. A person will not reach it; a script will. */
function nb_review_rate_ok( string $key ): bool {
    $ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
    $name  = 'nb_review_rl_' . md5( $ip . '|' . $key );
    $count = (int) get_transient( $name );
    if ( $count >= 30 ) return false;
    set_transient( $name, $count + 1, 10 * MINUTE_IN_SECONDS );
    return true;
}

function nb_review_rest_list( WP_REST_Request $req ) {
    $review = nb_review_get( $req['key'] );
    if ( ! $review ) return nb_review_rest_missing();
    return nb_review_rest_respond( array( 'ok' => true ) + nb_review_fetch( $review['key'] ) );
}

function nb_review_rest_write( WP_REST_Request $req, string $kind ) {
    $review = nb_review_get( $req['key'] );
    if ( ! $review ) return nb_review_rest_missing();

    $raw   = $req->get_json_params();
    $check = nb_review_check_write( is_array( $raw ) ? $raw : $req->get_body_params(), $review, $kind );
    if ( ! $check['ok'] ) {
        return nb_review_rest_respond( array( 'ok' => false, 'message' => $check['message'] ), $check['error'] === 'closed' ? 403 : 400 );
    }
    if ( ! nb_review_rate_ok( $review['key'] ) ) {
        return nb_review_rest_respond( array( 'ok' => false, 'message' => 'That was a lot in a short time. Please wait a few minutes and try again.' ), 429 );
    }

    $notify = true;
    if ( $kind === 'fav' ) {
        $notify = nb_review_toggle_favorite( $review['key'], $check ) === 'set';
    } elseif ( ! nb_review_insert( $review['key'], $check, 'note' ) ) {
        return nb_review_rest_respond( array( 'ok' => false, 'message' => 'Your note could not be saved. Please try again in a minute.' ), 500 );
    }
    if ( $notify ) {
        nb_review_notify( $review, $check, $kind );
    }
    return nb_review_rest_respond( array( 'ok' => true ) + nb_review_fetch( $review['key'] ) );
}

function nb_review_rest_note( WP_REST_Request $req )     { return nb_review_rest_write( $req, 'note' ); }
function nb_review_rest_favorite( WP_REST_Request $req ) { return nb_review_rest_write( $req, 'fav' ); }

function nb_review_rest_hide( WP_REST_Request $req ) {
    $review = nb_review_get( $req['key'] );
    if ( ! $review ) return nb_review_rest_missing();
    nb_review_hide( $review['key'], (int) $req['id'] );
    return nb_review_rest_respond( array( 'ok' => true ) + nb_review_fetch( $review['key'] ) );
}

/**
 * Email New Blood about a new note or favorite. Skipped on a local copy
 * (.test / localhost) so trying the page out never sends real mail.
 */
function nb_review_notify( array $review, array $write, string $kind ) {
    $host  = (string) wp_parse_url( home_url(), PHP_URL_HOST );
    $local = $host === 'localhost' || (bool) preg_match( '/\.(test|localhost)$/', $host );
    if ( ! apply_filters( 'nb_review_send_mail', ! $local, $review, $write, $kind ) ) {
        return false;
    }
    $to   = is_email( $review['notify'] ) ? $review['notify'] : get_option( 'admin_email' );
    $mail = nb_review_format_email( $review, $write, $kind, home_url( '/review/' . $review['key'] . '/' ) );
    return wp_mail( $to, $mail['subject'], $mail['body'], array( 'Content-Type: text/plain; charset=UTF-8' ) );
}
