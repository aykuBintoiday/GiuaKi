<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Danh sách tài khoản Admin</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Email</th>
      <th>Ảnh</th>
      <th>Hành động</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM Users");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['admin_id']}</td>
                <td>{$row['admin_email']}</td>
                <td><img src='uploads/{$row['images']}' width='60'></td>
                <td>
                    <a href='edit_admin.php?id={$row['admin_id']}'>Sửa</a> |
                    <a href='delete_admin.php?id={$row['admin_id']}' onclick='return confirm(\"Xóa admin này?\")'>Xóa</a>
                </td>
              </tr>";
    }
    ?>
  </table>
  <a href="add_admin.php" class="btn-add">+ Thêm Admin</a>
</div>
</body>
</html>
