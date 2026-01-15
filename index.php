<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db_connect.php";

if (!isset($conn) || $conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่ได้");
}

$result = $conn->query("SELECT * FROM users");
if (!$result) {
    die("Query Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายชื่อผู้ใช้งาน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3 class="mb-3">ข้อมูลผู้ใช้</h3>

<a href="form.php" class="btn btn-primary mb-3">เพิ่มข้อมูล</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>ชื่อ</th>
            <th>เพศ</th>
            <th>โทรศัพท์</th>
            <th>Email</th>
            <th>วันเกิด</th>
            <th>จัดการ</th>
        </tr>
    </thead>
    <tbody>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['sex']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= $row['birthday'] ?></td>
            <td>
                <a href="form.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>

            
                <button
                    class="btn btn-danger btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteModal"
                    data-id="<?= $row['id'] ?>"
                    data-name="<?= htmlspecialchars($row['name']) ?>"
                    data-phone="<?= htmlspecialchars($row['phone']) ?>"
                    data-email="<?= htmlspecialchars($row['email']) ?>"
                >
                    ลบ
                </button>
            </td>
        </tr>
    <?php endwhile; ?>

    </tbody>
</table>


<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">ยืนยันการลบข้อมูล</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>คุณต้องการลบข้อมูลนี้หรือไม่?</p>
        <ul>
            <li><b>ชื่อ:</b> <span id="mName"></span></li>
            <li><b>โทร:</b> <span id="mPhone"></span></li>
            <li><b>Email:</b> <span id="mEmail"></span></li>
        </ul>
      </div>

      <div class="modal-footer">
        <a href="#" id="confirmDelete" class="btn btn-danger">ยืนยันการลบ</a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
      </div>

    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const deleteModal = document.getElementById('deleteModal');

deleteModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;

    const id = button.getAttribute('data-id');
    const name = button.getAttribute('data-name');
    const phone = button.getAttribute('data-phone');
    const email = button.getAttribute('data-email');

    document.getElementById('mName').textContent = name;
    document.getElementById('mPhone').textContent = phone;
    document.getElementById('mEmail').textContent = email;

    document.getElementById('confirmDelete').href = 'delete.php?id=' + id;
});
</script>

</body>
</html>
