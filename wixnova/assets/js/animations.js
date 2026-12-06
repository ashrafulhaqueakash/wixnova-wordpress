/* Wixnova — motion engine (v2.0.3).
 * Faithful port of the Next.js source lib/animations.ts (GSAP 3 +
 * ScrollTrigger + SplitText + Lenis), driven by data-attributes.
 * GSAP/Lenis load from the jsdelivr CDN (see functions.php). When the CDN
 * is unreachable (offline / Local without internet) this file falls back
 * to a vanilla IntersectionObserver animation — content is NEVER left
 * hidden. window.__wixnovaReady is set ONLY after init or the fallback
 * has run. v2.0.8 fix: the header safety net used to add .anim-fallback
 * (whose !important rules force everything visible) after 2.5s even while
 * the CDN scripts were still loading — permanently killing every scroll
 * animation. The net now waits 5s and only fires if animations.js never
 * started, and BOTH engines remove .anim-fallback on init, so GSAP (or
 * the vanilla fallback) always owns visibility.
 *
 * Engine reported in the console so a Local test can be diagnosed:
 *   [Wixnova] animations: gsap+splittext+lenis | gsap+lenis |
 *   gsap-only | vanilla-fallback | reduced-motion | editor
 */
(function () {
    'use strict';
    var root = document.documentElement;
    var w = window;

    function engineLog(engine) {
        try { console.info('[Wixnova] animations: ' + engine); } catch (e) {}
    }
    function setReady() { w.__wixnovaReady = true; }
    function inEditor() {
        return document.body.classList.contains('elementor-editor-active') ||
            document.body.classList.contains('elementor-edit-mode') ||
            (w.elementorFrontend && w.elementorFrontend.isEditMode && w.elementorFrontend.isEditMode());
    }
    function reduced() {
        return w.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }
    function qa(sel, scope) {
        return Array.prototype.slice.call((scope || document).querySelectorAll(sel));
    }
    function getR(el) {
        var r = parseFloat(getComputedStyle(el).getPropertyValue('--r'));
        return isNaN(r) ? -4 : r;
    }

    /* ---------- Custom splitters (used only when SplitText did not load) ---------- */
    function splitChars(el) {
        var chars = [];
        function walk(node) {
            var kids = Array.prototype.slice.call(node.childNodes);
            kids.forEach(function (child) {
                if (child.nodeType === 3) {
                    var parts = child.nodeValue.split(/(\s+)/);
                    parts.forEach(function (part) {
                        if (!part) { return; }
                        if (/^\s+$/.test(part)) {
                            node.insertBefore(document.createTextNode(part), child);
                        } else {
                            var word = document.createElement('span');
                            word.className = 'wix-split-word';
                            part.split('').forEach(function (ch) {
                                var c = document.createElement('span');
                                c.className = 'wix-split-char';
                                c.textContent = ch;
                                word.appendChild(c);
                                chars.push(c);
                            });
                            node.insertBefore(word, child);
                        }
                    });
                    node.removeChild(child);
                } else if (child.nodeType === 1 && child.tagName !== 'BR') {
                    walk(child);
                }
            });
        }
        walk(el);
        return chars;
    }
    function splitWords(el) {
        var words = [];
        function walk(node) {
            var kids = Array.prototype.slice.call(node.childNodes);
            kids.forEach(function (child) {
                if (child.nodeType === 3) {
                    var parts = child.nodeValue.split(/(\s+)/);
                    parts.forEach(function (part) {
                        if (!part) { return; }
                        if (/^\s+$/.test(part)) {
                            node.insertBefore(document.createTextNode(part), child);
                        } else {
                            var s = document.createElement('span');
                            s.className = 'wf-w';
                            s.textContent = part;
                            node.insertBefore(s, child);
                            words.push(s);
                        }
                    });
                    node.removeChild(child);
                } else if (child.nodeType === 1 && child.tagName !== 'BR') {
                    walk(child);
                }
            });
        }
        walk(el);
        return words;
    }

    /* ---------- FAQ accordion (v2.0.13) ----------
     * The FAQ used to be native <details> only: open/close was instant,
     * the items never animated on scroll, and the widget's own heading
     * had no data-split/data-reveal (only the PHP fallback did). Now:
     *  - entrance: items rise in staggered as the FAQ scrolls into view
     *    (GSAP path only — the vanilla path leaves them visible);
     *  - open/close: smooth height tween (GSAP) or WAAPI height (vanilla),
     *    the answer bubble + W avatar pop in staggered, the plus chevron
     *    rotates to × via CSS (.chat[open] .faq-chev);
     *  - one open at a time, animated (main.js stands down — see
     *    window.__wixnovaFaqAnimated).
     * Clicks are intercepted (preventDefault) so the native instant toggle
     * never fires; keyboard activation still works because it fires click
     * on the summary. Reduced-motion / editor never reach here (init
     * returns early), so the native instant toggle remains the fallback. */
    function initFaq(useGsap) {
        var wraps = qa('[data-faq]');
        if (!wraps.length) { return; }
        w.__wixnovaFaqAnimated = true;
        var G = useGsap ? w.gsap : null;
        var ST = useGsap ? w.ScrollTrigger : null;
        wraps.forEach(function (wrap) {
            var items = qa('details.chat', wrap);
            if (!items.length) { return; }
            if (useGsap) {
                G.set(items, { autoAlpha: 0, y: 48 });
                ST.batch(items, {
                    start: 'top 92%',
                    once: true,
                    onEnter: function (batch) { G.to(batch, { autoAlpha: 1, y: 0, duration: 0.9, ease: 'power3.out', stagger: 0.09, overwrite: true }); }
                });
            }
            items.forEach(function (d) {
                var summary = d.querySelector('summary');
                var answer = d.querySelector('.answer');
                if (!summary || !answer) { return; }
                var stopAnims = function (el) {
                    if (useGsap) { G.killTweensOf(el); }
                    else if (el.getAnimations) { el.getAnimations().forEach(function (a) { a.cancel(); }); }
                };
                var closeItem = function (d2) {
                    var a2 = d2.querySelector('.answer');
                    if (!d2.open || !a2) { return; }
                    stopAnims(a2);
                    d2._faqBusy = true;
                    if (useGsap) {
                        G.set(a2, { overflow: 'hidden' });
                        G.to(a2, {
                            height: 0, autoAlpha: 0, marginTop: 0, duration: 0.38, ease: 'power3.inOut',
                            onComplete: function () {
                                d2.open = false;
                                G.set(a2, { clearProps: 'height,opacity,visibility,overflow,marginTop' });
                                d2._faqBusy = false;
                                if (ST) { ST.refresh(); }
                            }
                        });
                    } else {
                        var h2 = a2.offsetHeight;
                        a2.style.overflow = 'hidden';
                        var anim2 = a2.animate(
                            [{ height: h2 + 'px', opacity: 1, marginTop: '12px' }, { height: '0px', opacity: 0, marginTop: '0px' }],
                            { duration: 320, easing: 'cubic-bezier(.65,0,.35,1)', fill: 'forwards' }
                        );
                        anim2.onfinish = function () {
                            d2.open = false;
                            a2.style.height = ''; a2.style.opacity = ''; a2.style.overflow = ''; a2.style.marginTop = '';
                            d2._faqBusy = false;
                        };
                    }
                };
                var openItem = function () {
                    if (d.open && !d._faqBusy) { return; }
                    stopAnims(answer);
                    if (useGsap) { G.set(answer, { clearProps: 'height,opacity,visibility,marginTop' }); }
                    else { answer.style.height = ''; answer.style.opacity = ''; answer.style.marginTop = ''; }
                    d._faqBusy = true;
                    qa('details.chat[open]', wrap).forEach(function (o) { if (o !== d) { closeItem(o); } });
                    d.open = true;
                    var bubble = answer.querySelector('.bubble');
                    var avatar = answer.querySelector('.avatar');
                    if (useGsap) {
                        var h = answer.offsetHeight;
                        G.set(answer, { overflow: 'hidden' });
                        G.fromTo(answer,
                            { height: 0, autoAlpha: 0, marginTop: 0 },
                            {
                                height: h, autoAlpha: 1, marginTop: 12, duration: 0.55, ease: 'power3.out',
                                onComplete: function () {
                                    G.set(answer, { clearProps: 'height,opacity,visibility,overflow,marginTop' });
                                    d._faqBusy = false;
                                    if (ST) { ST.refresh(); }
                                }
                            });
                        var parts = [bubble, avatar].filter(function (x) { return !!x; });
                        if (parts.length) {
                            G.fromTo(parts,
                                { y: 18, autoAlpha: 0, scale: 0.96 },
                                { y: 0, autoAlpha: 1, scale: 1, duration: 0.5, ease: 'back.out(1.6)', stagger: 0.09, delay: 0.1, overwrite: 'auto' });
                        }
                    } else {
                        var h3 = answer.offsetHeight;
                        answer.style.overflow = 'hidden';
                        var anim = answer.animate(
                            [{ height: '0px', opacity: 0, marginTop: '0px' }, { height: h3 + 'px', opacity: 1, marginTop: '12px' }],
                            { duration: 450, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'forwards' }
                        );
                        anim.onfinish = function () {
                            answer.style.height = ''; answer.style.opacity = ''; answer.style.overflow = ''; answer.style.marginTop = '';
                            d._faqBusy = false;
                        };
                        if (bubble) { bubble.animate([{ transform: 'translateY(14px)', opacity: 0 }, { transform: 'translateY(0)', opacity: 1 }], { duration: 400, delay: 80, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards' }); }
                        if (avatar) { avatar.animate([{ transform: 'scale(.6)', opacity: 0 }, { transform: 'scale(1)', opacity: 1 }], { duration: 400, delay: 160, easing: 'cubic-bezier(.34,1.56,.64,1)', fill: 'backwards' }); }
                    }
                };
                summary.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (d.open) { closeItem(d); } else { openItem(); }
                });
            });
        });
    }

    /* ---------- Vanilla fallback (no GSAP / no ScrollTrigger) ---------- */
    function vanillaFallback() {
        /* The header safety net may have added .anim-fallback while the
           CDN scripts were still loading — remove it: this engine owns
           visibility now (via .is-visible), and the !important rules
           would otherwise force everything visible and kill the reveal. */
        root.classList.remove('anim-fallback');
        var els = qa('[data-reveal], [data-pop], [data-split], [data-stagger] > *');
        if (reduced() || !('IntersectionObserver' in w)) {
            els.forEach(function (e) { e.classList.add('is-visible'); });
        } else {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
                });
            }, { threshold: 0.12 });
            els.forEach(function (e) { io.observe(e); });
        }
        qa('[data-wordfill]').forEach(function (e) { e.classList.add('is-visible'); });
        qa('[data-count]').forEach(function (el) {
            var target = parseFloat(el.getAttribute('data-count')) || 0;
            if (reduced()) { el.textContent = String(target); return; }
            var done = false;
            var io2 = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (!en.isIntersecting || done) { return; }
                    done = true;
                    var t0 = null;
                    (function step(ts) {
                        if (!t0) { t0 = ts; }
                        var p = Math.min((ts - t0) / 1400, 1);
                        el.textContent = String(Math.round(target * (1 - Math.pow(1 - p, 3))));
                        if (p < 1) { requestAnimationFrame(step); }
                    })(performance.now());
                    io2.disconnect();
                });
            }, { threshold: 0.5 });
            io2.observe(el);
        });
        /* Progress bar (GSAP owns it when present). */
        var bar = document.getElementById('progress-bar');
        if (bar) {
            var onScroll = function () {
                var h = document.documentElement.scrollHeight - w.innerHeight;
                bar.style.transform = 'scaleX(' + (h > 0 ? (w.scrollY || 0) / h : 0) + ')';
            };
            w.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }
        /* Last resort: reveal only what is already in the viewport.
           Never blanket-add .anim-fallback here — its !important rules
           would force below-fold content visible and kill the reveal. */
        setTimeout(function () {
            qa('[data-reveal], [data-pop], [data-split], [data-stagger] > *').forEach(function (e) {
                var r = e.getBoundingClientRect();
                if (r.top < w.innerHeight && r.bottom > 0) { e.classList.add('is-visible'); }
            });
        }, 3000);
        /* v2.0.13: animated FAQ accordion (WAAPI height version). */
        initFaq(false);
        setReady();
        engineLog('vanilla-fallback');
    }

    /* ---------- GSAP path (port of lib/animations.ts) ---------- */
    function gsapPath() {
        var gsap = w.gsap;
        var ST = w.ScrollTrigger;
        var SplitText = w.SplitText || null;
        var plugins = [ST];
        if (SplitText) { plugins.push(SplitText); }
        gsap.registerPlugin.apply(gsap, plugins);
        root.classList.add('wixnova-gsap');
        /* The header safety net may have added .anim-fallback while the
           CDN scripts were still loading — remove it: GSAP owns visibility
           now, and the !important rules would force everything visible
           and kill every scroll animation. */
        root.classList.remove('anim-fallback');
        w.__wixnovaGsap = true;
        var hasSplitText = !!SplitText;
        var hasLenis = !!w.Lenis;

        /* Lenis smooth scroll (duration 1.15, anchor offset -90). */
        var lenis = null;
        if (hasLenis) {
            try {
                lenis = new w.Lenis({
                    duration: 1.15,
                    easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
                    smoothWheel: true,
                    anchors: { offset: -90 }
                });
                lenis.on('scroll', ST.update);
                var raf = function (time) { lenis.raf(time * 1000); };
                gsap.ticker.add(raf);
                gsap.ticker.lagSmoothing(0);
                w.__lenis = lenis;
                w.__wixnovaLenis = lenis;
            } catch (e) { lenis = null; }
        }

        var splits = [];
        var ctx = gsap.context(function () {
            var mm = gsap.matchMedia();
            /* Desktop-only: pinned horizontal scroll. */
            mm.add('(min-width: 768px)', function () {
                qa('[data-hscroll]').forEach(function (section) {
                    var track = section.querySelector('[data-hscroll-track]');
                    if (!track) { return; }
                    var dist = function () { return Math.max(0, track.scrollWidth - w.innerWidth); };
                    gsap.to(track, {
                        x: function () { return -dist(); },
                        ease: 'none',
                        scrollTrigger: { trigger: section, start: 'top top', end: function () { return '+=' + dist(); }, pin: true, scrub: 1, invalidateOnRefresh: true, anticipatePin: 1, refreshPriority: 1 }
                    });
                });
            });
            /* Magnetic buttons (fine pointers only). */
            mm.add('(hover: hover) and (pointer: fine)', function () {
                var offs = [];
                qa('.btn-talk, [data-magnetic]').forEach(function (btn) {
                    var xTo = gsap.quickTo(btn, 'x', { duration: 0.6, ease: 'elastic.out(1, 0.4)' });
                    var yTo = gsap.quickTo(btn, 'y', { duration: 0.6, ease: 'elastic.out(1, 0.4)' });
                    var move = function (e) {
                        var r = btn.getBoundingClientRect();
                        xTo((e.clientX - (r.left + r.width / 2)) * 0.25);
                        yTo((e.clientY - (r.top + r.height / 2)) * 0.35);
                    };
                    var leave = function () { xTo(0); yTo(0); };
                    btn.addEventListener('mousemove', move);
                    btn.addEventListener('mouseleave', leave);
                    offs.push(function () { btn.removeEventListener('mousemove', move); btn.removeEventListener('mouseleave', leave); });
                });
                return function () { offs.forEach(function (f) { f(); }); };
            });

            /* Headlines: chars rise out of masked lines. */
            qa('[data-split]').forEach(function (el) {
                var onLoad = el.getAttribute('data-split') === 'load';
                var animateChars = function (chars) {
                    gsap.set(el, { autoAlpha: 1 });
                    gsap.from(chars, {
                        yPercent: 115,
                        rotate: 6,
                        duration: onLoad ? 1.1 : 0.95,
                        ease: 'power4.out',
                        stagger: { each: onLoad ? 0.022 : 0.016 },
                        delay: onLoad ? 0.15 + Number(el.getAttribute('data-delay') || 0) : 0,
                        scrollTrigger: onLoad ? undefined : { trigger: el, start: 'top 88%', once: true }
                    });
                };
                if (hasSplitText) {
                    var split = SplitText.create(el, {
                        type: 'words,lines,chars',
                        mask: 'lines',
                        autoSplit: true,
                        linesClass: 'split-line',
                        onSplit: function (self) { animateChars(self.chars); }
                    });
                    splits.push(split);
                } else {
                    animateChars(splitChars(el));
                }
            });

            /* Generic reveal (batched). */
            var reveals = qa('[data-reveal]');
            if (reveals.length) {
                gsap.set(reveals, { autoAlpha: 0, y: 60 });
                ST.batch(reveals, {
                    start: 'top 90%',
                    once: true,
                    onEnter: function (batch) { gsap.to(batch, { autoAlpha: 1, y: 0, duration: 1.1, ease: 'power3.out', stagger: 0.12, overwrite: true }); }
                });
            }

            /* Staggered children. */
            qa('[data-stagger]').forEach(function (parent) {
                var kids = Array.prototype.slice.call(parent.children);
                gsap.set(kids, { autoAlpha: 0, y: 80, rotation: function (i) { return i % 2 ? 4 : -4; } });
                ST.create({
                    trigger: parent,
                    start: 'top 85%',
                    once: true,
                    onEnter: function () { gsap.to(kids, { autoAlpha: 1, y: 0, rotation: 0, duration: 1, ease: 'back.out(1.4)', stagger: 0.08, clearProps: 'transform' }); }
                });
            });

            /* Sticker pop. */
            qa('[data-pop]:not([data-pop-at])').forEach(function (el) {
                var r = getR(el);
                gsap.set(el, { autoAlpha: 0, scale: 0.2, rotation: r + 25 });
                var delay = Number(el.getAttribute('data-delay') || 0);
                ST.create({
                    trigger: el,
                    start: 'top 92%',
                    once: true,
                    onEnter: function () { gsap.to(el, { autoAlpha: 1, scale: 1, rotation: r, duration: 1.1, ease: 'elastic.out(1, 0.5)', delay: 0.35 + delay }); }
                });
            });

            /* Word fill. */
            qa('[data-wordfill]').forEach(function (el) {
                var pops = qa('[data-pop-at]', el);
                pops.forEach(function (p) { p.remove(); });
                var words;
                if (hasSplitText) {
                    var split = SplitText.create(el, { type: 'words', wordsClass: 'wf-w' });
                    splits.push(split);
                    words = split.words;
                } else {
                    words = splitWords(el);
                }
                pops.forEach(function (p) { el.appendChild(p); });
                gsap.set(el, { autoAlpha: 1 });
                var tl = gsap.timeline({ scrollTrigger: { trigger: el, start: 'top 78%', end: 'bottom 40%', scrub: 0.8 } });
                tl.fromTo(words, { color: 'rgba(16,20,12,0.14)' }, {
                    color: function (i, wEl) { return wEl.closest('b') ? '#4F7A1C' : '#10140C'; },
                    stagger: 0.1, ease: 'none', duration: 0.4
                }, 0);
                var total = tl.duration();
                pops.forEach(function (p) {
                    var r = getR(p);
                    gsap.set(p, { autoAlpha: 0, scale: 0.2, rotation: r + 30 });
                    tl.to(p, { autoAlpha: 1, scale: 1, rotation: r, duration: total * 0.12, ease: 'back.out(3)' }, total * Number(p.getAttribute('data-pop-at') || 0));
                });
            });

            /* Path drawing. */
            qa('[data-draw]').forEach(function (path) {
                var len;
                try { len = path.getTotalLength(); } catch (e) { return; }
                gsap.fromTo(path, { strokeDasharray: len, strokeDashoffset: len }, {
                    strokeDashoffset: 0,
                    ease: 'none',
                    scrollTrigger: { trigger: path.closest('[data-draw-wrap]') || path, start: 'top 75%', end: 'bottom 70%', scrub: 1 }
                });
            });

            /* Velocity marquee. */
            qa('[data-marquee]').forEach(function (track) {
                var reverse = track.getAttribute('data-marquee') === 'reverse';
                var speed = Number(track.getAttribute('data-speed') || 30);
                var tween = reverse
                    ? gsap.fromTo(track, { xPercent: -50 }, { xPercent: 0, duration: speed, ease: 'none', repeat: -1 })
                    : gsap.to(track, { xPercent: -50, duration: speed, ease: 'none', repeat: -1 });
                var skewTo = gsap.quickTo(track, 'skewX', { duration: 0.5, ease: 'power3' });
                var dir = 1;
                ST.create({
                    trigger: track,
                    start: 'top bottom',
                    end: 'bottom top',
                    onUpdate: function (self) {
                        var v = self.getVelocity();
                        dir = self.direction;
                        var boost = 1 + Math.min(Math.abs(v) / 250, 5);
                        gsap.to(tween, { timeScale: dir * boost, duration: 0.15, overwrite: true });
                        gsap.to(tween, { timeScale: dir, duration: 1.2, delay: 0.15, ease: 'power2.out' });
                        skewTo(gsap.utils.clamp(-8, 8, v / -300));
                    }
                });
                var hover = track.closest('.marquee');
                if (hover) {
                    var enter = function () { gsap.to(tween, { timeScale: 0.2 * dir, duration: 0.6 }); };
                    var leave = function () { gsap.to(tween, { timeScale: dir, duration: 0.6 }); };
                    hover.addEventListener('mouseenter', enter);
                    hover.addEventListener('mouseleave', leave);
                }
            });

            /* Parallax. */
            qa('[data-parallax]').forEach(function (el) {
                var s = Number(el.getAttribute('data-parallax') || 0.2);
                gsap.fromTo(el, { y: function () { return -s * 120; } }, {
                    y: function () { return s * 120; },
                    ease: 'none',
                    scrollTrigger: { trigger: el.closest('section') || el, start: 'top bottom', end: 'bottom top', scrub: true, invalidateOnRefresh: true }
                });
            });

            /* Editorial scenes. */
            qa('[data-scene-reveal]').forEach(function (el) {
                gsap.fromTo(el, { clipPath: 'inset(12% 6% round 2rem)', scale: 0.96 }, {
                    clipPath: 'inset(0% 0% round 0rem)',
                    scale: 1,
                    ease: 'none',
                    scrollTrigger: { trigger: el, start: 'top 95%', end: 'top 28%', scrub: 0.8 }
                });
            });
            qa('[data-scene]').forEach(function (section) {
                var content = section.querySelector('.container');
                if (!content) { return; }
                gsap.fromTo(content, { y: 65 }, { y: 0, ease: 'none', scrollTrigger: { trigger: section, start: 'top bottom', end: 'top 30%', scrub: 0.7 } });
            });
            qa('[data-kinetic]').forEach(function (el) {
                var spans = Array.prototype.slice.call(el.querySelectorAll('span'));
                if (!spans.length) { return; }
                gsap.fromTo(spans, { xPercent: function (i) { return i % 2 ? 14 : -12; }, rotate: function (i) { return i % 2 ? 2 : -2; } }, {
                    xPercent: 0,
                    rotate: 0,
                    ease: 'none',
                    stagger: 0.12,
                    scrollTrigger: { trigger: el, start: 'top 90%', end: 'bottom 35%', scrub: 0.8 }
                });
            });
            qa('[data-case-feature]').forEach(function (section) {
                var panel = section.querySelector('.case-feature-panel');
                var disc = section.querySelector('.case-feature-disc');
                if (panel) { gsap.fromTo(panel, { y: 65, rotation: 3 }, { y: 0, rotation: 0, ease: 'none', scrollTrigger: { trigger: section, start: 'top 90%', end: 'top 25%', scrub: 0.9 } }); }
                if (disc) { gsap.fromTo(disc, { rotation: -45, scale: 0.8 }, { rotation: 30, scale: 1.15, ease: 'none', scrollTrigger: { trigger: section, start: 'top bottom', end: 'bottom top', scrub: 0.8 } }); }
            });

            /* Counters. */
            qa('[data-count]').forEach(function (el) {
                var to = Number(el.getAttribute('data-count'));
                var obj = { v: 0 };
                el.textContent = '0';
                gsap.to(obj, {
                    v: to,
                    duration: 1.6,
                    ease: 'power3.out',
                    snap: { v: 1 },
                    onUpdate: function () { el.textContent = String(obj.v); },
                    scrollTrigger: { trigger: el, start: 'top 90%', once: true }
                });
            });

            /* FAQ accordion (v2.0.13): staggered entrance + smooth
               GSAP height open/close + bubble/avatar pop. */
            initFaq(true);

            /* Footer wordmark. */
            qa('[data-footer-logo]').forEach(function (el) {
                /* v2.0.17: end 'top 65%' (was 'bottom bottom') — the old end
                   only completed at the very last scroll pixel, so the
                   wordmark sat squashed and hidden inside its overflow
                   wrapper and the footer showed ~250px of empty lime. */
                gsap.from(el, {
                    yPercent: 70,
                    scaleY: 0.6,
                    transformOrigin: '50% 100%',
                    ease: 'none',
                    scrollTrigger: { trigger: el, start: 'top bottom', end: 'top 65%', scrub: 0.6 }
                });
            });

            /* Scroll progress bar. */
            qa('[data-progress]').forEach(function (bar) {
                gsap.fromTo(bar, { scaleX: 0 }, {
                    scaleX: 1,
                    ease: 'none',
                    transformOrigin: '0 50%',
                    scrollTrigger: { trigger: document.documentElement, start: 'top top', end: 'bottom bottom', scrub: 0.3 }
                });
            });
        });

        /* Safety sweep: reveal anything already scrolled past (anchor jumps, restore). */
        var sweep = function () {
            var limit = w.innerHeight;
            qa('[data-reveal], [data-pop]:not([data-pop-at]), details.chat').forEach(function (el) {
                if (el.getBoundingClientRect().top < limit && getComputedStyle(el).visibility === 'hidden') {
                    gsap.to(el, { autoAlpha: 1, y: 0, scale: 1, duration: 0.6, ease: 'power2.out', overwrite: 'auto' });
                }
            });
        };
        ST.addEventListener('scrollEnd', sweep);
        var refresh = function () { ST.refresh(); };
        if (document.fonts && document.fonts.ready) { document.fonts.ready.then(refresh); }
        w.addEventListener('load', refresh);
        w.addEventListener('load', sweep);
        setReady();
        engineLog('gsap' + (hasSplitText ? '+splittext' : '') + (hasLenis ? '+lenis' : '-only'));
        return { ctx: ctx, splits: splits };
    }

    /* ---------- Init ---------- */
    function init() {
        if (w.__wixnovaAnimInit) { return; }
        w.__wixnovaAnimInit = true;
        root.classList.add('js');
        if (inEditor()) {
            root.classList.add('anim-fallback');
            setReady();
            engineLog('editor');
            return;
        }
        if (reduced()) {
            root.classList.add('anim-fallback');
            qa('[data-count]').forEach(function (el) {
                el.textContent = el.getAttribute('data-count') || el.textContent;
            });
            setReady();
            engineLog('reduced-motion');
            return;
        }
        if (w.gsap && w.ScrollTrigger) {
            try {
                gsapPath();
            } catch (e) {
                try { console.warn('[Wixnova] GSAP init failed, using vanilla fallback:', e); } catch (e2) {}
                vanillaFallback();
            }
        } else {
            vanillaFallback();
        }
        /* Elementor frontend re-render: refresh triggers (GSAP) or re-observe (fallback). */
        if (w.jQuery) {
            w.jQuery(document).on('elementor/frontend/init', function () {
                if (w.ScrollTrigger) { w.ScrollTrigger.refresh(); }
            });
        }
        document.addEventListener('wixnova:refresh', function () {
            if (w.ScrollTrigger) { w.ScrollTrigger.refresh(); }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
