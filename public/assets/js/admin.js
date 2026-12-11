/**
 * Nasra School admin shell (sidebar, contacts management).
 */
(function ($) {
    'use strict';

    function adminBaseUrl() {
        var base = $('body').data('baseUrl');
        if (!base) {
            base = '';
        }
        return String(base).replace(/\/$/, '');
    }

    function adminUrl(path) {
        path = String(path || '').replace(/^\//, '');
        var base = adminBaseUrl();
        return base ? base + '/' + path : '/' + path;
    }

    function csrfToken() {
        return $('#admin-csrf').val() || '';
    }

    function badgeClass(status) {
        if (status === 'read') {
            return 'badge-read';
        }
        if (status === 'replied') {
            return 'badge-replied';
        }
        return 'badge-new';
    }

    function formatLabel(status) {
        if (!status) {
            return '';
        }
        return status.charAt(0).toUpperCase() + status.slice(1);
    }

    function initSidebar() {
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
    }

    function initSelect2($root, options) {
        options = options || {};
        ($root || $(document)).find('.js-select2').each(function () {
            var $el = $(this);
            if ($el.data('select2')) {
                return;
            }

            var isModalStatus = $el.hasClass('js-modal-status-select');
            var opts = {
                width: '100%',
                minimumResultsForSearch: isModalStatus ? Infinity : 8,
                allowClear: isModalStatus ? false : true,
            };

            if (options.dropdownParent && options.dropdownParent.length) {
                opts.dropdownParent = options.dropdownParent;
            } else if (isModalStatus) {
                opts.dropdownParent = $el.closest('.admin-modal');
            }

            $el.select2(opts);
        });
    }

    // Select inside <label> opens native + Select2 together — block label activation
    $(document).on('mousedown', 'label .select2-container, label .select2-selection', function (e) {
        e.preventDefault();
    });

    function initContacts() {
        var $table = $('#contacts-table');
        if (!$table.length) {
            return;
        }

        var dataTable = $table.DataTable({
            pageLength: 25,
            autoWidth: false,
            scrollX: true,
            order: [[0, 'desc']],
            columnDefs: [
                { orderable: false, targets: 5 },
                { className: 'dt-nowrap', targets: '_all' },
            ],
            language: {
                emptyTable: 'No contact submissions match your filters.',
                zeroRecords: 'No contact submissions match your filters.',
            },
            drawCallback: function () {
                this.api().columns.adjust();
            },
        });

        initSelect2($('.admin-contacts'));

        var $modal = $('#submission-modal');
        var $modalBody = $modal.find('.js-submission-modal-body');
        var $statusSelect = $('#submission-modal-status');
        var $saveStatus = $modal.find('.js-modal-save-status');
        var activeId = null;

        function openModal() {
            $modal.removeAttr('hidden').attr('aria-hidden', 'false').addClass('is-open');
            document.body.classList.add('admin-modal-open');
            if ($statusSelect.data('select2')) {
                $statusSelect.select2('close');
            }
        }

        function closeModal() {
            if ($statusSelect.data('select2')) {
                $statusSelect.select2('close');
            }
            $modal.attr('hidden', 'hidden').attr('aria-hidden', 'true').removeClass('is-open');
            document.body.classList.remove('admin-modal-open');
            activeId = null;
            $saveStatus.prop('disabled', true);
        }

        function escapeHtml(text) {
            return $('<div>').text(text == null ? '' : String(text)).html();
        }

        function renderDetail(row) {
            var phone = row.phone ? escapeHtml(row.phone) : '—';
            var ip = row.ip_address ? escapeHtml(row.ip_address) : '—';
            var created = row.created_at ? escapeHtml(row.created_at) : '—';
            var message = escapeHtml(row.message).replace(/\n/g, '<br>');

            return (
                '<dl class="admin-detail">' +
                '<div><dt>Name</dt><dd>' + escapeHtml(row.name) + '</dd></div>' +
                '<div><dt>Email</dt><dd><a href="mailto:' + escapeHtml(row.email) + '">' + escapeHtml(row.email) + '</a></dd></div>' +
                '<div><dt>Phone</dt><dd>' + phone + '</dd></div>' +
                '<div><dt>Campus</dt><dd>' + escapeHtml(row.campus) + '</dd></div>' +
                '<div><dt>Submitted</dt><dd>' + created + '</dd></div>' +
                '<div><dt>IP address</dt><dd>' + ip + '</dd></div>' +
                '<div class="admin-detail__message"><dt>Message</dt><dd>' + message + '</dd></div>' +
                '</dl>'
            );
        }

        function updateRowBadge(id, status) {
            var $row = $table.find('tbody tr[data-id="' + id + '"]');
            var $badge = $row.find('.js-contact-badge');
            $badge.removeClass('badge-new badge-read badge-replied')
                .addClass(badgeClass(status))
                .text(formatLabel(status));
        }

        $modal.on('click', '.js-modal-close', closeModal);

        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && $modal.hasClass('is-open')) {
                closeModal();
            }
        });

        $table.on('click', '.js-contact-view', function () {
            var id = $(this).data('id');
            activeId = id;
            $modalBody.html('<p class="text-muted text-sm">Loading…</p>');
            $saveStatus.prop('disabled', true);
            openModal();

            $.getJSON(adminUrl('admin/contacts/' + id))
                .done(function (res) {
                    if (!res.ok || !res.data) {
                        $modalBody.html('<p class="text-red-700">Unable to load submission.</p>');
                        return;
                    }
                    $modalBody.html(renderDetail(res.data));
                    $statusSelect.val(res.data.status).trigger('change');
                    $saveStatus.prop('disabled', false);
                })
                .fail(function () {
                    $modalBody.html('<p class="text-red-700">Unable to load submission.</p>');
                });
        });

        $statusSelect.on('change select2:select', function () {
            if (activeId) {
                $saveStatus.prop('disabled', false);
            }
        });

        $saveStatus.on('click', function () {
            if (!activeId) {
                return;
            }
            var status = $statusSelect.val();
            $saveStatus.prop('disabled', true);

            $.post(adminUrl('admin/contacts/' + activeId + '/status'), {
                _csrf: csrfToken(),
                status: status,
            })
                .done(function (res) {
                    if (res.ok) {
                        updateRowBadge(activeId, status);
                    } else {
                        window.alert(res.message || 'Could not update status.');
                    }
                })
                .fail(function (xhr) {
                    var msg = 'Could not update status.';
                    try {
                        var json = xhr.responseJSON;
                        if (json && json.message) {
                            msg = json.message;
                        }
                    } catch (ignore) {}
                    window.alert(msg);
                })
                .always(function () {
                    $saveStatus.prop('disabled', false);
                });
        });

        $table.on('click', '.js-contact-delete', function () {
            var id = $(this).data('id');
            if (!window.confirm('Delete this contact submission? This cannot be undone.')) {
                return;
            }
            var $row = $(this).closest('tr');

            $.post(adminUrl('admin/contacts/' + id + '/delete'), {
                _csrf: csrfToken(),
            })
                .done(function (res) {
                    if (res.ok) {
                        dataTable.row($row).remove().draw(false);
                        if (activeId === id) {
                            closeModal();
                        }
                    } else {
                        window.alert(res.message || 'Could not delete.');
                    }
                })
                .fail(function () {
                    window.alert('Could not delete submission.');
                });
        });

        initSelect2($modal, { dropdownParent: $modal });
    }

    function initCareers() {
        var $table = $('#careers-table');
        if (!$table.length) {
            return;
        }

        var dataTable = $table.DataTable({
            pageLength: 25,
            autoWidth: false,
            scrollX: true,
            order: [[0, 'desc']],
            columnDefs: [
                { orderable: false, targets: 6 },
                { className: 'dt-nowrap', targets: '_all' },
            ],
            language: {
                emptyTable: 'No career applications match your filters.',
                zeroRecords: 'No career applications match your filters.',
            },
            drawCallback: function () {
                this.api().columns.adjust();
            },
        });

        initSelect2($('.admin-careers'));

        var $modal = $('#submission-modal');
        var $modalBody = $modal.find('.js-submission-modal-body');
        var $statusSelect = $('#submission-modal-status');
        var $saveStatus = $modal.find('.js-modal-save-status');
        var activeId = null;

        function openModal() {
            $modal.removeAttr('hidden').attr('aria-hidden', 'false').addClass('is-open');
            document.body.classList.add('admin-modal-open');
            if ($statusSelect.data('select2')) {
                $statusSelect.select2('close');
            }
        }

        function closeModal() {
            if ($statusSelect.data('select2')) {
                $statusSelect.select2('close');
            }
            $modal.attr('hidden', 'hidden').attr('aria-hidden', 'true').removeClass('is-open');
            document.body.classList.remove('admin-modal-open');
            activeId = null;
            $saveStatus.prop('disabled', true);
        }

        function escapeHtml(text) {
            return $('<div>').text(text == null ? '' : String(text)).html();
        }

        function renderDetail(row) {
            var phone = row.phone ? escapeHtml(row.phone) : '—';
            var ip = row.ip_address ? escapeHtml(row.ip_address) : '—';
            var created = row.created_at ? escapeHtml(row.created_at) : '—';
            var message = escapeHtml(row.message).replace(/\n/g, '<br>');

            return (
                '<dl class="admin-detail">' +
                '<div><dt>Name</dt><dd>' + escapeHtml(row.full_name) + '</dd></div>' +
                '<div><dt>Email</dt><dd><a href="mailto:' + escapeHtml(row.email) + '">' + escapeHtml(row.email) + '</a></dd></div>' +
                '<div><dt>Phone</dt><dd>' + phone + '</dd></div>' +
                '<div><dt>City</dt><dd>' + escapeHtml(row.city) + '</dd></div>' +
                '<div><dt>Position</dt><dd>' + escapeHtml(row.position) + '</dd></div>' +
                '<div><dt>Campus</dt><dd>' + escapeHtml(row.campus) + '</dd></div>' +
                '<div><dt>English proficiency</dt><dd>' + escapeHtml(row.proficiency) + '</dd></div>' +
                '<div><dt>Experience</dt><dd>' + escapeHtml(row.experience) + '</dd></div>' +
                '<div><dt>Submitted</dt><dd>' + created + '</dd></div>' +
                '<div><dt>IP address</dt><dd>' + ip + '</dd></div>' +
                '<div class="admin-detail__message"><dt>Message / cover note</dt><dd>' + message + '</dd></div>' +
                '</dl>'
            );
        }

        function updateRowBadge(id, status) {
            var $row = $table.find('tbody tr[data-id="' + id + '"]');
            var $badge = $row.find('.js-career-badge');
            $badge.removeClass('badge-new badge-read badge-replied')
                .addClass(badgeClass(status))
                .text(formatLabel(status));
        }

        $modal.on('click', '.js-modal-close', closeModal);

        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && $modal.hasClass('is-open')) {
                closeModal();
            }
        });

        $table.on('click', '.js-career-view', function () {
            var id = $(this).data('id');
            activeId = id;
            $modalBody.html('<p class="text-muted text-sm">Loading…</p>');
            $saveStatus.prop('disabled', true);
            openModal();

            $.getJSON(adminUrl('admin/careers/' + id))
                .done(function (res) {
                    if (!res.ok || !res.data) {
                        $modalBody.html('<p class="text-red-700">Unable to load application.</p>');
                        return;
                    }
                    $modalBody.html(renderDetail(res.data));
                    $statusSelect.val(res.data.status).trigger('change');
                    $saveStatus.prop('disabled', false);
                })
                .fail(function () {
                    $modalBody.html('<p class="text-red-700">Unable to load application.</p>');
                });
        });

        $statusSelect.on('change select2:select', function () {
            if (activeId) {
                $saveStatus.prop('disabled', false);
            }
        });

        $saveStatus.on('click', function () {
            if (!activeId) {
                return;
            }
            var status = $statusSelect.val();
            $saveStatus.prop('disabled', true);

            $.post(adminUrl('admin/careers/' + activeId + '/status'), {
                _csrf: csrfToken(),
                status: status,
            })
                .done(function (res) {
                    if (res.ok) {
                        updateRowBadge(activeId, status);
                    } else {
                        window.alert(res.message || 'Could not update status.');
                    }
                })
                .fail(function (xhr) {
                    var msg = 'Could not update status.';
                    try {
                        var json = xhr.responseJSON;
                        if (json && json.message) {
                            msg = json.message;
                        }
                    } catch (ignore) {}
                    window.alert(msg);
                })
                .always(function () {
                    $saveStatus.prop('disabled', false);
                });
        });

        $table.on('click', '.js-career-delete', function () {
            var id = $(this).data('id');
            if (!window.confirm('Delete this career application? This cannot be undone.')) {
                return;
            }
            var $row = $(this).closest('tr');

            $.post(adminUrl('admin/careers/' + id + '/delete'), {
                _csrf: csrfToken(),
            })
                .done(function (res) {
                    if (res.ok) {
                        dataTable.row($row).remove().draw(false);
                        if (activeId === id) {
                            closeModal();
                        }
                    } else {
                        window.alert(res.message || 'Could not delete.');
                    }
                })
                .fail(function () {
                    window.alert('Could not delete application.');
                });
        });

        initSelect2($modal, { dropdownParent: $modal });
    }

    function initCalendar() {
        var $root = $('[data-admin-calendar]');
        var $table = $('#calendar-table');
        if (!$root.length || !$table.length) {
            return;
        }

        initSelect2($root);

        $table.DataTable({
            order: [[0, 'asc']],
            pageLength: 25,
            language: {
                emptyTable: 'No activities yet. Add one to get started.',
                zeroRecords: 'No matching activities.',
            },
        });

        var $modal = $('#calendar-modal');
        var $form = $('#calendar-form');
        var $title = $('#calendar-modal-title');
        var $error = $('#calendar-form-error');
        var $id = $('#calendar-field-id');
        var $start = $('#calendar-field-start');
        var $end = $('#calendar-field-end');
        var startPicker = null;
        var endPicker = null;

        function showError(msg) {
            if (!msg) {
                $error.attr('hidden', 'hidden').text('');
                return;
            }
            $error.removeAttr('hidden').text(msg);
        }

        function openModal() {
            $modal.removeAttr('hidden').attr('aria-hidden', 'false').addClass('is-open');
            document.body.classList.add('admin-modal-open');
        }

        function closeModal() {
            $modal.attr('hidden', 'hidden').attr('aria-hidden', 'true').removeClass('is-open');
            document.body.classList.remove('admin-modal-open');
            showError('');
        }

        function resetForm() {
            $form[0].reset();
            $id.val('');
            $('#calendar-field-year').val('2026-2027');
            if (startPicker) {
                startPicker.clear();
            }
            if (endPicker) {
                endPicker.clear();
            }
            $('#calendar-field-category').val($('#calendar-field-category option:first').val()).trigger('change');
            $('#calendar-field-campus').val('All campuses').trigger('change');
            showError('');
        }

        function initPickers() {
            if (typeof flatpickr === 'undefined') {
                return;
            }
            var common = {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'M j, Y',
                allowInput: false,
                disableMobile: true,
                appendTo: document.body,
                position: 'auto',
                monthSelectorType: 'static',
            };
            startPicker = flatpickr($start[0], Object.assign({}, common, {
                onOpen: function () {
                    if (endPicker) {
                        endPicker.close();
                    }
                },
                onChange: function (selectedDates) {
                    if (endPicker && selectedDates[0]) {
                        endPicker.set('minDate', selectedDates[0]);
                    }
                    if (typeof moment !== 'undefined' && selectedDates[0] && startPicker.altInput) {
                        startPicker.altInput.value = moment(selectedDates[0]).format('MMM D, YYYY');
                    }
                },
            }));
            endPicker = flatpickr($end[0], Object.assign({}, common, {
                onOpen: function () {
                    if (startPicker) {
                        startPicker.close();
                    }
                },
                onChange: function (selectedDates) {
                    if (typeof moment !== 'undefined' && selectedDates[0] && endPicker.altInput) {
                        endPicker.altInput.value = moment(selectedDates[0]).format('MMM D, YYYY');
                    }
                },
            }));
        }

        initPickers();
        $modal.find('.js-calendar-select').each(function () {
            var $el = $(this);
            if ($el.data('select2')) {
                return;
            }
            $el.select2({
                width: '100%',
                minimumResultsForSearch: 8,
                allowClear: false,
                dropdownParent: $modal,
            });
        });

        $root.on('click', '.js-calendar-add', function () {
            resetForm();
            $title.text('Add activity');
            openModal();
        });

        $modal.on('click', '.js-modal-close', closeModal);
        $(document).on('keydown.adminCalendar', function (e) {
            if (e.key === 'Escape' && $modal.hasClass('is-open')) {
                closeModal();
            }
        });

        $table.on('click', '.js-calendar-edit', function () {
            var id = $(this).data('id');
            resetForm();
            $title.text('Edit activity');
            openModal();
            $.getJSON(adminUrl('admin/calendar/' + id))
                .done(function (res) {
                    if (!res || !res.ok || !res.data) {
                        showError('Unable to load activity.');
                        return;
                    }
                    var d = res.data;
                    $id.val(d.id);
                    $('#calendar-field-title').val(d.title || '');
                    $('#calendar-field-year').val(d.academic_year || '2026-2027');
                    $('#calendar-field-blurb').val(d.blurb || '');
                    $('#calendar-field-category').val(d.category).trigger('change');
                    $('#calendar-field-campus').val(d.campus).trigger('change');
                    if (startPicker) {
                        startPicker.setDate(d.start_date || '', true);
                    } else {
                        $start.val(d.start_date || '');
                    }
                    if (endPicker) {
                        endPicker.setDate(d.end_date || '', true);
                        if (d.start_date) {
                            endPicker.set('minDate', d.start_date);
                        }
                    } else {
                        $end.val(d.end_date || '');
                    }
                })
                .fail(function () {
                    showError('Unable to load activity.');
                });
        });

        $form.on('submit', function (e) {
            e.preventDefault();
            showError('');
            var payload = {
                _csrf: csrfToken(),
                id: $id.val() || '',
                title: $('#calendar-field-title').val(),
                start_date: $start.val(),
                end_date: $end.val(),
                category: $('#calendar-field-category').val(),
                campus: $('#calendar-field-campus').val(),
                blurb: $('#calendar-field-blurb').val(),
                academic_year: $('#calendar-field-year').val(),
            };
            $.post(adminUrl('admin/calendar/save'), payload)
                .done(function (res) {
                    if (!res || !res.ok) {
                        showError((res && res.message) || 'Could not save.');
                        return;
                    }
                    window.location.reload();
                })
                .fail(function (xhr) {
                    var msg = 'Could not save activity.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    showError(msg);
                });
        });

        $table.on('click', '.js-calendar-delete', function () {
            var id = $(this).data('id');
            if (!window.confirm('Delete this activity? This cannot be undone.')) {
                return;
            }
            $.post(adminUrl('admin/calendar/' + id + '/delete'), {
                _csrf: csrfToken(),
            })
                .done(function (res) {
                    if (!res || !res.ok) {
                        window.alert((res && res.message) || 'Could not delete.');
                        return;
                    }
                    window.location.reload();
                })
                .fail(function () {
                    window.alert('Could not delete activity.');
                });
        });
    }

    function initBlogList() {
        var $root = $('[data-admin-blog-list]');
        var $table = $('#blog-table');
        if (!$root.length || !$table.length) {
            return;
        }

        initSelect2($root);

        $table.DataTable({
            order: [[4, 'desc']],
            pageLength: 25,
            columnDefs: [
                { orderable: false, targets: [0, 5] },
            ],
            language: {
                emptyTable: 'No posts yet. Create one to get started.',
                zeroRecords: 'No matching posts.',
            },
        });

        $table.on('click', '.js-blog-delete', function () {
            var id = $(this).data('id');
            if (!window.confirm('Delete this post? This cannot be undone.')) {
                return;
            }
            $.post(adminUrl('admin/blog/' + id + '/delete'), {
                _csrf: csrfToken(),
            })
                .done(function (res) {
                    if (!res || !res.ok) {
                        window.alert((res && res.message) || 'Could not delete.');
                        return;
                    }
                    window.location.reload();
                })
                .fail(function () {
                    window.alert('Could not delete post.');
                });
        });
    }

    function initBlogForm() {
        var $root = $('[data-admin-blog-form]');
        if (!$root.length) {
            return;
        }

        initSelect2($root);

        var mode = String($root.data('mode') || 'create');
        var $title = $('#blog-field-title');
        var $slug = $('#blog-field-slug');
        var slugTouched = $slug.data('manual') === 1 || mode === 'edit';

        $slug.on('input', function () {
            slugTouched = true;
        });

        function slugify(s) {
            return String(s || '')
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '') || 'post';
        }

        $title.on('input', function () {
            if (!slugTouched && mode === 'create') {
                $slug.val(slugify($title.val()));
            }
        });

        $('#blog-field-cover').on('change', function () {
            var file = this.files && this.files[0];
            var $img = $('#blog-cover-preview');
            if (!file || !$img.length) {
                return;
            }
            var url = URL.createObjectURL(file);
            $img.attr('src', url).removeAttr('hidden');
        });

        function bootTinyMce() {
            if (typeof tinymce === 'undefined') {
                return;
            }
            tinymce.init({
                selector: '#blog-body',
                height: 420,
                menubar: false,
                plugins: 'lists link image autoresize',
                toolbar: 'undo redo | blocks | bold italic | bullist numlist | blockquote | link image | removeformat',
                block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4',
                branding: false,
                convert_urls: false,
                setup: function (editor) {
                    editor.on('change keyup', function () {
                        editor.save();
                    });
                },
            });
        }

        // TinyMCE script is defer; wait briefly if needed
        if (typeof tinymce !== 'undefined') {
            bootTinyMce();
        } else {
            var tries = 0;
            var timer = window.setInterval(function () {
                tries += 1;
                if (typeof tinymce !== 'undefined' || tries > 40) {
                    window.clearInterval(timer);
                    bootTinyMce();
                }
            }, 50);
        }

        $root.find('form').on('submit', function () {
            if (typeof tinymce !== 'undefined') {
                tinymce.triggerSave();
            }
        });
    }

    $(function () {
        initSidebar();
        initContacts();
        initCareers();
        initCalendar();
        initBlogList();
        initBlogForm();
    });
})(jQuery);