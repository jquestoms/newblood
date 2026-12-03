<?php
// Pure-logic checks for the review module. Run:
//   php -d zend.assertions=1 -d assert.exception=1 tests/review/test-notes.php
require dirname( __DIR__ ) . '/discovery/bootstrap.php';
require dirname( __DIR__, 2 ) . '/inc/review/store.php';
require dirname( __DIR__, 2 ) . '/inc/review/notes.php';

// ---- keys ----
assert( nb_review_valid_key( 'acme-k3v8x2m5q7r1t9w4z6b0nd' ), 'long key accepted' );
assert( ! nb_review_valid_key( 'short-key' ), 'short key refused' );
assert( ! nb_review_valid_key( 'Acme-k3v8x2m5q7r1t9w4z6b0nd' ), 'capital refused' );
assert( ! nb_review_valid_key( '../../wp-config-aaaaaaaaaaaa' ), 'path characters refused' );
assert( ! nb_review_valid_key( null ), 'non-string refused' );
assert( ! nb_review_valid_image( '../secret.jpg' ), 'image path escape refused' );
assert( ! nb_review_valid_image( 'shell.php' ), 'non-image refused' );
assert( nb_review_valid_image( 'v1-home-phone.jpg' ), 'plain image accepted' );

// ---- normalize ----
$raw = array(
    'client'   => 'Acme <b>Co</b>',
    'title'    => 'Two looks',
    'versions' => array(
        array( 'id' => 'v1', 'name' => 'First', 'color' => '#123456', 'swatches' => array( array( 'Ink', '#000000' ), array( 'Bad', 'red' ) ),
               'views' => array(
                   array( 'label' => 'Phone', 'device' => 'phone', 'image' => 'v1-phone.jpg', 'width' => 780, 'height' => 3000 ),
                   array( 'label' => 'Evil', 'device' => 'desktop', 'image' => '../../wp-config.php' ),
               ) ),
        array( 'id' => 'BAD ID', 'name' => 'Dropped', 'views' => array( array( 'image' => 'x.jpg' ) ) ),
        array( 'id' => 'v2', 'name' => 'No pictures', 'views' => array( array( 'image' => 'nope.txt' ) ) ),
        array( 'id' => 'v1', 'name' => 'Duplicate id', 'views' => array( array( 'image' => 'dup.jpg' ) ) ),
    ),
);
$review = nb_review_normalize( $raw, 'acme-k3v8x2m5q7r1t9w4z6b0nd', '/wp-content/uploads/nb-reviews/acme-k3v8x2m5q7r1t9w4z6b0nd' );
assert( is_array( $review ), 'review built' );
assert( $review['client'] === 'Acme Co', 'client name stripped of tags' );
assert( count( $review['versions'] ) === 1, 'bad id, pictureless and duplicate versions dropped' );
assert( count( $review['versions'][0]['views'] ) === 1, 'view with a bad image dropped' );
assert( $review['versions'][0]['views'][0]['image'] === '/wp-content/uploads/nb-reviews/acme-k3v8x2m5q7r1t9w4z6b0nd/v1-phone.jpg', 'image path built' );
assert( count( $review['versions'][0]['swatches'] ) === 1, 'swatch with a bad color dropped' );
assert( $review['closed'] === false, 'open by default' );
assert( nb_review_normalize( array( 'versions' => array() ), 'k', '/x' ) === null, 'no versions gives null' );
assert( nb_review_normalize( 'not an array', 'k', '/x' ) === null, 'garbage gives null' );

// ---- writes ----
$ok = nb_review_check_write( array( 'version' => 'v1', 'author' => "  Pat   <i>Q</i> ", 'body' => " Like it.\r\n\r\n\r\n\r\nMore. ", 'website' => '' ), $review, 'note' );
assert( $ok['ok'] === true, 'good note accepted' );
assert( $ok['author'] === 'Pat Q', 'name cleaned' );
assert( $ok['body'] === "Like it.\n\nMore.", 'note cleaned and blank lines collapsed' );

$bot = nb_review_check_write( array( 'version' => 'v1', 'author' => 'Pat', 'body' => 'hi', 'website' => 'http://spam' ), $review, 'note' );
assert( $bot['ok'] === false && $bot['error'] === 'spam', 'honeypot refuses' );

$noname = nb_review_check_write( array( 'version' => 'v1', 'author' => '   ', 'body' => 'hi' ), $review, 'note' );
assert( $noname['ok'] === false && $noname['error'] === 'name', 'missing name refused' );

$empty = nb_review_check_write( array( 'version' => 'v1', 'author' => 'Pat', 'body' => " \n " ), $review, 'note' );
assert( $empty['ok'] === false && $empty['error'] === 'empty', 'empty note refused' );

$fav = nb_review_check_write( array( 'version' => 'v1', 'author' => 'Pat' ), $review, 'fav' );
assert( $fav['ok'] === true && $fav['body'] === '', 'favorite needs no note' );

$unknown = nb_review_check_write( array( 'version' => 'v9', 'author' => 'Pat', 'body' => 'hi' ), $review, 'note' );
assert( $unknown['ok'] === false && $unknown['error'] === 'version', 'unknown version refused' );

$closed = $review; $closed['closed'] = true;
$shut = nb_review_check_write( array( 'version' => 'v1', 'author' => 'Pat', 'body' => 'hi' ), $closed, 'note' );
assert( $shut['ok'] === false && $shut['error'] === 'closed', 'closed review refuses' );

$long = nb_review_check_write( array( 'version' => 'v1', 'author' => str_repeat( 'n', 200 ), 'body' => str_repeat( 'x', 5000 ) ), $review, 'note' );
assert( strlen( $long['author'] ) === NB_REVIEW_NAME_MAX && strlen( $long['body'] ) === NB_REVIEW_NOTE_MAX, 'name and note cut to their limits' );

assert( nb_review_author_key( 'SAM' ) === nb_review_author_key( 'Sam' ), 'same person whatever the capitals' );

// ---- notice email ----
$mail = nb_review_format_email( $review, $ok, 'note', 'https://example.com/review/k/' );
assert( strpos( $mail['subject'], 'Pat Q on First' ) !== false, 'subject names the person and the version' );
assert( strpos( $mail['subject'] . $mail['body'], "\u{2014}" ) === false, 'no em dash' );
assert( strpos( $mail['body'], 'Like it.' ) !== false, 'body carries the note' );

echo "review: all assertions passed\n";
