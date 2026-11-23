<?php

require_once __DIR__ . '/../core/formcontroller.php';

class StaffController extends FormController {
    private $model;

    public function __construct() {
        $this->model = $this->model('staffmodel');
    }

    public function index() {
        $this->view('staffs', ['staffs' => $this->model->readAll()]);
    }

    public function save() {
        $this->model->create($this->formData());
        header('Location: ' . BASE_URL . 'staffcontroller/index');
    }

    public function edit($id) {
        $record = $this->model->readById($id);
        if (!$record) {
            http_response_code(404);
            exit('Record not found.');
        }
        $this->view('staffs', [
            'astaff' => $record,
            'staffs' => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $this->formData();
        if (empty($data['original_staff_num'])) {
            throw new InvalidArgumentException('The original ID is required.');
        }
        $this->model->update($data);
        header('Location: ' . BASE_URL . 'staffcontroller/index');
    }

    public function delete($id) {
        $this->model->delete($id);
        header('Location: ' . BASE_URL . 'staffcontroller/index');
    }

    private function formData() {
        $data = $this->postData(['staff_num', 'staff_name', 'staff_phone', 'staff_email']);
        if (!filter_var($data['staff_email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Enter a valid email address.');
        }
        return $data;
    }
}
