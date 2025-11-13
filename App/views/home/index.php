<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Base MVC</title>
    <style> body { font-family: Arial; } </style>
</head>
<body>
    <h1>Hello MVC Base!</h1>
    <p>Đây là trang chủ. Dữ liệu mẫu từ DB:</p>
    <ul>
        <?php foreach ($data as $item): ?>
            <li><?= htmlspecialchars($item['name'] ?? 'No data') ?></li>  <!-- Giả sử cột 'name' -->
        <?php endforeach; ?>
    </ul>
    <p>Mở rộng bằng cách thêm Controller/Model/View mới.</p>
</body>
</html>