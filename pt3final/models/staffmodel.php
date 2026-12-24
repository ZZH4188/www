<?php

class StaffModel {

    private $db;

    public function __construct() {

        $database = new Database();

        $this->db = $database->getConnection();

    }

    // READ all records
    public function readAll() {

        $query = "SELECT * FROM tbl_staffs_a215510
                  ORDER BY fld_staff_num";

        $stmt = $this->db->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    // CREATE a new record
    public function create($data) {

        if (!in_array(
            $data['staff_role'] ?? '',
            ['Admin', 'Normal Staff'],
            true
        )) {
            exit('Invalid staff role.');
        }

        if (($data['staff_password'] ?? '') === '') {
            exit('Please enter a password.');
        }

        $sql = "INSERT INTO tbl_staffs_a215510
                (fld_staff_num,
                 fld_staff_name,
                 fld_staff_phone,
                 fld_staff_email,
                 fld_staff_password,
                 fld_staff_role)
                VALUES
                (:staff_num,
                 :staff_name,
                 :staff_phone,
                 :staff_email,
                 :staff_password,
                 :staff_role)";

        $stmt = $this->db->prepare($sql);

        $staff_num = $data['staff_num'];
        $staff_name = $data['staff_name'];
        $staff_phone = $data['staff_phone'];
        $staff_email = $data['staff_email'];
        $staff_password = md5($data['staff_password']);
        $staff_role = $data['staff_role'];

        $stmt->bindValue(
            ':staff_num',
            $staff_num,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':staff_name',
            $staff_name,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':staff_phone',
            $staff_phone,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':staff_email',
            $staff_email,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':staff_password',
            $staff_password,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':staff_role',
            $staff_role,
            PDO::PARAM_STR
        );

        $result = $stmt->execute();

        return $result;

    }

    // READ a single record by ID
    public function readById($id) {

        $sql = "SELECT * FROM tbl_staffs_a215510
                WHERE fld_staff_num = :staff_num";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':staff_num',
            $id,
            PDO::PARAM_STR
        );

        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row;

    }

    // UPDATE a record
    public function update($data) {

        if (!in_array(
            $data['staff_role'] ?? '',
            ['Admin', 'Normal Staff'],
            true
        )) {
            exit('Invalid staff role.');
        }

        $sql = "UPDATE tbl_staffs_a215510
                SET fld_staff_num = :new_staff_num,
                    fld_staff_name = :staff_name,
                    fld_staff_phone = :staff_phone,
                    fld_staff_email = :staff_email,
                    fld_staff_role = :staff_role";

        // Update password only when a new password is entered
        if (($data['staff_password'] ?? '') !== '') {

            $sql .= ",
                    fld_staff_password = :staff_password";

        }

        $sql .= " WHERE fld_staff_num = :original_staff_num";

        $stmt = $this->db->prepare($sql);

        $original_staff_num = $data['original_staff_num'];
        $new_staff_num = $data['staff_num'];
        $staff_name = $data['staff_name'];
        $staff_phone = $data['staff_phone'];
        $staff_email = $data['staff_email'];
        $staff_role = $data['staff_role'];

        $stmt->bindValue(
            ':original_staff_num',
            $original_staff_num,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':new_staff_num',
            $new_staff_num,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':staff_name',
            $staff_name,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':staff_phone',
            $staff_phone,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':staff_email',
            $staff_email,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':staff_role',
            $staff_role,
            PDO::PARAM_STR
        );

        if (($data['staff_password'] ?? '') !== '') {

            $staff_password = md5($data['staff_password']);

            $stmt->bindValue(
                ':staff_password',
                $staff_password,
                PDO::PARAM_STR
            );

        }

        $result = $stmt->execute();

        return $result;

    }

    // DELETE a record
    public function delete($id) {

        $sql = "DELETE FROM tbl_staffs_a215510
                WHERE fld_staff_num = :staff_num";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(
            ':staff_num',
            $id,
            PDO::PARAM_STR
        );

        $result = $stmt->execute();

        return $result;

    }

}

?>