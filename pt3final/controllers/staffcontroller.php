
<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {

    requireAdmin();

        $this->model = $this->model("staffmodel");
        if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    }
    private function flash($message, $context = 'success') {
    $_SESSION['flash'] = [
        'message' => $message,
        'context' => $context
    ];
}

    public function index() {
        $records = $this->model->readAll();
        $flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
        $this->view("staffs", ["staffs" => $records, "flash" => $flash]);
    }

    public function save() {
        $data = $_POST;
        $this->model->create($data);
        $this->flash('Staff created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $astaff = $this->model->readById($id);
     
        if (!$astaff) {
            exit;
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->model->update($data);
        $this->flash('Staff updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $astaff = $this->model->readById($id);
        if (!$astaff) {
            exit;
        }

        $this->model->delete($id);
        $this->flash('Staff deleted successfully.', 'success');
        $this->index();
    }


    }

?>

