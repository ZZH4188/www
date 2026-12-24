
<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Staffs</h2>
        <p class="text-muted mb-0">Manage and track all your staffs</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <!-- Form Header -->
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                      <?php echo isset($astaff) ? 'Edit Staff' : 'Staff Form'; ?>
                   
                </h5>
                <small class="text-muted">Fill in the details of a staff member</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>staffcontroller/<?= isset($astaff) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <div class="row g-3">

                <div class="col-md-3">
                    <label for="staff_num" class="form-label">Staff ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_num" id="staff_num" type="text" class="form-control" placeholder="Enter Staff ID" value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_num']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Staff ID.
                    </div>
                </div>

                <?php if (isset($astaff)) { ?>
                    <input type="hidden" name="original_staff_num" value="<?= htmlspecialchars($astaff['fld_staff_num']) ?>">
                <?php } ?>

                <div class="col-md-3">
                    <label for="staff_name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_name" id="staff_name" type="text" class="form-control" placeholder="Enter Staff Name" value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_name']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Staff Name.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="staff_phone" class="form-label">Phone <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_phone" id="staff_phone" type="text" class="form-control" placeholder="Enter Phone Number" value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_phone']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter a Phone Number.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="staff_email" class="form-label">Email <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="staff_email" id="staff_email" type="email" class="form-control" placeholder="Enter Email Address" value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_email']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter a valid Email Address.
                    </div>
                </div>
<div class="col-md-3">

    <label for="staff_password" class="form-label">
        Password
    </label>

    <input type="password"
           name="staff_password"
           id="staff_password"
           class="form-control"
           placeholder="Enter Password"
           autocomplete="new-password"
           <?= isset($astaff) ? '' : 'required' ?>>

    <div class="invalid-feedback">
        Please enter a password.
    </div>

    <?php if (isset($astaff)): ?>

        <small class="text-muted">
            Leave blank to keep the existing password.
        </small>

    <?php endif; ?>

</div>

<div class="col-md-3">

    <label for="staff_role" class="form-label">
        Role
        <span class="text-danger">*</span>
    </label>

    <select name="staff_role"
            id="staff_role"
            class="form-select"
            required>

        <option value="">Select Role</option>

        <option value="Admin"
            <?= ($astaff['fld_staff_role'] ?? '') === 'Admin'
                ? 'selected' : '' ?>>
            Admin
        </option>

        <option value="Normal Staff"
            <?= ($astaff['fld_staff_role'] ?? '') === 'Normal Staff'
                ? 'selected' : '' ?>>
            Normal Staff
        </option>

    </select>

    <div class="invalid-feedback">
        Please select a role.
    </div>

</div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <?php if (isset($astaff)) { ?>
                    <button type="submit" name="update" class="btn btn-warning">
                        <i class="bi bi-save me-1"></i>Update
                    </button>
                <?php } else { ?>
                    <button type="submit" name="create" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Create
                    </button>
                <?php } ?>

                <a href="<?= BASE_URL ?>staffcontroller" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Staff List
                </h5>
                <small class="text-muted">View and manage all staff members</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">
                    Total: <?= isset($staffs) ? count($staffs) : 0; ?> items
                </span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover project-datatable">
                <thead class="table-dark">
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th class="no-export">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($staffs)) { ?>

                        <?php foreach ($staffs as $staff) { ?>
                            <tr>
                                <td><?= htmlspecialchars($staff['fld_staff_num']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_name']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_phone']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_email']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>staffcontroller/edit/<?= urlencode($staff['fld_staff_num']) ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="<?= BASE_URL ?>staffcontroller/delete/<?= urlencode($staff['fld_staff_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this staff member?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="5" class="text-center">No staff members found</td>
                        </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="staffToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('staffToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });
        toast.show();
    }
});
</script>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
