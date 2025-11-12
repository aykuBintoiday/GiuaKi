<?php
include 'db_connect.php';
$id = $_GET['id'];

$result = $conn->query("SELECT * FROM Users WHERE admin_id = $id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Sửa thông tin Admin</title>
<style>
body {
  font-family: 'Segoe UI', Tahoma, sans-serif;
  background: linear-gradient(120deg, #d7e1ec, #f8f9fb);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  margin: 0;
}

.edit-box {
  background: #fff;
  padding: 35px 45px;
  border-radius: 15px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  width: 420px;
  text-align: center;
  animation: fadeIn 0.4s ease;
}

h2 {
  color: #007bff;
  margin-bottom: 25px;
  font-size: 22px;
}

form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

label {
  text-align: left;
  font-weight: 600;
  color: #444;
}

input[type="email"],
input[type="text"],
input[type="file"] {
  width: 100%;
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 15px;
  transition: all 0.3s ease;
}

input[type="email"]:focus,
input[type="text"]:focus {
  border-color: #007bff;
  box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
  outline: none;
}

.avatar-preview {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  margin: 10px auto 15px;
  box-shadow: 0 0 8px rgba(0,0,0,0.2);
  border: 3px solid #eaeaea;
}

.file-upload {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
}

.inputfile {
  width: 0.1px;
  height: 0.1px;
  opacity: 0;
  position: absolute;
  z-index: -1;
}

.file-upload label {
  background-color: #007bff;
  color: white;
  padding: 10px 16px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
  transition: background-color 0.3s, transform 0.1s;
}

.file-upload label:hover {
  background-color: #0056b3;
  transform: scale(1.03);
}

#file-name {
  font-size: 14px;
  color: #555;
  font-style: italic;
}

.btn-submit, .btn-back {
  width: 100%;
  padding: 10px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-size: 16px;
  transition: 0.3s;
}

.btn-submit {
  background-color: #28a745;
  color: white;
  font-weight: 600;
  margin-top: 10px;
}

.btn-submit:hover {
  background-color: #1e8d3d;
  transform: scale(1.02);
}

.btn-back {
  background-color: #6c757d;
  color: white;
  text-decoration: none;
  display: inline-block;
  text-align: center;
  padding: 10px;
  font-weight: 500;
}

.btn-back:hover {
  background-color: #555;
  transform: scale(1.02);
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>
<div class="edit-box">
  <h2>Chỉnh sửa thông tin Admin</h2>

  <form method="POST" enctype="multipart/form-data">
    <label>Email:</label>
    <input type="email" name="email" value="<?= $row['admin_email'] ?>" required>

    <label>Mật khẩu:</label>
    <input type="text" name="password" value="<?= $row['admin_password'] ?>" required>

    <label>Ảnh hiện tại:</label>
    <?php if (!empty($row['images'])): ?>
      <img src="uploads/<?= $row['images'] ?>" class="avatar-preview" alt="Avatar">
    <?php else: ?>
      <img src="uploads/default.png" class="avatar-preview" alt="Avatar mặc định">
    <?php endif; ?>

    <label>Chọn ảnh mới:</label>
    <div class="file-upload">
      <input type="file" name="image" id="file" class="inputfile" accept="image/*">
      <label for="file">📁 Chọn ảnh...</label>
      <span id="file-name">Chưa có tệp nào được chọn</span>
    </div>

    <button type="submit" name="update" class="btn-submit">💾 Lưu thay đổi</button>
    <a href="add_admin.php" class="btn-back">⬅ Quay lại trang chính</a>
  </form>
</div>

<script>
// Hiển thị tên file khi chọn ảnh mới
document.getElementById('file').addEventListener('change', function() {
  document.getElementById('file-name').textContent = this.files[0]?.name || 'Chưa có tệp nào được chọn';
});
</script>
</body>
</html>

<?php
if (isset($_POST['update'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $img = $row['images'];

    if (!empty($_FILES['image']['name'])) {
        $img = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $img);
    }

    $sql = "UPDATE Users 
            SET admin_email='$email', admin_password='$password', images='$img' 
            WHERE admin_id=$id";

    if ($conn->query($sql)) {
        echo "<script>
                alert('Cập nhật thành công!');
                window.location='add_admin.php';
              </script>";
    } else {
        echo "<script>alert('Lỗi: {$conn->error}');</script>";
    }
}
?>
