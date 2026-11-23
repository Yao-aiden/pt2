<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model('productmodel');
    }

    public function index() {
        $this->view('products', ['products' => $this->model->readAll()]);
    }

    public function save() {
        $this->model->create($this->formData());
        header('Location: ' . BASE_URL . 'productcontroller/index');
    }

    public function edit($id) {
        $record = $this->model->readById($id);
        if (!$record) {
            http_response_code(404);
            exit('Record not found.');
        }
        $this->view('products', [
            'aproduct' => $record,
            'products' => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $this->formData();
        if (empty($data['original_product_num'])) {
            throw new InvalidArgumentException('The original ID is required.');
        }
        $this->model->update($data);
        header('Location: ' . BASE_URL . 'productcontroller/index');
    }

    public function delete($id) {
        $this->model->delete($id);
        header('Location: ' . BASE_URL . 'productcontroller/index');
    }

    private function formData() {
        $data = $this->postData(['product_num', 'product_name', 'product_price', 'product_brand', 'product_condition', 'product_year', 'product_quantity']);
        $this->nonNegativeNumber($data['product_price']);
        $this->wholeNumber($data['product_quantity'], 0);
        $types = ['Landing Page UI Kits', 'Dashboard UI Kits', 'E-commerce UI Kits', 'SaaS UI Kits', 'Portfolio UI Kits', 'Blog & Content UI Kits', 'Authentication UI Kits', 'General UI Kits'];
        $styles = ['Minimalist', 'Modern', 'Glassmorphism', 'Corporate', 'Bento Grid', 'Creative'];
        if ($data['product_brand'] !== 'Uiflow' || !in_array($data['product_condition'], $types, true) || !in_array($data['product_year'], $styles, true)) {
            throw new InvalidArgumentException('Select a valid brand, type and design style.');
        }
        $image = $data['product_image'] ?? '';
        if ($image !== '' && (basename($image) !== $image || !in_array(strtolower(pathinfo($image, PATHINFO_EXTENSION)), ['png', 'jpg', 'jpeg', 'webp'], true))) {
            throw new InvalidArgumentException('Enter an image filename in PNG, JPG or WebP format.');
        }
        return $data;
    }
}
