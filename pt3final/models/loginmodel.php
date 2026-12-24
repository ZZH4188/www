<?php

class LoginModel {

    private $db;

    public function __construct() {

        $database = new Database();

        $this->db = $database->getConnection();

    }

    public function findStaff($username) {

       $sql = "SELECT
            fld_staff_num,
            fld_staff_name,
            fld_staff_email,
            fld_staff_password,
            fld_staff_role
        FROM tbl_staffs_a215510
        WHERE fld_staff_num = :username
        LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':username',
            $username,
            PDO::PARAM_STR
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);

    }

}

?>