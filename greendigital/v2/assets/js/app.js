"use strict";
$(function () {
    const $body = $('body');
    const $modal = $('#myModal');

    // ส่ง CSRF token ไปกับทุกคำขอ AJAX
    $.ajaxSetup({headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')}});

    // เปิด Modal: โหลดฟอร์มจาก data-view แล้ว (ถ้ามี) ดึงข้อมูลจาก data-controller มาเติม
    $body.on('click', '.btn-open-modal', function (e) {
        e.preventDefault();
        const view = $(this).data('view');
        const title = $(this).data('title') || $(this).text().trim();
        const id = $(this).data('id');
        const controller = $(this).data('controller');

        $modal.find('.modal-body').load(view, function (response, status) {
            if (status === 'error') {
                $modal.find('.modal-body').html(alertBox('danger', 'โหลดฟอร์มไม่สำเร็จ'));
            }
            if (id != null && controller != null) {
                $.post(controller, {id: id}).done(function (res) {
                    const data = res.data || {};
                    $.each(data, function (key, value) {
                        if (value === null) value = '';
                        $modal.find('input[name=' + key + ']').not('[type=file],[type=password]').val(value);
                    });
                    $modal.find('.only-new').addClass('d-none');
                    $modal.find('.only-edit').removeClass('d-none');
                }).fail(function (xhr) {
                    $modal.find('.modal-body').html(alertBox('danger', errorText(xhr)));
                });
            }
            $modal.find('.modal-title').text(title);
            bootstrap.Modal.getOrCreateInstance($modal[0]).show();
        });
    });

    // ส่งฟอร์มแบบ AJAX (รองรับไฟล์)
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
