<?php
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'NB_REVIEW_DB_VERSION', '1' );

function nb_review_table_name() {
    global $wpdb;
    return $wpdb->prefix . 'nb_review_notes';
}

/** Create/upgrade the notes table. Idempotent (dbDelta). */
function nb_review_install_table() {
    global $wpdb;
    $table   = nb_review_table_name();
    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE {$table} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        review_key VARCHAR(64) NOT NULL DEFAULT '',
        version VARCHAR(32) NOT NULL DEFAULT '',
        kind VARCHAR(8) NOT NULL DEFAULT 'note',
        author VARCHAR(60) NOT NULL DEFAULT '',
        author_key VARCHAR(60) NOT NULL DEFAULT '',
        body TEXT NOT NULL,
        created_at DATETIME NOT NULL,
        ip VARCHAR(45) NOT NULL DEFAULT '',
        hidden TINYINT(1) NOT NULL DEFAULT 0,
        PRIMARY KEY  (id),
        KEY review_key (review_key)
    ) {$charset};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
    if ( $wpdb->last_error === '' ) {
        update_option( 'nb_review_db_version', NB_REVIEW_DB_VERSION );
    }
}

function nb_review_maybe_migrate() {
    if ( get_option( 'nb_review_db_version' ) !== NB_REVIEW_DB_VERSION ) {
        nb_review_install_table();
    }
}
add_action( 'after_setup_theme', 'nb_review_maybe_migrate' );

function nb_review_insert( string $key, array $write, string $kind ) {
    global $wpdb;
    $ok = $wpdb->insert(
        nb_review_table_name(),
        array(
            'review_key' => $key,
            'version'    => $write['version'],
            'kind'       => $kind,
            'author'     => $write['author'],
            'author_key' => nb_review_author_key( $write['author'] ),
            'body'       => $write['body'],
            'created_at' => gmdate( 'Y-m-d H:i:s' ),
            'ip'         => isset( $_SERVER['REMOTE_ADDR'] ) ? substr( (string) $_SERVER['REMOTE_ADDR'], 0, 45 ) : '',
        ),
        array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
    );
    return $ok ? (int) $wpdb->insert_id : 0;
}

/**
 * One favorite per person per review. Choosing the same version again takes
 * it back. Returns 'set' or 'cleared'.
 */
function nb_review_toggle_favorite( string $key, array $write ): string {
    global $wpdb;
    $table = nb_review_table_name();
    $who   = nb_review_author_key( $write['author'] );
    $had   = $wpdb->get_var( $wpdb->prepare(
        "SELECT version FROM {$table} WHERE review_key = %s AND kind = 'fav' AND author_key = %s AND hidden = 0 ORDER BY id DESC LIMIT 1",
        $key, $who
    ) );
    $wpdb->query( $wpdb->prepare(
        "UPDATE {$table} SET hidden = 1 WHERE review_key = %s AND kind = 'fav' AND author_key = %s",
        $key, $who
    ) );
    if ( $had === $write['version'] ) {
        return 'cleared';
    }
    nb_review_insert( $key, $write, 'fav' );
    return 'set';
}

/** Everything the page shows: notes oldest first, and current favorites. */
function nb_review_fetch( string $key ): array {
    global $wpdb;
    $table = nb_review_table_name();
    $rows  = $wpdb->get_results( $wpdb->prepare(
        "SELECT id, version, kind, author, body, created_at FROM {$table} WHERE review_key = %s AND hidden = 0 ORDER BY id ASC LIMIT 1000",
        $key
    ), ARRAY_A );
    $out = array( 'notes' => array(), 'favs' => array() );
    foreach ( (array) $rows as $r ) {
        if ( $r['kind'] === 'fav' ) {
            $out['favs'][] = array( 'version' => $r['version'], 'author' => $r['author'] );
        } else {
            $out['notes'][] = array(
                'id'      => (int) $r['id'],
                'version' => $r['version'],
                'author'  => $r['author'],
                'body'    => $r['body'],
                'when'    => str_replace( ' ', 'T', $r['created_at'] ) . 'Z',
            );
        }
    }
    return $out;
}

/** Hide, never delete: a removed note stays in the table for the record. */
function nb_review_hide( string $key, int $id ): bool {
    global $wpdb;
    return (bool) $wpdb->update(
        nb_review_table_name(),
        array( 'hidden' => 1 ),
        array( 'id' => $id, 'review_key' => $key, 'kind' => 'note' ),
        array( '%d' ),
        array( '%d', '%s', '%s' )
    );
}
