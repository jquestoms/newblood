<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! defined( 'NB_REVIEW_NAME_MAX' ) ) define( 'NB_REVIEW_NAME_MAX', 40 );
if ( ! defined( 'NB_REVIEW_NOTE_MAX' ) ) define( 'NB_REVIEW_NOTE_MAX', 1500 );

function nb_review_cut( string $s, int $max ): string {
    return function_exists( 'mb_substr' ) ? mb_substr( $s, 0, $max ) : substr( $s, 0, $max );
}

function nb_review_clean_author( $s ): string {
    $s = sanitize_text_field( is_string( $s ) ? $s : '' );
    $s = trim( (string) preg_replace( '/\s+/', ' ', $s ) );
    return trim( nb_review_cut( $s, NB_REVIEW_NAME_MAX ) );
}

function nb_review_clean_body( $s ): string {
    $s = sanitize_textarea_field( is_string( $s ) ? $s : '' );
    $s = str_replace( array( "\r\n", "\r" ), "\n", $s );
    $s = (string) preg_replace( "/\n{3,}/", "\n\n", $s );
    return trim( nb_review_cut( trim( $s ), NB_REVIEW_NOTE_MAX ) );
}

/** "Sam", " sam " and "SAM" are one person when counting favorites. */
function nb_review_author_key( string $author ): string {
    return function_exists( 'mb_strtolower' ) ? mb_strtolower( $author ) : strtolower( $author );
}

/**
 * Check one write against the review. $kind is 'note' or 'fav'.
 * Returns array( 'ok' => true, 'version', 'author', 'body' ) or
 * array( 'ok' => false, 'error' => code, 'message' => plain words ).
 */
function nb_review_check_write( $raw, array $review, string $kind ): array {
    $raw  = is_array( $raw ) ? $raw : array();
    $fail = function ( $code, $message ) { return array( 'ok' => false, 'error' => $code, 'message' => $message ); };

    if ( ! empty( $review['closed'] ) ) {
        return $fail( 'closed', 'This review is closed, so new notes are not being taken. Please call or email New Blood instead.' );
    }
    // Honeypot: people never see this field, so anything in it came from a bot.
    if ( isset( $raw['website'] ) && $raw['website'] !== '' ) {
        return $fail( 'spam', 'That did not go through. Please try again.' );
    }
    $version = isset( $raw['version'] ) && is_string( $raw['version'] ) ? $raw['version'] : '';
    if ( ! nb_review_version( $review, $version ) ) {
        return $fail( 'version', 'That did not go through. Please reload the page and try again.' );
    }
    $author = nb_review_clean_author( isset( $raw['author'] ) ? $raw['author'] : '' );
    if ( $author === '' ) {
        return $fail( 'name', 'Please add your first name so the others know who the note is from.' );
    }
    $body = '';
    if ( $kind === 'note' ) {
        $body = nb_review_clean_body( isset( $raw['body'] ) ? $raw['body'] : '' );
        if ( $body === '' ) {
            return $fail( 'empty', 'Please write a note first.' );
        }
    }
    return array( 'ok' => true, 'version' => $version, 'author' => $author, 'body' => $body );
}

/** Plain-text notice to New Blood. No em dashes (house rule for anything a client might be forwarded). */
function nb_review_format_email( array $review, array $write, string $kind, string $url ): array {
    $version = nb_review_version( $review, $write['version'] );
    $vname   = $version ? $version['name'] : $write['version'];
    $client  = $review['client'] !== '' ? $review['client'] : 'client';
    if ( $kind === 'fav' ) {
        $subject = 'Review favorite: ' . $write['author'] . ' chose ' . $vname . ' (' . $client . ')';
        $body    = $write['author'] . ' marked "' . $vname . '" as a favorite.';
    } else {
        $subject = 'Review note: ' . $write['author'] . ' on ' . $vname . ' (' . $client . ')';
        $body    = $write['author'] . ' left a note on "' . $vname . '":' . "\n\n" . $write['body'];
    }
    return array( 'subject' => $subject, 'body' => $body . "\n\nSee everything: " . $url . "\n" );
}
