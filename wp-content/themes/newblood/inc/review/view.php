<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function nb_review_render_page( array $review ) {
    // The page carries live notes, so no page cache (Hummingbird, Nexcess) may store it.
    if ( ! defined( 'DONOTCACHEPAGE' ) ) define( 'DONOTCACHEPAGE', true );
    nocache_headers();
    header( 'X-Robots-Tag: noindex, nofollow', true );
    // Smush rewrites <img src> for its own lazy-loader, which this standalone page does not load.
    add_filter( 'wp_smush_should_skip_lazy_load', '__return_true' );
    add_filter( 'smush_skip_image_from_lazy_load', '__return_true' );

    $dir     = get_template_directory_uri();
    $css_uri = $dir . '/assets/css/review.css?v=' . newblood_asset_version( '/assets/css/review.css' );
    $js_uri  = $dir . '/assets/js/review.js?v=' . newblood_asset_version( '/assets/js/review.js' );

    $is_admin = current_user_can( 'manage_options' );
    $versions = $review['versions'];
    $total    = count( $versions );

    $cfg = wp_json_encode( array(
        'endpoint' => esc_url_raw( rest_url( 'newblood/v1/review/' . $review['key'] ) ),
        'versions' => array_map( function ( $v ) { return array( 'id' => $v['id'], 'name' => $v['name'] ); }, $versions ),
        'closed'   => $review['closed'],
        'admin'    => $is_admin,
        'nonce'    => $is_admin ? wp_create_nonce( 'wp_rest' ) : '',
        'initial'  => nb_review_fetch( $review['key'] ),
        'limits'   => array( 'name' => NB_REVIEW_NAME_MAX, 'note' => NB_REVIEW_NOTE_MAX ),
    ), JSON_HEX_TAG | JSON_HEX_AMP );
    if ( ! $cfg ) $cfg = 'null';

    $for = $review['client'] !== '' ? $review['client'] : '';
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="format-detection" content="telephone=no">
<title><?php echo esc_html( $review['title'] . ( $for !== '' ? ' | ' . $for : '' ) ); ?></title>
<link rel="stylesheet" href="<?php echo esc_url( $css_uri ); ?>">
</head>
<body class="nb-r">
<a class="nb-r-skip" href="#nb-r-main">Skip to the designs</a>

<header class="nb-r-top">
  <div class="nb-r-brand">
    <span class="nb-r-mark">New Blood</span>
    <?php if ( $for !== '' ) : ?><span class="nb-r-for">for <?php echo esc_html( $for ); ?></span><?php endif; ?>
  </div>
  <nav class="nb-r-tabs" aria-label="Versions">
    <a class="nb-r-tab nb-r-tab-all" href="#all" data-go="all"><span class="nb-r-tab-name">All</span></a>
    <?php foreach ( $versions as $i => $v ) : ?>
    <a class="nb-r-tab" href="#<?php echo esc_attr( $v['id'] ); ?>" data-go="<?php echo esc_attr( $v['id'] ); ?>" aria-label="<?php echo esc_attr( 'Version ' . ( $i + 1 ) . ': ' . $v['name'] ); ?>">
      <span class="nb-r-dot" style="background:<?php echo esc_attr( $v['color'] ); ?>"></span>
      <span class="nb-r-tab-num"><?php echo (int) ( $i + 1 ); ?></span>
      <span class="nb-r-tab-name"><?php echo esc_html( $v['name'] ); ?></span>
      <span class="nb-r-tab-fav" data-fav-mark="<?php echo esc_attr( $v['id'] ); ?>" hidden aria-hidden="true">&#9829;</span>
    </a>
    <?php endforeach; ?>
  </nav>
</header>

<main id="nb-r-main" class="nb-r-main">

  <section class="nb-r-screen nb-r-intro" data-screen="all">
    <h1><?php echo esc_html( $review['title'] ); ?></h1>
    <?php if ( $review['intro'] !== '' ) : ?><p class="nb-r-lede"><?php echo esc_html( $review['intro'] ); ?></p><?php endif; ?>

    <ol class="nb-r-how">
      <li><b>Look.</b> Tap a version below to see it full size.</li>
      <li><b>Pick.</b> Mark the one you like best as your favorite.</li>
      <li><b>Tell us.</b> Leave a note under any version. Everyone with this link can read the notes.</li>
    </ol>
    <?php if ( $review['closed'] ) : ?><p class="nb-r-closed">This review is closed. The notes below are kept for reference.</p><?php endif; ?>

    <div class="nb-r-cards">
      <?php foreach ( $versions as $i => $v ) : ?>
      <a class="nb-r-card" href="#<?php echo esc_attr( $v['id'] ); ?>" data-go="<?php echo esc_attr( $v['id'] ); ?>">
        <span class="nb-r-card-pic"><img class="no-lazyload" src="<?php echo esc_url( $v['thumb'] ); ?>" alt="" loading="lazy" decoding="async"></span>
        <span class="nb-r-card-text">
          <span class="nb-r-card-num">Version <?php echo (int) ( $i + 1 ); ?></span>
          <span class="nb-r-card-name"><?php echo esc_html( $v['name'] ); ?></span>
          <span class="nb-r-card-meta" data-card-meta="<?php echo esc_attr( $v['id'] ); ?>"></span>
          <span class="nb-r-card-go">Look at this one &rsaquo;</span>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
    <p class="nb-r-small">These are pictures of a design, not a working website, so the buttons in them do not do anything yet. Photos and wording are stand-ins and will change.</p>
  </section>

  <?php foreach ( $versions as $i => $v ) : $vid = $v['id']; ?>
  <section class="nb-r-screen nb-r-version" data-screen="<?php echo esc_attr( $vid ); ?>" hidden>
    <p class="nb-r-count">Version <?php echo (int) ( $i + 1 ); ?> of <?php echo (int) $total; ?></p>
    <h2><?php echo esc_html( $v['name'] ); ?></h2>
    <?php if ( $v['blurb'] !== '' ) : ?><p class="nb-r-blurb"><?php echo esc_html( $v['blurb'] ); ?></p><?php endif; ?>

    <?php if ( $v['swatches'] ) : ?>
    <ul class="nb-r-swatches" aria-label="Colors in this version">
      <?php foreach ( $v['swatches'] as $s ) : ?>
      <li><span class="nb-r-chip" style="background:<?php echo esc_attr( $s[1] ); ?>"></span><?php echo esc_html( $s[0] ); ?></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>

    <?php if ( count( $v['views'] ) > 1 ) : ?>
    <div class="nb-r-views" role="group" aria-label="What to look at">
      <?php foreach ( $v['views'] as $n => $view ) : ?>
      <button type="button" class="nb-r-view" data-view="<?php echo (int) $n; ?>" data-device="<?php echo esc_attr( $view['device'] ); ?>" aria-pressed="false"><?php echo esc_html( $view['label'] ); ?></button>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php foreach ( $v['views'] as $n => $view ) : ?>
    <figure class="nb-r-shot nb-r-shot-<?php echo esc_attr( $view['device'] ); ?>" data-shot="<?php echo (int) $n; ?>" data-device="<?php echo esc_attr( $view['device'] ); ?>" hidden>
      <button type="button" class="nb-r-zoom-open" data-zoom="<?php echo esc_url( $view['image'] ); ?>" data-zoom-width="<?php echo (int) ( $view['device'] === 'desktop' ? round( $view['width'] / 2 ) : $view['width'] ); ?>" aria-label="<?php echo esc_attr( 'Make the picture larger: ' . $view['label'] ); ?>">
        <img class="no-lazyload" data-nb-src="<?php echo esc_url( $view['image'] ); ?>" alt="<?php echo esc_attr( $v['name'] . ', ' . $view['label'] ); ?>" decoding="async"<?php if ( $view['width'] && $view['height'] ) : ?> width="<?php echo (int) $view['width']; ?>" height="<?php echo (int) $view['height']; ?>"<?php endif; ?>>
      </button>
      <figcaption>Tap the picture to make it larger.</figcaption>
    </figure>
    <?php endforeach; ?>

    <div class="nb-r-panel nb-r-favbox" data-favbox="<?php echo esc_attr( $vid ); ?>">
      <button type="button" class="nb-r-btn nb-r-fav" data-fav="<?php echo esc_attr( $vid ); ?>" aria-pressed="false"<?php disabled( $review['closed'] ); ?>>
        <span class="nb-r-heart" aria-hidden="true">&#9825;</span> <span data-fav-label>This is my favorite</span>
      </button>
      <form class="nb-r-favname" data-favname="<?php echo esc_attr( $vid ); ?>" hidden novalidate>
        <label for="nb-r-fn-<?php echo esc_attr( $vid ); ?>">Your first name</label>
        <div class="nb-r-row">
          <input id="nb-r-fn-<?php echo esc_attr( $vid ); ?>" type="text" name="author" autocomplete="given-name" autocapitalize="words" maxlength="<?php echo (int) NB_REVIEW_NAME_MAX; ?>">
          <button type="submit" class="nb-r-btn nb-r-btn-go">Save</button>
        </div>
      </form>
      <p class="nb-r-favlist" data-favlist="<?php echo esc_attr( $vid ); ?>" hidden></p>
      <p class="nb-r-msg" data-favmsg="<?php echo esc_attr( $vid ); ?>" role="status" aria-live="polite"></p>
    </div>

    <div class="nb-r-panel nb-r-notes" id="notes-<?php echo esc_attr( $vid ); ?>">
      <h3>Notes on this version</h3>
      <ul class="nb-r-notelist" data-notes="<?php echo esc_attr( $vid ); ?>"></ul>
      <p class="nb-r-none" data-none="<?php echo esc_attr( $vid ); ?>">No notes yet. Yours can be the first.</p>

      <?php if ( ! $review['closed'] ) : ?>
      <form class="nb-r-form" data-form="<?php echo esc_attr( $vid ); ?>" novalidate>
        <h4>Leave a note</h4>
        <label for="nb-r-n-<?php echo esc_attr( $vid ); ?>">Your first name</label>
        <input id="nb-r-n-<?php echo esc_attr( $vid ); ?>" type="text" name="author" autocomplete="given-name" autocapitalize="words" maxlength="<?php echo (int) NB_REVIEW_NAME_MAX; ?>">
        <label for="nb-r-b-<?php echo esc_attr( $vid ); ?>">Your note</label>
        <textarea id="nb-r-b-<?php echo esc_attr( $vid ); ?>" name="body" rows="4" maxlength="<?php echo (int) NB_REVIEW_NOTE_MAX; ?>" placeholder="What do you like? What would you change?"></textarea>
        <div class="nb-r-hp" aria-hidden="true">
          <label for="nb-r-w-<?php echo esc_attr( $vid ); ?>">Leave this empty</label>
          <input id="nb-r-w-<?php echo esc_attr( $vid ); ?>" type="text" name="website" tabindex="-1" autocomplete="off">
        </div>
        <button type="submit" class="nb-r-btn nb-r-btn-go nb-r-send">Send note</button>
        <p class="nb-r-msg" data-msg="<?php echo esc_attr( $vid ); ?>" role="status" aria-live="polite"></p>
      </form>
      <?php endif; ?>
    </div>
  </section>
  <?php endforeach; ?>

  <noscript><p class="nb-r-closed">This page needs JavaScript turned on to step through the versions and save notes. If that is a problem, call or email New Blood and we will send the pictures another way.</p></noscript>
</main>

<nav class="nb-r-bar" aria-label="Step through the versions">
  <button type="button" class="nb-r-btn nb-r-bar-back" data-step="-1">&lsaquo; Back</button>
  <button type="button" class="nb-r-btn nb-r-btn-go nb-r-bar-note" data-note-jump>Leave a note</button>
  <button type="button" class="nb-r-btn nb-r-bar-next" data-step="1">Next &rsaquo;</button>
</nav>

<div class="nb-r-zoom" hidden role="dialog" aria-modal="true" aria-label="Larger picture">
  <button type="button" class="nb-r-btn nb-r-zoom-close">Close &times;</button>
  <div class="nb-r-zoom-scroll"><img alt=""></div>
</div>

<script>window.NB_REVIEW = <?php echo $cfg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode with JSON_HEX_TAG ?>;</script>
<script src="<?php echo esc_url( $js_uri ); ?>" defer></script>
</body>
</html>
<?php
}
