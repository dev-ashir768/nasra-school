/**
 * Main site script (jQuery)
 */
$(function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Send CSRF token with every jQuery AJAX request
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // ---------- Smooth scroll (Lenis) ----------
    let lenis = null;
    if (window.Lenis && !reduceMotion) {
        lenis = new Lenis({ duration: 1.15, easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)) });
        (function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        })(0);
    }

    function scrollToTarget(target) {
        lenis ? lenis.scrollTo(target, { offset: -90 }) : $('html, body').animate({ scrollTop: $(target).offset().top - 90 }, 600);
    }

    // In-page anchor links scroll smoothly
    $(document).on('click', 'a[href^="#"]', function (e) {
        const id = $(this).attr('href');
        if (id.length > 1 && $(id).length) {
            e.preventDefault();
            scrollToTarget(id);
        }
    });

    // ---------- Scroll-driven UI (progress bar, header) ----------
    const $header = $('#site-header');
    const progress = document.getElementById('scroll-progress');
    let ticking = false;

    function onScroll() {
        const y = window.scrollY;
        const max = document.documentElement.scrollHeight - window.innerHeight;

        progress.style.transform = 'scaleX(' + (max > 0 ? y / max : 0) + ')';
        $header.toggleClass('is-scrolled', y > 20);
        ticking = false;
    }

    $(window).on('scroll resize', function () {
        if (!ticking) {
            requestAnimationFrame(onScroll);
            ticking = true;
        }
    });
    onScroll();

    // ---------- Reveal on scroll ----------
    const $animated = $('[data-animate]');
    $animated.each(function () {
        this.style.setProperty('--delay', ($(this).data('delay') || 0) + 'ms');
    });

    if ('IntersectionObserver' in window && !reduceMotion) {
        const revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        $animated.each(function () { revealObserver.observe(this); });
    } else {
        $animated.addClass('is-visible');
    }

    // ---------- Mosaic crest ring (one-shot) ----------
    (function mosaicCrest() {
        const crest = document.querySelector('[data-mosaic-crest]');
        if (!crest) return;

        if (reduceMotion || !('IntersectionObserver' in window)) {
            crest.classList.add('is-drawn');
            return;
        }

        const io = new IntersectionObserver(function (entries) {
            if (!entries.some(function (e) { return e.isIntersecting; })) return;
            io.disconnect();
            crest.classList.add('is-drawn');
        }, { threshold: 0.4 });
        io.observe(crest);
    })();

    // ---------- Number counters ----------
    function runCounter(el) {
        const target = Number(el.dataset.count);
        const plain = el.hasAttribute('data-plain');            // years: no thousands separator
        const start = plain ? Math.max(0, target - 75) : 0;      // 1949 counts up from 1874
        const duration = 1800;
        const t0 = performance.now();

        (function tick(now) {
            const p = Math.min(1, (now - t0) / duration);
            const eased = 1 - Math.pow(1 - p, 4);
            const value = Math.round(start + (target - start) * eased);
            el.textContent = plain ? value : value.toLocaleString('en-US');
            if (p < 1) requestAnimationFrame(tick);
        })(t0);
    }

    if ('IntersectionObserver' in window && !reduceMotion) {
        const counterObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    runCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.6 });
        $('[data-count]').each(function () { counterObserver.observe(this); });
    }

    // ---------- Hero full-bleed carousel (CSS opacity crossfade) ----------
    $('[data-hero-slider]').each(function () {
        const $root = $(this);
        const $slides = $root.find('.hero-slide');
        const $dots = $root.find('.hero-dots button');
        const count = $slides.length;
        if (count < 2) return;

        const slideTime = 6000;
        let index = 0;
        let timer = null;

        $root.css('--slide-ms', slideTime + 'ms');

        function show(next) {
            index = ((next % count) + count) % count;
            $slides.removeClass('is-active').attr('aria-hidden', 'true');
            // Force a frame without is-active so ken-burns animation restarts every slide
            void $root[0].offsetWidth;
            $slides.eq(index).addClass('is-active').removeAttr('aria-hidden');

            const img = $slides.eq(index).find('.ken-burns')[0];
            if (img) {
                img.style.animation = 'none';
                void img.offsetWidth;
                img.style.animation = '';
            }

            $dots.removeClass('is-current').removeAttr('aria-current');
            $dots.eq(index).addClass('is-current').attr('aria-current', 'true');

            const fill = $dots.eq(index).find('.dot-fill')[0];
            if (fill) {
                fill.style.animation = 'none';
                void fill.offsetWidth;
                fill.style.animation = '';
            }
        }

        function play() {
            stop();
            if (reduceMotion) return;
            timer = setInterval(function () { show(index + 1); }, slideTime);
        }
        function stop() {
            if (timer) clearInterval(timer);
            timer = null;
        }

        $dots.on('click', function () {
            show($dots.index(this));
            play();
        });

        // Pause only while interacting with the progress pills — not the whole hero
        $root.find('.hero-dots')
            .on('mouseenter focusin', stop)
            .on('mouseleave focusout', play);

        show(0);
        play();
    });

    // ---------- Testimonials slider ----------
    $('.testimonials').each(function () {
        const $root = $(this);
        const $track = $root.find('.t-track');
        const $dots = $root.find('.t-dots button');
        const $slides = $root.find('.t-slide');
        const count = $slides.length;
        let pos = 1;          // position in the track (0 = clone of last, count + 1 = clone of first)
        let timer = null;

        // Infinite loop: a copy of the last slide goes in front and a copy of the first at the end.
        // When we slide onto a copy, we jump (without animation) to the real slide it mirrors.
        $track.prepend($slides.last().clone().attr('aria-hidden', true));
        $track.append($slides.first().clone().attr('aria-hidden', true));

        function move(animate) {
            $track.css('transition', animate ? '' : 'none')
                  .css('transform', 'translateX(-' + (pos * 100) + '%)');
            if (!animate) $track[0].offsetWidth;   // force reflow so the next move animates again
        }

        // If we're sitting on a copy (e.g. transitionend didn't fire in a background tab), snap to the real slide
        function normalize() {
            if (pos >= count + 1) { pos = 1; move(false); }
            if (pos <= 0) { pos = count; move(false); }
        }

        function update() {
            const index = (pos - 1 + count) % count;
            $slides.each(function (n) { $(this).attr('aria-hidden', n !== index); });
            $dots.removeClass('w-7 !bg-accent').addClass('w-2')
                .eq(index).removeClass('w-2').addClass('w-7 !bg-accent');
        }

        function step(delta) {
            normalize();
            pos += delta;
            move(true);
            update();
        }

        function goTo(index) {
            normalize();
            pos = index + 1;
            move(true);
            update();
        }

        $track.on('transitionend', function (e) {
            if (e.target === this) normalize();
        });

        function play() {
            if (reduceMotion) return;
            stop();
            timer = setInterval(function () { step(1); }, 5000);
        }
        function stop() { clearInterval(timer); }

        $root.find('.t-prev').on('click', function () { step(-1); play(); });
        $root.find('.t-next').on('click', function () { step(1); play(); });
        $dots.each(function (n) { $(this).on('click', function () { goTo(n); play(); }); });

        // Pause while the visitor is reading / interacting
        $root.on('mouseenter focusin', stop).on('mouseleave focusout', play);

        // Keyboard arrows when focused inside
        $root.on('keydown', function (e) {
            if (e.key === 'ArrowLeft')  { step(-1); }
            if (e.key === 'ArrowRight') { step(1); }
        });

        // Touch swipe
        let startX = null;
        $root.find('.t-viewport')
            .on('touchstart', function (e) { startX = e.originalEvent.touches[0].clientX; stop(); })
            .on('touchend', function (e) {
                if (startX === null) return;
                const dx = e.originalEvent.changedTouches[0].clientX - startX;
                if (Math.abs(dx) > 40) step(dx < 0 ? 1 : -1);
                startX = null;
                play();
            });

        move(false);
        update();
        play();
    });

    // ---------- Notable Nasrarians spotlight ----------
    $('[data-alumni-spotlight]').each(function () {
        const $root = $(this);
        const $slides = $root.find('.alumni-spotlight__slide');
        const $thumbs = $root.find('.alumni-spotlight__thumb');
        const count = $slides.length;
        if (count < 2) return;

        let index = 0;
        let timer = null;

        function show(next) {
            index = ((next % count) + count) % count;
            $slides.removeClass('is-active').attr('aria-hidden', 'true');
            $slides.eq(index).addClass('is-active').removeAttr('aria-hidden');
            // Thumb buttons are toggle buttons, so they use aria-pressed (not aria-selected)
            $thumbs.removeClass('is-active').attr('aria-pressed', 'false');
            $thumbs.eq(index).addClass('is-active').attr('aria-pressed', 'true');
        }

        function play() {
            stop();
            if (reduceMotion) return;
            timer = setInterval(function () { show(index + 1); }, 5000);
        }
        function stop() {
            if (timer) clearInterval(timer);
            timer = null;
        }

        $root.find('.alumni-spotlight__prev').on('click', function () { show(index - 1); play(); });
        $root.find('.alumni-spotlight__next').on('click', function () { show(index + 1); play(); });
        $thumbs.each(function (n) {
            $(this).on('click', function () { show(n); play(); });
        });

        // Pause while the visitor is hovering or has focus inside the spotlight
        $root.on('mouseenter focusin', stop).on('mouseleave focusout', play);

        // Keyboard arrows when focus is inside the section
        $root.on('keydown', function (e) {
            if (e.key === 'ArrowLeft') { e.preventDefault(); show(index - 1); play(); }
            if (e.key === 'ArrowRight') { e.preventDefault(); show(index + 1); play(); }
        });

        // Touch swipe on the stage
        let startX = null;
        $root.find('.alumni-spotlight__stage')
            .on('touchstart', function (e) {
                startX = e.originalEvent.touches[0].clientX;
                stop();
            })
            .on('touchend', function (e) {
                if (startX === null) return;
                const dx = e.originalEvent.changedTouches[0].clientX - startX;
                if (Math.abs(dx) > 40) show(index + (dx < 0 ? 1 : -1));
                startX = null;
                play();
            })
            // A cancelled gesture (scroll takes over, OS interrupt) must still resume autoplay
            .on('touchcancel', function () {
                startX = null;
                play();
            });

        show(0);
        play();
    });

    // ---------- Mobile drawer menu ----------
    const $drawer = $('#mobile-drawer');
    const $burger = $('#menu-toggle');

    function openDrawer() {
        $drawer.addClass('is-open').attr('aria-hidden', false);
        $burger.addClass('is-active').attr({ 'aria-expanded': true, 'aria-label': 'Close menu' });
        $('html').addClass('drawer-open');
        if (lenis) lenis.stop();
        setTimeout(function () { $drawer.find('.drawer-close').trigger('focus'); }, 350);
    }

    function closeDrawer() {
        if (!$drawer.hasClass('is-open')) return;
        $drawer.removeClass('is-open').attr('aria-hidden', true);
        $burger.removeClass('is-active').attr({ 'aria-expanded': false, 'aria-label': 'Open menu' });
        $('html').removeClass('drawer-open');
        if (lenis) lenis.start();
        $burger.trigger('focus');
    }

    $burger.on('click', function () {
        $drawer.hasClass('is-open') ? closeDrawer() : openDrawer();
    });
    $drawer.on('click', '[data-drawer-close]', closeDrawer);
    $drawer.on('click', 'a[href]', closeDrawer);

    $(document).on('keydown', function (e) {
        if (!$drawer.hasClass('is-open')) return;
        if (e.key === 'Escape') closeDrawer();

        // Keep keyboard focus inside the open drawer
        if (e.key === 'Tab') {
            const $focusable = $drawer.find('a[href], button').filter(':visible');
            const first = $focusable.first()[0];
            const last = $focusable.last()[0];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });

    // Close if the screen grows to desktop nav width while open
    window.matchMedia('(min-width: 1280px)').addEventListener('change', function (e) {
        if (e.matches) closeDrawer();
    });

    // Accordion submenus (Academics, Admissions) - only one open at a time
    $drawer.on('click', '.drawer-toggle', function () {
        const $btn = $(this);
        const willOpen = $btn.attr('aria-expanded') !== 'true';
        $drawer.find('.drawer-toggle').not($btn).attr('aria-expanded', false).next('.drawer-sub').removeClass('is-open');
        $btn.attr('aria-expanded', willOpen).next('.drawer-sub').toggleClass('is-open', willOpen);
    });

    // ---------- Instagram embeds (lazy — only when section nears viewport) ----------
    (function lazyInstagram() {
        const section = document.querySelector('[data-ig-lazy]');
        if (!section) return;

        function processEmbeds() {
            if (window.instgrm && window.instgrm.Embeds && typeof window.instgrm.Embeds.process === 'function') {
                window.instgrm.Embeds.process();
                return true;
            }
            return false;
        }

        function markLoaded(item) {
            if (item.classList.contains('is-loaded')) return;
            item.classList.add('is-loaded');
            const skeleton = item.querySelector('.instagram-embeds__skeleton');
            if (!skeleton) return;
            window.setTimeout(function () {
                if (skeleton.parentNode) skeleton.remove();
            }, 400);
        }

        function watchEmbed(item) {
            if (item.classList.contains('is-loaded')) return;

            const reveal = function () { markLoaded(item); };
            const fallback = window.setTimeout(reveal, 8000);

            function onIframe(iframe) {
                let settled = false;
                const done = function () {
                    if (settled) return;
                    settled = true;
                    window.clearTimeout(fallback);
                    reveal();
                };
                iframe.addEventListener('load', done, { once: true });
                // Give the embed a beat to paint after the iframe appears
                window.setTimeout(done, 2500);
            }

            const existing = item.querySelector('iframe');
            if (existing) {
                onIframe(existing);
                return;
            }

            const mo = new MutationObserver(function () {
                const iframe = item.querySelector('iframe');
                if (!iframe) return;
                mo.disconnect();
                onIframe(iframe);
            });
            mo.observe(item, { childList: true, subtree: true });
        }

        function injectAndLoad() {
            section.querySelectorAll('[data-ig-permalink]').forEach(function (item) {
                if (item.querySelector('.instagram-media')) {
                    watchEmbed(item);
                    return;
                }
                const permalink = item.getAttribute('data-ig-permalink');
                if (!permalink) return;
                const bq = document.createElement('blockquote');
                bq.className = 'instagram-media';
                bq.setAttribute('data-instgrm-permalink', permalink);
                bq.setAttribute('data-instgrm-version', '14');
                const a = document.createElement('a');
                a.href = permalink;
                a.target = '_blank';
                a.rel = 'noopener noreferrer';
                a.textContent = 'View this post on Instagram';
                bq.appendChild(a);
                item.appendChild(bq);
                watchEmbed(item);
            });

            if (processEmbeds()) return;

            const s = document.createElement('script');
            s.src = 'https://www.instagram.com/embed.js';
            s.async = true;
            s.onload = function () {
                let tries = 0;
                const t = setInterval(function () {
                    if (processEmbeds() || ++tries > 25) clearInterval(t);
                }, 200);
            };
            document.body.appendChild(s);
        }

        if (!('IntersectionObserver' in window)) {
            injectAndLoad();
            return;
        }

        const io = new IntersectionObserver(function (entries) {
            if (!entries.some(function (e) { return e.isIntersecting; })) return;
            io.disconnect();
            injectAndLoad();
        }, { rootMargin: '280px 0px' });
        io.observe(section);
    })();

    // ---------- Motto typewriter ----------
    (function mottoTypewriter() {
        const el = document.querySelector('.motto-type[data-type-text]');
        if (!el) return;

        const text = el.getAttribute('data-type-text') || '';
        const out = el.querySelector('.motto-type__text');
        if (!out || !text) return;

        function type() {
            if (el.classList.contains('is-typed')) return;
            el.classList.add('is-typed');

            if (reduceMotion) {
                out.textContent = text;
                el.classList.add('is-done');
                return;
            }

            let i = 0;
            const tick = function () {
                out.textContent = text.slice(0, ++i);
                if (i < text.length) {
                    setTimeout(tick, 90);
                } else {
                    el.classList.add('is-done');
                }
            };
            tick();
        }

        if (!('IntersectionObserver' in window)) {
            type();
            return;
        }

        const io = new IntersectionObserver(function (entries) {
            if (!entries.some(function (e) { return e.isIntersecting; })) return;
            io.disconnect();
            type();
        }, { threshold: 0.35 });
        io.observe(el.closest('.motto-section') || el);
    })();

    // ---------- Homepage video player ----------
    $('[data-video-player]').each(function () {
        const $root = $(this);
        const $btn = $root.find('.video-player__play');
        const youtube = $root.data('youtube');
        const src = $root.data('video-src');
        let started = false;

        function start() {
            if (started) return;
            started = true;
            const $media = $root.find('.video-player__media');

            if (src) {
                const $video = $('<video class="video-player__video" controls playsinline autoplay></video>');
                $video.append($('<source>').attr({ src: src, type: 'video/mp4' }));
                $media.append($video);
                $video[0].play().catch(function () {});
            } else if (youtube) {
                const embed = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(youtube)
                    + '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
                $media.append(
                    $('<iframe class="video-player__embed" title="Nasra School video" allowfullscreen allow="autoplay; encrypted-media; picture-in-picture">')
                        .attr('src', embed)
                );
            } else {
                started = false;
                return;
            }

            $root.addClass('is-playing');
        }

        $btn.on('click', start);
        $root.on('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                start();
            }
        });
    });

    // ---------- Activities calendar ----------
    (function activitiesCalendar() {
        const dataEl = document.getElementById('cal-data');
        const root = document.querySelector('[data-cal-root]');
        if (!dataEl || !root) return;

        let data;
        try { data = JSON.parse(dataEl.textContent); } catch (err) { return; }

        const events = Array.isArray(data.events) ? data.events.slice() : [];
        const categories = {};
        (data.categories || []).forEach(function (c) { categories[c.id] = c; });

        const monthLabel = root.querySelector('[data-cal-month-label]');
        const grid = root.querySelector('[data-cal-grid]');
        const strip = root.querySelector('[data-cal-month-strip]');
        const dayPanel = root.querySelector('[data-cal-day-panel]');
        const dayDate = root.querySelector('[data-cal-day-date]');
        const dayList = root.querySelector('[data-cal-day-list]');
        const emptyEl = document.querySelector('[data-cal-empty]');

        let activeCat = 'all';
        let cursor = new Date(2026, 7, 1); // Aug 2026 academic start
        let selectedKey = null;

        function pad(n) { return String(n).padStart(2, '0'); }
        function ymd(d) {
            return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
        }
        function parseYmd(s) {
            const p = String(s).split('-');
            return new Date(+p[0], +p[1] - 1, +p[2]);
        }
        function eventOnDay(ev, key) {
            const start = ev.date;
            const end = ev.endDate || ev.date;
            return start <= key && key <= end;
        }
        function visibleEvents() {
            if (activeCat === 'all') return events;
            return events.filter(function (ev) { return ev.category === activeCat; });
        }

        function buildStrip() {
            if (!strip) return;
            strip.innerHTML = '';
            const months = [];
            const seen = {};
            events.forEach(function (ev) {
                const k = String(ev.date).slice(0, 7);
                if (!seen[k]) { seen[k] = true; months.push(k); }
            });
            months.sort();
            months.forEach(function (ym) {
                const d = parseYmd(ym + '-01');
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = d.toLocaleString('en-GB', { month: 'short', year: '2-digit' });
                btn.dataset.ym = ym;
                btn.addEventListener('click', function () {
                    cursor = new Date(d.getFullYear(), d.getMonth(), 1);
                    selectedKey = null;
                    render();
                });
                strip.appendChild(btn);
            });
        }

        function renderGrid() {
            if (!grid || !monthLabel) return;
            const y = cursor.getFullYear();
            const m = cursor.getMonth();
            monthLabel.textContent = cursor.toLocaleString('en-GB', { month: 'long', year: 'numeric' });

            if (strip) {
                const ym = y + '-' + pad(m + 1);
                strip.querySelectorAll('button').forEach(function (b) {
                    b.classList.toggle('is-active', b.dataset.ym === ym);
                });
            }

            const first = new Date(y, m, 1);
            let startDow = first.getDay(); // 0 Sun
            startDow = startDow === 0 ? 6 : startDow - 1; // Mon-first
            const daysInMonth = new Date(y, m + 1, 0).getDate();
            const prevDays = new Date(y, m, 0).getDate();
            const vis = visibleEvents();

            grid.innerHTML = '';
            const totalCells = 42;
            for (let i = 0; i < totalCells; i++) {
                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className = 'cal-cell';
                let dayNum, cellDate, muted = false;

                if (i < startDow) {
                    dayNum = prevDays - startDow + i + 1;
                    cellDate = new Date(y, m - 1, dayNum);
                    muted = true;
                } else if (i >= startDow + daysInMonth) {
                    dayNum = i - startDow - daysInMonth + 1;
                    cellDate = new Date(y, m + 1, dayNum);
                    muted = true;
                } else {
                    dayNum = i - startDow + 1;
                    cellDate = new Date(y, m, dayNum);
                }

                const key = ymd(cellDate);
                cell.textContent = String(dayNum);
                if (muted) cell.classList.add('is-muted');

                const hits = vis.filter(function (ev) { return eventOnDay(ev, key); });
                if (hits.length) {
                    cell.classList.add('has-event');
                    cell.setAttribute('aria-label', dayNum + ', ' + hits.length + ' activities');
                    cell.addEventListener('click', function () {
                        selectedKey = key;
                        renderGrid();
                        showDay(key, hits);
                    });
                } else {
                    cell.disabled = muted;
                }
                if (selectedKey === key) cell.classList.add('is-selected');
                grid.appendChild(cell);
            }
        }

        function showDay(key, hits) {
            if (!dayPanel || !dayDate || !dayList) return;
            dayPanel.hidden = false;
            const d = parseYmd(key);
            dayDate.textContent = d.toLocaleString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            dayList.innerHTML = '';
            hits.forEach(function (ev) {
                const li = document.createElement('li');
                const cat = categories[ev.category];
                if (cat) li.style.setProperty('--chip', cat.color);
                li.innerHTML = '<strong></strong><span></span>';
                li.querySelector('strong').textContent = ev.title;
                li.querySelector('span').textContent = (cat ? cat.label + ' · ' : '') + (ev.campus || '');
                dayList.appendChild(li);
            });
        }

        function filterAgenda() {
            const items = document.querySelectorAll('[data-cal-agenda] .cal-agenda__item');
            let shown = 0;
            items.forEach(function (item) {
                const match = activeCat === 'all' || item.getAttribute('data-cal-cat') === activeCat;
                item.classList.toggle('is-filtered-out', !match);
                if (match) shown++;
            });
            document.querySelectorAll('[data-cal-agenda-month]').forEach(function (section) {
                const any = section.querySelectorAll('.cal-agenda__item:not(.is-filtered-out)').length > 0;
                section.classList.toggle('is-filtered-out', !any);
            });
            if (emptyEl) emptyEl.classList.toggle('hidden', shown > 0);
        }

        function render() {
            renderGrid();
            if (dayPanel) {
                if (!selectedKey) {
                    dayPanel.hidden = true;
                } else {
                    const hits = visibleEvents().filter(function (ev) { return eventOnDay(ev, selectedKey); });
                    if (hits.length) showDay(selectedKey, hits);
                    else dayPanel.hidden = true;
                }
            }
            filterAgenda();
        }

        root.querySelector('[data-cal-prev]')?.addEventListener('click', function () {
            cursor = new Date(cursor.getFullYear(), cursor.getMonth() - 1, 1);
            selectedKey = null;
            render();
        });
        root.querySelector('[data-cal-next]')?.addEventListener('click', function () {
            cursor = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1);
            selectedKey = null;
            render();
        });

        document.querySelectorAll('[data-cal-cat]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeCat = btn.getAttribute('data-cal-cat') || 'all';
                document.querySelectorAll('[data-cal-cat]').forEach(function (b) {
                    const on = b === btn;
                    b.classList.toggle('is-active', on);
                    b.setAttribute('aria-pressed', on ? 'true' : 'false');
                });
                selectedKey = null;
                render();
            });
        });

        document.addEventListener('keydown', function (e) {
            if (!root.offsetParent) return;
            if (e.key === 'ArrowLeft') {
                cursor = new Date(cursor.getFullYear(), cursor.getMonth() - 1, 1);
                selectedKey = null;
                render();
            }
            if (e.key === 'ArrowRight') {
                cursor = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1);
                selectedKey = null;
                render();
            }
        });

        buildStrip();
        render();
    })();

    // ---------- Contact campus switcher + lazy map load ----------
    $('[data-campus-switcher]').each(function () {
        const $root = $(this);
        const $tabs = $root.find('[data-campus-tab]');
        const $panels = $root.find('[data-campus-panel]');

        const activate = function (id) {
            $tabs.each(function () {
                const on = $(this).data('campus-tab') === id;
                $(this).toggleClass('is-active', on).attr('aria-selected', on ? 'true' : 'false');
            });
            $panels.each(function () {
                const on = $(this).data('campus-panel') === id;
                $(this).toggleClass('is-active', on).prop('hidden', !on);
                if (on) {
                    const $iframe = $(this).find('iframe[data-map-src]');
                    if ($iframe.length && !$iframe.attr('src')) {
                        $iframe.attr('src', $iframe.data('map-src'));
                    }
                }
            });
        };

        $tabs.on('click', function () {
            activate(String($(this).data('campus-tab')));
        });
    });

    // ---------- Custom notify toasts ----------
    const toastIcons = {
        success: 'fa-check',
        error: 'fa-exclamation',
        info: 'fa-info',
    };

    window.nasraNotify = function (opts) {
        const options = typeof opts === 'string'
            ? { message: opts, type: 'info' }
            : (opts || {});
        const type = options.type || 'info';
        const title = options.title || (type === 'success' ? 'Success' : type === 'error' ? 'Error' : 'Notice');
        const message = options.message || '';
        const duration = options.duration == null ? 4500 : options.duration;
        const $host = $('#nasra-toasts');
        if (!$host.length) return;

        const $toast = $(
            '<div class="nasra-toast nasra-toast--' + type + '" role="status">' +
                '<span class="nasra-toast__icon" aria-hidden="true"><i class="fa-solid ' + (toastIcons[type] || toastIcons.info) + '"></i></span>' +
                '<div>' +
                    '<p class="nasra-toast__title"></p>' +
                    (message ? '<p class="nasra-toast__msg"></p>' : '') +
                '</div>' +
                '<button type="button" class="nasra-toast__close" aria-label="Dismiss"><i class="fa-solid fa-xmark"></i></button>' +
            '</div>'
        );
        $toast.find('.nasra-toast__title').text(title);
        if (message) $toast.find('.nasra-toast__msg').text(message);
        $host.append($toast);
        requestAnimationFrame(function () { $toast.addClass('is-in'); });

        const dismiss = function () {
            $toast.addClass('is-out').removeClass('is-in');
            setTimeout(function () { $toast.remove(); }, 280);
        };
        $toast.find('.nasra-toast__close').on('click', dismiss);
        if (duration > 0) setTimeout(dismiss, duration);
        return $toast;
    };

    // ---------- Select2 (site-wide, Nasra theme) ----------
    function initSelect2(scope) {
        if (!$.fn.select2) return;
        const $root = scope ? $(scope) : $(document);
        $root.find('select.form-select, select.js-select2').each(function () {
            const $el = $(this);
            if ($el.hasClass('select2-hidden-accessible')) return;

            // Append to body so options aren't clipped by overflow/transform ancestors
            // (careers form uses data-animate + body has overflow-x-clip).
            $el.select2({
                width: '100%',
                minimumResultsForSearch: 0,
                placeholder: $el.data('placeholder') || undefined,
                allowClear: !$el.prop('required'),
                dropdownParent: $(document.body),
                selectionCssClass: 'nasra-select2',
                dropdownCssClass: 'nasra-select2-dropdown',
            });

            $el.on('select2:select select2:unselect select2:clear change', function () {
                if ($el.parsley) {
                    try { $el.parsley().validate(); } catch (err) { /* ignore */ }
                }
                // Mirror error class onto Select2 UI
                const $container = $el.next('.select2-container');
                $container.toggleClass('parsley-error', $el.hasClass('parsley-error'));
                $container.toggleClass('parsley-success', $el.hasClass('parsley-success'));
            });
        });
    }

    initSelect2();

    function resetFormSelect2($form) {
        $form.find('select.form-select, select.js-select2').each(function () {
            const $el = $(this);
            if ($el.prop('required')) {
                $el.val('').trigger('change');
            } else {
                $el.val(null).trigger('change');
            }
        });
    }

    // ---------- Parsley (all forms) ----------
    if (window.Parsley) {
        window.Parsley.addMessages('en', {
            defaultMessage: 'This value seems invalid.',
            required: 'This field is required.',
            type: {
                email: 'Enter a valid email address.',
                url: 'Enter a valid URL.',
                number: 'Enter a valid number.',
            },
            minlength: 'This value is too short.',
            pattern: 'This value seems invalid.',
        });
        window.Parsley.setLocale('en');

        window.Parsley.options.classHandler = function (field) {
            const $el = field.$element;
            if ($el.is('select')) {
                return $el.next('.select2-container').length ? $el.next('.select2-container') : $el;
            }
            return $el;
        };

        window.Parsley.options.errorsContainer = function (field) {
            const $el = field.$element;
            const explicit = $el.attr('data-parsley-errors-container');
            if (explicit) return $(explicit);
            const $wrap = $el.closest('.form-field');
            if ($wrap.length) {
                let $host = $wrap.children('.parsley-errors-list-host');
                if (!$host.length) {
                    $host = $('<div class="parsley-errors-list-host"></div>').appendTo($wrap);
                }
                return $host;
            }
            return $el.parent();
        };

        $('form[data-parsley-validate], form.js-ajax-form').each(function () {
            $(this).parsley({
                triggerAfterFailure: 'input change blur',
                focus: 'first',
            });
        });
    }

    // ---------- AJAX forms (Parsley-gated) ----------
    $(document).on('submit', 'form.js-ajax-form', function (e) {
        e.preventDefault();
        const $form = $(this);
        const parsley = $form.parsley ? $form.parsley() : null;
        if (parsley && !parsley.isValid()) {
            parsley.validate();
            window.nasraNotify({
                type: 'error',
                title: 'Check the form',
                message: 'Please fix the highlighted fields and try again.',
            });
            return;
        }

        const $btn = $form.find('[type="submit"]').prop('disabled', true);
        $.post($form.attr('action'), $form.serialize())
            .done(function (res) {
                window.nasraNotify({
                    type: 'success',
                    title: 'Sent',
                    message: res.message || 'Thank you! We will get back to you soon.',
                });
                $form[0].reset();
                resetFormSelect2($form);
                if (parsley) parsley.reset();
            })
            .fail(function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong. Please try again.';
                window.nasraNotify({
                    type: 'error',
                    title: 'Could not send',
                    message: msg,
                });
            })
            .always(function () {
                $btn.prop('disabled', false);
            });
    });
});
