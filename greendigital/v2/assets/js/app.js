"use strict";
$(function () {
    const $body = $('body');
    const $modal = $('#myModal');

    // ส่ง CSRF token ไปกับทุกคำขอ AJAX
    $.ajaxSetup({headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')}});

    function alertBox(type, message) {
        const div = $('<div class="alert alert-dismissible fade show">').addClass('alert-' + type).text(message);
        div.append('<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>');
        return div;
    }

    function errorText(xhr) {
        return (xhr.responseJSON && xhr.responseJSON.message) || 'เกิดข้อผิดพลาด กรุณาลองใหม่';
    }

    // แสดงตัวอย่างรูปก่อนอัปโหลด
    $body.on('change', 'input[type=file][data-preview]', function () {
        const img = $($(this).data('preview'));
        if (this.files && this.files[0]) {
            img.attr('src', URL.createObjectURL(this.files[0])).removeClass('d-none');
        }
    });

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
                        $modal.find('textarea[name=' + key + ']').val(value);
                        $modal.find('select[name=' + key + ']').val(String(value));
                        $modal.find('[data-field=' + key + ']').text(value);
                        if ((key === 'image' || key === 'avatar') && value) {
                            $modal.find('img[name=' + key + ']').attr('src', 'uploads/' + value).removeClass('d-none');
                        }
                    });
                    // แก้ไขข้อมูล: รหัสผ่านไม่บังคับกรอก
                    $modal.find('input[type=password][data-optional-on-edit]').prop('required', false);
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

    // ลบข้อมูล
    $body.on('click', '.btn-delete', function (e) {
        e.preventDefault();
        const id = $(this).data('id');
        const controller = $(this).data('controller');
        if (!confirm('ต้องการลบข้อมูลใช่หรือไม่?')) return;
        $.post(controller, {id: id}).done(function (res) {
            if (res.status === 'success') window.location.reload();
            else $('.alert-message').first().html(alertBox('danger', res.message));
        }).fail(function (xhr) {
            $('.alert-message').first().html(alertBox('danger', errorText(xhr)));
        });
    });

    // ค้นหาแล้วแทนที่แถวในตาราง
    $body.on('submit', '.form-search', function (e) {
        e.preventDefault();
        const form = $(this);
        $.post(form.attr('action'), form.serialize()).done(function (res) {
            $('#results').html(res.html);
            $('#result-total').text(res.total);
        }).fail(function (xhr) {
            $('.alert-message').first().html(alertBox('danger', errorText(xhr)));
        });
    });
    $body.on('click', '.btn-search-reset', function () {
        const form = $(this).closest('form');
        form[0].reset();
        form.trigger('submit');
    });
});
