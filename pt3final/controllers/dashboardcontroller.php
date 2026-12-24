<?php

require_once __DIR__ . '/../core/gemini.php';

class DashboardController extends Controller
{
    private $model;

    public function __construct()
    {
        requireAdmin();

        $this->model = $this->model("dashboardmodel");
    }

    public function index()
    {
        $products =
            $this->model->getBestSellingProducts();

        $orders =
            $this->model->getAverageOrderValue();

        $productAnalysis = '';
        $orderAnalysis = '';

        if (!empty($products)) {

            try {

                $productAnalysis = generateAnalysis(
                    'Identify the best-selling products '
                    . 'based on actual quantities sold. '
                    . 'Explain the ranking and give one '
                    . 'evidence-based recommendation.',
                    $products
                );

            } catch (RuntimeException $e) {

                $productAnalysis =
                    'Product analysis is temporarily unavailable.';
            }

        } else {

            $productAnalysis =
                'No historical product sales data available.';
        }

        if (!empty($orders['total_orders'])) {

            try {

                $orderAnalysis = generateAnalysis(
                    'Interpret the average order value '
                    . 'and explain what the available '
                    . 'order data indicates. '
                    . 'Do not assume historical trends.',
                    $orders
                );

            } catch (RuntimeException $e) {

                $orderAnalysis =
                    'Order analysis is temporarily unavailable.';
            }

        } else {

            $orderAnalysis =
                'No historical order data available.';
        }

        $this->view("dashboard", [

            'products' => $products,

            'orders' => $orders,

            'productAnalysis' => $productAnalysis,

            'orderAnalysis' => $orderAnalysis

        ]);
    }
}