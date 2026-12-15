(() => {
  'use strict';
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const root = document.documentElement;

  /* Dates that look after themselves */
  const now = new Date();
  $$('[data-year]').forEach(el => { el.textContent = now.getFullYear(); });
  $$('[data-years-since]').forEach(el => { el.textContent = now.getFullYear() - el.dataset.yearsSince; });
  const iso = d => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
  const today = iso(now);
  $$('.event[data-ends]').forEach(el => { if (el.dataset.ends && el.dataset.ends < today) el.hidden = true; });

  /* Mobile menu */
  const btn = $('.menu-btn'), nav = $('#menu');
  const small = matchMedia('(max-width: 70rem)');
  const setMenu = open => {
    btn.setAttribute('aria-expanded', open);
    $('.menu-word').textContent = open ? 'Close' : 'Menu';
    nav.classList.toggle('open', open);
    document.body.classList.toggle('no-scroll', open);
    $('main').inert = $('.site-footer').inert = open;
  };
  // No aria-label: the visible word ("Menu" or "Close") is the button's name, so Voice Control users can say what they see.
  btn.addEventListener('click', () => setMenu(btn.getAttribute('aria-expanded') !== 'true'));
  nav.addEventListener('click', e => { if (e.target.closest('a')) setMenu(false); });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && nav.classList.contains('open')) { setMenu(false); btn.focus(); }
  });
  small.addEventListener('change', () => setMenu(false));

  /* Home hero mosaic: click-through to gallery, shifting spotlight and gentle photo crossfades */
  const heroMap = $('.hero-map');
  if (heroMap) {
    const grid = $('.hero-grid', heroMap), chip = $('.hero-chip', heroMap);
    if (grid && chip) grid.addEventListener('click', () => { location.href = chip.href; });
    const clusters = $$('.hero-cluster', heroMap);
    if (clusters.length && matchMedia('(prefers-reduced-motion: no-preference)').matches) {
      const rows = clusters.map(c => $$('.hero-tile', c));
      const total = rows[0].length;
      const pool = JSON.parse(heroMap.dataset.heroPool || '[]');
      const wideSlots = [0, 4, 5, 8, 9, 12, 13, 18, 20, 21].filter(n => n < total);
      let tick = 0, pick = 0, paused = false;
      heroMap.addEventListener('pointerenter', () => { paused = true; });
      heroMap.addEventListener('pointerleave', () => { paused = false; });
      const light = step => {
        const active = new Set([(step * 5 + 1) % total, (step * 5 + 9) % total, (step * 5 + 16) % total]);
        rows.forEach(tiles => tiles.forEach((t, i) => t.classList.toggle('is-lit', active.has(i))));
      };
      light(0);
      setInterval(() => {
        if (paused || document.hidden) return;
        tick++;
        light(tick);
        if (tick % 2 === 0 && pool.length && wideSlots.length) {
          const slot = wideSlots[pick % wideSlots.length];
          const item = pool[(pick * 3 + 2) % pool.length];
          pick++;
          const preload = new Image();
          preload.onload = () => {
            rows.forEach(tiles => tiles[slot]?.classList.add('is-swapping'));
            setTimeout(() => {
              rows.forEach(tiles => {
                const pic = tiles[slot];
                if (!pic) return;
                const src = $('source', pic), im = $('img', pic);
                if (src) src.srcset = item.srcset;
                if (im) im.src = item.src;
                pic.classList.remove('is-swapping');
              });
            }, 340);
          };
          preload.src = item.src;
        }
      }, 2600);
    }
  }

  /* Fade and rise */
  if ('IntersectionObserver' in window && matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    // The first report says what is below the screen. Nothing is measured by hand, so the page never waits for layout.
    const io = new IntersectionObserver(list => list.forEach(x => {
      const el = x.target;
      if (!x.isIntersecting) { if (x.boundingClientRect.top > 0) el.classList.add('rise'); else io.unobserve(el); return; }
      if (el.classList.contains('rise')) el.classList.add('seen');
      io.unobserve(el);
    }), { rootMargin: '0px 0px -6% 0px' });
    $$('.band .heading, .facts dl > div, .ways li, .mosaic, .wins li, .creed > div, .cards .card, .steps li, .service, .help-ways li, .faq details, .partners li, .contact-cards li, .contact-panel, .about-stats > div, .about-pillars li, .purpose-card, .value-cards li, .about-bento figure, .about-trust-card, .learn-jumps a, .stage-card, .subject-grid li, .activity-card, .snc-callout, .therapy-promises li, .adm-path, .adm-classes li, .adm-info-card, .adm-side, .events-panel, .social-cards li, .gallery li').forEach(el => io.observe(el));
  }

  /* Filters: news, services and gallery */
  $$('[data-filter]').forEach(box => {
    const items = $$('[data-cat]', box), buttons = $$('.filters button', box), gal = $('.gallery', box);
    buttons.forEach(b => b.addEventListener('click', () => {
      buttons.forEach(x => x.setAttribute('aria-pressed', x === b));
      if (gal) gal.classList.toggle('is-filtered', !!b.dataset.show);
      let n = 0;
      items.forEach(i => {
        const show = !b.dataset.show || i.dataset.cat.split('|').includes(b.dataset.show);
        i.hidden = !show;
        if (show) { n++; i.classList.add('seen'); }
      });
      $('[role=status]', box).textContent = `Showing ${n}`;
    }));
  });

  /* Gallery lightbox */
  const gallery = $('[data-lightbox]');
  if (gallery && window.HTMLDialogElement) {
    const box = document.createElement('dialog');
    box.className = 'lightbox';
    box.setAttribute('aria-label', 'Photo viewer');
    box.innerHTML = '<div class="lb-top"><span class="lb-count" aria-live="polite"></span><button class="close" type="button">Close</button></div><figure><img alt=""><figcaption class="sr" aria-live="polite"></figcaption></figure><div class="turn"><button type="button" data-step="-1">← Previous</button><button type="button" data-step="1">Next →</button></div>';
    document.body.append(box);
    let list = [], at = 0;
    const show = i => {
      at = (i + list.length) % list.length;
      const alt = $('img', list[at]).alt;
      $('img', box).src = list[at].href;
      $('img', box).alt = alt;
      $('figcaption', box).textContent = alt;
      $('.lb-count', box).textContent = `${at + 1} of ${list.length}`;
    };
    gallery.addEventListener('click', e => {
      const a = e.target.closest('a');
      if (!a) return;
      e.preventDefault();
      list = $$('li:not([hidden]) a', gallery);
      show(list.indexOf(a));
      box.showModal();
      document.body.classList.add('no-scroll');
    });
    box.addEventListener('click', e => {
      if (e.target.dataset.step) show(at + Number(e.target.dataset.step));
      else if (e.target === box || e.target.closest('.close')) box.close();
    });
    box.addEventListener('keydown', e => {
      if (e.key === 'ArrowRight') show(at + 1);
      if (e.key === 'ArrowLeft') show(at - 1);
    });
    box.addEventListener('close', () => { document.body.classList.remove('no-scroll'); list[at]?.focus(); });
  }

  /* Map: Google is only contacted after a click */
  const map = $('[data-map]');
  if (map) $('button', map).addEventListener('click', () => {
    const f = document.createElement('iframe');
    f.src = map.dataset.map;
    f.title = 'Map showing Hill Preparatory School';
    f.allowFullscreen = true;
    f.tabIndex = 0;
    map.replaceChildren(f);
    f.focus();
  });

  /* Links that fill in part of a form */
  const service = new URLSearchParams(location.search).get('service');
  const pick = $('#visit-service');
  if (service && pick) {
    const slug = s => s.toLowerCase().replace(/[^a-z0-9]+/g, '-');
    const o = [...pick.options].find(x => slug(x.value) === service);
    if (o) {
      o.selected = true;
      const type = service === 'academic-assessment' ? 'Academic assessment' : 'Therapy or support';
      const radio = $(`#visit-visit_type input[value="${type}"]`);
      if (radio) radio.checked = true;
    }
  }
  $$('[data-choose]').forEach(a => a.addEventListener('click', () => {
    const r = $(`#pledge-interest input[value="${a.dataset.choose}"]`);
    if (r) r.checked = true;
  }));

  /* Forms */
  const MAX = 5 * 1024 * 1024;
  const problem = (el, box) => {
    if (box.classList.contains('choices')) return 'required' in box.dataset && !$('input:checked', box) ? 'Please choose an answer.' : '';
    const v = el.value.trim();
    if (el.type === 'checkbox') return el.required && !el.checked ? 'Please tick this box to continue.' : '';
    if (el.type === 'file') {
      const files = [...el.files];
      if (files.length > Number(el.dataset.max)) return `Please choose at most ${el.dataset.max} files.`;
      if (files.some(f => !/\.(pdf|jpe?g|png)$/i.test(f.name))) return 'Please send PDF, JPG or PNG files only.';
      if (files.some(f => f.size > MAX)) return 'Each file can be up to 5 MB. Please choose a smaller file.';
      return '';
    }
    if (el.validity.badInput) return 'Please enter a real date.';
    if (!v) return !el.required ? '' : el.tagName === 'SELECT' ? 'Please choose an answer.' : 'Please fill this in.';
    if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return 'Please check the email address. It should look like name@example.com.';
    if (el.type === 'tel' && (!/^[+()\d\s-]+$/.test(v) || v.replace(/\D/g, '').length < 9)) return 'Please check the phone number. It should have at least 9 digits.';
    if (el.dataset.rule === 'dob' && v >= today) return 'Please check the date of birth.';
    if (el.dataset.rule === 'weekday') {
      if (v < today) return 'Please choose a date that has not passed.';
      if ([0, 6].includes(new Date(`${v}T12:00`).getDay())) return 'Please choose a weekday, Monday to Friday.';
    }
    return '';
  };
  const mark = (box, msg) => {
    const p = $('.error', box);
    p.textContent = msg;
    p.hidden = !msg;
    box.classList.toggle('invalid', !!msg);
    $$('input, select, textarea', box).forEach(i => (msg ? i.setAttribute('aria-invalid', 'true') : i.removeAttribute('aria-invalid')));
  };
  const control = box => $('input, select, textarea', box);

  $$('[data-form]').forEach(form => {
    const boxes = $$('[data-field]', form), status = $('.form-status', form), send = $('[type=submit]', form);
    const d = status.dataset;
    let token = null, busy = false;
    const url = form.getAttribute('action');
    const service = form.hasAttribute('data-service'); // no PHP on this host: the form service emails the school
    const getToken = service ? () => Promise.resolve() : () => (token ??= fetch(url, { credentials: 'same-origin', cache: 'no-store' })
      .then(r => r.json()).then(j => { if (!j.token) throw 0; form.elements._token.value = j.token; })
      .catch(e => { token = null; throw e; }));
    form.addEventListener('focusin', () => getToken().catch(() => {}), { once: true });

    $$('input[data-rule=weekday]', form).forEach(i => { i.min = today; });
    $$('input[data-rule=dob]', form).forEach(i => { i.max = today; });
    boxes.forEach(box => box.addEventListener('change', () => {
      if (box.classList.contains('invalid')) mark(box, problem(control(box), box));
    }));

    const say = (good, title, html = '') => {
      status.className = `form-status${good ? ' good' : ''}`;
      status.hidden = false;
      status.replaceChildren();
      const h = document.createElement('h3');
      h.textContent = title;
      status.append(h);
      status.insertAdjacentHTML('beforeend', html);
    };
    const other = () => `<p>You can also call <a href="${d.tel}">${d.phone}</a> or <a href="${d.wa}">send a WhatsApp message</a>.</p>`;
    const safe = s => { const i = document.createElement('i'); i.textContent = s; return i.innerHTML; };
    const showErrors = errors => {
      boxes.forEach(b => mark(b, errors[b.dataset.field] || ''));
      const n = Object.keys(errors).length;
      say(false, n === 1 ? 'Please check 1 answer.' : `Please check ${n} answers.`, '<p>Each one is marked in red with a note.</p>');
      const first = boxes.find(b => errors[b.dataset.field]);
      if (first) control(first).focus();
    };

    const sendToServer = async () => {
      const r = await fetch(url, { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
      const j = await r.json();
      return { ...j, ok: r.ok && j.ok === true };
    };
    // Same answers as the PHP handler would email, sent as JSON with readable labels and our own reference number.
    const sendToService = async () => {
      if (form.elements.website.value) return { ok: false, message: 'We could not send your message.' }; // robots fill the hidden box
      const letters = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
      const code = [...crypto.getRandomValues(new Uint8Array(6))].map(n => letters[n % letters.length]).join('');
      const ref = `${form.dataset.prefix}-${now.getFullYear()}-${code}`;
      const body = { _subject: `[${ref}] ${form.dataset.title}`, _template: 'table', _captcha: 'false', Reference: ref };
      Object.entries(JSON.parse(form.dataset.labels)).forEach(([key, label]) => {
        const field = form.elements[key];
        const value = !field ? '' : field.type === 'checkbox' ? (field.checked ? 'Yes' : '') : field.value.trim();
        if (value) body[key === 'email' ? 'email' : label] = value; // the service replies to the field named "email"
      });
      const r = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify(body) });
      const j = await r.json();
      return { ok: r.ok && String(j.success) === 'true', ref, next: JSON.parse(form.dataset.next), confirmed: false };
    };

    form.addEventListener('submit', async e => {
      e.preventDefault();
      if (busy) return;
      const errors = {};
      boxes.forEach(b => { const m = problem(control(b), b); if (m) errors[b.dataset.field] = m; });
      if (form.elements._form.value === 'updates' && !form.elements.whatsapp.value.trim() && !form.elements.email.value.trim()) {
        errors.whatsapp = 'Give us a WhatsApp number or an email address so that we can reach you.';
      }
      if (Object.keys(errors).length) return showErrors(errors);

      busy = true;
      const label = send.textContent;
      send.textContent = 'Sending…';
      send.setAttribute('aria-disabled', 'true');
      status.hidden = true;
      try {
        await getToken();
        const j = await (service ? sendToService() : sendToServer());
        if (j.ok) {
          // Only here, after the server has confirmed it, do we say thank you.
          say(true, 'Thank you, we have received your message.', `<p>Your reference number is <strong>${safe(j.ref)}</strong>. ${j.confirmed ? 'We have also sent it to your email.' : 'Please write it down.'}</p><ul>${j.next.map(x => `<li>${safe(x)}</li>`).join('')}</ul>`);
          form.reset();
          form.classList.add('sent');
          status.focus();
        } else if (j.errors) showErrors(j.errors);
        else {
          if (j.refresh) token = null;
          say(false, j.message || 'We could not send your message.', other());
          status.focus();
        }
      } catch {
        say(false, 'We could not send your message.', `<p>Your answers are still here. Check your connection and try again.</p>${other()}`);
        status.focus();
      } finally {
        busy = false;
        send.textContent = label;
        send.removeAttribute('aria-disabled');
      }
    });
  });
})();
