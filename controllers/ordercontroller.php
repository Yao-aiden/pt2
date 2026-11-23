<?php

class OrderController extends Controller {
    private $orderModel;
    private $customerModel;
    private $staffModel;

    public function __construct() {
        $this->orderModel = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel = $this->model("staffmodel");
    }

    public function index() {
        $this->view("orders", [
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function save() {
        $data = $this->postData(['order_date', 'staff_num', 'customer_num']);
        $this->dateValue($data['order_date']);
        $orderNum = $this->orderModel->create($data);

        header('Location: ' . BASE_URL . 'ordercontroller/index');
    }

    public function edit($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->view("orders", [
            "aorder" => $order,
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function update() {
        $data = $this->postData(['order_date', 'staff_num', 'customer_num']);
        $this->dateValue($data['order_date']);
        if (empty($data['order_num'])) { throw new InvalidArgumentException('Order number is required.'); }
        $this->orderModel->update($data);

        header('Location: ' . BASE_URL . 'ordercontroller/index');
    }

    public function delete($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->orderModel->delete($id);
        header('Location: ' . BASE_URL . 'ordercontroller/index');
    }
    public function invoice($id) {
        $order = $this->orderModel->readById($id);
        if (!$order) { http_response_code(404); exit('Order not found'); }
        $detailModel = $this->model('orderdetailmodel');
        $this->view('invoice', [
            'order' => $order,
            'details' => $detailModel->readByOrder($id)
        ]);
    }
}
