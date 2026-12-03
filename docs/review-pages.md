# Client review pages (`/review/<key>/`)

A private page where a client steps through design versions, marks a favorite, and leaves notes that everyone holding the link can read. Built 12/2026. Code: `wp-content/themes/newblood/inc/review/`, `assets/css/review.css`, `assets/js/review.js`. Test: `tests/review/test-notes.php`.

## How it works

- One review is one folder: `wp-content/uploads/nb-reviews/<key>/` holding `review.json` and the images. `uploads/` is not in git, so client work never lands in this public repo.
- The **key is the only lock**. It must be 16 to 64 characters, lowercase letters, digits and hyphens, and hard to guess (a readable prefix plus 20 or more random characters). No login, no password. A wrong key gives the normal 404.
- The page is standalone (no theme header or footer), `noindex`, never cached, and not in any menu or sitemap.
- Notes and favorites live in the table `{prefix}nb_review_notes`, created on first load. Nothing is ever deleted: a removed note or a changed favorite is marked hidden.
- No names, prices or contract details belong on the page: anyone with the link can read it.

## `review.json`

```json
{
  "client": "Client name as they would write it",
  "title": "Four looks for your new website",
  "intro": "One or two plain sentences.",
  "notify": "optional address for notices; defaults to the site admin email",
  "closed": false,
  "versions": [
    {
      "id": "v1",
      "name": "Cream and Terracotta",
      "blurb": "One sentence on what makes this one different.",
      "color": "#35261E",
      "thumb": "v1-thumb.jpg",
      "swatches": [["Cream", "#F7EEDC"], ["Espresso", "#35261E"]],
      "views": [
        {"label": "On a phone", "device": "phone", "image": "v1-home-phone.jpg", "width": 780, "height": 3280},
        {"label": "On a computer", "device": "desktop", "image": "v1-home-desktop.jpg", "width": 2560, "height": 5488}
      ]
    }
  ]
}
```

- `id`: lowercase letters, digits, hyphens. Do not change it once notes exist (notes are filed under it).
- `views`: the first `phone` view opens by default on a phone, the first `desktop` view on a computer. Phone screenshots at 780px wide and desktop at 2560px wide (both 2x) enlarge well. Keep it to three views so the buttons fit a phone.
- Image names: lowercase, no folders, `.jpg` `.png` or `.webp`. Anything that does not validate is dropped without an error.

## Adding a review

1. Make the key and the folder under `wp-content/uploads/nb-reviews/`.
2. Build the folder with the shared builder: write a `review.config.json` in the client project (the format is in the docstring of `scripts/make-review.py`: prefix, client, title, intro, views, thumb, versions with their descriptions), then run `python3 ~/Herd/newblood/scripts/make-review.py <path/to/review.config.json>` (`--check` validates without writing). It makes the key once (kept in `review-key.txt` beside the config), exports the JPEGs and writes `review.json`. The config and screenshots stay in the client project, never in this public repo.
3. Open `http://newblood.test/review/<key>/` and try it at phone and desktop width.
4. To go live: deploy the theme if the module is not on production yet (`./deploy.sh`), then upload the one folder to `public_html/wp-content/uploads/nb-reviews/<key>/`. **`deploy.sh` ships the theme only; it never touches uploads.**

## Running one

- **Notices:** each note and each new favorite emails New Blood. Mail is skipped on a local copy (`.test`, `localhost`), so trying the page never sends anything.
- **Removing a note:** sign in to WordPress as an admin in the same browser, open the review page, and a "Remove this note" link shows under every note.
- **Closing a review:** set `"closed": true` in `review.json`. The page and its notes stay readable; the forms and the favorite button go away.
- **Retiring a review:** delete the folder. The address then 404s. The notes stay in the table.
- Limits: 40 characters for a name, 1,500 for a note, 30 writes per address per review in 10 minutes. A hidden honeypot field catches form bots.

## Go-live checks (first time on production, and after any caching or security plugin change)

1. Load the page twice; the response headers say `no-store` both times and no cache plugin (Hummingbird, the host's page cache) has stored it. Same for `/wp-json/newblood/v1/review/<key>/notes`.
2. The pictures show. (Smush lazy-load once swapped them out; the page opts out with `no-lazyload` and two filters.)
3. With CleanTalk and Defender active, post a test note from a phone on cellular. It appears at once, and again after a reload.
4. The notice email arrives.
5. Remove the test note as admin before the link goes to the client.

## Tests

```
php -d zend.assertions=1 -d assert.exception=1 wp-content/themes/newblood/tests/review/test-notes.php
```
