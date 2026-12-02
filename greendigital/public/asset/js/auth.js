$(function () {
    // Login / สมัคร / โปรไฟล์ ใช้รูปแบบ submit เดียวกัน
    $(document).on("submit", ".authForm", function (e) {
        e.preventDefault();
        const form = $(this),
            action = form.data("action");
        const button = form.find("button").prop("disabled", true);
        App.post(action, new FormData(this))
            .done(function (res) {
                if (!res.success) {
                    App.notice(res.message, true);
                    return;
                }
                if (action === "login") {
                    location.href = "?page=home";
                    return;
                }
                if (action === "recover") {
                    $("#forgotForm").addClass("d-none");
                    $("#resetForm").removeClass("d-none");
                }
                let message = res.message || "บันทึกเรียบร้อย";
                if (res.recovery_code)
                    message += "\nรหัสกู้คืน: " + res.recovery_code + "\nโปรดจดเก็บไว้ก่อนออกจากหน้านี้";
                App.notice(message);
                if (["register", "reset"].includes(action)) form.addClass("d-none");
                if (["password", "recovery"].includes(action)) form[0].reset();
            })
            .fail(App.error)
            .always(function () {
                button.prop("disabled", false);
            });
    });
    $("#logout").on("click", function () {
        App.post("logout", {})
            .done(function () {
                location.href = "?page=login";
            })
            .fail(App.error);
    });
});
