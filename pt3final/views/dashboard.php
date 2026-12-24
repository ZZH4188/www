<?php
require_once __DIR__ . '/../core/identifier.php';

ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">

    <div class="card-body">

        <h2 class="mb-1">Dashboard</h2>

        <p class="text-muted mb-0">
            Historical Order Analysis
        </p>

    </div>

</div>


<div class="row g-4">

    <!-- Product Performance Analysis -->

    <div class="col-lg-6">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <h5 class="mb-1">

                    <i class="bi bi-bar-chart-line-fill text-primary me-2"></i>

                    Best-Selling Products

                </h5>

                <small class="text-muted">
                    Product Performance Analysis
                </small>

                <hr>

                <div class="table-responsive">

                    <table class="table table-striped table-hover">

                        <thead class="table-dark">

                            <tr>
                                <th>Product ID</th>
                                <th>Product Name</th>
                                <th>Quantity Sold</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (!empty($products)): ?>

                                <?php foreach ($products as $product): ?>

                                    <tr>

                                        <td>
                                            <?= htmlspecialchars(
                                                $product['product_id']
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars(
                                                $product['product_name']
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= (int)$product['total_quantity'] ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="3"
                                        class="text-center text-muted">

                                        No sales data available.

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <hr>

                <h6 class="text-primary">

                    <i class="bi bi-stars me-2"></i>

                    Gemini Analysis

                </h6>

                <div class="mt-3">

                    <?= nl2br(htmlspecialchars(
                        $productAnalysis ?? 'Analysis unavailable.'
                    )) ?>

                </div>

            </div>

        </div>

    </div>


    <!-- Order Behaviour Analysis -->

    <div class="col-lg-6">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <h5 class="mb-1">

                    <i class="bi bi-receipt text-primary me-2"></i>

                    Average Order Value

                </h5>

                <small class="text-muted">
                    Order Behaviour Analysis
                </small>

                <hr>

                <p class="text-muted mb-1">
                    Total Orders
                </p>

                <h3 class="mb-4">

                    <?= (int)($orders['total_orders'] ?? 0) ?>

                </h3>

                <p class="text-muted mb-1">
                    Average Order Value
                </p>

                <?php if (!empty($orders['total_orders'])): ?>

                    <h2 class="text-primary mb-4">

                        $<?= number_format(
                            (float)$orders['average_order_value'],
                            2
                        ) ?>

                    </h2>

                <?php else: ?>

                    <p class="text-muted">
                        No order data available.
                    </p>

                <?php endif; ?>

                <hr>

                <h6 class="text-primary">

                    <i class="bi bi-stars me-2"></i>

                    Gemini Analysis

                </h6>

                <div class="mt-3">

                    <?= nl2br(htmlspecialchars(
                        $orderAnalysis ?? 'Analysis unavailable.'
                    )) ?>

                </div>

            </div>

        </div>

    </div>

</div>

<?php

$content = ob_get_clean();

require_once __DIR__ . '/layout.php';

?>