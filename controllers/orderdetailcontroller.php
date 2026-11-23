<?php

class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
    }

    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            http_response_code(404);
            exit('Order or detail not found.');
        }

        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            http_response_code(404);
            exit('Order or detail not found.');
        }
        $this->view("orderdetails", [
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll()
        ]);
    }

    public function save() {

        $data = $this->postData(['order_num', 'product_num', 'quantity']);
        $this->wholeNumber($data['quantity'], 1);
        $this->detailModel->create($data);

        header('Location: ' . BASE_URL . 'orderdetailcontroller/index/' . rawurlencode($data['order_num']));
    }

    public function edit($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            http_response_code(404);
            exit('Order or detail not found.');
        }

        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "details"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }

    public function update() {

        $data = $this->postData(['detail_num', 'product_num', 'quantity']);
        $this->wholeNumber($data['quantity'], 1);
        $detail = $this->detailModel->readById($data['detail_num'] ?? '');
        if (!$detail) { http_response_code(404); exit('Order detail not found'); }
        $this->detailModel->update($data);

        header('Location: ' . BASE_URL . 'orderdetailcontroller/index/' . rawurlencode($detail['fld_order_num']));
    }

    public function delete($id) {

        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            http_response_code(404);
            exit('Order or detail not found.');
        }
        $this->detailModel->delete($id);

        header('Location: ' . BASE_URL . 'orderdetailcontroller/index/' . rawurlencode($detail['fld_order_num']));
    }
}
