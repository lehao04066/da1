<?php
namespace App\Models;

use PDO;

class BaseModel {
    protected $pdo;

    public function __construct() {
        $this->pdo = \App\Config\Database::getInstance();
    }

    // Mẫu phương thức: Lấy dữ liệu từ bảng 'users' (tạo bảng test nếu cần)
    public function getSampleData() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users LIMIT 5");  // Giả sử có bảng users
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            // Nếu DB chưa sẵn sàng hoặc bảng không tồn tại, trả về mảng rỗng để view không lỗi
            return [];
        }
    }
}
?>