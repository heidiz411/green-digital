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
            $modal.find('.modal-title').text(title);
            bootstrap.Modal.getOrCreateInstance($modal[0]).show();
        });
    });

    $body.on('submit', '.form-ajax', function (e) {
        e.preventDefault();
        const form = $(this);
        const btn = form.find('[type=submit]').prop('disabled', true);
        $.ajax({
            url: form.attr('action'),
            method: form.attr('method') || 'post',
            data: new FormData(this),
            contentType: false,
            processData: false
        }).done(function (res) {
            if (res.status === 'success') {
                bootstrap.Modal.getOrCreateInstance($modal[0]).hide();
                $('.alert-message').first().html(alertBox('success', res.message));
                form.find('.error-message').empty();
                setTimeout(function () {
                    if (res.redirect) window.location.href = res.redirect;
                    else window.location.reload();
                }, 800);
            } else {
                form.find('.error-message').html(alertBox('danger', res.message));
            }
        }).fail(function (xhr) {
            form.find('.error-message').html(alertBox('danger', errorText(xhr)));
        }).always(function () {
            btn.prop('disabled', false);
        });
    });
});