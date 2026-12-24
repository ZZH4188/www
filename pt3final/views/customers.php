
<?php
ob_start();

?>
 
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Customers</h2>
        <p class="text-muted mb-0">Manage and track all your customers</p>
    </div>
</div>
 
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <!-- Form Header -->
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                     <?php echo isset($acustomer) ? 'Edit Customer' : 'Customer Form'; ?>
                 
                </h5>
                <small class="text-muted">Fill in the details of a customer</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>
 
        <hr>
 
        <form action="<?= BASE_URL ?>customercontroller/<?= isset($acustomer) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="customer_num" class="form-label">Customer ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_num" id="customer_num" type="text" class="form-control" placeholder="Enter Customer ID" value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_num']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Customer ID.
                    </div>
                    <?php if (isset($acustomer)) { ?>
                        <input type="hidden" name="original_customer_num" value="<?= htmlspecialchars($acustomer['fld_customer_num']) ?>">
                    <?php } ?>
                </div>
                
                <div class="col-md-3">
                    <label for="customer_name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_name" id="customer_name" type="text" class="form-control" placeholder="Enter Customer Name" value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_name']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Customer Name.
                    </div>
                </div>
               
                <div class="col-md-3">
                    <label for="customer_gender" class="form-label">Gender <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="customer_gender" id="customer_gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?= isset($acustomer) && $acustomer['fld_customer_gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= isset($acustomer) && $acustomer['fld_customer_gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                    <div class="invalid-feedback">
                        Please select a Gender.
                    </div>
                </div>
                 
                <div class="col-md-3">
                    <label for="customer_phone" class="form-label">Phone<span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_phone" id="customer_phone" type="text" class="form-control" placeholder="Enter Phone Number" value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_phone']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter a Phone Number.
                    </div>
                </div>
                          
                <div class="col-md-3">
                    <label for="customer_register_date" class="form-label">Register Date <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_register_date" id="customer_register_date" type="date" class="form-control" value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_register_date']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter a Register Date.
                    </div>
                </div>
            </div>
            
            <hr class="mt-4 mb-3">
             
            <div>
                <?php if (isset($acustomer)) { ?>
                    <button type="submit" name="update" class="btn btn-warning">
                        <i class="bi bi-save me-1"></i>Update
                    </button>
                <?php } else { ?>
                    <button type="submit" name="create" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Create
                    </button>
                <?php } ?>

                <a href="<?= BASE_URL ?>customercontroller" class="btn btn-secondary">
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
                    Customer List
                </h5>
                <small class="text-muted">View and manage all customers in the inventory</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">
                    Total: <?= isset($customers) ? count($customers) : 0; ?> items
                </span>
            </div>
        </div>
 
        <hr>
 
        <div class="table-responsive">
            <table class="table table-striped table-hover project-datatable">
                <thead class="table-dark">
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Register Date</th>
                        <th class="no-export">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($customers)) { ?>
                        <?php foreach ($customers as $customer) { ?>
                            <tr>
                                <td><?= htmlspecialchars($customer['fld_customer_num']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_name']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_gender']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_phone']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_register_date']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>customercontroller/edit/<?= urlencode($customer['fld_customer_num']) ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="<?= BASE_URL ?>customercontroller/delete/<?= urlencode($customer['fld_customer_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this customer?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">No customer found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
 
<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="customerToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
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
    const toastEl = document.getElementById('customerToast');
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
