// ใช้ร่วมกันทุกหน้า: ส่ง AJAX / CSRF / แสดงข้อผิดพลาด
const App = {
    api: "?r=/api/",
    csrf: $("meta[name=csrf-token]").attr("content"),
    esc: (value) =>
        String(value ?? "").replace(
            /[&<>"']/g,
            (ch) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[ch],
        ),
    get(action, data = {}) {
        return $.ajax({ url: this.api + action, data, dataType: "json" });
    },
    post(action, data) {
        if (!(data instanceof FormData)) {
            const form = new FormData();
            Object.entries(data).forEach(([key, value]) => form.set(key, value));
            data = form;
        }
        data.set("_csrf", this.csrf);
        return $.ajax({
            url: this.api + action,
            method: "POST",
            data,
            dataType: "json",
            processData: false,
            contentType: false,
        });
    },
    notice(message, bad = false) {
        const box = $("#editor").hasClass("show") && bad ? $("#modalNotice") : $("#notice");
        box.removeClass("d-none alert-danger alert-success")
            .addClass(bad ? "alert-danger" : "alert-success")
            .text(message)
            .trigger("focus");
    },
    error(xhr) {
        App.notice(xhr.responseJSON?.message || "เชื่อมต่อไม่สำเร็จ กรุณาลองใหม่", true);
    },
};
