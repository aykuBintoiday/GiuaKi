<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản Lý Nhân Sự</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
  Quản Lí Nhân Sự
</div>

<div class="container">
  <h2>Thêm tài khoản Admin</h2>
  <form method="POST" enctype="multipart/form-data" class="add-form">
    <label>Email:</label>
    <input type="email" name="email" placeholder="Nhập email..." required>

    <label>Mật khẩu:</label>
    <input type="password" name="password" placeholder="Nhập mật khẩu..." required>

    <label>Ảnh đại diện:</label>
    <div class="file-upload">
      <input type="file" name="image" id="file" class="inputfile" accept="image/*">
      <label for="file">📁 Chọn ảnh...</label>
      <span id="file-name">Chưa có tệp nào được chọn</span>
    </div>

    <button type="submit" name="submit" class="btn-submit">➕ Thêm Admin</button>
  </form>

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
        $imgPath = !empty($row['images']) ? "uploads/" . $row['images'] : "uploads/default.png";
        echo "<tr>
                <td>{$row['admin_id']}</td>
                <td>{$row['admin_email']}</td>
                <td><img src='$imgPath' alt='Ảnh' class='avatar'></td>
                <td>
                    <a href='edit_admin.php?id={$row['admin_id']}' class='btn-edit'>Sửa</a>
                    <a href='delete_admin.php?id={$row['admin_id']}' onclick='return confirm(\"Xóa admin này?\")' class='btn-delete'>Xóa</a>
                </td>
              </tr>";
    }
    ?>
  </table>
</div>

<script>
document.getElementById('file').addEventListener('change', function() {
  document.getElementById('file-name').textContent = this.files[0]?.name || 'Chưa có tệp nào được chọn';
});
</script>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $img = $_FILES['image']['name'];

    if (!empty($img)) {
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $img);
    }

    $sql = "INSERT INTO Users (admin_email, admin_password, images)
            VALUES ('$email', '$password', '$img')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Thêm thành công!');window.location='add_admin.php';</script>";
    } else {
        echo "<script>alert('Lỗi: {$conn->error}');</script>";
    }
}
?>
