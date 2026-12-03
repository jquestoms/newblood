<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * The key is the folder name and the only thing protecting the page, so it
 * must be long. Lowercase letters, digits and hyphens, 16 to 64 characters.
 */
function nb_review_valid_key( $key ): bool {
    return is_string( $key ) && preg_match( '/^[a-z0-9][a-z0-9-]{15,63}$/', $key ) === 1;
}

function nb_review_valid_image( $name ): bool {
    return is_string( $name ) && preg_match( '/^[a-z0-9][a-z0-9._-]{0,80}\.(jpe?g|png|webp)$/', $name ) === 1;
}

function nb_review_valid_hex( $hex ): bool {
    return is_string( $hex ) && preg_match( '/^#[0-9a-fA-F]{6}$/', $hex ) === 1;
}

/**
 * Turn a decoded review.json into the shape the page uses. Anything that
 * does not validate is dropped. Returns null when no usable version is left.
 */
function nb_review_normalize( $raw, string $key, string $base_url ): ?array {
    if ( ! is_array( $raw ) || empty( $raw['versions'] ) || ! is_array( $raw['versions'] ) ) {
        return null;
    }
    $text = function ( $v ) { return is_string( $v ) ? sanitize_text_field( $v ) : ''; };
    $base = rtrim( $base_url, '/' ) . '/';

    $versions = array();
    $seen     = array();
    foreach ( $raw['versions'] as $v ) {
        if ( ! is_array( $v ) || empty( $v['id'] ) || ! is_string( $v['id'] ) ) continue;
        if ( preg_match( '/^[a-z0-9][a-z0-9-]{0,31}$/', $v['id'] ) !== 1 || isset( $seen[ $v['id'] ] ) ) continue;

        $views = array();
        foreach ( ( isset( $v['views'] ) && is_array( $v['views'] ) ) ? $v['views'] : array() as $view ) {
            if ( ! is_array( $view ) || ! isset( $view['image'] ) || ! nb_review_valid_image( $view['image'] ) ) continue;
            $views[] = array(
                'label'  => $text( isset( $view['label'] ) ? $view['label'] : '' ) ?: 'View',
                'device' => ( isset( $view['device'] ) && $view['device'] === 'desktop' ) ? 'desktop' : 'phone',
                'image'  => $base . $view['image'],
                'width'  => isset( $view['width'] ) ? max( 0, (int) $view['width'] ) : 0,
                'height' => isset( $view['height'] ) ? max( 0, (int) $view['height'] ) : 0,
            );
        }
        if ( ! $views ) continue;

        $swatches = array();
        foreach ( ( isset( $v['swatches'] ) && is_array( $v['swatches'] ) ) ? $v['swatches'] : array() as $s ) {
            if ( is_array( $s ) && isset( $s[0], $s[1] ) && nb_review_valid_hex( $s[1] ) ) {
                $swatches[] = array( $text( $s[0] ), $s[1] );
            }
        }

        $seen[ $v['id'] ] = true;
        $versions[] = array(
            'id'       => $v['id'],
            'name'     => $text( isset( $v['name'] ) ? $v['name'] : '' ) ?: 'Version ' . ( count( $versions ) + 1 ),
            'blurb'    => $text( isset( $v['blurb'] ) ? $v['blurb'] : '' ),
            'color'    => ( isset( $v['color'] ) && nb_review_valid_hex( $v['color'] ) ) ? $v['color'] : '#555B66',
            'thumb'    => ( isset( $v['thumb'] ) && nb_review_valid_image( $v['thumb'] ) ) ? $base . $v['thumb'] : $views[0]['image'],
            'swatches' => $swatches,
            'views'    => $views,
        );
    }
    if ( ! $versions ) return null;

    return array(
        'key'      => $key,
        'client'   => $text( isset( $raw['client'] ) ? $raw['client'] : '' ),
        'title'    => $text( isset( $raw['title'] ) ? $raw['title'] : '' ) ?: 'Design versions for review',
        'intro'    => $text( isset( $raw['intro'] ) ? $raw['intro'] : '' ),
        'notify'   => ( isset( $raw['notify'] ) && is_string( $raw['notify'] ) ) ? $raw['notify'] : '',
        'closed'   => ! empty( $raw['closed'] ),
        'versions' => $versions,
    );
}

/**
 * Load one review from uploads/nb-reviews/<key>/review.json, or null.
 */
function nb_review_get( $key ): ?array {
    if ( ! nb_review_valid_key( $key ) ) return null;
    $up   = wp_upload_dir( null, false );
    $file = trailingslashit( $up['basedir'] ) . 'nb-reviews/' . $key . '/review.json';
    if ( ! is_readable( $file ) ) return null;
    $raw = json_decode( (string) file_get_contents( $file ), true );
    $url = set_url_scheme( trailingslashit( $up['baseurl'] ) . 'nb-reviews/' . $key );
    // Root-relative, so the same folder works on newblood.test and newblood.com.
    $path = (string) wp_parse_url( $url, PHP_URL_PATH );
    return nb_review_normalize( $raw, $key, $path );
}

function nb_review_version( array $review, $id ): ?array {
    foreach ( $review['versions'] as $v ) {
        if ( $v['id'] === $id ) return $v;
    }
    return null;
}
