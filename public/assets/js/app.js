/**
 * Main site script (jQuery + Turbo Drive soft navigation)
 */
(function ($) {
    'use strict';

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let lenis = null;
    let globalsBound = false;
    let scrollTicking = false;
    const pageCleanups = [];

    function onCleanup(fn) {
        if (typeof fn === 'function') pageCleanups.push(fn);
    }

    function runCleanups() {
        while (pageCleanups.length) {
            try { pageCleanups.pop()(); } catch (err) { /* ignore */ }
        }
    }

    function ensureLenis() {
        if (lenis || !window.Lenis || reduceMotion) return;
        lenis = new Lenis({ duration: 1.15, easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); } });
        (function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        })(0);
    }

    function scrollToTarget(target) {
        if (lenis) {
            lenis.scrollTo(target, { offset: -90 });
            return;
        }
        $('html, body').animate({ scrollTop: $(target).offset().top - 90 }, 600);
    }

    function closeMobileDrawer() {
        const $drawer = $('#mobile-drawer');
        const $burger = $('#menu-toggle');
        if (!$drawer.hasClass('is-open')) return;
        $drawer.removeClass('is-open').attr('aria-hidden', true);
        $burger.removeClass('is-active').attr({ 'aria-expanded': false, 'aria-label': 'Open menu' });
        $('html').removeClass('drawer-open');
        if (lenis) lenis.start();
    }

    function bindGlobals() {
        if (globalsBound) return;
        globalsBound = true;

        $(document).on('click', 'a[href^="#"]', function (e) {
            const id = $(this).attr('href');
            if (id.length > 1 && $(id).length) {
                e.preventDefault();
                scrollToTarget(id);
            }
        });

        $(window).on('scroll.nasra resize.nasra', function () {
            if (scrollTicking) return;
            scrollTicking = true;
            requestAnimationFrame(function () {
                const y = window.scrollY;
                const max = document.documentElement.scrollHeight - window.innerHeight;
                const progress = document.getElementById('scroll-progress');
                const header = document.getElementById('site-header');
                if (progress) progress.style.transform = 'scaleX(' + (max > 0 ? y / max : 0) + ')';
                if (header) header.classList.toggle('is-scrolled', y > 20);
                scrollTicking = false;
            });
        });

        $(document).on('keydown.nasraDrawer', function (e) {
            const $drawer = $('#mobile-drawer');
            if (!$drawer.hasClass('is-open')) return;
            if (e.key === 'Escape') {
                closeMobileDrawer();
                return;
            }
            if (e.key === 'Tab') {
                const $focusable = $drawer.find('a[href], button').filter(':visible');
                const first = $focusable.first()[0];
                const last = $focusable.last()[0];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        });

        window.matchMedia('(min-width: 1280px)').addEventListener('change', function (e) {
            if (e.matches) closeMobileDrawer();
        });

        $(document).on('submit', 'form.js-ajax-form', function (e) {
            e.preventDefault();
            const $form = $(this);
            const parsley = $form.parsley ? $form.parsley() : null;
            if (parsley && parsley.validate() !== true) {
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
                    $form.find('select.form-select, select.js-select2').each(function () {
                        const $el = $(this);
                        if ($el.prop('required')) $el.val('').trigger('change');
                        else $el.val(null).trigger('change');
                    });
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
                if (explicit) {
                    const $explicit = $(explicit);
                    if ($explicit.length) return $explicit;
                }
                const $wrap = $el.closest('.form-field');
                if ($wrap.length) {
                    let $host = $wrap.children('.parsley-errors-list-host').first();
                    if (!$host.length) {
                        $host = $('<div class="parsley-errors-list-host" aria-live="polite"></div>').appendTo($wrap);
                    }
                    return $host;
                }
                return $el.parent();
            };

            // Keep a single message per constraint (guards against double-bind races)
            window.Parsley.on('field:error', function (field) {
                const $wrap = field._ui && field._ui.$errorsWrapper;
                if (!$wrap || !$wrap.length) return;
                const seen = {};
                $wrap.children('li').each(function () {
                    const key = (this.className || '') + '|' + (this.textContent || '').trim();
                    if (seen[key]) $(this).remove();
                    else seen[key] = true;
                });
            });
        }

        document.addEventListener('turbo:before-visit', closeMobileDrawer);
        document.addEventListener('turbo:before-cache', function () {
            runCleanups();
            closeMobileDrawer();
            $('html').removeClass('drawer-open');
            if ($.fn.select2) {
                $('select.select2-hidden-accessible').each(function () {
                    try { $(this).select2('destroy'); } catch (err) { /* ignore */ }
                });
            }
            if (window.Parsley) {
                $('form.js-ajax-form, form[data-parsley-validate]').each(function () {
                    const $form = $(this);
                    try {
                        if ($form.parsley) $form.parsley().destroy();
                    } catch (err) { /* ignore */ }
                    $form.removeData('parsley-nasra');
                    $form.find('.parsley-errors-list').remove();
                });
            }
        });
        document.addEventListener('turbo:render', function () {
            if (lenis) {
                try { lenis.scrollTo(0, { immediate: true }); } catch (err) { /* ignore */ }
            } else {
                window.scrollTo(0, 0);
            }
        });
    }

    function initPage() {
        runCleanups();
        ensureLenis();

        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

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
            onCleanup(function () { revealObserver.disconnect(); });
        } else {
            $animated.addClass('is-visible');
        }

    // ---------- Mosaic crest (scale-in + ring draw + living glow) ----------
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
            // Let mosaic settle, then play the crest beat
            window.setTimeout(function () {
                crest.classList.add('is-drawn');
            }, 180);
        }, { threshold: 0.45, rootMargin: '0px 0px -8% 0px' });
        io.observe(crest);
        onCleanup(function () { io.disconnect(); });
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
        onCleanup(function () { counterObserver.disconnect(); });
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

        // Pause only while interacting with the progress pills not the whole hero
        $root.find('.hero-dots')
            .on('mouseenter focusin', stop)
            .on('mouseleave focusout', play);

        show(0);
        play();
        onCleanup(stop);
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
        onCleanup(stop);
    });

    // ---------- Notable Nasrarians spotlight ----------
    $('[data-alumni-spotlight]').each(function () {
        const $root = $(this);
        const $slides = $root.find('.alumni-spotlight__slide');
        const $thumbs = $root.find('.alumni-spotlight__thumb');
        const $rail = $root.find('[data-alumni-rail]');
        const $progress = $root.find('[data-alumni-progress]');
        const count = $slides.length;
        if (count < 2) return;

        let index = 0;
        let timer = null;
        const INTERVAL = 5000;

        function setProgress(running) {
            if (!$progress.length) return;
            $progress.css('transition', 'none');
            $progress.css('width', '0%');
            if (!running || reduceMotion) return;
            // Force reflow so the width transition restarts
            void $progress[0].offsetWidth;
            $progress.css('transition', 'width ' + INTERVAL + 'ms linear');
            $progress.css('width', '100%');
        }

        function show(next) {
            index = ((next % count) + count) % count;
            $slides.removeClass('is-active').attr('aria-hidden', 'true');
            $slides.eq(index).addClass('is-active').removeAttr('aria-hidden');
            $thumbs.removeClass('is-active').attr('aria-pressed', 'false');
            const $active = $thumbs.eq(index).addClass('is-active').attr('aria-pressed', 'true');
            if ($rail.length && $active.length) {
                const rail = $rail[0];
                const thumb = $active[0];
                const target = thumb.offsetLeft - (rail.clientWidth - thumb.offsetWidth) / 2;
                if (typeof rail.scrollTo === 'function') {
                    rail.scrollTo({ left: Math.max(0, target), behavior: reduceMotion ? 'auto' : 'smooth' });
                } else {
                    rail.scrollLeft = Math.max(0, target);
                }
            }
        }

        function play() {
            stop();
            if (reduceMotion) {
                setProgress(false);
                return;
            }
            setProgress(true);
            timer = setInterval(function () {
                show(index + 1);
                setProgress(true);
            }, INTERVAL);
        }
        function stop() {
            if (timer) clearInterval(timer);
            timer = null;
            setProgress(false);
        }

        $root.find('.alumni-spotlight__prev').on('click', function () { show(index - 1); play(); });
        $root.find('.alumni-spotlight__next').on('click', function () { show(index + 1); play(); });
        $thumbs.each(function (n) {
            $(this).on('click', function () { show(n); play(); });
        });

        $root.on('mouseenter focusin', stop).on('mouseleave focusout', play);

        $root.on('keydown', function (e) {
            if (e.key === 'ArrowLeft') { e.preventDefault(); show(index - 1); play(); }
            if (e.key === 'ArrowRight') { e.preventDefault(); show(index + 1); play(); }
        });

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
            .on('touchcancel', function () {
                startX = null;
                play();
            });

        show(0);
        play();
        onCleanup(stop);
    });

    // ---------- Mobile drawer menu ----------
    (function mobileDrawer() {
        const $drawer = $('#mobile-drawer');
        const $burger = $('#menu-toggle');
        if (!$drawer.length || !$burger.length) return;

        function openDrawer() {
            $drawer.addClass('is-open').attr('aria-hidden', false);
            $burger.addClass('is-active').attr({ 'aria-expanded': true, 'aria-label': 'Close menu' });
            $('html').addClass('drawer-open');
            if (lenis) lenis.stop();
            setTimeout(function () { $drawer.find('.drawer-close').trigger('focus'); }, 350);
        }

        function closeDrawer() {
            closeMobileDrawer();
            $burger.trigger('focus');
        }

        $burger.on('click.nasraDrawer', function () {
            $drawer.hasClass('is-open') ? closeDrawer() : openDrawer();
        });
        $drawer.on('click.nasraDrawer', '[data-drawer-close]', closeDrawer);
        $drawer.on('click.nasraDrawer', 'a[href]', closeDrawer);
        $drawer.on('click.nasraDrawer', '.drawer-toggle', function () {
            const $btn = $(this);
            const willOpen = $btn.attr('aria-expanded') !== 'true';
            $drawer.find('.drawer-toggle').not($btn).attr('aria-expanded', false).next('.drawer-sub').removeClass('is-open');
            $btn.attr('aria-expanded', willOpen).next('.drawer-sub').toggleClass('is-open', willOpen);
        });

        onCleanup(function () {
            $burger.off('.nasraDrawer');
            $drawer.off('.nasraDrawer');
        });
    })();

    // ---------- Instagram embeds (lazy only when section nears viewport) ----------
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
        onCleanup(function () { io.disconnect(); });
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
        onCleanup(function () { io.disconnect(); });
    })();

    // ---------- Homepage video player ----------
    $('[data-video-player]').each(function () {
        const $root = $(this);
        const $btn = $root.find('.video-player__play');
        const $tabs = $root.closest('.container').find('[data-video-campus-tabs]');
        let started = false;

        function youtubeId() {
            return String($root.data('youtube') || '').trim();
        }

        function setActiveTab($tab) {
            if (!$tab || !$tab.length) return;
            const id = String($tab.data('youtube') || '').trim();
            const name = String($tab.data('campus-name') || '').trim();
            if (!id) return;

            $root.attr('data-youtube', id).data('youtube', id);
            $tabs.find('.video-campus-tab').removeClass('is-active').attr('aria-selected', 'false');
            $tab.addClass('is-active').attr('aria-selected', 'true');
            if (name) {
                $btn.attr('aria-label', 'Play ' + name + ' campus video');
            }
        }

        function embedYoutube(id) {
            if (!id) return false;
            const $media = $root.find('.video-player__media');
            $media.find('.video-player__embed, .video-player__video').remove();
            const embed = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id)
                + '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
            $media.append(
                $('<iframe class="video-player__embed" title="Nasra School video" allowfullscreen allow="autoplay; encrypted-media; picture-in-picture">')
                    .attr('src', embed)
            );
            $root.addClass('is-playing');
            started = true;
            return true;
        }

        function start() {
            if (started) return;
            const id = youtubeId();
            if (!id) return;
            embedYoutube(id);
        }

        $tabs.on('click', '.video-campus-tab', function () {
            const $tab = $(this);
            setActiveTab($tab);
            if (started) {
                embedYoutube(youtubeId());
            }
        });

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
        const categoryList = Array.isArray(data.categories) ? data.categories : [];
        categoryList.forEach(function (c) { categories[c.id] = c; });

        const monthLabel = root.querySelector('[data-cal-month-label]');
        const grid = root.querySelector('[data-cal-grid]');
        const strip = root.querySelector('[data-cal-month-strip]');
        const dayPanel = root.querySelector('[data-cal-day-panel]');
        const dayMeta = root.querySelector('[data-cal-day-meta]');
        const dayList = root.querySelector('[data-cal-day-list]');
        const legend = root.querySelector('[data-cal-legend]');
        const searchInput = root.querySelector('[data-cal-search]');

        let activeCat = 'all';
        let query = '';
        const yearStart = new Date(2026, 7, 1); // Aug 2026
        const yearEnd = new Date(2027, 6, 1);   // Jul 2027
        let cursor = new Date(yearStart.getTime());
        let selectedKey = null;

        function pad(n) { return String(n).padStart(2, '0'); }
        function clampCursor() {
            if (cursor < yearStart) cursor = new Date(yearStart.getTime());
            if (cursor > yearEnd) cursor = new Date(yearEnd.getTime());
        }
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
        function matchesQuery(ev) {
            if (!query) return true;
            const cat = categories[ev.category];
            const hay = [
                ev.title || '',
                ev.blurb || '',
                ev.campus || '',
                cat ? cat.label : ''
            ].join(' ').toLowerCase();
            return hay.indexOf(query) !== -1;
        }
        function visibleEvents() {
            return events.filter(function (ev) {
                const catOk = activeCat === 'all' || ev.category === activeCat;
                return catOk && matchesQuery(ev);
            });
        }

        function buildLegend() {
            if (!legend) return;
            legend.innerHTML = '';
            categoryList.forEach(function (c) {
                const li = document.createElement('li');
                li.innerHTML = '<i aria-hidden="true"></i><span></span>';
                li.querySelector('i').style.setProperty('--dot', c.color);
                li.querySelector('i').style.background = c.color;
                li.querySelector('span').textContent = c.label;
                legend.appendChild(li);
            });
        }

        function buildStrip() {
            if (!strip) return;
            strip.innerHTML = '';
            for (let i = 0; i < 12; i++) {
                const d = new Date(2026, 7 + i, 1); // Aug 2026 .. Jul 2027
                const ym = d.getFullYear() + '-' + pad(d.getMonth() + 1);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('role', 'tab');
                btn.textContent = d.toLocaleString('en-GB', { month: 'short', year: '2-digit' });
                btn.dataset.ym = ym;
                btn.addEventListener('click', function () {
                    cursor = new Date(d.getFullYear(), d.getMonth(), 1);
                    selectedKey = null;
                    render();
                    autoSelectFirstInMonth();
                    render();
                });
                strip.appendChild(btn);
            }
        }

        function updateChipCounts() {
            const base = query
                ? events.filter(matchesQuery)
                : events;
            const allBtn = root.querySelector('[data-cal-count="all"]');
            if (allBtn) allBtn.textContent = String(base.length);
            categoryList.forEach(function (c) {
                const el = root.querySelector('[data-cal-count="' + c.id + '"]');
                if (!el) return;
                const n = base.filter(function (ev) { return ev.category === c.id; }).length;
                el.textContent = String(n);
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
                    const on = b.dataset.ym === ym;
                    b.classList.toggle('is-active', on);
                    b.setAttribute('aria-selected', on ? 'true' : 'false');
                    if (on && typeof b.scrollIntoView === 'function') {
                        b.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' });
                    }
                });
            }

            const first = new Date(y, m, 1);
            let startDow = first.getDay();
            startDow = startDow === 0 ? 6 : startDow - 1;
            const daysInMonth = new Date(y, m + 1, 0).getDate();
            const prevDays = new Date(y, m, 0).getDate();
            const vis = visibleEvents();

            grid.innerHTML = '';
            for (let i = 0; i < 42; i++) {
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
                const dow = cellDate.getDay();
                if (dow === 0 || dow === 6) cell.classList.add('is-weekend');
                if (muted) cell.classList.add('is-muted');

                const hits = vis.filter(function (ev) { return eventOnDay(ev, key); });
                const num = document.createElement('span');
                num.className = 'cal-cell__num';
                num.textContent = String(dayNum);
                cell.appendChild(num);

                if (hits.length) {
                    cell.classList.add('has-event');
                    const dotsWrap = document.createElement('span');
                    dotsWrap.className = 'cal-cell__dots';
                    const uniq = [];
                    hits.forEach(function (ev) {
                        if (uniq.indexOf(ev.category) === -1) uniq.push(ev.category);
                    });
                    const show = uniq.slice(0, uniq.length > 4 ? 3 : 4);
                    show.forEach(function (cid) {
                        const dot = document.createElement('span');
                        const cat = categories[cid];
                        if (cat) dot.style.setProperty('--dot', cat.color);
                        if (cat) dot.style.background = cat.color;
                        dotsWrap.appendChild(dot);
                    });
                    cell.appendChild(dotsWrap);
                    if (uniq.length > 4) {
                        const more = document.createElement('span');
                        more.className = 'cal-cell__more';
                        more.textContent = '+' + (uniq.length - 3);
                        cell.appendChild(more);
                    }
                    cell.setAttribute('aria-label', dayNum + ', ' + hits.length + ' activities');
                }

                const clickable = !muted || hits.length > 0;
                if (!clickable) {
                    cell.disabled = true;
                } else {
                    cell.addEventListener('click', function () {
                        selectedKey = key;
                        render();
                    });
                }
                if (selectedKey === key) {
                    cell.classList.add('is-selected');
                    cell.setAttribute('aria-selected', 'true');
                }
                grid.appendChild(cell);
            }
        }

        function showDay(key) {
            if (!dayPanel || !dayMeta || !dayList) return;
            const hits = visibleEvents().filter(function (ev) { return eventOnDay(ev, key); });
            const d = parseYmd(key);
            const dateLabel = d.toLocaleString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            dayMeta.textContent = hits.length
                ? (hits.length + ' activit' + (hits.length === 1 ? 'y' : 'ies') + ' · ' + dateLabel)
                : dateLabel;
            dayList.innerHTML = '';

            if (!hits.length) {
                const empty = document.createElement('p');
                empty.className = 'cal-day-empty';
                empty.textContent = 'No activities on this day.';
                dayList.appendChild(empty);
                return;
            }

            hits.forEach(function (ev) {
                const cat = categories[ev.category];
                const start = parseYmd(ev.date);
                const li = document.createElement('li');
                li.className = 'cal-day-card';
                if (cat) li.style.setProperty('--chip', cat.color);

                const dateBox = document.createElement('div');
                dateBox.className = 'cal-day-card__date';
                dateBox.innerHTML = '<div class="cal-day-card__day"></div><div class="cal-day-card__mon"></div>';
                dateBox.querySelector('.cal-day-card__day').textContent = String(start.getDate());
                dateBox.querySelector('.cal-day-card__mon').textContent = start
                    .toLocaleString('en-GB', { month: 'short' })
                    .toUpperCase();

                const body = document.createElement('div');
                const title = document.createElement('h3');
                title.className = 'cal-day-card__title';
                title.textContent = ev.title || '';
                body.appendChild(title);

                if (cat) {
                    const tag = document.createElement('span');
                    tag.className = 'cal-day-card__tag';
                    tag.textContent = cat.label;
                    body.appendChild(tag);
                }

                if (ev.endDate && ev.endDate !== ev.date) {
                    const range = document.createElement('p');
                    range.className = 'cal-day-card__range';
                    const end = parseYmd(ev.endDate);
                    range.textContent = start.getDate() + '–' + end.getDate() + ' ' +
                        start.toLocaleString('en-GB', { month: 'short' });
                    body.appendChild(range);
                }

                if (ev.campus) {
                    const campus = document.createElement('p');
                    campus.className = 'cal-day-card__campus';
                    campus.textContent = ev.campus;
                    body.appendChild(campus);
                }

                if (ev.blurb) {
                    const blurb = document.createElement('p');
                    blurb.className = 'cal-day-card__blurb';
                    blurb.textContent = ev.blurb;
                    body.appendChild(blurb);
                }

                li.appendChild(dateBox);
                li.appendChild(body);
                dayList.appendChild(li);
            });
        }

        function autoSelectFirstInMonth() {
            const y = cursor.getFullYear();
            const m = cursor.getMonth();
            const vis = visibleEvents();
            const daysInMonth = new Date(y, m + 1, 0).getDate();
            for (let day = 1; day <= daysInMonth; day++) {
                const key = y + '-' + pad(m + 1) + '-' + pad(day);
                if (vis.some(function (ev) { return eventOnDay(ev, key); })) {
                    selectedKey = key;
                    return;
                }
            }
            selectedKey = null;
        }

        function render() {
            updateChipCounts();
            renderGrid();
            if (selectedKey) showDay(selectedKey);
            else if (dayMeta && dayList) {
                dayMeta.textContent = 'Select a day';
                dayList.innerHTML = '<p class="cal-day-empty">Choose a date on the calendar to see activities.</p>';
            }
        }

        function setActiveChip(id) {
            activeCat = id || 'all';
            root.querySelectorAll('[data-cal-cat]').forEach(function (b) {
                const on = (b.getAttribute('data-cal-cat') || 'all') === activeCat;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
        }

        root.querySelector('[data-cal-prev]')?.addEventListener('click', function () {
            cursor = new Date(cursor.getFullYear(), cursor.getMonth() - 1, 1);
            clampCursor();
            selectedKey = null;
            render();
            autoSelectFirstInMonth();
            render();
        });
        root.querySelector('[data-cal-next]')?.addEventListener('click', function () {
            cursor = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1);
            clampCursor();
            selectedKey = null;
            render();
            autoSelectFirstInMonth();
            render();
        });

        root.querySelectorAll('[data-cal-cat]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                setActiveChip(btn.getAttribute('data-cal-cat') || 'all');
                render();
                if (selectedKey) showDay(selectedKey);
            });
        });

        root.querySelector('[data-cal-show-all]')?.addEventListener('click', function () {
            query = '';
            if (searchInput) searchInput.value = '';
            setActiveChip('all');
            render();
            if (selectedKey) showDay(selectedKey);
        });

        root.querySelector('[data-cal-clear]')?.addEventListener('click', function () {
            query = '';
            if (searchInput) searchInput.value = '';
            selectedKey = null;
            render();
        });

        searchInput?.addEventListener('input', function () {
            query = (searchInput.value || '').trim().toLowerCase();
            render();
            if (selectedKey) showDay(selectedKey);
        });

        (function syncSearchPlaceholder() {
            if (!searchInput) return;
            const shortPh = searchInput.getAttribute('placeholder') || 'Search activities…';
            const longPh = searchInput.getAttribute('data-placeholder-lg') || shortPh;
            const apply = function () {
                searchInput.placeholder = window.matchMedia('(min-width: 640px)').matches ? longPh : shortPh;
            };
            apply();
            window.addEventListener('resize', apply);
            onCleanup(function () { window.removeEventListener('resize', apply); });
        })();

        buildLegend();
        buildStrip();
        autoSelectFirstInMonth();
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

    // ---------- Select2 (site-wide, Nasra theme) ----------
    if ($.fn.select2) {
        $('select.form-select, select.js-select2').each(function () {
            const $el = $(this);
            if ($el.hasClass('select2-hidden-accessible')) return;

            $el.select2({
                width: '100%',
                minimumResultsForSearch: 0,
                placeholder: $el.data('placeholder') || undefined,
                allowClear: !$el.prop('required'),
                dropdownParent: $(document.body),
                selectionCssClass: 'nasra-select2',
                dropdownCssClass: 'nasra-select2-dropdown',
            });

            $el.on('select2:select.select2nasra select2:unselect.select2nasra select2:clear.select2nasra change.select2nasra', function () {
                if ($el.parsley) {
                    try { $el.parsley().validate(); } catch (err) { /* ignore */ }
                }
                const $container = $el.next('.select2-container');
                $container.toggleClass('parsley-error', $el.hasClass('parsley-error'));
                $container.toggleClass('parsley-success', $el.hasClass('parsley-success'));
            });
        });
    }

    // ---------- Blog topic filter ----------
    $(document).on('change', '[data-blog-topic-filter]', function () {
        const $el = $(this);
        const $form = $el.closest('form');
        const base = ($form.attr('action') || window.location.pathname).split('?')[0];
        const value = String($el.val() || '').trim();
        window.location = value
            ? base + (base.indexOf('?') >= 0 ? '&' : '?') + 'category=' + encodeURIComponent(value)
            : base;
    });

    // ---------- Parsley (page forms) ----------
    if (window.Parsley) {
        $('form.js-ajax-form').each(function () {
            const $form = $(this);
            // Always re-bind after Turbo navigation; destroy any prior instance first
            if ($form.data('Parsley')) {
                try { $form.parsley().destroy(); } catch (err) { /* ignore */ }
            }
            $form.parsley({
                triggerAfterFailure: 'input change blur',
                focus: 'first',
            });
            $form.data('parsley-nasra', true);
        });
    }
    }

    function boot() {
        bindGlobals();
        initPage();
    }

    document.addEventListener('turbo:load', boot);

    // Fallback when Turbo is unavailable
    $(function () {
        if (!window.Turbo) boot();
    });
})(jQuery);
