// resources/js/custom.js

document.addEventListener('DOMContentLoaded', () => {
  // ========== Mobile Menu ==========
  const toggleBtn = document.getElementById('menu-toggle');
  const closeBtn = document.getElementById('close-menu');
  const menu = document.getElementById('mobile-menu');
  const panel = document.getElementById('mobile-panel');

  const openMenu = () => {
    if (!menu || !panel) return;
    menu.classList.remove('hidden');
    requestAnimationFrame(() => panel.classList.remove('translate-x-full'));
    document.body.classList.add('overflow-hidden');
    toggleBtn?.setAttribute('aria-expanded', 'true');
  };

  const closeMenu = () => {
    if (!menu || !panel) return;
    panel.classList.add('translate-x-full');
    setTimeout(() => menu.classList.add('hidden'), 250);
    document.body.classList.remove('overflow-hidden');
    toggleBtn?.setAttribute('aria-expanded', 'false');
  };

  toggleBtn?.addEventListener('click', openMenu);
  closeBtn?.addEventListener('click', closeMenu);
  menu?.addEventListener('click', (e) => { if (e.target === menu) closeMenu(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });

  // Close mobile menu on link click
  document.querySelectorAll('#mobile-panel a[href^="#"]').forEach(link => {
    link.addEventListener('click', () => closeMenu());
  });

  // ========== Card Activation ==========
  const selectableCards = document.querySelectorAll('.card-container');
  if (selectableCards.length) {
    selectableCards.forEach((card) => {
      if (!card.hasAttribute('tabindex')) card.setAttribute('tabindex','0');
      card.addEventListener('click', () => {
        selectableCards.forEach(c => c.classList.remove('active'));
        card.classList.add('active');
      });
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          selectableCards.forEach(c => c.classList.remove('active'));
          card.classList.add('active');
        }
      });
    });
  }

  // ========== Carousel + Dots ==========
  const carousel = document.getElementById("carousel");
  if (carousel) {
    const dots = document.querySelectorAll("#dots button");
    const cardElements = carousel.querySelectorAll("div");
    if (cardElements.length) {
      const cardStyle = window.getComputedStyle(cardElements[0]);
      const cardMarginRight = parseInt(cardStyle.marginRight, 10) || 0;

      const getCardWidth = () => cardElements[0].offsetWidth + cardMarginRight;

      const updateDots = () => {
        const scrollLeft = carousel.scrollLeft;
        const cardWidth = getCardWidth();
        const visibleCards = Math.max(1, Math.floor(window.innerWidth / cardWidth));
        const page = Math.round(scrollLeft / (cardWidth * visibleCards));

        dots.forEach((dot, i) => {
          dot.classList.toggle("bg-accent", i === page);
          dot.classList.toggle("bg-gray-700", i !== page);
          dot.setAttribute("aria-current", i === page ? "true" : "false");
        });
      };

      carousel.addEventListener("scroll", updateDots, { passive: true });
      window.addEventListener("resize", updateDots);

      dots.forEach((dot) => {
        dot.addEventListener("click", () => {
          const index = parseInt(dot.getAttribute("data-index"), 10) || 0;
          const cardWidth = getCardWidth();
          const visibleCards = Math.max(1, Math.floor(window.innerWidth / cardWidth));
          carousel.scrollTo({
            left: index * cardWidth * visibleCards,
            behavior: "smooth",
          });
        });
      });

      updateDots();
    }
  }

  // ========== FAQ Toggle (global) ==========
  // NOTE: HTML me onclick se call karo: onclick="toggleFaq('faq-1', this, event)"
  window.toggleFaq = function(id, btn, evt) {
    if (evt && evt.preventDefault) evt.preventDefault();

    const content = document.getElementById(id);
    if (!btn || !content) return;

    const isExpanded = btn.getAttribute('aria-expanded') === 'true';
    const chevron = btn.querySelector('.fa-chevron-down');
    const questionIcon = btn.querySelector('span.flex.items-center.justify-center');

    if (isExpanded) {
      content.classList.add('hidden');
      btn.setAttribute('aria-expanded', 'false');
      chevron?.classList.remove('rotate-180');
      questionIcon?.classList.remove('rotate-180');
    } else {
      // Close others
      document.querySelectorAll('[aria-controls]').forEach(otherBtn => {
        if (otherBtn !== btn) {
          const otherId = otherBtn.getAttribute('aria-controls');
          const otherContent = otherId ? document.getElementById(otherId) : null;
          const otherChevron = otherBtn.querySelector('.fa-chevron-down');
          const otherQuestionIcon = otherBtn.querySelector('span.flex.items-center.justify-center');
          otherContent?.classList.add('hidden');
          otherBtn.setAttribute('aria-expanded', 'false');
          otherChevron?.classList.remove('rotate-180');
          otherQuestionIcon?.classList.remove('rotate-180');
        }
      });

      // Open current
      content.classList.remove('hidden');
      btn.setAttribute('aria-expanded', 'true');
      chevron?.classList.add('rotate-180');
      questionIcon?.classList.add('rotate-180');
    }
  };

  // ========== Service Cards hover effect ==========
  const serviceCards = document.querySelectorAll('.service-card');
  if (serviceCards.length) {
    serviceCards.forEach(card => {
      card.style.transition = 'transform .2s ease';
      card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px)';
      });
      card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
      });
    });
  }

  // ========== Monthly/Yearly Toggle ==========
  (function () {
    const toggle = document.getElementById('billing-toggle');
    if (!toggle) return;
    const toggleContainer = toggle.parentElement;

    const show = (yearly) => {
      document.querySelectorAll('[data-price="monthly"]').forEach(el => el.classList.toggle('hidden', yearly));
      document.querySelectorAll('[data-price="yearly"]').forEach(el => el.classList.toggle('hidden', !yearly));
    };

    toggle.addEventListener('change', () => show(toggle.checked));

    toggleContainer?.addEventListener('click', (e) => {
      // prevent double toggle when clicking on the actual checkbox
      if (e.target === toggle) return;
      toggle.checked = !toggle.checked;
      show(toggle.checked);
    });

    show(toggle.checked);
  })();

  // ========== Counter Animation ==========
  (function() {
    const counters = document.querySelectorAll('.counter');
    if (!counters.length) return;

    counters.forEach(counter => {
      const hasPlus = counter.textContent.includes('+');
      const target = +(counter.getAttribute('data-target') || counter.textContent.replace(/\D/g, '')) || 0;
      counter.setAttribute('data-target', target);
      counter.textContent = '0' + (hasPlus ? '+' : '');

      const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
          if (!entry.isIntersecting) return;

          const updateCount = () => {
            const current = +counter.textContent.replace(/\D/g, '') || 0;
            const inc = Math.max(1, Math.ceil(target / 200));
            if (current < target) {
              const next = Math.min(target, current + inc);
              counter.textContent = next + (hasPlus ? '+' : '');
              setTimeout(updateCount, 16);
            } else {
              counter.textContent = target + (hasPlus ? '+' : '');
            }
          };

          updateCount();
          obs.unobserve(counter);
        });
      }, { threshold: 0.5 });

      observer.observe(counter);
    });
  })();

  // ========== Spider‑web BG ==========
  (() => {
    const canvas = document.getElementById('spiderWeb');
    if (!canvas) return;
    const ctx = canvas.getContext('2d', { alpha: true });

    let dpr = Math.min(window.devicePixelRatio || 1, 2);
    let W = 0, H = 0, maxDist = 130;
    const theme = { r: 7, g: 231, b: 118 }; // #07E776
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const pointer = { x: 0, y: 0, active: false, last: 0, auto: true };

    let points = [];
    const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
    const lerp  = (a, b, t) => a + (b - a) * t;

    function resize() {
      const rect = canvas.getBoundingClientRect();
      W = rect.width; H = rect.height;
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      canvas.width = Math.floor(W * dpr);
      canvas.height = Math.floor(H * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

      const area = W * H;
      const count = clamp(Math.round(area / 15000), 50, 150); // density auto
      maxDist = clamp(Math.sqrt(area) * 0.06, 90, 160);
      spawn(count);
    }

    function spawn(n) {
      points.length = 0;
      for (let i = 0; i < n; i++) {
        const x = Math.random() * W;
        const y = Math.random() * H;
        points.push(makePoint(x, y));
      }
    }

    function makePoint(x, y) {
      const speed  = 0.08 + Math.random() * 0.08;
      const driftR = 25 + Math.random() * 45;
      const seed   = Math.random() * Math.PI * 2;
      return { x, y, bx: x, by: y, tx: x, ty: y, vx: 0, vy: 0, speed, driftR, seed, nextT: 0 };
    }

    function newTarget(p, t) {
      const angle = p.seed + Math.sin(t * 0.18 + p.seed) * Math.PI;
      const r = p.driftR * (0.5 + Math.random() * 0.8);
      p.tx = clamp(p.bx + Math.cos(angle) * r + (Math.random() - 0.5) * 8, 0, W);
      p.ty = clamp(p.by + Math.sin(angle) * r + (Math.random() - 0.5) * 8, 0, H);
      p.nextT = t + 1.8 + Math.random() * 2.2;
    }

    function stepPoint(p, dt, t) {
      if (t > p.nextT) newTarget(p, t);

      // pull towards target
      p.vx += (p.tx - p.x) * (p.speed * 0.6);
      p.vy += (p.ty - p.y) * (p.speed * 0.6);

      // gentle sway
      p.vx += Math.cos(t * 0.9 + p.seed) * 0.02;
      p.vy += Math.sin(t * 1.1 + p.seed) * 0.02;

      // pointer repel (web stretch)
      const affect = (pointer.auto || pointer.active) ? 1 : 0;
      if (affect) {
        const rad = Math.min(W, H) * 0.28;
        const dx = pointer.x - p.x, dy = pointer.y - p.y;
        const d2 = dx*dx + dy*dy;
        if (d2 < rad*rad) {
          const d = Math.sqrt(d2) || 1;
          const f = (1 - d / rad) * 1.0;
          p.vx -= (dx / d) * f;
          p.vy -= (dy / d) * f;
        }
      }

      // friction + integrate
      p.vx *= 0.94;
      p.vy *= 0.94;
      p.x += p.vx * dt * 60;
      p.y += p.vy * dt * 60;

      // keep in bounds
      if (p.x < -10 || p.x > W + 10 || p.y < -10 || p.y > H + 10) {
        p.x = clamp(p.x, 0, W);
        p.y = clamp(p.y, 0, H);
        p.vx *= -0.6; p.vy *= -0.6;
      }
    }

    function draw(t) {
      ctx.clearRect(0, 0, W, H);
      ctx.globalCompositeOperation = 'lighter';

      // connections
      const n = points.length;
      for (let i = 0; i < n; i++) {
        const p = points[i];
        for (let j = i + 1; j < n; j++) {
          const q = points[j];
          const dx = p.x - q.x, dy = p.y - q.y;
          const d2 = dx*dx + dy*dy;
          if (d2 > maxDist*maxDist) continue;

          const d = Math.sqrt(d2);
          let a = (1 - d / maxDist);

          // highlight near pointer
          if (pointer.auto || pointer.active) {
            const mx = (p.x + q.x) * 0.5 - pointer.x;
            const my = (p.y + q.y) * 0.5 - pointer.y;
            const md = Math.sqrt(mx*mx + my*my);
            const rad = Math.min(W, H) * 0.35;
            a += Math.max(0, 1 - md / rad) * 0.35;
          }

          a = Math.max(0, Math.min(reduceMotion ? 0.6 : 0.85, a));
          ctx.strokeStyle = `rgba(${theme.r},${theme.g},${theme.b},${a * 0.6})`;
          ctx.lineWidth = Math.max(0.2, Math.min(1.2, 1.2 - (d / maxDist)));
          ctx.beginPath();
          // slight curve
          const cx = (p.x + q.x) / 2 + (dy) * 0.08;
          const cy = (p.y + q.y) / 2 - (dx) * 0.08;
          ctx.moveTo(p.x, p.y);
          ctx.quadraticCurveTo(cx, cy, q.x, q.y);
          ctx.stroke();
        }
      }

      // tiny knots
      for (const p of points) {
        ctx.fillStyle = `rgba(${theme.r},${theme.g},${theme.b},0.35)`;
        ctx.beginPath();
        ctx.arc(p.x, p.y, 0.8, 0, Math.PI * 2);
        ctx.fill();
      }

      ctx.globalCompositeOperation = 'source-over';
    }

    // loop
    let last = performance.now();
    let paused = false;

    function tick(now) {
      const dt = Math.min(0.033, (now - last) / 1000);
      last = now;

      // autopilot when idle
      const idle = now - pointer.last > 2800;
      pointer.auto = idle;
      if (idle) {
        const ax = W * (0.5 + 0.25 * Math.sin(now * 0.00035));
        const ay = H * (0.5 + 0.32 * Math.sin(now * 0.00027 + 1.3));
        pointer.x = lerp(pointer.x || ax, ax, 0.04);
        pointer.y = lerp(pointer.y || ay, ay, 0.04);
      }

      const t = now / 1000;
      for (const p of points) stepPoint(p, dt, t);
      draw(t);

      if (!paused) requestAnimationFrame(tick);
    }

    // pointer events
    canvas.addEventListener('pointermove', e => {
      const r = canvas.getBoundingClientRect();
      pointer.x = e.clientX - r.left;
      pointer.y = e.clientY - r.top;
      pointer.active = true;
      pointer.last = performance.now();
    }, { passive: true });

    canvas.addEventListener('pointerleave', () => { pointer.active = false; });

    // resize + visibility
    const ro = new ResizeObserver(resize);
    ro.observe(canvas);

    document.addEventListener('visibilitychange', () => {
      paused = document.hidden;
      if (!paused) { last = performance.now(); requestAnimationFrame(tick); }
    });

    // init
    resize();
    last = performance.now();
    requestAnimationFrame(tick);
  })();

  // ========== Reveal on scroll ==========
  (() => {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const $ = (sel, root=document) => Array.from(root.querySelectorAll(sel));

    const mapType = t => {
      const v = (t||'').toLowerCase();
      if (!v || v==='up'|| v==='rise') return 'rise';
      if (v==='down'|| v==='fall') return 'fall';
      if (v==='left'|| v==='slide-left') return 'slideLeft';
      if (v==='right'|| v==='slide-right') return 'slideRight';
      if (['zoom','zoom-in','zoom-out','zoomout'].includes(v)) return 'zoom';
      if (['flip','flip-up','flipin'].includes(v)) return 'flipUp';
      if (['tilt','tilt-in'].includes(v)) return 'tilt';
      if (v==='wipe' || v==='wipe-up') return 'wipe';
      if (v==='fade') return 'fade';
      return 'rise';
    };

    const presets = {
      rise: () => [
        { opacity: 0, transform: 'translate3d(0, 24px, 0) scale(.98)', filter: 'blur(6px)' },
        { opacity: 1, transform: 'translate3d(0, 0, 0) scale(1)',      filter: 'blur(0)' }
      ],
      fall: () => [
        { opacity: 0, transform: 'translate3d(0, -20px, 0) scale(.98)', filter: 'blur(6px)' },
        { opacity: 1, transform: 'translate3d(0, 0, 0) scale(1)',       filter: 'blur(0)' }
      ],
      slideLeft: () => [
        { opacity: 0, transform: 'translate3d(28px, 0, 0)', filter: 'blur(4px)' },
        { opacity: 1, transform: 'translate3d(0, 0, 0)',    filter: 'blur(0)'  }
      ],
      slideRight: () => [
        { opacity: 0, transform: 'translate3d(-28px, 0, 0)', filter: 'blur(4px)' },
        { opacity: 1, transform: 'translate3d(0, 0, 0)',     filter: 'blur(0)'  }
      ],
      zoom: () => [
        { opacity: 0, transform: 'translate3d(0,10px,0) scale(.92)', filter: 'blur(4px)' },
        { opacity: 1, transform: 'translate3d(0,0,0) scale(1)',      filter: 'blur(0)' }
      ],
      flipUp: () => [
        { opacity: 0, transform: 'perspective(900px) translate3d(0,24px,0) rotateX(-18deg)', transformOrigin: '50% 100%' },
        { opacity: 1, transform: 'perspective(900px) translate3d(0,0,0) rotateX(0deg)',      transformOrigin: '50% 100%' }
      ],
      tilt: () => [
        { opacity: 0, transform: 'translate3d(0, 18px, 0) rotateZ(1.2deg) scale(.98)', filter: 'blur(4px)' },
        { opacity: 1, transform: 'translate3d(0, 0, 0) rotateZ(0deg) scale(1)',        filter: 'blur(0)' }
      ],
      fade: () => [
        { opacity: 0, transform: 'translate3d(0,0,0)' },
        { opacity: 1, transform: 'translate3d(0,0,0)' }
      ],
      wipe: () => [
        { opacity: 1, clipPath: 'inset(0 0 100% 0 round 12px)' },
        { opacity: 1, clipPath: 'inset(0 0 0 0 round 12px)' }
      ]
    };

    const defaultOptions = (el) => ({
      duration: parseInt(el.dataset.duration || 850, 10),
      delay:    parseInt(el.dataset.delay    || 0,   10),
      easing:   el.dataset.easing || 'cubic-bezier(0.2, 0.9, 0.22, 1)',
      fill: 'both'
    });

    const prime = (el) => {
      el.style.opacity = '0';
      el.style.transform = 'translate3d(0, 14px, 0) scale(.985)';
      el.style.filter = 'blur(2px)';
      el.style.willChange = 'transform, opacity, filter';
      el.style.backfaceVisibility = 'hidden';
    };

    const revealOne = (el) => {
      const type = mapType(el.dataset.anim || el.dataset.animate);
      const frames = (presets[type] || presets.rise)(el);
      const opts = defaultOptions(el);

      if (!el.dataset.delay && el.hasAttribute('data-auto-delay')) {
        opts.delay = Math.round(Math.random() * 120);
      }

      el.animate(frames, opts);
      setTimeout(() => {
        el.style.opacity = '1';
        el.style.transform = 'none';
        el.style.filter = 'none';
        el.style.willChange = 'auto';
      }, opts.delay + opts.duration + 50);
    };

    const getTargets = (container) => {
      const sel = container.dataset.children || container.dataset.child || '';
      let list = sel ? Array.from(container.querySelectorAll(sel)) : Array.from(container.children);
      const ex = container.dataset.childrenExclude || container.dataset.exclude || '';
      if (ex) list = list.filter(el => !el.matches(ex));
      return list;
    };

    const order = (list, from, reverse) => {
      let arr = list.slice();
      if (from === 'end') arr.reverse();
      else if (from === 'center') {
        const mid = (arr.length - 1) / 2;
        arr = arr.map((el, i) => ({ el, k: Math.abs(i - mid) }))
                 .sort((a,b) => a.k - b.k)
                 .map(o => o.el);
      }
      if (reverse && from !== 'end') arr.reverse();
      return arr;
    };

    if (reduce) {
      $('[data-anim], [data-animate]').forEach(el => {
        el.style.opacity = '1';
        el.style.transform = 'none';
        el.style.filter = 'none';
      });
      return;
    }

    const nodes = $('[data-anim], [data-animate]');
    nodes.forEach(prime);

    // Optional pre-prime
    $('[data-stagger][data-prime-children]').forEach(container => {
      getTargets(container).forEach(c => { if (!c.__primed) { prime(c); c.__primed = true; } });
    });

    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        io.unobserve(el);

        const stagger = parseInt(el.dataset.stagger || 0, 10);
        if (stagger > 0) {
          const from = (el.dataset.staggerFrom || 'start').toLowerCase(); // start | end | center
          const reverse = el.hasAttribute('data-stagger-reverse');
          let kids = getTargets(el);
          kids = order(kids, from, reverse);

          const base = parseInt(el.dataset.delay || 0, 10);
          kids.forEach((child, i) => {
            if (!child.__primed) { prime(child); child.__primed = true; }
            const d = parseInt(child.dataset.delay || 0, 10);
            child.dataset.delay = (base + d + i * stagger).toString();
            if (!child.dataset.anim && !child.dataset.animate) {
              child.dataset.anim = el.dataset.anim || el.dataset.animate || 'rise';
            }
            if (el.hasAttribute('data-auto-delay') && !d) {
              child.dataset.delay = (parseInt(child.dataset.delay,10) + Math.round(Math.random()*120)).toString();
            }
            revealOne(child);
          });
        } else {
          revealOne(el);
        }
      });
    }, { threshold: 0.18, rootMargin: '0px 0px -8% 0px' });

    nodes.forEach(el => io.observe(el));
  })();

}); // DOMContentLoaded

