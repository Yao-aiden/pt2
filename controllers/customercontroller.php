<?php

require_once __DIR__ . '/../core/formcontroller.php';

class CustomerController extends FormController {
    private $model;

    public function __construct() {
        $this->model = $this->model('customermodel');
    }

    public function index() {
        $this->view('customers', ['customers' => $this->model->readAll()]);
    }

    public function save() {
        $this->model->create($this->formData());
        header('Location: ' . BASE_URL . 'customercontroller/index');
    }

    public function edit($id) {
        $record = $this->model->readById($id);
        if (!$record) {
            http_response_code(404);
            exit('Record not found.');
        }
        $this->view('customers', [
            'acustomer' => $record,
            'customers' => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $this->formData();
        if (empty($data['original_customer_num'])) {
            throw new InvalidArgumentException('The original ID is required.');
        }
        $this->model->update($data);
        header('Location: ' . BASE_URL . 'customercontroller/index');
    }

    public function delete($id) {
        $this->model->delete($id);
        header('Location: ' . BASE_URL . 'customercontroller/index');
    }

    private function formData() {
        $data = $this->postData(['customer_num', 'customer_name', 'customer_gender', 'customer_phone', 'register_date']);
        $this->dateValue($data['register_date']);
        if (!in_array($data['customer_gender'], ['Male', 'Female'], true)) {
            throw new InvalidArgumentException('Select a valid gender.');
        }
        return $data;
    }
}
