<?php
class OrderController extends Controller {
    private $orderModel;
    private $customerModel;
    private $staffModel;
    private $detailModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->orderModel    = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel    = $this->model("staffmodel");
        $this->detailModel   = $this->model("orderdetailmodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = ['message' => $message, 'context' => $context];
    }

    public function index() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("orders", [
            "orders"    => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs"    => $this->staffModel->readAll(),
            "flash"     => $flash
        ]);
    }

    public function save() {
        $this->orderModel->create($_POST);
        $this->flash('Order created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $order = $this->orderModel->readById($id);
        if (!$order) {
            exit;
        }
        $this->view("orders", [
            "aorder"    => $order,
            "orders"    => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs"    => $this->staffModel->readAll()
        ]);
    }

    public function update() {
        $this->orderModel->update($_POST);
        $this->flash('Order updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $order = $this->orderModel->readById($id);
        if (!$order) {
            exit;
        }
        $this->orderModel->delete($id);
        $this->flash('Order deleted successfully.', 'danger');
        $this->index();
    }

    public function invoice($id) {
        $order = $this->orderModel->readById($id);
        if (!$order) {
            exit;
        }
        $this->view("invoice", [
            "order"   => $order,
            "details" => $this->detailModel->readByOrder($id)
        ]);
    }
}
?>