<?php

class Controller {
    
    protected function model($model) {
        require_once "models/$model.php";
        return new $model();
    }

    protected function view($view, $data = []) {
        extract($data);
        require "views/$view.php";
    }

    protected function postData($required) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Submit this form using POST.');
        }
        foreach ($_POST as $value) {
            if (!is_string($value) || strlen($value) > 255) {
                throw new InvalidArgumentException('Invalid form value.');
            }
        }
        $data = array_map('trim', $_POST);
        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                throw new InvalidArgumentException('Please complete all required fields.');
            }
        }
        return $data;
    }

    protected function nonNegativeNumber($value) {
        if (!is_numeric($value) || !is_finite((float) $value) || (float) $value < 0) {
            throw new InvalidArgumentException('Price must be a non-negative number.');
        }
    }

    protected function wholeNumber($value, $minimum) {
        if (filter_var($value, FILTER_VALIDATE_INT) === false || (int) $value < $minimum) {
            throw new InvalidArgumentException('Enter a valid whole-number quantity.');
        }
    }

    protected function dateValue($value) {
        $date = DateTime::createFromFormat('!Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            throw new InvalidArgumentException('Enter a valid date.');
        }
    }
}
