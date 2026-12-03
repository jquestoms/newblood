<?php
/**
 * New Blood Review module bootstrap.
 *
 * A private page at /review/<key>/ where a client steps through design
 * versions and leaves notes that everyone holding the link can read.
 * Each review is a folder of images plus a review.json under
 * wp-content/uploads/nb-reviews/<key>/ (uploads is not in git, so client
 * work never lands in the public repo). How to add one: docs/review-pages.md
 */
if ( ! defined( 'ABSPATH' ) ) exit;

require_once __DIR__ . '/store.php';
require_once __DIR__ . '/notes.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/routing.php';
require_once __DIR__ . '/rest.php';
require_once __DIR__ . '/view.php';
