$(function () {
    let charts = [],
        month;
    function params() {
        return Object.fromEntries(new FormData($("#filter")[0]));
    }
    function load() {
        App.get("dashboard", params())
            .done(function (d) {
                month = d.month;
                const metrics = [
                    ["ตรวจรับแล้ว", Number(d.kg).toFixed(3) + " กก."],
                    ["มูลค่าประเมิน", Number(d.value).toFixed(2) + " บาท"],
                    ["รอตรวจ", d.pending + " รายการ"],
                ];
                if (d.members !== null) metrics.push(["สมาชิก / องค์กร", d.members + " / " + d.organizations]);
                $("#metrics").html(
                    metrics
                        .map(
                            ([a, b]) =>
                                `<div class="col-sm-6 col-lg"><div class="bg-light rounded p-3 h-100"><div>${App.esc(a)}</div><div class="metric">${App.esc(b)}</div></div></div>`,
                        )
                        .join(""),
                );
                $("#notifications").html(
                    d.members !== null
                        ? `<a href="?page=reports">${App.esc(d.notifications)} รายงานรอคำตอบ</a> · สมาชิกใหม่วันนี้ ${App.esc(d.newUsers)} คน`
                        : "",
                );
                charts.forEach((c) => c.destroy());
                charts = [
                    ["typeChart", "bar", d.byType],
                    ["monthChart", "line", d.byMonth],
                ].map(
                    ([id, type, data]) =>
                        new Chart(document.getElementById(id), {
                            type,
                            data: {
                                labels: Object.keys(data),
                                datasets: [
                                    {
                                        label: "น้ำหนักที่ตรวจรับ (กก.)",
                                        data: Object.values(data),
                                        backgroundColor: "#7bab68",
                                        borderColor: "#176b46",
                                    },
                                ],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: { y: { beginAtZero: true } },
                            },
                        }),
                );
                $("#goalSummary").text(
                    `เดือน ${d.month}: ${Number(d.ownKg).toFixed(3)} / ${d.target} กก. · ${d.points} คะแนน · ${d.target > 0 ? Math.min(100, (d.ownKg / d.target) * 100).toFixed(1) : 0}%`,
                );
                $("#target").val(d.target || "");
                $("#dashExport").attr(
                    "href",
                    App.api + "export&" + $.param({ kind: "records", ...params(), status: "approved" }),
                );
            })
            .fail(App.error);
    }
    $("#filter").on("submit", function (e) {
        e.preventDefault();
        load();
    });
    $("#goalForm").on("submit", function (e) {
        e.preventDefault();
        App.post("goal", { month, target: $("#target").val() })
            .done(function () {
                load();
                App.notice("บันทึกเป้าหมายแล้ว");
            })
            .fail(App.error);
    });
    load();
});
