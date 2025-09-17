<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $model;

    public function __construct($dbConfig) {
        $this->model = new User($dbConfig);
    }

    public function listUsers() {
        $users = $this->model->getAllUsers();
        require __DIR__ . '/../views/user_view.php';
    }
}
