// แม่แบบเดียวสำหรับ users / types / organizations / contents / records / reports
$(function () {
    const kind = $("#crud").data("kind");
    const isStaff = Number($("#crud").data("staff")) === 1;
    const form = $("#editForm"),
        modal = bootstrap.Modal.getOrCreateInstance(document.getElementById("editor"));
    const columns = $("#grid th[data-field]")
        .map(function () {
            const key = $(this).data("field");
            return {
                data: key,
                defaultContent: "",
                render: function (value, type) {
                    if (type !== "display") return value;
                    const labels = {
                        role: { admin: "ผู้ดูแล", staff: "เจ้าหน้าที่", member: "สมาชิก" },
                        status: { pending: "รอตรวจ", approved: "ตรวจรับแล้ว", rejected: "ไม่ผ่าน" },
                        active: { 1: "ใช้งาน", 0: "ระงับ" },
                        is_read: { 1: "อ่านแล้ว", 0: "ยังไม่อ่าน" },
                    };
                    return App.esc(labels[key]?.[value] ?? value);
                },
            };
        })
        .get();
    columns.push({
        data: null,
        orderable: false,
        defaultContent: '<button class="btn btn-sm btn-outline-success view">เปิด</button>',
    });
    function filters() {
        return $("#filter").length ? Object.fromEntries(new FormData($("#filter")[0])) : {};
    }
    const table = $("#grid").DataTable({
        ajax: {
            url: App.api + "list&kind=" + kind,
            dataSrc: "data",
            data: (d) => Object.assign(d, filters()),
            error: App.error,
        },
        columns,
        order: [[0, "desc"]],
        language: {
            search: "ค้นหา:",
            lengthMenu: "แสดง _MENU_ รายการ",
            info: "_START_–_END_ จาก _TOTAL_",
            infoEmpty: "ไม่มีข้อมูล",
            emptyTable: "ยังไม่มีข้อมูล",
            zeroRecords: "ไม่พบข้อมูล",
            paginate: { next: "ถัดไป", previous: "ก่อนหน้า" },
        },
    });
    function openEditor(row = {}) {
        form[0].reset();
        $("#modalNotice").addClass("d-none");
        const locked =
            (kind === "contents" && !isStaff) ||
            (kind === "records" && row.status === "approved") ||
            (kind === "reports" && row.id);
        form.find("input:not([type=hidden]),select,textarea").prop("disabled", !!locked);
        form.find("[name=id]").val(row.id || 0);
        Object.keys(row).forEach(function (key) {
            const input = form.find("[name]").filter(function () {
                return this.name === key;
            });
            if (input.attr("type") === "file" || key === "password") return;
            const value =
                input.attr("type") === "datetime-local" && row[key]
                    ? row[key].replace(" ", "T").slice(0, 16)
                    : row[key];
            input.val(value);
        });
        $("#newPassword").toggle(!row.id);
        $("#newPassword input").prop("required", !row.id).prop("disabled", !!row.id);
        $("#save").toggle(!locked);
        $("#delete").toggleClass("d-none", !row.id || locked || ["users", "reports"].includes(kind));
        $("#editorTitle").text((row.id ? "รายละเอียด / แก้ไข" : "เพิ่มข้อมูล") + " " + $("#crud h2").text());
        $("#recordImage")
            .toggleClass("d-none", !row.image)
            .attr("src", row.image ? App.api + "image&kind=" + kind + "&id=" + row.id : "");
        $("#reviewForm").toggleClass("d-none", !row.id);
        $("#reviewForm [name=id]").val(row.id || 0);
        $("#reviewForm [name=status]").val(row.status || "pending");
        $("#reviewForm [name=review_note]").val(row.review_note || "");
        $("#replyForm").toggleClass("d-none", !row.id);
        $("#replyForm [name=id]").val(row.id || 0);
        $("#replyForm [name=reply]").val(row.reply || "");
        $("#replyText").text(row.id ? "คำตอบ: " + (row.reply || "ยังไม่มีคำตอบ") : "");
        modal.show();
    }
    function refresh(res) {
        if (!res.success) {
            App.notice(res.message, true);
            return;
        }
        modal.hide();
        table.ajax.reload(null, false);
        App.notice(res.message || "บันทึกเรียบร้อย");
    }
    $("#add").on("click", function () {
        openEditor();
    });
    $("#grid").on("click", ".view", function () {
        const row = table.row($(this).closest("tr")).data();
        App.get("detail", { kind, id: row.id }).done(openEditor).fail(App.error);
    });
    form.on("submit", function (e) {
        e.preventDefault();
        const button = $("#save").prop("disabled", true);
        App.post("save", new FormData(this))
            .done(refresh)
            .fail(App.error)
            .always(() => button.prop("disabled", false));
    });
    $("#delete").on("click", function () {
        if (!confirm("ยืนยันลบรายการนี้?")) return;
        App.post("delete", { kind, id: form.find("[name=id]").val() })
            .done(refresh)
            .fail(App.error);
    });
    $("#reviewForm,#replyForm").on("submit", function (e) {
        e.preventDefault();
        const button = $(this).find("button").prop("disabled", true);
        App.post(this.id === "reviewForm" ? "review" : "reply", new FormData(this))
            .done(refresh)
            .fail(App.error)
            .always(() => button.prop("disabled", false));
    });
    $("#filter").on("submit", function (e) {
        e.preventDefault();
        table.ajax.reload();
    });
    $("#export").on("click", function () {
        const keys = $("#grid th[data-field]")
            .map(function () {
                return $(this).data("field");
            })
            .get();
        const labels = $("#grid th[data-field]")
            .map(function () {
                return $(this).text();
            })
            .get();
        const cell = (v) =>
            '"' +
            String(v ?? "")
                .replace(/^[=+@\-\t\r]/, (m) => "'" + m)
                .replace(/"/g, '""') +
            '"';
        const rows = table.rows({ search: "applied" }).data().toArray();
        const csv = [labels.map(cell).join(","), ...rows.map((r) => keys.map((k) => cell(r[k])).join(","))].join(
            "\r\n",
        );
        const url = URL.createObjectURL(new Blob(["\uFEFF" + csv], { type: "text/csv;charset=utf-8" }));
        const a = document.createElement("a");
        a.href = url;
        a.download = kind + ".csv";
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    });
});
