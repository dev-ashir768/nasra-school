/**
 * Nasra School admin shell (sidebar toggle, shared hooks for later tasks).
 */
(function ($) {
    'use strict';

    $(function () {
        var $shell = $('#admin-shell');
        var $toggle = $('#admin-sidebar-toggle');
        var $sidebar = $('#admin-sidebar');

        if (!$shell.length || !$toggle.length) {
            return;
        }

        $toggle.on('click', function () {
            var open = $shell.toggleClass('is-sidebar-open').hasClass('is-sidebar-open');
            $toggle.attr('aria-expanded', open ? 'true' : 'false');
        });

        $(document).on('click', function (e) {
            if (!$shell.hasClass('is-sidebar-open')) {
                return;
            }
            if ($(e.target).closest('#admin-sidebar, #admin-sidebar-toggle').length) {
                return;
            }
            $shell.removeClass('is-sidebar-open');
            $toggle.attr('aria-expanded', 'false');
        });

        $sidebar.find('.admin-sidebar__link').on('click', function () {
            if (window.matchMedia('(max-width: 1023px)').matches) {
                $shell.removeClass('is-sidebar-open');
                $toggle.attr('aria-expanded', 'false');
            }
        });
    });
})(jQuery);