<?php
class CustomerController extends Controller {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = $this->model("customermodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = ['message' => $message, 'context' => $context];
    }

    public function index() {
        $records = $this->model->readAll();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("customers", ["customers" => $records, "flash" => $flash]);
    }

    public function save() {
        $this->model->create($_POST);
        $this->flash('Customer created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $acustomer = $this->model->readById($id);
        if (!$acustomer) {
            exit;
        }
        $this->view("customers", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    public function update() {
        $this->model->update($_POST);
        $this->flash('Customer updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $acustomer = $this->model->readById($id);
        if (!$acustomer) {
            exit;
        }
        $this->model->delete($id);
        $this->flash('Customer deleted successfully.', 'danger');
        $this->index();
    }
}
?>