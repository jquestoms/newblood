#!/usr/bin/env python3
"""Build a client review folder for the /review/<key>/ page on newblood.com.

Usage:
    python3 ~/Herd/newblood/scripts/make-review.py <path/to/review.config.json>
    python3 ~/Herd/newblood/scripts/make-review.py <config> --check   # validate only

Reads a small config file kept in the CLIENT project (never in this public
repo), resizes that project's screenshots to web-sized JPEGs, and writes them
with a review.json into wp-content/uploads/nb-reviews/<key>/ here, where the
theme's review module serves them. How the page works: docs/review-pages.md.

Local only: this never uploads anything. Needs ImageMagick (`magick`).

The key is the private address. It is made once and kept in review-key.txt
beside the config, so a rebuild keeps the same link.

Config (paths are relative to the config file):

    {
      "prefix": "clientname",              lowercase letters/digits/hyphens; start of the key
      "client": "Client name as they write it",
      "title": "Four looks for your new website",
      "intro": "One or two plain sentences.",
      "notify": "optional address for notices",
      "views": [                           at most three, so the buttons fit a phone
        {"label": "On a phone", "device": "phone", "file": "home-phone.png", "width": 780},
        {"label": "On a computer", "device": "desktop", "file": "home-desktop.png", "width": 2560}
      ],
      "thumb": {"file": "home-phone.png", "crop": "780x1000+0+0", "width": 468},
      "versions": [
        {"id": "v1", "name": "Cream and Terracotta", "blurb": "One sentence.",
         "color": "#35261E", "swatches": [["Cream", "#F7EEDC"]], "dir": "v1"}
      ]
    }

Each version's screenshots are read from <dir>/<file>; "dir" defaults to the id.
"""
import json
import re
import secrets
import shutil
import string
import subprocess
import sys
from pathlib import Path

UPLOADS = Path(__file__).resolve().parent.parent / "wp-content/uploads/nb-reviews"
KEY_RE = re.compile(r"^[a-z0-9][a-z0-9-]{15,63}$")
ID_RE = re.compile(r"^[a-z0-9][a-z0-9-]*$")
HEX_RE = re.compile(r"^#[0-9A-Fa-f]{6}$")


def fail(msg: str) -> None:
    sys.exit(f"make-review: {msg}")


def check(cfg: dict, base: Path) -> None:
    """Stop with a plain message before any file is written."""
    for field in ("prefix", "client", "title", "views", "versions"):
        if not cfg.get(field):
            fail(f'config is missing "{field}"')
    if not re.match(r"^[a-z0-9][a-z0-9-]{1,30}$", cfg["prefix"]):
        fail('"prefix" must be 2 to 31 lowercase letters, digits or hyphens')
    if len(cfg["views"]) > 3:
        fail("more than three views will not fit the buttons on a phone")
    for view in cfg["views"]:
        if view.get("device") not in ("phone", "desktop"):
            fail(f'view "{view.get("label")}": device must be "phone" or "desktop"')
        if not view.get("label") or not view.get("file") or not view.get("width"):
            fail("every view needs a label, a file and a width")
    seen = set()
    for v in cfg["versions"]:
        vid = v.get("id", "")
        if not ID_RE.match(vid) or vid in seen:
            fail(f'version id "{vid}" is missing, repeated, or not lowercase letters/digits/hyphens')
        seen.add(vid)
        if not v.get("name"):
            fail(f'version "{vid}" needs a name')
        if v.get("color") and not HEX_RE.match(v["color"]):
            fail(f'version "{vid}": color must look like #35261E')
        files = [view["file"] for view in cfg["views"]]
        if cfg.get("thumb"):
            files.append(cfg["thumb"]["file"])
        for name in files:
            src = base / v.get("dir", vid) / name
            if not src.is_file():
                fail(f"missing screenshot: {src}")
    if not shutil.which("magick"):
        fail("ImageMagick is not installed (brew install imagemagick)")


def key_for(cfg: dict, base: Path) -> str:
    key_file = base / "review-key.txt"
    if key_file.exists():
        k = key_file.read_text().strip()
        if not KEY_RE.match(k):
            fail(f"{key_file} does not hold a valid key")
        return k
    alphabet = string.ascii_lowercase + string.digits
    k = cfg["prefix"] + "-" + "".join(secrets.choice(alphabet) for _ in range(22))
    key_file.write_text(k + "\n")
    return k


def magick(*args) -> None:
    subprocess.run(["magick", *map(str, args)], check=True)


def size(path: Path):
    out = subprocess.run(["magick", "identify", "-format", "%w %h", str(path)],
                         check=True, capture_output=True, text=True)
    w, h = out.stdout.split()
    return int(w), int(h)


def main() -> None:
    args = [a for a in sys.argv[1:] if not a.startswith("--")]
    if len(args) != 1:
        fail("usage: make-review.py <review.config.json> [--check]")
    cfg_path = Path(args[0]).expanduser().resolve()
    if not cfg_path.is_file():
        fail(f"no config at {cfg_path}")
    base = cfg_path.parent
    cfg = json.loads(cfg_path.read_text())
    check(cfg, base)
    if "--check" in sys.argv:
        print("config and screenshots look right; nothing written")
        return

    k = key_for(cfg, base)
    out = UPLOADS / k
    out.mkdir(parents=True, exist_ok=True)
    (UPLOADS / "index.html").write_text("")  # no folder listing
    (out / "index.html").write_text("")

    versions = []
    for v in cfg["versions"]:
        vid = v["id"]
        src_dir = base / v.get("dir", vid)
        views = []
        for view in cfg["views"]:
            name = f"{vid}-{Path(view['file']).stem}.jpg"
            magick(src_dir / view["file"], "-resize", f"{int(view['width'])}x>", "-strip",
                   "-interlace", "Plane", "-sampling-factor", "4:4:4", "-quality", "82", out / name)
            w, h = size(out / name)
            views.append({"label": view["label"], "device": view["device"], "image": name,
                          "width": w, "height": h})
        entry = {"id": vid, "name": v["name"], "blurb": v.get("blurb", ""), "color": v.get("color", "")}
        thumb = cfg.get("thumb")
        if thumb:
            name = f"{vid}-thumb.jpg"
            cmd = [src_dir / thumb["file"]]
            if thumb.get("crop"):
                cmd += ["-crop", thumb["crop"], "+repage"]
            cmd += ["-resize", f"{int(thumb.get('width', 468))}x", "-strip", "-quality", "82", out / name]
            magick(*cmd)
            entry["thumb"] = name
        entry["swatches"] = v.get("swatches", [])
        entry["views"] = views
        versions.append(entry)

    review = {"client": cfg["client"], "title": cfg["title"], "intro": cfg.get("intro", "")}
    if cfg.get("notify"):
        review["notify"] = cfg["notify"]
    review["closed"] = bool(cfg.get("closed", False))
    review["versions"] = versions
    (out / "review.json").write_text(json.dumps(review, indent=1, ensure_ascii=False) + "\n")

    total = sum(p.stat().st_size for p in out.glob("*.jpg"))
    print(f"folder: {out}")
    print(f"images: {len(list(out.glob('*.jpg')))} files, {total / 1e6:.1f} MB")
    print(f"local:  http://newblood.test/review/{k}/")
    print(f"live:   upload that folder to public_html/wp-content/uploads/nb-reviews/{k}/")


if __name__ == "__main__":
    main()
