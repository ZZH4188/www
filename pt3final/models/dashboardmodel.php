<?php

class DashboardModel {

    private $db;

    public function __construct() {

        $database = new Database();

        $this->db = $database->getConnection();

    }
    public function getBestSellingProducts()
    {
        $sql = "
            SELECT
                p.fld_product_num AS product_id,
                p.fld_product_name AS product_name,
                SUM(d.fld_order_detail_quantity)
                    AS total_quantity

            FROM tbl_orders_details_a215510 d

            INNER JOIN tbl_products_a215510 p
                ON d.fld_product_num = p.fld_product_num

            INNER JOIN tbl_orders_a215510 o
                ON d.fld_order_num = o.fld_order_num

            GROUP BY
                p.fld_product_num,
                p.fld_product_name

            ORDER BY total_quantity DESC,
                     p.fld_product_num ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAverageOrderValue()
    {
        $sql = "
            SELECT
                COUNT(*) AS total_orders,
                ROUND(AVG(order_total), 2)
                    AS average_order_value

            FROM (
                SELECT
                    o.fld_order_num,

                    SUM(
                        d.fld_order_detail_quantity
                        * p.fld_product_price
                    ) AS order_total

                FROM tbl_orders_a215510 o

                INNER JOIN tbl_orders_details_a215510 d
                    ON o.fld_order_num = d.fld_order_num

                INNER JOIN tbl_products_a215510 p
                    ON d.fld_product_num = p.fld_product_num

                GROUP BY o.fld_order_num
            ) AS order_summary
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}