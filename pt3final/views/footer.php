</div>
  </div>
  <!-- JavaScript for Bootstrap Validation -->
<script>
    (function () {
        'use strict';

        // Get all forms with Bootstrap validation
        const forms = document.querySelectorAll('.needs-validation');

        // Apply validation to each form
        Array.from(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {

                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');

            }, false);
        });

    })();
</script>

<script>
window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/vendor/jquery/jquery.min.js"></script>
<script src="<?= BASE_URL ?>assets/vendor/datatables/datatables.js"></script>
<script src="<?= BASE_URL ?>assets/js/datatables-init.js"></script>
</body>
</html>
