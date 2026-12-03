</div>
<script src="assets/vendor/jquery-3.7.1.min.js"></script>
<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/datatables.min.js"></script>
<script>
    // ตารางไหนมี class="datatable" จะได้ค้นหา เรียง แบ่งหน้า อัตโนมัติ
    $('.datatable').DataTable({
        order: [],
        language: {
            search: 'ค้นหา:', lengthMenu: 'แสดง _MENU_ แถว', info: 'แถว _START_–_END_ จาก _TOTAL_',
            infoEmpty: 'ไม่มีข้อมูล', zeroRecords: 'ไม่พบข้อมูล', emptyTable: 'ไม่มีข้อมูล',
            infoFiltered: '(กรองจาก _MAX_ แถว)'
        }
    });
</script>
</body>
</html>
