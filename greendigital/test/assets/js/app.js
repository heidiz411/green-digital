"use strict";
$(function () {
    const $body = $('body');
    const $modal = $('#myModal');

    $.ajaxSetup({headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')}});

    $body.on('click', '.btn-open-modal', function (e) {
        e.preventDefault();
        const view = $(this).data('view'), id = $(this).data('id'), controller = $(this).data('controller');
        $modal.find('.modal-body').load(view, function () {
            if (id != null && controller != null) {
                $.post(controller, {id: id}).done(function (res) {
                    $.each(res.data || {}, function (key, value) {
                        $modal.find('[name=' + key + ']').not('[type=file],[type=password]').val(value ?? '');
                    });
                });
            }
            bootstrap.Modal.getOrCreateInstance($modal[0]).show();
        });
    });
});