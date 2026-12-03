<?php
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'NB_REVIEW_REWRITE_VERSION', '1' );

function nb_review_register_query_var( $vars ) {
    $vars[] = 'nb_review';
    return $vars;
}
add_filter( 'query_vars', 'nb_review_register_query_var' );

function nb_review_register_rewrite() {
    add_rewrite_rule( '^review/([^/]+)/?$', 'index.php?nb_review=$matches[1]', 'top' );
}
add_action( 'init', 'nb_review_register_rewrite' );

/** Themes have no activation hook, so flush once per rule version on the next request after a deploy. */
function nb_review_maybe_flush_rewrites() {
    if ( get_option( 'nb_review_rewrite_version' ) !== NB_REVIEW_REWRITE_VERSION ) {
        nb_review_register_rewrite();
        flush_rewrite_rules( false );
        update_option( 'nb_review_rewrite_version', NB_REVIEW_REWRITE_VERSION );
    }
}
add_action( 'init', 'nb_review_maybe_flush_rewrites', 20 );

/** /review/<key>/ with a real key shows the page. Anything else is an ordinary 404, which gives nothing away. */
function nb_review_template_redirect() {
    $key = get_query_var( 'nb_review' );
    if ( ! $key ) return;
    $review = nb_review_get( strtolower( (string) $key ) );
    if ( ! $review ) {
        global $wp_query;
        $wp_query->set_404();
        status_header( 404 );
        return;
    }
    nb_review_render_page( $review );
    exit;
}
add_action( 'template_redirect', 'nb_review_template_redirect' );

/** Keep the private pages out of Yoast's canonical redirect guessing. */
function nb_review_no_canonical_guess( $redirect ) {
    return get_query_var( 'nb_review' ) ? false : $redirect;
}
add_filter( 'redirect_canonical', 'nb_review_no_canonical_guess' );
