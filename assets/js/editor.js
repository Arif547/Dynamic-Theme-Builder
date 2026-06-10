/**
 * Dynamic Theme Builder — Elementor Editor JavaScript
 * Enhances the Elementor editor for DTB templates.
 * Version: 1.0.0
 */

/* global elementor, elementorCommon, dtbEditor, jQuery */
(function ($) {
    'use strict';

    // Wait for Elementor editor to fully load.
    $(window).on('elementor:init', function () {

        // ── Register DTB widget category ──────────────────────────────────────
        if (elementor.hooks) {
            elementor.hooks.addFilter(
                'panel/elements/regionViews',
                function (views) {
                    return views;
                }
            );
        }

        // ── Preview Context Panel ─────────────────────────────────────────────
        // Add a "Preview As" dropdown to the Elementor editor panel footer.
        addPreviewPanel();

    });

    /**
     * Add a "DTB Preview" button / dropdown to switch the preview post.
     */
    function addPreviewPanel() {
        if (!elementor || !elementor.panel) { return; }

        // Listen for panel ready.
        var panelInterval = setInterval(function () {
            var $footer = $('#elementor-panel-footer-responsive-switcher').parent();

            if ($footer.length && !$('#dtb-preview-bar').length) {
                clearInterval(panelInterval);

                var $bar = $('<div id="dtb-preview-bar" style="' +
                    'padding:8px 16px;background:#1e1b4b;color:#c4b5fd;font-size:12px;' +
                    'font-family:Inter,sans-serif;display:flex;align-items:center;gap:8px;' +
                    'border-top:1px solid rgba(255,255,255,.1);">' +
                    '<span>⚡ DTB Preview:</span>' +
                    '<select id="dtb-preview-select" style="' +
                    'background:#312e81;color:#e0e7ff;border:1px solid rgba(255,255,255,.2);' +
                    'border-radius:4px;padding:3px 8px;font-size:11px;cursor:pointer;">' +
                    '<option value="">Loading posts...</option>' +
                    '</select>' +
                    '<button id="dtb-reload-preview" style="' +
                    'background:#7c3aed;color:#fff;border:none;border-radius:4px;' +
                    'padding:3px 10px;font-size:11px;cursor:pointer;">Apply</button>' +
                    '</div>');

                $footer.before($bar);

                loadPreviewPosts();
            }
        }, 500);
    }

    /**
     * Load recent posts into the preview select via AJAX.
     */
    function loadPreviewPosts() {
        $.post(
            dtbEditor.ajaxUrl,
            {
                action:    'dtb_search_posts',
                nonce:     dtbEditor.nonce,
                post_type: 'post',
                search:    '',
            },
            function (res) {
                if (!res.success || !res.data.results) { return; }

                var $select  = $('#dtb-preview-select');
                var currentId = dtbEditor.previewPostId || 0;
                $select.empty();

                res.data.results.forEach(function (post) {
                    var selected = parseInt(post.id) === parseInt(currentId) ? ' selected' : '';
                    $select.append(
                        '<option value="' + post.id + '"' + selected + '>' +
                        post.text.substring(0, 40) +
                        '</option>'
                    );
                });
            }
        );
    }

    /**
     * Apply preview post and reload Elementor preview iframe.
     */
    $(document).on('click', '#dtb-reload-preview', function () {
        var postId = $('#dtb-preview-select').val();
        if (!postId) { return; }

        var $preview = elementor.$preview;
        if (!$preview || !$preview[0]) { return; }

        var iframeSrc = $preview[0].src;
        var url       = new URL(iframeSrc);
        url.searchParams.set('dtb_preview_id', postId);
        $preview[0].src = url.toString();

        dtbEditor.previewPostId = postId;
    });

    // ── Copy Link share button (frontend, via editor preview) ─────────────────
    $(document).on('click', '[data-copy-link]', function (e) {
        e.preventDefault();
        var url = $(this).data('copy-link');
        if (navigator.clipboard && url) {
            navigator.clipboard.writeText(url);
        }
    });

}(jQuery));
