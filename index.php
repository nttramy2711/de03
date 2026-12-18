<?php
require __DIR__ . '/db.php';

// Chuc nang moi: them user
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(isset($_POST['name']) ? $_POST['name'] : '');
    if ($name !== '') {
        $stmt = mysqli_prepare($conn, 'INSERT INTO `user` (name) VALUES (?)');
        mysqli_stmt_bind_param($stmt, 's', $name);
        mysqli_stmt_execute($stmt);
    }
    header('Location: index.php');
    exit;
}

$users = mysqli_query($conn, 'SELECT id, name FROM `user` ORDER BY id');
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>de03 - xin chào</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; padding: 0 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>Danh sách user</h1>
    <form method="post">
        <input type="text" name="name" placeholder="Tên user" required>
        <button type="submit">Thêm</button>
    </form>
    <table>
        <tr><th>ID</th><th>Tên</th></tr>
        <?php while ($users && $u = mysqli_fetch_assoc($users)) { ?>
        <tr><td><?php echo (int)$u['id']; ?></td><td><?php echo e($u['name']); ?></td></tr>
        <?php } ?>
    </table>
    <p>Nguyễn Thị Trà My - DH52301182 - D23_TH05</p>
     <p>Đề số 4 - Thực hành phát triển phần mềm mã nguồn mở</p>
      <p>Đề số 4 - Ca học: Ca 2</p>
</body>
</html>
