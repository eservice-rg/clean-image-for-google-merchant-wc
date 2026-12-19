/* Media library selection; no front-end scripts or automatic remote requests. */
jQuery(function ($) {
    'use strict';
    let frame;
    function setPending(block, operation, attachment) {
        const image = attachment || {};
        block.find('.wcmai-operation').val(operation).trigger('change');
        block.find('.wcmai-image-id').val(image.id || '').trigger('change');
        const preview = block.find('.wcmai-preview').empty();
        if (image.url && /^https?:\/\//i.test(image.url)) {
            $('<img>', {src: image.url, alt: '', loading: 'lazy'}).appendTo(preview);
        }
        block.find('.wcmai-source').text(operation === 'reset' ? WCMai.reset : WCMai.pending);
        block.find('.wcmai-check').text(WCMai.review);
        block.find('.wcmai-url code').text(image.url || '');
        // WooCommerce's variation editor enables its save button on field change.
        block.closest('.woocommerce_variation').addClass('variation-needs-update');
        $('.save-variation-changes, .cancel-variation-changes').prop('disabled', false);
    }
    $(document).on('click', '.wcmai-select', function (event) {
        event.preventDefault();
        const block = $(this).closest('.wcmai-field');
        if (!frame) {
            frame = wp.media({title: WCMai.select, button: {text: WCMai.use}, library: {type: 'image'}, multiple: false});
        }
        frame.off('select').on('select', function () {
            const item = frame.state().get('selection').first();
            if (item) setPending(block, 'select', item.toJSON());
        });
        frame.open();
    });
    $(document).on('click', '.wcmai-reset', function (event) {
        event.preventDefault();
        setPending($(this).closest('.wcmai-field'), 'reset');
    });
});
