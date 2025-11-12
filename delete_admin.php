<?php
include 'db_connect.php';

$id = $_GET['id'];

$sql = "DELETE FROM Users WHERE admin_id = $id";

if ($conn->query($sql)) {
    echo "<script>
            alert('Đã xóa thành công!');
            window.location='add_admin.php';
          </script>";
} else {
    echo "<script>
            alert('Lỗi khi xóa: {$conn->error}');
            window.location='add_admin.php';
          </script>";
}
?>
