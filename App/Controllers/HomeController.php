<?php
namespace App\Controllers;

use App\Models\BaseModel;

class HomeController {
    private $model;

    public function __construct() {
        $this->model = new BaseModel();
    }

    public function index() {
        $data = $this->model->getSampleData();  // Lấy dữ liệu mẫu (nếu có)
        require_once __DIR__ . '/../views/home/index.php';
    }
}
?>