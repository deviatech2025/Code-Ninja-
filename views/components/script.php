<script src="/public/assets/js/apexcharts.min.js"></script>
<script src="/public/assets/js/bootstrap.bundle.min.js"></script>
<script src="/public/assets/js/chart.min.js"></script>
<script src="/public/assets/js/echarts.min.js"></script>
<script src="/public/assets/js/quill.min.js"></script>
<script src="/public/assets/js/simple-datatables.js"></script>
<script src="/public/assets/js/tinymce.min.js"></script>
<script src="/public/assets/js/validate.js"></script>
<script src="/public/assets/js/main.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    window.addEventListener('load', function() {
        <?php if (!empty($_SESSION['toast'])): ?>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: '<?= htmlspecialchars($_SESSION['toast']['type']) ?>',
                title: '<?= htmlspecialchars($_SESSION['toast']['message']) ?>',
                showConfirmButton: false,
                timer: 5000
            });
        <?php unset($_SESSION['toast']);
        endif; ?>
    });
</script>

