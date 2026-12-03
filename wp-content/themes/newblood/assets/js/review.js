/* New Blood review page: step through design versions, pick a favorite, leave notes. */
(function () {
  'use strict';
  var cfg = window.NB_REVIEW;
  if (!cfg || !cfg.versions) return;

  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var order = cfg.versions.map(function (v) { return v.id; });
  var names = {};
  cfg.versions.forEach(function (v) { names[v.id] = v.name; });

  var state = {
    current: 'all',
    notes: (cfg.initial && cfg.initial.notes) || [],
    favs: (cfg.initial && cfg.initial.favs) || [],
    name: ''
  };

  /* ---- remembered first name (a convenience only; the page works without it) ---- */
  try { state.name = localStorage.getItem('nbReviewName') || ''; } catch (e) {}
  function setName(n) {
    state.name = n;
    try { localStorage.setItem('nbReviewName', n); } catch (e) {}
    $$('input[name="author"]').forEach(function (i) { if (!i.value) i.value = n; });
  }
  function sameName(a, b) { return String(a).trim().toLowerCase() === String(b).trim().toLowerCase(); }

  /* ---- talking to the server ---- */
  function call(method, path, body, admin) {
    var opts = { method: method, headers: { 'Accept': 'application/json' }, cache: 'no-store', credentials: admin ? 'same-origin' : 'omit' };
    if (body) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
    if (admin && cfg.nonce) opts.headers['X-WP-Nonce'] = cfg.nonce;
    var url = cfg.endpoint + path + (method === 'GET' ? (path.indexOf('?') < 0 ? '?' : '&') + 't=' + Date.now() : '');
    return fetch(url, opts).then(function (res) {
      return res.json().catch(function () { return {}; }).then(function (data) {
        if (!res.ok || !data.ok) {
          throw new Error(data.message || 'That did not go through. Please check your connection and try again.');
        }
        return data;
      });
    }, function () {
      throw new Error('That did not go through. Please check your connection and try again.');
    });
  }
  function take(data) {
    if (data.notes) state.notes = data.notes;
    if (data.favs) state.favs = data.favs;
    paint();
  }
  function refresh() { call('GET', '/notes').then(take).catch(function () {}); }

  /* ---- drawing notes, counts and favorites ---- */
  function when(iso) {
    var d = new Date(iso);
    if (isNaN(d)) return '';
    try {
      return d.toLocaleString(undefined, { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' });
    } catch (e) { return d.toDateString(); }
  }
  function listNames(arr) {
    if (arr.length < 2) return arr.join('');
    return arr.slice(0, -1).join(', ') + ' and ' + arr[arr.length - 1];
  }
  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text != null) n.textContent = text;
    return n;
  }

  function paint() {
    order.forEach(function (id) {
      var notes = state.notes.filter(function (n) { return n.version === id; });
      var favs = state.favs.filter(function (f) { return f.version === id; }).map(function (f) { return f.author; });
      var mine = !!state.name && favs.some(function (a) { return sameName(a, state.name); });

      var list = $('[data-notes="' + id + '"]');
      list.textContent = '';
      notes.forEach(function (n) {
        var li = el('li', 'nb-r-note');
        var head = el('p', 'nb-r-note-head');
        head.appendChild(el('b', null, n.author));
        head.appendChild(el('span', null, when(n.when)));
        li.appendChild(head);
        li.appendChild(el('p', 'nb-r-note-body', n.body));
        if (cfg.admin) {
          var rm = el('button', 'nb-r-note-rm', 'Remove this note');
          rm.type = 'button';
          rm.setAttribute('data-rm', n.id);
          li.appendChild(rm);
        }
        list.appendChild(li);
      });
      $('[data-none="' + id + '"]').hidden = notes.length > 0;

      var favlist = $('[data-favlist="' + id + '"]');
      favlist.hidden = favs.length === 0;
      favlist.textContent = favs.length ? 'Favorite of ' + listNames(favs) + '.' : '';

      var btn = $('[data-fav="' + id + '"]');
      btn.setAttribute('aria-pressed', mine ? 'true' : 'false');
      $('.nb-r-heart', btn).textContent = mine ? '♥' : '♡';
      $('[data-fav-label]', btn).textContent = mine ? 'Your favorite (tap to undo)' : 'This is my favorite';

      $('[data-fav-mark="' + id + '"]').hidden = favs.length === 0;

      var bits = [];
      if (favs.length) bits.push('♥ ' + listNames(favs));
      if (notes.length) bits.push(notes.length === 1 ? '1 note' : notes.length + ' notes');
      $('[data-card-meta="' + id + '"]').textContent = bits.join('  ·  ');
    });
  }

  /* ---- moving between screens ---- */
  var wide = window.matchMedia('(min-width: 760px)');
  function pickView(section, index) {
    var shots = $$('[data-shot]', section);
    if (!shots.length) return;
    if (index == null) {
      var want = wide.matches ? 'desktop' : 'phone';
      index = 0;
      for (var i = 0; i < shots.length; i++) {
        if (shots[i].getAttribute('data-device') === want) { index = i; break; }
      }
    }
    shots.forEach(function (s, i) { s.hidden = i !== index; });
    // Large pictures are fetched only when first shown (native lazy loading is unreliable for hidden images).
    var pic = $('img[data-nb-src]', shots[index]);
    if (pic) { pic.src = pic.getAttribute('data-nb-src'); pic.removeAttribute('data-nb-src'); }
    $$('[data-view]', section).forEach(function (b, i) { b.setAttribute('aria-pressed', i === index ? 'true' : 'false'); });
    section.setAttribute('data-picked', '1');
  }

  var bar = $('.nb-r-bar');
  function show(id, keepScroll) {
    if (id !== 'all' && order.indexOf(id) < 0) id = 'all';
    state.current = id;
    $$('[data-screen]').forEach(function (s) {
      var on = s.getAttribute('data-screen') === id;
      s.hidden = !on;
      if (on && id !== 'all' && !s.getAttribute('data-picked')) pickView(s, null);
    });
    $$('.nb-r-tab').forEach(function (t) {
      if (t.getAttribute('data-go') === id) t.setAttribute('aria-current', 'page');
      else t.removeAttribute('aria-current');
    });
    var i = order.indexOf(id);
    var back = $('.nb-r-bar-back'), next = $('.nb-r-bar-next'), note = $('.nb-r-bar-note');
    if (id === 'all') {
      back.hidden = true; note.hidden = true;
      next.innerHTML = 'Start with version 1 &rsaquo;';
      next.classList.add('nb-r-btn-go');
    } else {
      back.hidden = false; note.hidden = !!cfg.closed;
      back.innerHTML = i === 0 ? '&lsaquo; All' : '&lsaquo; Back';
      next.innerHTML = i === order.length - 1 ? 'All &rsaquo;' : 'Next &rsaquo;';
      next.classList.remove('nb-r-btn-go');
    }
    bar.setAttribute('data-on', id === 'all' ? 'all' : 'version');
    document.title = (id === 'all' ? '' : 'Version ' + (i + 1) + ': ' + names[id] + ' | ') + baseTitle;
    if (!keepScroll) window.scrollTo(0, 0);
  }
  var baseTitle = document.title;

  function go(id) {
    if (location.hash.replace('#', '') === id) show(id);
    else location.hash = id; // hashchange does the rest, and the phone's back button works
  }
  function step(dir) {
    var i = order.indexOf(state.current);
    if (state.current === 'all') return go(dir > 0 ? order[0] : 'all');
    var j = i + dir;
    go(j < 0 || j >= order.length ? 'all' : order[j]);
  }
  window.addEventListener('hashchange', function () { show(location.hash.replace('#', '') || 'all'); });

  /* ---- larger picture ---- */
  var zoom = $('.nb-r-zoom'), zoomImg = $('img', zoom), lastFocus = null;
  function openZoom(btn) {
    lastFocus = btn;
    zoomImg.src = btn.getAttribute('data-zoom');
    zoomImg.alt = $('img', btn).alt;
    var w = parseInt(btn.getAttribute('data-zoom-width'), 10) || 0;
    zoomImg.style.width = w ? w + 'px' : '100%';
    zoom.hidden = false;
    document.documentElement.classList.add('nb-r-locked');
    $('.nb-r-zoom-scroll', zoom).scrollTop = 0;
    $('.nb-r-zoom-scroll', zoom).scrollLeft = 0;
    $('.nb-r-zoom-close', zoom).focus();
  }
  function closeZoom() {
    if (zoom.hidden) return;
    zoom.hidden = true;
    document.documentElement.classList.remove('nb-r-locked');
    if (lastFocus) lastFocus.focus();
  }

  /* ---- favorites ---- */
  function sendFav(id, name) {
    var msg = $('[data-favmsg="' + id + '"]');
    msg.textContent = 'Saving…'; msg.className = 'nb-r-msg';
    return call('POST', '/favorite', { version: id, author: name }).then(function (data) {
      setName(name);
      $('[data-favname="' + id + '"]').hidden = true;
      take(data);
      var mine = state.favs.some(function (f) { return f.version === id && sameName(f.author, name); });
      msg.textContent = mine ? 'Saved. ' + names[id] + ' is marked as your favorite.' : 'Done. Your favorite is cleared.';
      msg.className = 'nb-r-msg nb-r-ok';
    }).catch(function (err) {
      msg.textContent = err.message; msg.className = 'nb-r-msg nb-r-err';
    });
  }

  /* ---- one listener for every tap ---- */
  document.addEventListener('click', function (e) {
    var t = e.target.closest ? e.target.closest('[data-go],[data-step],[data-note-jump],[data-view],[data-zoom],[data-fav],[data-rm],.nb-r-zoom-close') : null;
    if (!t) { if (e.target === zoom) closeZoom(); return; }

    if (t.hasAttribute('data-go')) { e.preventDefault(); go(t.getAttribute('data-go')); }
    else if (t.hasAttribute('data-step')) { step(parseInt(t.getAttribute('data-step'), 10)); }
    else if (t.hasAttribute('data-note-jump')) {
      var box = document.getElementById('notes-' + state.current);
      if (box) {
        box.scrollIntoView({ behavior: 'smooth', block: 'start' });
        var field = $(state.name ? 'textarea' : 'input[name="author"]', box);
        if (field) setTimeout(function () { field.focus({ preventScroll: true }); }, 350);
      }
    }
    else if (t.hasAttribute('data-view')) { pickView(t.closest('[data-screen]'), parseInt(t.getAttribute('data-view'), 10)); }
    else if (t.hasAttribute('data-zoom')) { openZoom(t); }
    else if (t.classList.contains('nb-r-zoom-close')) { closeZoom(); }
    else if (t.hasAttribute('data-fav')) {
      var id = t.getAttribute('data-fav');
      if (state.name) { t.disabled = true; sendFav(id, state.name).then(function () { t.disabled = false; }); }
      else {
        var f = $('[data-favname="' + id + '"]');
        f.hidden = false;
        $('input', f).focus();
      }
    }
    else if (t.hasAttribute('data-rm')) {
      if (!window.confirm('Remove this note from the page for everyone?')) return;
      call('POST', '/notes/' + t.getAttribute('data-rm') + '/hide', null, true).then(take).catch(function (err) { window.alert(err.message); });
    }
  });

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (form.hasAttribute('data-favname')) {
      e.preventDefault();
      var fid = form.getAttribute('data-favname');
      var n = form.elements.author.value.trim();
      if (!n) {
        var m = $('[data-favmsg="' + fid + '"]');
        m.textContent = 'Please add your first name.'; m.className = 'nb-r-msg nb-r-err';
        form.elements.author.focus();
        return;
      }
      sendFav(fid, n);
      return;
    }
    if (!form.hasAttribute('data-form')) return;
    e.preventDefault();
    var id = form.getAttribute('data-form');
    var msg = $('[data-msg="' + id + '"]');
    var author = form.elements.author.value.trim();
    var body = form.elements.body.value.trim();
    var say = function (text, cls) { msg.textContent = text; msg.className = 'nb-r-msg' + (cls ? ' ' + cls : ''); };
    if (!author) { say('Please add your first name so the others know who the note is from.', 'nb-r-err'); form.elements.author.focus(); return; }
    if (!body) { say('Please write a note first.', 'nb-r-err'); form.elements.body.focus(); return; }

    var send = $('.nb-r-send', form);
    send.disabled = true; send.textContent = 'Sending…';
    say('');
    call('POST', '/notes', { version: id, author: author, body: body, website: form.elements.website.value })
      .then(function (data) {
        setName(author);
        form.elements.body.value = '';
        take(data);
        say('Thank you. Your note is saved, and everyone with this link can see it.', 'nb-r-ok');
        var last = $('[data-notes="' + id + '"] li:last-child');
        if (last) last.classList.add('nb-r-note-new');
      })
      .catch(function (err) { say(err.message, 'nb-r-err'); })
      .then(function () { send.disabled = false; send.textContent = 'Send note'; });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') return closeZoom();
    if (!zoom.hidden) return;
    var tag = (e.target.tagName || '').toLowerCase();
    if (tag === 'input' || tag === 'textarea' || e.metaKey || e.ctrlKey || e.altKey) return;
    if (e.key === 'ArrowRight') step(1);
    if (e.key === 'ArrowLeft' && state.current !== 'all') step(-1);
  });

  /* ---- swipe left and right on a version (not while zoomed, not inside a text box) ---- */
  var sx = 0, sy = 0, st = 0, swiping = false;
  var main = $('.nb-r-main');
  main.addEventListener('touchstart', function (e) {
    var tag = (e.target.tagName || '').toLowerCase();
    swiping = e.touches.length === 1 && state.current !== 'all' && tag !== 'input' && tag !== 'textarea';
    if (!swiping) return;
    sx = e.touches[0].clientX; sy = e.touches[0].clientY; st = Date.now();
  }, { passive: true });
  main.addEventListener('touchend', function (e) {
    if (!swiping || !e.changedTouches.length) return;
    swiping = false;
    if (window.visualViewport && window.visualViewport.scale > 1.05) return; // pinched in: let them pan
    var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
    if (Date.now() - st < 700 && Math.abs(dx) > 80 && Math.abs(dy) < 50) step(dx < 0 ? 1 : -1);
  }, { passive: true });

  /* ---- start ---- */
  if (state.name) $$('input[name="author"]').forEach(function (i) { i.value = state.name; });
  paint();
  show(location.hash.replace('#', '') || 'all', true);
  refresh();
  // Pick up the other person's notes without a reload. Runs only while the page is open and in view.
  setInterval(function () { if (!document.hidden) refresh(); }, 45000);
  document.addEventListener('visibilitychange', function () { if (!document.hidden) refresh(); });
})();
