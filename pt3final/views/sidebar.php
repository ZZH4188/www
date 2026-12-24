<div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start">
    <div class="p-4">

        <a href="#" class="navbar-brand">
            <div class="row">
                <h5 class="">My Card</h5>
            </div>
        </a>

        <hr>

        <ul class="mynav nav nav-pills flex-column">

            <li class="nav-item mb-3 mt-2">
                <a href="<?= BASE_URL ?>" class="text-decoration-none text-white">
                    <i class="bi bi-house-fill me-2"></i>
                    Home
                </a>
            </li>

            <?php if (isAdmin()): ?>

            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>dashboardcontroller/index" class="text-decoration-none text-white">
                    <i class="bi bi-bar-chart-line-fill me-2"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>customercontroller" class="text-decoration-none text-white">
                    <i class="bi bi-bar-chart-line-fill me-2"></i>
                    Customers
                </a>
            </li>

            <?php endif; ?>

            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>productcontroller" class="text-decoration-none text-white">
                    <i class="bi bi-bar-chart-line-fill me-2"></i>
                    Products
                </a>
            </li>

            <?php if (isAdmin()): ?>

            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>staffcontroller" class="text-decoration-none text-white">
                    <i class="bi bi-bar-chart-line-fill me-2"></i>
                    Staffs
                </a>
            </li>

            <?php endif; ?>

            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>ordercontroller" class="text-decoration-none text-white">
                    <i class="bi bi-bar-chart-line-fill me-2"></i>
                    Orders
                </a>
            </li>

        </ul>

        <hr>

        <div class="dropdown">

            <a href="#"
               class="text-decoration-none text-white dropdown-toggle d-inline-block align-middle"
               data-bs-toggle="dropdown">

                <div class="rounded-circle bg-secondary text-center d-inline-block align-middle"
                     style="width: 50px; height: 50px; line-height: 50px;">

                    <i class="bi bi-person-fill text-white fs-4"></i>

                </div>

                <div class="d-inline-block align-middle ms-2 text-start">

                    <h6 class="mb-0 text-nowrap">
                        <?= htmlspecialchars($_SESSION['staff']['name'] ?? '') ?>
                    </h6>

                    <small class="text-white-50 text-nowrap d-block">
                        <?= htmlspecialchars($_SESSION['staff']['email'] ?? '') ?>
                    </small>

                </div>

            </a>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>

                    <form method="post"
                          action="<?= BASE_URL ?>logincontroller/logout">

                        <button type="submit"
                                class="dropdown-item text-danger">

                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout

                        </button>

                    </form>

                </li>

            </ul>

        </div>

    </div>
</div>