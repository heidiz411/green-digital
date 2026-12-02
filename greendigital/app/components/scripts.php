<script src="asset/vendor/jquery.min.js"></script>
<script src="asset/vendor/bootstrap.bundle.min.js"></script>
<script src="asset/js/common.js"></script>
<script src="asset/js/auth.js"></script>
<?php if (in_array($page, ['users', 'types', 'organizations', 'records', 'contents', 'reports'], true)): ?>
    <script src="asset/vendor/datatables.min.js"></script>
    <script src="asset/js/crud.js"></script>
<?php endif; ?>
<?php if ($page === 'dashboard'): ?>
    <script src="asset/vendor/chart.umd.js"></script>
    <script src="asset/js/dashboard.js"></script>
<?php endif; ?>
</body>
</html>
