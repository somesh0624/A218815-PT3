<?php
class StaffController extends Controller {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = $this->model("staffmodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = ['message' => $message, 'context' => $context];
    }

    public function index() {
        $records = $this->model->readAll();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("staffs", ["staffs" => $records, "flash" => $flash]);
    }

    public function save() {
        $this->model->create($_POST);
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
        $this->model->update($_POST);
        $this->flash('Staff updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $astaff = $this->model->readById($id);
        if (!$astaff) {
            exit;
        }
        $this->model->delete($id);
        $this->flash('Staff deleted successfully.', 'danger');
        $this->index();
    }
}
?>