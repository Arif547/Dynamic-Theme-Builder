/**
 * Dynamic Theme Builder — Admin JavaScript
 * Version: 1.0.0
 */

/* global dtbAdmin, wp */
(function ($) {
    'use strict';

    // ── Utilities ────────────────────────────────────────────────────────────

    function dtbAjax(action, data, callback) {
        $.post(dtbAdmin.ajaxUrl, Object.assign({ action, nonce: dtbAdmin.nonce }, data), callback);
    }

    function dtbToast(message, type) {
        type = type || 'success';
        var $toast = $('<div class="notice notice-' + type + ' dtb-toast is-dismissible"><p>' + message + '</p></div>');
        $('.dtb-header').after($toast);
        setTimeout(function () { $toast.fadeOut(300, function () { $(this).remove(); }); }, 3500);
    }

    // ── Modal ─────────────────────────────────────────────────────────────────

    function openModal() {
        $('#dtb-new-template-modal').fadeIn(150);
        $('body').addClass('dtb-modal-open');
    }

    function closeModal() {
        $('#dtb-new-template-modal').fadeOut(150);
        $('body').removeClass('dtb-modal-open');
    }

    $(document).on('click', '#dtb-open-new-template, #dtb-open-new-template-empty', openModal);
    $(document).on('click', '.dtb-modal__close, .dtb-modal__backdrop', closeModal);
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') { closeModal(); }
    });

    // ── Template Type Card Selection ──────────────────────────────────────────

    $(document).on('change', '.dtb-type-grid input[type="radio"]', function () {
        $('.dtb-type-card').removeClass('dtb-type-card--selected');
        $(this).closest('.dtb-type-card').addClass('dtb-type-card--selected');
    });

    // ── Duplicate Template ────────────────────────────────────────────────────

    $(document).on('click', '.dtb-action-btn--duplicate', function () {
        var $btn = $(this);
        var id   = $btn.data('id');

        $btn.attr('disabled', true);
        $btn.find('.dashicons').removeClass('dashicons-admin-page').addClass('dashicons-update');

        dtbAjax('dtb_duplicate_template', { template_id: id }, function (res) {
            $btn.attr('disabled', false);
            $btn.find('.dashicons').removeClass('dashicons-update').addClass('dashicons-admin-page');

            if (res.success) {
                dtbToast(dtbAdmin.strings.duplicated, 'success');
                setTimeout(function () { window.location.reload(); }, 1500);
            } else {
                dtbToast(res.data.message || dtbAdmin.strings.error, 'error');
            }
        });
    });

    // ── Delete Template ───────────────────────────────────────────────────────

    $(document).on('click', '.dtb-action-btn--delete', function () {
        var $btn = $(this);
        var id   = $btn.data('id');

        if (!window.confirm(dtbAdmin.strings.confirmDelete)) {
            return;
        }

        $btn.attr('disabled', true);

        dtbAjax('dtb_delete_template', { template_id: id }, function (res) {
            if (res.success) {
                $btn.closest('tr').fadeOut(300, function () { $(this).remove(); });
                dtbToast(res.data.message, 'success');
            } else {
                $btn.attr('disabled', false);
                dtbToast(res.data.message || dtbAdmin.strings.error, 'error');
            }
        });
    });

    // ── Conditions Page: Save ─────────────────────────────────────────────────

    $('#dtb-save-conditions').on('click', function () {
        var $btn = $(this);
        var conditions = [];
        var priority   = parseInt($('#dtb-priority').val(), 10) || 10;

        $('.dtb-condition-row').each(function () {
            var $row     = $(this);
            var operator = $row.find('.dtb-condition-operator').val();
            var type     = $row.find('.dtb-condition-type').val();
            var value    = $row.find('.dtb-condition-value').val() || 0;

            conditions.push({ operator, type, value });
        });

        $btn.text(dtbAdmin.strings.saving).attr('disabled', true);

        dtbAjax(
            'dtb_save_conditions',
            {
                template_id: window.dtbTemplateId || 0,
                conditions:  conditions,
                priority:    priority,
            },
            function (res) {
                $btn.attr('disabled', false);
                if (res.success) {
                    $btn.html('<span class="dashicons dashicons-saved"></span> ' + dtbAdmin.strings.saved);
                    setTimeout(function () {
                        $btn.html('<span class="dashicons dashicons-saved"></span> Save Conditions');
                    }, 2500);
                    dtbToast(res.data.message, 'success');
                } else {
                    $btn.text('Save Conditions');
                    dtbToast(res.data.message || dtbAdmin.strings.error, 'error');
                }
            }
        );
    });

    // ── Conditions Page: Add Row ──────────────────────────────────────────────

    var conditionIndex = (window.dtbSavedConditions || []).length;

    $('#dtb-add-condition').on('click', function () {
        var tmpl = wp.template('dtb-condition-row');
        var html = tmpl({ index: conditionIndex });
        conditionIndex++;

        $('#dtb-conditions-placeholder').hide();
        $('#dtb-conditions-list').append(html);
    });

    $(document).on('click', '.dtb-condition-remove', function () {
        $(this).closest('.dtb-condition-row').fadeOut(200, function () {
            $(this).remove();
            if ($('.dtb-condition-row').length === 0) {
                $('#dtb-conditions-placeholder').show();
            }
        });
    });

    // ── Conditions Page: Load Saved Conditions ────────────────────────────────

    if (window.dtbSavedConditions && window.dtbSavedConditions.length) {
        window.dtbSavedConditions.forEach(function (cond, idx) {
            var tmpl = wp.template('dtb-condition-row');
            var html = $(tmpl({ index: idx }));
            html.find('.dtb-condition-operator').val(cond.operator || 'include');
            html.find('.dtb-condition-type').val(cond.type || 'entire_site');
            if (cond.value) {
                html.find('.dtb-condition-value').val(cond.value).closest('.dtb-condition-value-wrap').show();
            }
            $('#dtb-conditions-list').append(html);
        });
        conditionIndex = window.dtbSavedConditions.length;
    }

    // ── Conditions Page: Condition Type Change ────────────────────────────────

    var typesWithValues = ['single_post', 'single_page', 'category', 'tag', 'author'];

    $(document).on('change', '.dtb-condition-type', function () {
        var $select   = $(this);
        var $row      = $select.closest('.dtb-condition-row');
        var $valWrap  = $row.find('.dtb-condition-value-wrap');
        var type      = $select.val();

        if (typesWithValues.indexOf(type) !== -1) {
            $valWrap.show();
        } else {
            $valWrap.hide().find('.dtb-condition-value').val(0);
        }
    });

    // ── File Upload Label ─────────────────────────────────────────────────────

    $(document).on('change', '#import_file', function () {
        var name = this.files[0] ? this.files[0].name : 'No file chosen';
        $('#dtb-file-name').text(name);
    });

    // ── Copy Link Share Button ────────────────────────────────────────────────

    $(document).on('click', '.dtb-share-copy_link, [data-copy-link]', function (e) {
        e.preventDefault();
        var url = $(this).data('copy-link') || window.location.href;

        if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(function () {
                dtbToast('Link copied to clipboard!', 'success');
            });
        }
    });

}(jQuery));
