<?php
// views/admin/partials/footer.php
?>
    <!-- SweetAlert2 cho Admin -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/sweetalert-nexvora.css?v=<?= @filemtime(__DIR__ . '/../../../public/css/sweetalert-nexvora.css') ?: time() ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.NEXVORA_BASE_URL = '<?= BASE_URL ?>';
        window.NEXVORA_IS_ADMIN = true;
        window.NEXVORA_CURRENT_USER_ID = null;
    </script>
    <!-- NEXVORA Real-time Engine cho Admin -->
    <script src="<?= BASE_URL ?>public/js/nexvora-realtime.js?v=<?= @filemtime(__DIR__ . '/../../../public/js/nexvora-realtime.js') ?: time() ?>"></script>
</body>
</html>
