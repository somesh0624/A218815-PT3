<?php
class ProductController extends Controller {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = $this->model("productmodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = ['message' => $message, 'context' => $context];
    }

    public function index() {
        $records = $this->model->readAll();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("products", ["products" => $records, "flash" => $flash]);
    }

    public function save() {
        $data = $_POST;
        if (!empty(trim($data['product_num'] ?? ''))) {
            $this->model->create($data);
            $this->flash('Product created successfully.', 'success');
        }
        $this->index();
    }

    public function edit($id = null) {
        if ($id === null || $id === '') {
            $this->index();
            return;
        }
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        if (!empty(trim($data['product_num'] ?? ''))) {
            $this->model->update($data);
            $this->flash('Product updated successfully.', 'success');
        }
        $this->index();
    }

    public function delete($id = null) {
        if ($id === null || $id === '') {
            $this->index();
            return;
        }
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->model->delete($id);
        $this->flash('Product deleted successfully.', 'danger');
        $this->index();
    }
}
?>