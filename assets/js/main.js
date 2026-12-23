/* =========================================================
   INABATA — common scripts (top page + lower pages)
   Each feature runs only when its markup is on the page.
   ========================================================= */
(() => {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const desktopNav = window.matchMedia('(min-width: 1320px)');
  const canHover = window.matchMedia('(hover: hover)');

  /* ---------------------------------------------------------
     Header: scrolled state
     --------------------------------------------------------- */
  const header = document.querySelector('[data-header]');

  const initHeaderScroll = () => {
    if (!header) return;
    // lower pages: the header is always white; `is-at-top` drops its shadow until the page scrolls
    const solid = header.classList.contains('site-header--solid');
    // top page: the header stays transparent while it is over the key visual / hero, until the hero scrolls 40px up
    const hero = document.querySelector('.hero');
    const update = () => {
      const scrolled = hero ? hero.getBoundingClientRect().top < -40 : window.scrollY > 40;
      header.classList.toggle('is-scrolled', solid || scrolled);
      if (solid) header.classList.toggle('is-at-top', !scrolled);
    };
    update();
    window.addEventListener('scroll', update, { passive: true });
  };

  /* ---------------------------------------------------------
     Header: mega menu (PC)
     --------------------------------------------------------- */
  const initMegaMenu = () => {
    if (!header) return;
    const inner = header.querySelector('.site-header__inner');
    const triggers = [...header.querySelectorAll('.global-nav__trigger')];
    let current = null;
    let openTimer = 0;
    let closeTimer = 0;

    const panelOf = (trigger) => document.getElementById(trigger.getAttribute('aria-controls'));

    const close = ({ focus = false } = {}) => {
      clearTimeout(openTimer);
      if (!current) return;
      const trigger = current;
      trigger.setAttribute('aria-expanded', 'false');
      panelOf(trigger)?.classList.remove('is-open');
      header.classList.remove('is-mega-open');
      current = null;
      if (focus) trigger.focus();
    };

    const open = (trigger) => {
      clearTimeout(closeTimer);
      if (current === trigger) return;
      if (current) {
        current.setAttribute('aria-expanded', 'false');
        panelOf(current)?.classList.remove('is-open');
      }
      trigger.setAttribute('aria-expanded', 'true');
      panelOf(trigger)?.classList.add('is-open');
      header.classList.add('is-mega-open');
      current = trigger;
    };

    triggers.forEach((trigger) => {
      trigger.addEventListener('click', () => {
        if (current === trigger) close();
        else open(trigger);
      });

      trigger.parentElement.addEventListener('mouseenter', () => {
        if (!desktopNav.matches || !canHover.matches) return;
        clearTimeout(openTimer);
        clearTimeout(closeTimer);
        // switch instantly when a panel is already open; small delay otherwise (hover intent)
        openTimer = setTimeout(() => open(trigger), current ? 0 : 140);
      });
      trigger.parentElement.addEventListener('mouseleave', () => clearTimeout(openTimer));
    });

    // non-trigger nav items (採用情報) close the panel on hover
    header.querySelectorAll('.global-nav__link').forEach((link) => {
      link.addEventListener('mouseenter', () => {
        if (desktopNav.matches && canHover.matches) closeTimer = setTimeout(close, 120);
      });
    });

    inner.addEventListener('mouseleave', () => {
      if (!canHover.matches) return;
      clearTimeout(openTimer);
      closeTimer = setTimeout(close, 260);
    });
    inner.addEventListener('mouseenter', () => clearTimeout(closeTimer));

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && current) close({ focus: true });
    });
    document.addEventListener('click', (event) => {
      if (current && !inner.contains(event.target)) close();
    });
    header.addEventListener('focusout', (event) => {
      if (current && event.relatedTarget && !inner.contains(event.relatedTarget)) close();
    });
    desktopNav.addEventListener('change', () => close());
  };

  /* ---------------------------------------------------------
     Header: SP / tablet menu (accordion built from the mega menu)
     --------------------------------------------------------- */
  const initSpMenu = () => {
    if (!header) return;
    const toggle = header.querySelector('.site-header__menu-toggle');
    const menu = header.querySelector('[data-sp-menu]');
    const list = header.querySelector('[data-sp-menu-list]');
    if (!toggle || !menu || !list) return;

    const makeAccordion = (label, links, id) => {
      const li = document.createElement('li');
      li.className = 'sp-menu__item';
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'sp-menu__toggle';
      button.setAttribute('aria-expanded', 'false');
      button.setAttribute('aria-controls', id);
      button.innerHTML = `<span></span><span class="icon-toggle" aria-hidden="true"></span>`;
      button.firstElementChild.textContent = label;

      const panel = document.createElement('div');
      panel.className = 'sp-menu__panel';
      panel.id = id;
      const wrap = document.createElement('div');
      const ul = document.createElement('ul');
      ul.className = 'sp-menu__sublist';
      links.forEach(({ text, href, overview }) => {
        const item = document.createElement('li');
        const a = document.createElement('a');
        a.href = href;
        a.textContent = text;
        if (overview) a.className = 'sp-menu__overview';
        item.append(a);
        ul.append(item);
      });
      wrap.append(ul);
      panel.append(wrap);
      panel.inert = true;

      button.addEventListener('click', () => {
        const expanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!expanded));
        panel.inert = expanded;
      });

      li.append(button, panel);
      return li;
    };

    const makeLink = (text, href) => {
      const li = document.createElement('li');
      li.className = 'sp-menu__item';
      const a = document.createElement('a');
      a.className = 'sp-menu__link';
      a.href = href;
      a.textContent = text;
      li.append(a);
      return li;
    };

    header.querySelectorAll('.global-nav__item').forEach((item, index) => {
      const trigger = item.querySelector('.global-nav__trigger');
      if (trigger) {
        const panel = document.getElementById(trigger.getAttribute('aria-controls'));
        const overview = panel.querySelector('.mega-menu__overview-link');
        const links = [
          { text: `${overview.textContent.trim()} トップ`, href: overview.getAttribute('href'), overview: true },
          ...[...panel.querySelectorAll('.mega-menu__link')].map((a) => ({ text: a.textContent.trim(), href: a.getAttribute('href') })),
        ];
        list.append(makeAccordion(trigger.textContent.trim(), links, `sp-menu-panel-${index}`));
      } else {
        const link = item.querySelector('a');
        list.append(makeAccordion(link.textContent.trim(), [
          { text: '採用情報 トップ', href: link.getAttribute('href'), overview: true },
          { text: '新卒採用情報', href: '#' },
          { text: 'キャリア採用情報', href: '#' },
        ], `sp-menu-panel-${index}`));
      }
    });
    list.append(makeLink('最新情報', '#'));

    const setOpen = (isOpen) => {
      header.classList.toggle('is-menu-open', isOpen);
      document.body.classList.toggle('is-menu-open', isOpen);
      toggle.setAttribute('aria-expanded', String(isOpen));
      toggle.setAttribute('aria-label', isOpen ? 'メニューを閉じる' : 'メニューを開く');
      menu.inert = !isOpen;
    };
    setOpen(false);

    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    menu.addEventListener('click', (event) => {
      if (event.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && header.classList.contains('is-menu-open')) {
        setOpen(false);
        toggle.focus();
      }
    });
    desktopNav.addEventListener('change', (event) => {
      if (event.matches) setOpen(false);
    });
  };

  /* ---------------------------------------------------------
     News (top page): the tabs load the latest posts of a tag / category from the server
     (GET data-news-endpoint?filter=… → { html }); each answer is kept for the visit.
     --------------------------------------------------------- */
  const initNewsFilter = () => {
    const list = document.querySelector('[data-news-list]');
    const tabs = [...document.querySelectorAll('.news__tab')];
    const empty = document.querySelector('[data-news-empty]');
    if (!list || !tabs.length || !list.dataset.newsEndpoint) return;

    const emptyText = empty ? empty.textContent : '';
    const cache = new Map([['all', list.innerHTML]]);
    let request = 0;

    const render = (html) => {
      list.innerHTML = html;
      const items = [...list.children];
      items.forEach((item, i) => {
        item.classList.add('is-entering');
        item.style.animationDelay = `${i * 60}ms`;
      });
      if (empty) {
        empty.textContent = emptyText;
        empty.hidden = items.length > 0;
      }
    };

    const load = async (filter) => {
      if (cache.has(filter)) return cache.get(filter);
      const url = new URL(list.dataset.newsEndpoint, window.location.href);
      url.searchParams.set('filter', filter);
      const response = await fetch(url, { headers: { Accept: 'application/json' } });
      if (!response.ok) throw new Error(`news: ${response.status}`);
      const { html } = await response.json();
      cache.set(filter, html);
      return html;
    };

    tabs.forEach((tab) => {
      tab.addEventListener('click', async () => {
        if (tab.getAttribute('aria-pressed') === 'true') return;
        tabs.forEach((t) => t.setAttribute('aria-pressed', String(t === tab)));
        const current = ++request;
        list.setAttribute('aria-busy', 'true');
        try {
          const html = await load(tab.dataset.filter);
          if (current === request) render(html);
        } catch (error) {
          if (current !== request) return;
          list.innerHTML = '';
          if (empty) {
            empty.textContent = 'ニュースを読み込めませんでした。時間をおいて再度お試しください。';
            empty.hidden = false;
          }
        } finally {
          if (current === request) list.removeAttribute('aria-busy');
        }
      });
    });
  };

  /* ---------------------------------------------------------
     History: auto-scrolling banner (marquee) with controls
     --------------------------------------------------------- */
  const initMarquee = () => {
    const root = document.querySelector('[data-marquee]');
    if (!root) return;
    const viewport = root.querySelector('.history__viewport');
    const track = root.querySelector('[data-marquee-track]');
    const currentEl = root.querySelector('[data-marquee-current]');
    const totalEl = root.querySelector('[data-marquee-total]');
    const prevBtn = root.querySelector('[data-marquee-prev]');
    const nextBtn = root.querySelector('[data-marquee-next]');
    const toggleBtn = root.querySelector('[data-marquee-toggle]');

    const originals = [...track.children];
    const count = originals.length;
    if (totalEl) totalEl.textContent = String(count);

    // two extra copies so the loop is seamless in both directions
    for (let copy = 0; copy < 2; copy += 1) {
      originals.forEach((slide) => {
        const clone = slide.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        clone.querySelectorAll('a, button').forEach((el) => el.setAttribute('tabindex', '-1'));
        track.append(clone);
      });
    }

    const SPEED = 36; // px / sec
    let step = 0; // slide width + gap
    let setWidth = 0;
    let offset = 0;
    let playing = !reduceMotion.matches;
    let hovering = false;
    let focused = false;
    let inView = false;
    let tween = null;
    let last = 0;
    let rafId = 0;

    // distance between two resting slides = slide width + gap
    const measure = () => {
      if (hovering) return;
      step = originals[1].offsetLeft - originals[0].offsetLeft;
      setWidth = step * count;
    };

    const render = () => {
      const wrapped = ((offset % setWidth) + setWidth) % setWidth;
      track.style.transform = `translate3d(${-(setWidth + wrapped)}px, 0, 0)`;
      // which slide sits at the viewport centre
      const centre = wrapped + viewport.clientWidth / 2;
      const index = Math.floor(centre / step) % count;
      if (currentEl) currentEl.textContent = String(index + 1);
    };

    const easeInOut = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

    const loop = (now) => {
      const dt = Math.min((now - last) / 1000, 0.1);
      last = now;
      if (tween) {
        const t = Math.min((now - tween.start) / tween.duration, 1);
        offset = tween.from + (tween.to - tween.from) * easeInOut(t);
        if (t >= 1) tween = null;
      } else if (playing && !hovering && !focused) {
        offset += SPEED * dt;
      }
      render();
      rafId = requestAnimationFrame(loop);
    };

    const start = () => {
      if (rafId) return;
      last = performance.now();
      rafId = requestAnimationFrame(loop);
    };
    const stop = () => {
      cancelAnimationFrame(rafId);
      rafId = 0;
    };

    const jump = (direction) => {
      const base = tween ? tween.to : offset;
      const target = direction > 0 ? (Math.floor(base / step + 0.001) + 1) * step : (Math.ceil(base / step - 0.001) - 1) * step;
      tween = { from: offset, to: target, start: performance.now(), duration: 700 };
      if (!rafId) start();
    };

    const setPlaying = (value) => {
      playing = value;
      toggleBtn?.setAttribute('aria-pressed', String(!value));
      toggleBtn?.setAttribute('aria-label', value ? '自動スクロールを停止' : '自動スクロールを再生');
    };

    prevBtn?.addEventListener('click', () => jump(-1));
    nextBtn?.addEventListener('click', () => jump(1));
    toggleBtn?.addEventListener('click', () => setPlaying(!playing));
    viewport.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') hovering = true; });
    viewport.addEventListener('pointerleave', () => { hovering = false; });
    viewport.addEventListener('focusin', () => {
      focused = true;
    });
    viewport.addEventListener('focusout', () => {
      focused = false;
    });

    // keep the focused (real) slide visible when tabbing
    originals.forEach((slide, i) => {
      slide.querySelector('a')?.addEventListener('focus', () => {
        tween = null;
        offset = i * step - viewport.clientWidth / 2 + step / 2;
        render();
      });
    });

    // swipe on touch devices
    let touchX = null;
    viewport.addEventListener('touchstart', (e) => { touchX = e.touches[0].clientX; }, { passive: true });
    viewport.addEventListener('touchend', (e) => {
      if (touchX === null) return;
      const dx = e.changedTouches[0].clientX - touchX;
      if (Math.abs(dx) > 40) jump(dx < 0 ? 1 : -1);
      touchX = null;
    });

    setPlaying(playing);
    measure();
    offset = step * 3.5 - viewport.clientWidth / 2; // start with slide 4 centred (as in the design)
    render();

    new ResizeObserver(() => {
      const ratio = setWidth ? offset / setWidth : 0;
      measure();
      offset = ratio * setWidth;
      render();
    }).observe(root);

    new IntersectionObserver(([entry]) => {
      inView = entry.isIntersecting;
      if (inView && !document.hidden) start();
      else stop();
    }).observe(root);

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) stop();
      else if (inView) start();
    });

    reduceMotion.addEventListener('change', (e) => { if (e.matches) setPlaying(false); });
  };

  /* ---------------------------------------------------------
     Background pattern: two fans of lines (a / b) joined at one vertex.
     The vertex sits at the horizontal centre of the section, at a random
     height within the section title; rotation and spread drift randomly.
     The fans' axis stays within 45° above / below the horizontal (Figma 8479:3627).
     --------------------------------------------------------- */
  // smooth pseudo-random signal in [-1, 1] (sum of incommensurate sines)
  const makeNoise = (speed = 1) => {
    const parts = Array.from({ length: 3 }, (_, i) => ({
      f: (0.05 + Math.random() * 0.1) * (i + 1) * speed,
      p: Math.random() * Math.PI * 2,
      a: 1 / (i + 1),
    }));
    const norm = parts.reduce((s, x) => s + x.a, 0);
    return (t) => parts.reduce((s, x) => s + Math.sin(t * x.f + x.p) * x.a, 0) / norm;
  };

  const DEG = Math.PI / 180;
  const FAN_MAX_TILT = 45 * DEG; // the axis tilts at most this far from the horizontal

  class LineFan {
    constructor({ color, alpha, lines = 22 }) {
      Object.assign(this, { color, alpha, lines });
      this.geometry = []; // last drawn lines (unbent): vx, vy, cx, cy, ex, ey, ux, uy per line
      this.baseAngle = Math.random() < 0.5 ? 0 : Math.PI; // horizontal; which fan points right is random
      this.n = {};
      ['angle', 'y', 'aFrom', 'aTo', 'bFrom', 'bTo', 'aR1', 'aR2', 'bR1', 'bR2', 'bend']
        .forEach((key) => { this.n[key] = makeNoise(key === 'angle' ? 0.6 : 1); });
    }

    /*
     * One fan: every line leaves the vertex along `dir` (so all lines share
     * the vertex tangent) and ends on a straight segment whose ends sit at
     * angles `from` / `to` (relative to `dir`) and radii `r1` / `r2`.
     */
    drawFan(ctx, vx, vy, dir, from, to, r1, r2, bend, diagonal, w, h, repel) {
      const e1x = vx + Math.cos(dir + from) * r1;
      const e1y = vy + Math.sin(dir + from) * r1;
      const e2x = vx + Math.cos(dir + to) * r2;
      const e2y = vy + Math.sin(dir + to) * r2;
      for (let i = 0; i < this.lines; i += 1) {
        const k = i / (this.lines - 1);
        const ex = e1x + (e2x - e1x) * k;
        const ey = e1y + (e2y - e1y) * k;
        const length = Math.hypot(ex - vx, ey - vy);
        const reach = length * bend;
        const cx = vx + Math.cos(dir) * reach;
        const cy = vy + Math.sin(dir) * reach;
        const edge = Math.abs(k - 0.5) * 2;
        /*
         * Past its end the line carries on straight along the curve's end
         * tangent, so it always leaves the canvas instead of stopping
         * mid-section. The end can be at most `length` away from the canvas
         * (the vertex is inside it), so `length + diagonal` always clears it.
         */
        const tx = ex - cx;
        const ty = ey - cy;
        const tl = Math.hypot(tx, ty) || 1;
        const ux = tx / tl;
        const uy = ty / tl;
        const far = length + diagonal;
        this.geometry.push(vx, vy, cx, cy, ex, ey, ux, uy);

        ctx.strokeStyle = `rgba(${this.color}, ${(this.alpha * (1 - 0.35 * edge)).toFixed(3)})`;
        ctx.beginPath();
        if (!repel) {
          ctx.moveTo(vx, vy);
          ctx.quadraticCurveTo(cx, cy, ex, ey);
          ctx.lineTo(ex + ux * far, ey + uy * far);
        } else {
          // sample the line as points so the part near the pointer can bend away
          const pts = repel.points;
          pts.length = 0;
          const steps = Math.min(240, Math.max(32, Math.ceil(length / repel.step)));
          for (let j = 0; j <= steps; j += 1) {
            const q = j / steps;
            const a = (1 - q) * (1 - q);
            const b = 2 * (1 - q) * q;
            const c = q * q;
            repel.add(a * vx + b * cx + c * ex, a * vy + b * cy + c * ey);
          }
          // sample the straight tail only while it can still be near the pointer
          const pad = repel.radius;
          for (let d = repel.step; d < far; d += repel.step) {
            const px = ex + ux * d;
            const py = ey + uy * d;
            if (px < -pad || px > w + pad || py < -pad || py > h + pad) break;
            repel.add(px, py);
          }
          // draw through the samples with curves (midpoint smoothing), not straight segments
          ctx.moveTo(pts[0], pts[1]);
          for (let j = 2; j < pts.length - 2; j += 2) {
            ctx.quadraticCurveTo(pts[j], pts[j + 1], (pts[j] + pts[j + 2]) / 2, (pts[j + 1] + pts[j + 3]) / 2);
          }
          ctx.lineTo(pts[pts.length - 2], pts[pts.length - 1]);
          ctx.lineTo(ex + ux * far, ey + uy * far);
        }
        ctx.stroke();
      }
    }

    // distance from (px, py) to the nearest line drawn in the last frame (canvas px)
    nearest(px, py) {
      const g = this.geometry;
      let best = Infinity;
      const segDist = (x1, y1, x2, y2) => {
        const vx = x2 - x1;
        const vy = y2 - y1;
        const t = Math.min(1, Math.max(0, ((px - x1) * vx + (py - y1) * vy) / (vx * vx + vy * vy || 1)));
        return Math.hypot(x1 + vx * t - px, y1 + vy * t - py);
      };
      for (let i = 0; i < g.length; i += 8) {
        const [vx, vy, cx, cy, ex, ey, ux, uy] = g.slice(i, i + 8);
        // the curve as short chords, then the straight tail
        let lx = vx;
        let ly = vy;
        for (let j = 1; j <= 24; j += 1) {
          const q = j / 24;
          const x = (1 - q) * (1 - q) * vx + 2 * (1 - q) * q * cx + q * q * ex;
          const y = (1 - q) * (1 - q) * vy + 2 * (1 - q) * q * cy + q * q * ey;
          best = Math.min(best, segDist(lx, ly, x, y));
          lx = x;
          ly = y;
        }
        best = Math.min(best, segDist(ex, ey, ex + ux * 1e5, ey + uy * 1e5));
      }
      return best;
    }

    draw(ctx, w, h, t, dpr, band, repel = null) {
      this.geometry.length = 0;
      const n = this.n;
      const unit = Math.max(w, 640 * dpr); // ≈ the 1440px square in the Figma reference
      const vx = w / 2;
      const vy = band.top + band.height * (0.5 + 0.5 * n.y(t));
      const tilt = Math.max(-1, Math.min(1, n.angle(t))) * FAN_MAX_TILT;
      const dir = this.baseAngle + tilt;
      const bend = 0.42 + 0.1 * n.bend(t);
      const diagonal = Math.hypot(w, h);
      // spread: each end of each fan swings independently, so a and b open asymmetrically
      const spread = (noise, base, range) => (base + range * noise(t)) * DEG;
      const radius = (noise) => unit * (0.85 + 0.25 * noise(t));

      ctx.lineWidth = dpr;
      this.drawFan(ctx, vx, vy, dir,
        spread(n.bFrom, -30, 28), spread(n.bTo, 32, 28), radius(n.bR1), radius(n.bR2), bend, diagonal, w, h, repel);
      this.drawFan(ctx, vx, vy, dir + Math.PI,
        spread(n.aFrom, -30, 28), spread(n.aTo, 32, 28), radius(n.aR1), radius(n.aR2), bend, diagonal, w, h, repel);
    }
  }

  const REPEL_RADIUS = 450; // CSS px: how far from the pointer lines are pushed
  const REPEL_STRENGTH = 0.5; // max push ≈ 0.29 × radius; stays below the point where lines would cross (≈0.78)
  const REPEL_SOFTEN = 0.3; // × radius: rounds off the push right under the pointer
  const REPEL_FOLLOW = 0.18; // s: how quickly the bend follows the pointer
  const REPEL_IN = 0.35; // s: how quickly lines move away when the pointer arrives
  const REPEL_OUT = 1.1; // s: how slowly lines settle back after the pointer leaves
  const REPEL_TOUCH_NEAR = 12; // CSS px from a line: full reaction
  const REPEL_TOUCH_FAR = 60; // CSS px from a line: no reaction (lines react only when touched)
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');

  const initLineFields = () => {
    const canvases = [...document.querySelectorAll('[data-line-field]')];
    canvases.forEach((canvas) => {
      const ctx = canvas.getContext('2d');
      if (!ctx) return;
      const color = canvas.dataset.color || '200,16,66';
      const isLight = color === '255,255,255';
      const fan = new LineFan({ color, alpha: isLight ? 0.4 : 0.5 });
      const title = canvas.parentElement.querySelector('.section-heading');
      const band = { top: 0, height: 0 };
      let w = 0;
      let h = 0;
      let dpr = 1;
      let rafId = 0;
      let visible = false;
      const t0 = performance.now() - Math.random() * 60000;

      const resize = () => {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        const rect = canvas.getBoundingClientRect();
        w = Math.max(1, Math.round(rect.width * dpr));
        h = Math.max(1, Math.round(rect.height * dpr));
        canvas.width = w;
        canvas.height = h;
        // vertical band the vertex may move in: the section title's height
        if (title) {
          const r = title.getBoundingClientRect();
          band.top = (r.top - rect.top) * dpr;
          band.height = r.height * dpr;
        } else {
          band.top = h * 0.4;
          band.height = h * 0.2;
        }
        frame(performance.now());
      };

      /*
       * Pointer repel (mouse only): a point at offset v from the pointer
       * (distance d) moves by  v * A * (1 - d²/R²)² / sqrt(d² + e²).
       * The falloff is smooth both at the edge of the radius and under the
       * pointer itself (no sharp corner), and A is low enough that
       * neighbouring lines never cross. Pointer position and strength are
       * eased over time, so lines bend gently and drift back slowly.
       */
      const pointer = { clientX: 0, clientY: 0, inside: false, x: 0, y: 0, power: 0, placed: false };
      const repel = {
        radius: 0,
        step: 0,
        points: [],
        add(px, py) {
          const dx = px - pointer.x;
          const dy = py - pointer.y;
          const d2 = dx * dx + dy * dy;
          const r = this.radius;
          if (d2 < r * r) {
            const fall = 1 - d2 / (r * r);
            const soften = REPEL_SOFTEN * r;
            const k = (REPEL_STRENGTH * r * fall * fall * pointer.power) / Math.sqrt(d2 + soften * soften);
            px += dx * k;
            py += dy * k;
          }
          this.points.push(px, py);
        },
      };
      const section = canvas.parentElement;
      if (finePointer.matches) {
        section.addEventListener('pointermove', (e) => {
          if (e.pointerType !== 'mouse') return;
          pointer.clientX = e.clientX;
          pointer.clientY = e.clientY;
          pointer.inside = true;
        });
        section.addEventListener('pointerleave', () => { pointer.inside = false; });
      }

      let lastNow = 0;
      const ease = (dt, tau) => 1 - Math.exp(-dt / tau);
      const updatePointer = (now) => {
        const dt = Math.min(0.1, Math.max(0, (now - lastNow) / 1000));
        lastNow = now;
        const rect = canvas.getBoundingClientRect();
        const tx = (pointer.clientX - rect.left) * dpr;
        const ty = (pointer.clientY - rect.top) * dpr;
        // the section can scroll under a still pointer, so re-check it is inside
        const over = pointer.inside && tx >= 0 && ty >= 0 && tx <= w && ty <= h;
        if (over && !pointer.placed) {
          pointer.x = tx;
          pointer.y = ty;
          pointer.placed = true;
        }
        if (over) {
          const f = ease(dt, REPEL_FOLLOW);
          pointer.x += (tx - pointer.x) * f;
          pointer.y += (ty - pointer.y) * f;
        }
        // react only while the mouse is on (or right next to) a line
        let target = 0;
        if (over) {
          const d = fan.nearest(tx, ty) / dpr;
          const k = Math.min(1, Math.max(0, (REPEL_TOUCH_FAR - d) / (REPEL_TOUCH_FAR - REPEL_TOUCH_NEAR)));
          target = k * k * (3 - 2 * k);
        }
        pointer.power += (target - pointer.power) * ease(dt, target > pointer.power ? REPEL_IN : REPEL_OUT);
        if (!over && pointer.power < 0.002) {
          pointer.power = 0;
          pointer.placed = false;
        }
        repel.radius = REPEL_RADIUS * dpr;
        repel.step = 10 * dpr;
        return pointer.power > 0.002 && !reduceMotion.matches;
      };

      const frame = (now) => {
        const t = (now - t0) / 1000;
        ctx.clearRect(0, 0, w, h);
        fan.draw(ctx, w, h, t, dpr, band, updatePointer(now) ? repel : null);
      };

      const loop = (now) => {
        frame(now);
        rafId = requestAnimationFrame(loop);
      };
      const start = () => {
        if (rafId || reduceMotion.matches) return;
        rafId = requestAnimationFrame(loop);
      };
      const stop = () => {
        cancelAnimationFrame(rafId);
        rafId = 0;
      };

      new ResizeObserver(resize).observe(canvas);
      if (title) new ResizeObserver(resize).observe(title);
      new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        if (visible && !document.hidden) start();
        else stop();
      }, { rootMargin: '100px 0px' }).observe(canvas);
      document.addEventListener('visibilitychange', () => {
        if (document.hidden) stop();
        else if (visible) start();
      });
    });
  };

  /* ---------------------------------------------------------
     Key visual (top page): splash movie → scroll-linked brand story
     → the hero rises over it. Uses GSAP + ScrollTrigger.
     SKIP is a switch (remembered in localStorage): ON = no scroll jack.
     Reduced motion / no GSAP → a static hero-01 screen.
     --------------------------------------------------------- */
  /* ---------------------------------------------------------
     Key visual lines on canvas: the four pattern SVGs (22 straight lines each)
     are redrawn on a canvas so the lines can bend away from the mouse
     (same push as the section backgrounds: REPEL_*). GSAP keeps animating
     the layer <div>s / <img>s (sway + scroll); every frame their transforms
     are read back and applied to the lines. Without canvas support the <img>s stay.
     --------------------------------------------------------- */
  const KV_SVG_SIZE = 1503.91;
  // the key visual reacts more gently than the section backgrounds, and only when a line is touched
  const KV_REPEL_STRENGTH = REPEL_STRENGTH / 2; // half the push
  const KV_REPEL_FOLLOW = REPEL_FOLLOW * 2; // s: the bend follows the mouse half as fast
  const KV_REPEL_IN = REPEL_IN * 2; // s: lines move away half as fast
  const KV_REPEL_OUT = REPEL_OUT * 1.5; // s: and settle back a little more slowly
  const KV_TOUCH_NEAR = REPEL_TOUCH_NEAR;
  const KV_TOUCH_FAR = REPEL_TOUCH_FAR;

  // line data of pattern-01..04.svg (viewBox 0 0 1503.91 1503.91): [x1, y1, x2, y2, …] per layer.
  // alpha = layer opacity × stroke opacity (Figma 8389:2344: 0.4 × 0.6, 0.6 × 0.7, 0.8 × 0.8, 1 × 0.9).
  // Inlined (not fetched) so it also works when index.html is opened as a file.
  const KV_PATTERN_LINES = [
    { alpha: 0.24, lines: [1503.9, 1503.41, 0.5, 1488.32, 0.5, 1417.45, 1432.31, 1502.69, 0.5, 1346.58, 1360.72, 1501.97, 0.5, 1275.71, 1289.13, 1501.25, 0.5, 1204.83, 1217.54, 1500.53, 0.5, 1133.96, 1145.95, 1499.82, 0.5, 1063.09, 1074.36, 1499.1, 0.5, 992.22, 1002.77, 1498.38, 0.5, 921.35, 931.18, 1497.66, 0.5, 850.47, 859.59, 1496.94, 0.5, 779.6, 788, 1496.22, 0.5, 708.73, 716.41, 1495.51, 0.5, 637.86, 644.82, 1494.79, 0.5, 566.98, 573.22, 1494.07, 0.5, 496.11, 501.63, 1493.35, 0.5, 425.24, 430.04, 1492.63, 0.5, 354.37, 358.45, 1491.91, 0.5, 283.49, 286.86, 1491.2, 0.5, 212.62, 215.27, 1490.48, 0.5, 141.75, 143.68, 1489.76, 0.5, 70.88, 72.09, 1489.04, 0.5, 0, 0.5, 1488.32] },
    { alpha: 0.42, lines: [1503.4, 0.01, 1488.32, 1503.42, 1417.45, 1503.42, 1502.68, 71.61, 1346.57, 1503.41, 1501.97, 143.19, 1275.7, 1503.42, 1501.25, 214.78, 1204.83, 1503.42, 1500.53, 286.38, 1133.96, 1503.42, 1499.81, 357.96, 1063.08, 1503.42, 1499.09, 429.56, 992.21, 1503.42, 1498.37, 501.14, 921.34, 1503.42, 1497.66, 572.74, 850.47, 1503.42, 1496.94, 644.33, 779.6, 1503.42, 1496.22, 715.91, 708.72, 1503.42, 1495.5, 787.5, 637.85, 1503.42, 1494.78, 859.1, 566.98, 1503.42, 1494.06, 930.68, 496.11, 1503.42, 1493.35, 1002.28, 425.23, 1503.42, 1492.63, 1073.87, 354.36, 1503.42, 1491.91, 1145.45, 283.49, 1503.42, 1491.19, 1217.05, 212.62, 1503.42, 1490.47, 1288.65, 141.74, 1503.42, 1489.75, 1360.23, 70.87, 1503.42, 1489.04, 1431.82, 0, 1503.42, 1488.32, 1503.42] },
    { alpha: 0.64, lines: [0.01, 0.5, 1503.41, 15.59, 1503.41, 86.46, 71.59, 1.22, 1503.4, 157.33, 143.19, 1.94, 1503.41, 228.2, 214.78, 2.66, 1503.41, 299.08, 286.37, 3.38, 1503.4, 369.95, 357.95, 4.09, 1503.41, 440.82, 429.55, 4.81, 1503.41, 511.69, 501.13, 5.53, 1503.41, 582.57, 572.73, 6.25, 1503.41, 653.44, 644.33, 6.97, 1503.41, 724.31, 715.91, 7.69, 1503.41, 795.18, 787.5, 8.4, 1503.41, 866.05, 859.1, 9.12, 1503.41, 936.93, 930.68, 9.84, 1503.41, 1007.8, 1002.28, 10.56, 1503.41, 1078.67, 1073.87, 11.28, 1503.41, 1149.54, 1145.45, 12, 1503.41, 1220.42, 1217.05, 12.71, 1503.41, 1291.29, 1288.64, 13.43, 1503.41, 1362.16, 1360.22, 14.15, 1503.41, 1433.03, 1431.82, 14.87, 1503.41, 1503.91, 1503.41, 15.59] },
    { alpha: 0.9, lines: [0.5, 1503.91, 15.58, 0.5, 86.46, 0.5, 1.22, 1432.31, 157.33, 0.5, 1.94, 1360.72, 228.2, 0.5, 2.65, 1289.13, 299.07, 0.5, 3.37, 1217.54, 369.94, 0.5, 4.09, 1145.95, 440.82, 0.5, 4.81, 1074.36, 511.69, 0.5, 5.53, 1002.77, 582.56, 0.5, 6.25, 931.18, 653.43, 0.5, 6.96, 859.59, 724.31, 0.5, 7.68, 788, 795.18, 0.5, 8.4, 716.41, 866.05, 0.5, 9.12, 644.82, 936.92, 0.5, 9.84, 573.23, 1007.8, 0.5, 10.56, 501.64, 1078.67, 0.5, 11.27, 430.05, 1149.54, 0.5, 11.99, 358.46, 1220.41, 0.5, 12.71, 286.87, 1291.28, 0.5, 13.43, 215.28, 1362.16, 0.5, 14.15, 143.68, 1433.03, 0.5, 14.86, 72.09, 1503.9, 0.5, 15.58, 0.5] },
  ];

  const initKeyVisualLines = ({ stage, pattern, layers, hero, gsap }) => {
    const imgs = layers.map((layer) => layer.querySelector('img'));
    const sets = KV_PATTERN_LINES.map(({ alpha, lines }) => {
      const out = [];
      for (let i = 0; i < lines.length; i += 4) out.push({ x1: lines[i], y1: lines[i + 1], x2: lines[i + 2], y2: lines[i + 3], alpha });
      return out;
    });
    const canvas = document.createElement('canvas');
    canvas.className = 'key-visual__pattern-canvas';
    canvas.setAttribute('aria-hidden', 'true');
    pattern.append(canvas);
    const ctx = canvas.getContext('2d');
    if (!ctx) { canvas.remove(); return; }
    pattern.classList.add('is-canvas');

    let w = 0;
    let h = 0;
    let dpr = 1;
    let boxes = []; // each layer box in stage px: { left, top, width, height, ox, oy }
    const resize = () => {
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      const rect = pattern.getBoundingClientRect(); // the stage on PC, the sticky screen-high background on SP
      w = rect.width;
      h = rect.height;
      canvas.width = Math.max(1, Math.round(w * dpr));
      canvas.height = Math.max(1, Math.round(h * dpr));
      boxes = layers.map((layer) => {
        const cs = getComputedStyle(layer);
        const [ox, oy] = cs.transformOrigin.split(' ').map(parseFloat);
        return { left: layer.offsetLeft, top: layer.offsetTop, width: layer.offsetWidth, height: layer.offsetHeight, ox, oy };
      });
    };

    // pointer (mouse only), eased like the section backgrounds
    const pointer = { clientX: 0, clientY: 0, inside: false, x: 0, y: 0, power: 0, placed: false };
    if (finePointer.matches) {
      window.addEventListener('pointermove', (e) => {
        if (e.pointerType !== 'mouse') return;
        pointer.clientX = e.clientX;
        pointer.clientY = e.clientY;
        pointer.inside = !hero?.contains(e.target); // not while the hero (risen over the stage) is under the mouse
      }, { passive: true });
      document.documentElement.addEventListener('pointerleave', () => { pointer.inside = false; });
    }
    let lastNow = 0;
    const ease = (dt, tau) => 1 - Math.exp(-dt / tau);
    // distance from (px, py) to the nearest (unbent) line, in stage px
    const nearestLine = (segs, px, py) => {
      let best = Infinity;
      for (let i = 0; i < segs.length; i += 4) {
        const x1 = segs[i]; const y1 = segs[i + 1];
        const vx = segs[i + 2] - x1; const vy = segs[i + 3] - y1;
        const t = Math.min(1, Math.max(0, ((px - x1) * vx + (py - y1) * vy) / (vx * vx + vy * vy || 1)));
        const d = Math.hypot(x1 + vx * t - px, y1 + vy * t - py);
        if (d < best) best = d;
      }
      return best;
    };
    const updatePointer = (now, segs) => {
      const dt = Math.min(0.1, Math.max(0, (now - lastNow) / 1000));
      lastNow = now;
      const rect = pattern.getBoundingClientRect(); // the stage on PC, the sticky screen-high background on SP
      const tx = pointer.clientX - rect.left;
      const ty = pointer.clientY - rect.top;
      const over = pointer.inside && tx >= 0 && ty >= 0 && tx <= w && ty <= h;
      if (over && !pointer.placed) { pointer.x = tx; pointer.y = ty; pointer.placed = true; }
      if (over) {
        const f = ease(dt, KV_REPEL_FOLLOW);
        pointer.x += (tx - pointer.x) * f;
        pointer.y += (ty - pointer.y) * f;
      }
      // react only while the mouse is on (or right next to) a line
      let target = 0;
      if (over) {
        const d = nearestLine(segs, tx, ty);
        const k = Math.min(1, Math.max(0, (KV_TOUCH_FAR - d) / (KV_TOUCH_FAR - KV_TOUCH_NEAR)));
        target = k * k * (3 - 2 * k);
      }
      pointer.power += (target - pointer.power) * ease(dt, target > pointer.power ? KV_REPEL_IN : KV_REPEL_OUT);
      if (!over && pointer.power < 0.002) { pointer.power = 0; pointer.placed = false; }
      return pointer.power > 0.002;
    };
    const R = REPEL_RADIUS;
    const soften = REPEL_SOFTEN * R;
    const push = (px, py, out) => {
      const dx = px - pointer.x;
      const dy = py - pointer.y;
      const d2 = dx * dx + dy * dy;
      if (d2 < R * R) {
        const fall = 1 - d2 / (R * R);
        const k = (KV_REPEL_STRENGTH * R * fall * fall * pointer.power) / Math.sqrt(d2 + soften * soften);
        px += dx * k;
        py += dy * k;
      }
      out.push(px, py);
    };

    // GSAP transform (translate → rotate → scale about the origin) as a 2×3 matrix
    const matrixOf = (el, bw, bh, ox, oy) => {
      const get = gsap.getProperty(el);
      const rot = (get('rotation') || 0) * DEG;
      const sx = get('scaleX') ?? 1;
      const sy = get('scaleY') ?? 1;
      const tx = (get('x') || 0) + ((get('xPercent') || 0) / 100) * bw;
      const ty = (get('y') || 0) + ((get('yPercent') || 0) / 100) * bh;
      const cos = Math.cos(rot);
      const sin = Math.sin(rot);
      const a = cos * sx; const b = sin * sx; const c = -sin * sy; const d = cos * sy;
      // p' = origin + t + M (p - origin)
      return { a, b, c, d, e: ox + tx - (a * ox + c * oy), f: oy + ty - (b * ox + d * oy) };
    };
    const apply = (m, x, y) => [m.a * x + m.c * y + m.e, m.b * x + m.d * y + m.f];

    const pts = [];
    const segs = []; // every line in stage px this frame: x1, y1, x2, y2, …
    const step = 8;
    const draw = (now) => {
      segs.length = 0;
      layers.forEach((layer, i) => {
        const box = boxes[i];
        if (!box) return;
        const mi = matrixOf(imgs[i], box.width, box.height, box.width / 2, box.height / 2);
        const mw = matrixOf(layer, box.width, box.height, box.ox, box.oy);
        const sx = box.width / KV_SVG_SIZE;
        const sy = box.height / KV_SVG_SIZE;
        const toStage = (x, y) => {
          const [ix, iy] = apply(mi, x * sx, y * sy);
          const [wx, wy] = apply(mw, ix, iy);
          return [wx + box.left, wy + box.top];
        };
        // pattern-line-01 / -22 are the frame of each fan (they run along the edges of the layer box,
        // just outside the screen): they ignore the sway / scroll transforms and stay put there
        const toFrame = (x, y) => [x * sx + box.left, y * sy + box.top];
        const last = sets[i].length - 1;
        // the other lines rotate with the layer, so their ends could come into view (looking cut off /
        // kinked against the fixed frame, especially on tall windows): carry them on straight past the screen
        const reach = Math.hypot(w, h);
        sets[i].forEach((line, j) => {
          if (j === 0 || j === last) {
            segs.push(...toFrame(line.x1, line.y1), ...toFrame(line.x2, line.y2));
            return;
          }
          const [x1, y1] = toStage(line.x1, line.y1);
          const [x2, y2] = toStage(line.x2, line.y2);
          const len = Math.hypot(x2 - x1, y2 - y1) || 1;
          const ux = ((x2 - x1) / len) * reach;
          const uy = ((y2 - y1) / len) * reach;
          segs.push(x1 - ux, y1 - uy, x2 + ux, y2 + uy);
        });
      });
      const repel = updatePointer(now, segs);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      ctx.clearRect(0, 0, w, h);
      ctx.lineWidth = 0.5 * 1.15; // stroke 0.5 (Figma: 0.75, thinned on request), stretched a little with the SVG's box
      let s4 = 0;
      sets.forEach((set) => {
        set.forEach((line) => {
          const x1 = segs[s4]; const y1 = segs[s4 + 1]; const x2 = segs[s4 + 2]; const y2 = segs[s4 + 3];
          s4 += 4;
          ctx.strokeStyle = `rgba(255,255,255,${line.alpha})`;
          ctx.beginPath();
          ctx.moveTo(x1, y1);
          const vx = x2 - x1;
          const vy = y2 - y1;
          const len = Math.hypot(vx, vy) || 1;
          // only the stretch of the line that passes within the radius is sampled and bent
          const tc = ((pointer.x - x1) * vx + (pointer.y - y1) * vy) / (len * len);
          const cx = x1 + vx * tc - pointer.x;
          const cy = y1 + vy * tc - pointer.y;
          const dist2 = cx * cx + cy * cy;
          if (repel && dist2 < R * R) {
            const half = Math.sqrt(R * R - dist2) / len;
            const t0 = Math.max(0, tc - half);
            const t1 = Math.min(1, tc + half);
            if (t1 > t0) {
              pts.length = 0;
              const n = Math.max(2, Math.ceil(((t1 - t0) * len) / step));
              for (let j = 0; j <= n; j += 1) {
                const t = t0 + ((t1 - t0) * j) / n;
                push(x1 + vx * t, y1 + vy * t, pts);
              }
              ctx.lineTo(pts[0], pts[1]);
              for (let j = 2; j < pts.length - 2; j += 2) {
                ctx.quadraticCurveTo(pts[j], pts[j + 1], (pts[j] + pts[j + 2]) / 2, (pts[j + 1] + pts[j + 3]) / 2);
              }
              ctx.lineTo(pts[pts.length - 2], pts[pts.length - 1]);
            }
          }
          ctx.lineTo(x2, y2);
          ctx.stroke();
        });
      });
    };

    let rafId = 0;
    let visible = true;
    const loop = (now) => { draw(now); rafId = requestAnimationFrame(loop); };
    const start = () => { if (!rafId && visible && !document.hidden) rafId = requestAnimationFrame(loop); };
    const stop = () => { cancelAnimationFrame(rafId); rafId = 0; };
    resize();
    new ResizeObserver(() => { resize(); draw(performance.now()); }).observe(pattern);
    new IntersectionObserver(([entry]) => {
      visible = entry.isIntersecting;
      if (visible) start(); else stop();
    }).observe(stage);
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
    start();
  };

  const KV_SKIP_KEY = 'inabata:key-visual-skip';
  const KV_SCENES = 4; // scroll distance of the story (hero-01 → 01-01 → 02 → 03), in viewport heights

  const initKeyVisual = () => {
    const root = document.querySelector('[data-key-visual]');
    if (!root) return;
    const html = document.documentElement;
    const hero = root.nextElementSibling;
    const q = (s) => root.querySelector(s);
    const stage = q('.key-visual__stage');
    const gradient = q('.key-visual__gradient');
    const pattern = q('.key-visual__pattern');
    const layers = [...root.querySelectorAll('.key-visual__pattern-layer')];
    const wordmark = q('.key-visual__wordmark');
    const scenes = q('.key-visual__scenes');
    const scene = q('.key-visual__scene--01');
    const scene2 = q('.key-visual__scene--02');
    const scene3 = q('.key-visual__scene--03');
    const statistics = q('.key-visual__statistics');
    const illustration = q('.key-visual__illustration');
    const lines2 = [...scene2.querySelectorAll('.key-visual__headline-line')];
    const lines3 = [...scene3.querySelectorAll('.key-visual__headline-line')];
    const texts2 = lines2.map((l) => l.firstElementChild);
    const texts3 = lines3.map((l) => l.firstElementChild);
    const [link1, link2, link3] = [1, 2, 3].map((n) => q(`.key-visual__link--0${n}`));
    const brand = q('.key-visual__brand');
    const win = q('.key-visual__message-window');
    const body = q('.key-visual__message-body');
    const lead = q('.key-visual__message-lead');
    const intro = q('.key-visual__message-intro');
    const description = q('.key-visual__message-description');
    const chrome = [q('.key-visual__header-overlay'), link1, q('.key-visual__skip')];
    const skipBtn = q('[data-kv-skip]');

    html.classList.add('has-key-visual');
    root.style.setProperty('--kv-scenes', KV_SCENES);

    const readSkip = () => { try { return localStorage.getItem(KV_SKIP_KEY) === '1'; } catch { return false; } };
    const writeSkip = (on) => { try { localStorage.setItem(KV_SKIP_KEY, on ? '1' : '0'); } catch { /* private mode */ } };
    let skipOn = readSkip();
    skipBtn.setAttribute('aria-checked', String(skipOn));

    // hero-01: the lead + intro are centred in the message window, the description is still hidden
    const messageStart = () => {
      const h = body.offsetHeight;
      const block = intro.offsetTop + intro.offsetHeight - lead.offsetTop;
      const y = (h - block) / 2 - lead.offsetTop;
      return { y, edge: `${((y + lead.offsetTop) / h) * 100}%` };
    };
    // hero-01-01 end: the last line of the description sits in the middle of the window
    const messageEnd = () => {
      const lineHeight = parseFloat(getComputedStyle(description).lineHeight) || 0;
      const lastLine = description.offsetTop + description.offsetHeight - lineHeight / 2;
      return win.offsetHeight / 2 - lastLine;
    };
    const spQuery = window.matchMedia('(max-width: 767px)');
    const applyStaticMessage = () => {
      if (spQuery.matches) {
        // SP: there is room for the whole message, unmasked
        body.style.transform = 'none';
        win.style.setProperty('--kv-m0', '0%');
        win.style.setProperty('--kv-m1', '0%');
        win.style.setProperty('--kv-m2', '1000%');
        description.style.opacity = '1';
        return;
      }
      const { y, edge } = messageStart();
      body.style.transform = `translateY(${y}px)`;
      win.style.setProperty('--kv-m0', edge);
      win.style.setProperty('--kv-m1', edge);
      win.style.setProperty('--kv-m2', '100%');
      description.style.opacity = '0';
    };

    // the hero's own entrance animation starts once it is on screen
    if (hero) {
      new IntersectionObserver(([entry], io) => {
        if (entry.intersectionRatio > 0.4) { hero.classList.add('is-inview'); io.disconnect(); }
      }, { threshold: [0, 0.4] }).observe(hero);
    }

    const gsap = window.gsap;
    const ScrollTrigger = window.ScrollTrigger;
    if (!gsap || !ScrollTrigger || reduceMotion.matches) {
      html.classList.remove('is-splash');
      root.classList.add('is-static');
      applyStaticMessage();
      spQuery.addEventListener('change', applyStaticMessage);
      skipBtn.addEventListener('click', () => {
        skipOn = !skipOn;
        writeSkip(skipOn);
        skipBtn.setAttribute('aria-checked', String(skipOn));
      });
      return;
    }
    gsap.registerPlugin(ScrollTrigger);

    /* --- background lines: slow, endless sway; pairs turn against each other so they interlace --- */
    // each layer has its own period, so the four never line up the same way twice
    const sway = layers.map((layer, i) => {
      const dir = i % 2 ? -1 : 1;
      return gsap.to(layer.firstElementChild, {
        rotation: dir * (2.5 + i * 0.6),
        xPercent: dir * 1.2,
        yPercent: (i < 2 ? -1 : 1) * 1.5,
        scale: 1.04,
        duration: 7 + i * 1.7,
        ease: 'sine.inOut',
        repeat: -1,
        yoyo: true,
      });
    });
    ScrollTrigger.create({
      trigger: root,
      start: 'top bottom',
      end: 'bottom top',
      onToggle: (self) => sway.forEach((t) => (self.isActive ? t.resume() : t.pause())),
    });
    initKeyVisualLines({ stage, pattern, layers, hero, gsap });

    /* --- scroll-linked story and the hero rising over the stage ---
       timeline units = viewport heights of scroll:
       0–1   hero-01 → hero-01-01 (the message scrolls through its window)
       1.25  hero-02: statistics graphic fades in, settles back, then the headline
       2.7   hero-03: the illustration slides in from the right, then the headline
       each scene is held for a short while before the next one starts.
       The headlines are not scrubbed: once their scroll point is passed they play
       in one go (and reverse when scrolled back above it). */
    // (GSAP mutates vars objects, so each tween gets a fresh one)
    const hideLines = () => ({ clipPath: 'inset(0% 100% 0% 0%)' });
    const showLines = () => ({ clipPath: 'inset(0% 0% 0% 0%)', duration: 0.55, stagger: 0.12, ease: 'power3.out' });
    const hideTexts = () => ({ yPercent: 110 });
    const showTexts = () => ({ yPercent: 0, duration: 0.55, stagger: 0.12, ease: 'power3.out' });
    const headlineAt = (lines, texts, at) => gsap.timeline({
      scrollTrigger: {
        trigger: root,
        start: () => `top top-=${window.innerHeight * at}`,
        toggleActions: 'play none none reverse',
        invalidateOnRefresh: true,
      },
    })
      .fromTo(lines, hideLines(), showLines(), 0)
      .fromTo(texts, hideTexts(), showTexts(), 0.08);
    const resetScenes = () => {
      gsap.set([scene2, scene3, link2, link3, statistics, illustration, ...lines2, ...lines3, ...texts2, ...texts3], { clearProps: 'all' });
      gsap.set([scene, scenes, link1], { clearProps: 'transform,visibility' });
      gsap.set([scene, scenes, link1], { opacity: 1 });
    };
    let story = null;
    let rise = null;
    let headlines = [];
    const enableScroll = () => {
      root.classList.add('is-scroll-linked');
      const start = messageStart();
      gsap.set(body, { y: start.y });
      gsap.set(win, { '--kv-m0': start.edge, '--kv-m1': start.edge, '--kv-m2': '100%' });
      gsap.set(description, { opacity: 0 });
      // staggered fromTo only pre-renders its first target, so set every headline line up front
      gsap.set([...lines2, ...lines3], hideLines());
      gsap.set([...texts2, ...texts3], hideTexts());
      story = gsap.timeline({
        defaults: { ease: 'none' },
        scrollTrigger: {
          trigger: root,
          start: 'top top',
          end: () => `+=${window.innerHeight * KV_SCENES}`,
          scrub: 0.8,
          invalidateOnRefresh: true,
        },
      });
      story
        .fromTo(body, { y: () => messageStart().y }, { y: () => messageEnd(), duration: 1 }, 0)
        .fromTo(win, { '--kv-m0': () => messageStart().edge, '--kv-m1': () => messageStart().edge },
          { '--kv-m0': '0%', '--kv-m1': '50%', duration: 1 }, 0) // the window is clearest in the middle, where the last line ends up
        .to(description, { opacity: 1, duration: 0.6 }, 0.2)
        .to(gradient, { '--kv-angle': '160deg' }, 0)
        .to(layers, { rotation: (i) => (i % 2 ? -8 : 8), scale: 1.06 }, 0)
        // hero-01 → hero-02
        .to(scene, { autoAlpha: 0, y: () => -window.innerHeight * 0.08, duration: 0.25, ease: 'power1.in' }, 1.2)
        .to(link1, { autoAlpha: 0, duration: 0.2 }, 1.2)
        .to(link2, { autoAlpha: 1, duration: 0.2 }, 1.5)
        .to(gradient, { '--kv-angle': '235.48deg', duration: 0.75 }, 1.25) // hero-02 scene gradient
        .to(layers, { rotation: (i) => (i % 2 ? 4 : -4), scale: 1.1, duration: 1.2 }, 1.25)
        .set(scene2, { autoAlpha: 1 }, 1.45)
        .fromTo(statistics, { opacity: 0, scale: 1.08 }, { opacity: 1, scale: 1, duration: 0.5, ease: 'power2.out' }, 1.45)
        .to(statistics, { opacity: 0.7, duration: 0.2 }, 1.95) // the graphic steps back for the headline
        // hero-02 → hero-03
        .to(scene2, { autoAlpha: 0, y: () => -window.innerHeight * 0.08, duration: 0.25, ease: 'power1.in' }, 2.7)
        .to(link2, { autoAlpha: 0, duration: 0.2 }, 2.7)
        .to(link3, { autoAlpha: 1, duration: 0.2 }, 2.95)
        .to(gradient, { '--kv-angle': '180deg', duration: 0.6 }, 2.7) // hero-03: top → bottom
        .to(layers, { rotation: (i) => (i % 2 ? -10 : 10), scale: 1.08, duration: 1 }, 2.7)
        .set(scene3, { autoAlpha: 1 }, 2.9)
        .fromTo(illustration, { xPercent: 60, opacity: 0 }, { xPercent: 0, opacity: 1, duration: 0.55, ease: 'power3.out' }, 2.9)
        .to({}, { duration: 0.3 }, 3.7); // hold hero-03 until the hero starts to rise
      headlines = [headlineAt(lines2, texts2, 2.05), headlineAt(lines3, texts3, 3.3)];
      if (hero) {
        rise = gsap.timeline({
          defaults: { ease: 'none' },
          scrollTrigger: {
            trigger: hero,
            start: 'top bottom',
            end: 'top top',
            scrub: true,
            invalidateOnRefresh: true,
            // the hero is pulled into place: once the rise has started, a short pause in
            // scrolling lets it finish on its own (and scrolling back up drops it again)
            snap: { snapTo: [0, 1], directional: true, delay: 0.05, duration: { min: 0.5, max: 0.9 }, ease: 'power3.inOut' },
          },
        });
        rise
          .to(scenes, { y: () => -window.innerHeight * 0.12, opacity: 0.35 }, 0);
      }
      ScrollTrigger.refresh();
    };
    const disableScroll = () => {
      [story, rise, ...headlines].forEach((tl) => { tl?.scrollTrigger?.kill(); tl?.revert(); });
      story = null;
      rise = null;
      headlines = [];
      root.classList.remove('is-scroll-linked');
      gsap.set(layers, { clearProps: 'transform' });
      resetScenes();
      gsap.set(gradient, { '--kv-angle': '118.62deg' });
      applyStaticMessage();
      ScrollTrigger.refresh();
    };

    /* --- SP (< 768px): no pinning. The scenes stack as normal screens over a sticky
       background (CSS .is-flow); each one plays in as it scrolls into view, and the
       gradient / lines change with the scroll through the whole key visual. --- */
    const skipHome = skipBtn.parentElement;
    let flow = [];
    let flowSnap = null;
    // scroll positions the SP key visual settles on: the top of each scene (plus its bottom
    // edge when a scene is taller than the screen, so it can still be read) and the hero
    const flowStops = () => {
      const top = root.getBoundingClientRect().top + window.scrollY;
      const vh = window.innerHeight;
      const stops = [];
      [scene, scene2, scene3].forEach((el) => {
        const y = el.getBoundingClientRect().top + window.scrollY - top;
        stops.push(y);
        if (el.offsetHeight > vh + 2) stops.push(y + el.offsetHeight - vh);
      });
      stops.push(root.offsetHeight); // the hero's top
      return stops.map((y) => y / root.offsetHeight);
    };
    const enableFlow = () => {
      root.classList.add('is-flow');
      // each corner link goes into its own scene (SKIP stays sticky at the bottom left, see CSS)
      scene.append(link1);
      scene2.append(link2);
      scene3.append(link3);
      // hero-01: the whole message, unmasked
      gsap.to(body, { y: 0, duration: 0.8, ease: 'power2.out' });
      gsap.to(win, { '--kv-m0': '0%', '--kv-m1': '0%', '--kv-m2': '1000%', duration: 0.8, ease: 'power2.out' });
      gsap.to(description, { opacity: 1, duration: 0.8, delay: 0.2 });
      gsap.set([...lines2, ...lines3], hideLines());
      gsap.set([...texts2, ...texts3], hideTexts());
      const playIn = (trigger) => ({ trigger, start: 'top 65%', toggleActions: 'play none none reverse' });
      flow = [
        gsap.timeline({
          defaults: { ease: 'none' },
          scrollTrigger: { trigger: root, start: 'top top', end: 'bottom bottom', scrub: 0.8 },
        })
          .to(gradient, { '--kv-angle': '235.48deg', duration: 1 }, 0)
          .to(layers, { rotation: (i) => (i % 2 ? -8 : 8), scale: 1.08, duration: 1 }, 0)
          .to(gradient, { '--kv-angle': '180deg', duration: 1 }, 1)
          .to(layers, { rotation: (i) => (i % 2 ? 6 : -6), scale: 1.06, duration: 1 }, 1),
        gsap.timeline({ scrollTrigger: playIn(scene2) })
          .fromTo(statistics, { opacity: 0, scale: 1.08 }, { opacity: 1, scale: 1, duration: 0.7, ease: 'power2.out' }, 0)
          .to(statistics, { opacity: 0.5, duration: 0.4 }, 0.7)
          .fromTo(lines2, hideLines(), showLines(), 0.8)
          .fromTo(texts2, hideTexts(), showTexts(), 0.88),
        gsap.timeline({ scrollTrigger: playIn(scene3) })
          .fromTo(illustration, { xPercent: 40, opacity: 0 }, { xPercent: 0, opacity: 1, duration: 0.8, ease: 'power3.out' }, 0)
          .fromTo(lines3, hideLines(), showLines(), 0.35)
          .fromTo(texts3, hideTexts(), showTexts(), 0.43),
      ];
      // a swipe that stops between screens is pulled to the next / previous one
      let stops = flowStops();
      flowSnap = ScrollTrigger.create({
        trigger: root,
        start: 'top top',
        end: 'bottom top',
        onRefresh: () => { stops = flowStops(); },
        snap: {
          snapTo: (value, self) => ScrollTrigger.snapDirectional(stops)(value, self.direction),
          delay: 0.05,
          duration: { min: 0.3, max: 0.7 },
          ease: 'power2.inOut',
          inertia: false,
        },
      });
      ScrollTrigger.refresh();
    };
    const disableFlow = () => {
      if (!root.classList.contains('is-flow')) return;
      flow.forEach((tl) => { tl.scrollTrigger?.kill(); tl.revert(); });
      flow = [];
      flowSnap?.kill();
      flowSnap = null;
      root.classList.remove('is-flow');
      skipHome.insertBefore(link1, skipBtn);
      skipHome.insertBefore(link2, skipBtn);
      skipHome.insertBefore(link3, skipBtn);
      gsap.killTweensOf([body, win, description]);
      gsap.set(layers, { clearProps: 'transform' });
      resetScenes();
      gsap.set(gradient, { '--kv-angle': '118.62deg' });
      applyStaticMessage();
      ScrollTrigger.refresh();
    };

    const enable = () => {
      root.classList.remove('is-rise-only');
      if (spQuery.matches) enableFlow(); else enableScroll();
    };
    // SKIP on: no story, but the hero still rises over the pinned hero-01 screen (CSS .is-rise-only)
    const disable = () => {
      disableFlow();
      if (story) disableScroll();
      root.classList.add('is-rise-only');
      ScrollTrigger.refresh();
    };
    let ready = false; // set once the splash has finished
    spQuery.addEventListener('change', () => {
      if (!ready) return;
      if (skipOn) { applyStaticMessage(); return; }
      disable();
      enable();
    });

    skipBtn.addEventListener('click', () => {
      skipOn = !skipOn;
      writeSkip(skipOn);
      skipBtn.setAttribute('aria-checked', String(skipOn));
      if (skipOn) {
        disable();
        skipBtn.focus({ preventScroll: true });
        // back to hero-01, then the hero rises over it
        window.scrollTo({ top: 0, behavior: 'instant' });
        requestAnimationFrame(() => hero?.scrollIntoView({ behavior: 'smooth' }));
      } else {
        enable();
        skipBtn.focus({ preventScroll: true });
      }
    });

    /* --- splash movie (≈2.9s): splash--logo-fade → splash--logo → splash--brand, then into hero-01 --- */
    const brandFromCentre = () => {
      const r = brand.getBoundingClientRect();
      const s = stage.getBoundingClientRect();
      const width = Math.min(800, s.width * 0.556); // splash-03: hero-brand at 800px of 1440
      return {
        x: s.left + s.width / 2 - (r.left + r.width / 2),
        y: s.top + s.height / 2 + 40 - (r.top + r.height / 2),
        scale: width / r.width,
      };
    };
    const startMessage = messageStart();
    gsap.set(body, { y: startMessage.y });
    gsap.set(win, { '--kv-m0': startMessage.edge, '--kv-m1': startMessage.edge });
    gsap.set(description, { opacity: 0 });
    gsap.set([gradient, pattern, wordmark, ...chrome], { opacity: 0 });
    gsap.set(scene, { opacity: 1 });
    gsap.set([lead, intro], { opacity: 0, y: 16 });
    gsap.set(brand, { opacity: 0, ...brandFromCentre() });

    html.classList.add('is-splash');
    window.scrollTo(0, 0);
    const finish = () => {
      html.classList.remove('is-splash');
      ready = true;
      if (!skipOn) enable();
      else { disable(); applyStaticMessage(); }
    };
    const splash = gsap.timeline({ defaults: { ease: 'power2.out' }, onComplete: finish });
    splash
      // splash-01: lines and the wordmark fade in faintly
      .to(pattern, { opacity: 0.3, duration: 0.9 }, 0)
      .fromTo(wordmark, { opacity: 0, scale: 0.96 }, { opacity: 0.35, scale: 0.98, duration: 0.7 }, 0.15)
      // splash-02: wordmark at full strength, lines denser
      .to(wordmark, { opacity: 1, scale: 1, duration: 0.6 }, 0.85)
      .to(pattern, { opacity: 0.5, duration: 0.8 }, 0.85)
      // splash-03: the brand (symbol + copy) replaces the wordmark
      .to(wordmark, { opacity: 0, duration: 0.45, ease: 'power2.in' }, 1.6)
      .to(brand, { opacity: 1, duration: 0.8 }, 1.85)
      // → hero-01: brand moves left, gradient and message appear, header and controls come in
      .addLabel('hero', 2.9)
      .to(brand, { x: 0, y: 0, scale: 1, duration: 1.2, ease: 'power3.inOut' }, 'hero')
      .to(gradient, { opacity: 0.5, duration: 1.4, ease: 'sine.inOut' }, 'hero')
      .call(() => html.classList.remove('is-splash'), null, 'hero+=0.5')
      .to([lead, intro], { opacity: 1, y: 0, duration: 0.9, stagger: 0.12 }, 'hero+=0.6')
      .to(chrome, { opacity: 1, duration: 0.6 }, 'hero+=0.9');

    // tap / click / key skips the rest of the splash
    const skipSplash = () => { if (splash.progress() < 1) splash.progress(1); };
    stage.addEventListener('click', (e) => {
      if (!html.classList.contains('is-splash')) return;
      e.preventDefault();
      e.stopPropagation(); // the (still invisible) controls must not react
      skipSplash();
    }, { capture: true });
    window.addEventListener('keydown', () => { if (html.classList.contains('is-splash')) skipSplash(); }, { once: true });
  };

  /* ---------------------------------------------------------
     Hero video: pause while off-screen / when reduced motion is preferred
     --------------------------------------------------------- */
  const initHeroVideo = () => {
    const video = document.querySelector('[data-hero-video]');
    if (!video) return;
    let inView = true;
    let lastTime = -1;

    const shouldPlay = () => !reduceMotion.matches && inView && !document.hidden;
    const play = () => video.play().catch(() => {}); // autoplay can be refused (e.g. low-power mode)

    const sync = () => {
      if (shouldPlay()) play();
      else video.pause();
    };

    /*
     * Safari fallback: the `loop` attribute alone stops after a couple of
     * iterations in Safari. Restart manually whenever playback ends,
     * pauses on its own, or stalls near the end.
     */
    const restart = () => {
      video.currentTime = 0;
      play();
    };
    video.addEventListener('ended', () => {
      if (shouldPlay()) restart();
    });
    video.addEventListener('pause', () => {
      if (shouldPlay()) requestAnimationFrame(() => {
        if (video.paused && shouldPlay()) (video.ended ? restart() : play());
      });
    });
    setInterval(() => {
      if (!shouldPlay() || video.readyState < 2) return;
      const stalled = video.currentTime === lastTime;
      if (video.ended || (stalled && video.duration - video.currentTime < 0.5)) restart();
      else if (video.paused) play();
      lastTime = video.currentTime;
    }, 1000);

    /*
     * Safari only: jump back to the start LOOP_TRIM seconds before the end,
     * so playback never reaches the point where Safari's loop stalls.
     */
    const LOOP_TRIM = 0.5;
    const isSafari = /^((?!chrome|chromium|crios|fxios|edg|android).)*safari/i.test(navigator.userAgent);
    if (isSafari) {
      let frameId = 0;
      const watchLoopPoint = () => {
        if (video.duration && video.currentTime >= video.duration - LOOP_TRIM) video.currentTime = 0;
        frameId = requestAnimationFrame(watchLoopPoint);
      };
      const startWatching = () => {
        cancelAnimationFrame(frameId);
        frameId = requestAnimationFrame(watchLoopPoint);
      };
      video.addEventListener('playing', startWatching);
      video.addEventListener('pause', () => cancelAnimationFrame(frameId));
      if (!video.paused) startWatching(); // autoplay may have started before this ran
    }

    if (reduceMotion.matches) video.removeAttribute('autoplay');
    new IntersectionObserver(([entry]) => {
      inView = entry.isIntersecting;
      sync();
    }).observe(video);
    document.addEventListener('visibilitychange', sync);
    reduceMotion.addEventListener('change', sync);
  };

  /* ---------------------------------------------------------
     Tabs (WAI-ARIA tabs pattern): [data-tabs] wraps role="tab" buttons,
     each pointing at its role="tabpanel" via aria-controls
     --------------------------------------------------------- */
  const initTabs = () => {
    document.querySelectorAll('[data-tabs]').forEach((root) => {
      const tabs = [...root.querySelectorAll('[data-tab]')];
      const panelOf = (tab) => document.getElementById(tab.getAttribute('aria-controls'));

      const select = (tab, { focus = false } = {}) => {
        tabs.forEach((t) => {
          const active = t === tab;
          const panel = panelOf(t);
          t.setAttribute('aria-selected', String(active));
          t.tabIndex = active ? 0 : -1;
          if (!panel) return;
          const wasHidden = panel.hidden;
          panel.hidden = !active;
          if (active && wasHidden && !reduceMotion.matches) {
            panel.classList.remove('is-entering');
            void panel.offsetWidth; // restart the animation
            panel.classList.add('is-entering');
          }
        });
        if (focus) tab.focus();
      };

      tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => select(tab));
        tab.addEventListener('keydown', (e) => {
          const keys = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 };
          if (!(e.key in keys)) return;
          e.preventDefault();
          select(tabs[(keys[e.key] + tabs.length) % tabs.length], { focus: true });
        });
      });
    });
  };

  /* ---------------------------------------------------------
     Scroll reveal
     --------------------------------------------------------- */
  const initReveal = () => {
    const targets = document.querySelectorAll([
      '.news__header', '.news__list', '.section-intro', '.business__grid',
      '.journal__carousel', '.history__carousel', '.pickup .section-heading',
      '.pickup__grid', '.site-search', '.section-action',
      // lower pages
      '.section-title', '.business-intro .l-container', '.business-search__tabs', '.business-search__panels',
      '.business-divisions', '.business-regions',
    ].join(','));
    if (reduceMotion.matches || !('IntersectionObserver' in window)) return;
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-inview');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -10% 0px' });
    targets.forEach((el) => {
      el.classList.add('js-reveal');
      io.observe(el);
    });
  };

  initKeyVisual();
  initHeaderScroll();
  initHeroVideo();
  initMegaMenu();
  initSpMenu();
  initNewsFilter();
  initTabs();
  initMarquee();
  initLineFields();
  initReveal();
})();
