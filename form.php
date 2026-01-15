<?php
include 'db_connect.php';

$id = $name = $sex = $phone = $email = $birthday = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // ปลอดภัยกว่าด้วย Prepared Statement
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $name = $row['name'];
        $sex = $row['sex'];
        $phone = $row['phone'];
        $email = $row['email'];
        $birthday = $row['birthday'];
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แบบฟอร์มข้อมูล</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h3><?= $id ? "แก้ไขข้อมูล (ID: $id)" : "เพิ่มข้อมูลใหม่" ?></h3>

    <form method="post" action="save.php">
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="mb-3">
            <label class="form-label">ชื่อ-นามสกุล</label>
            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($name) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">เพศ</label>
            <select name="sex" class="form-select" required>
                <option value="">--เลือก--</option>
                <option value="ชาย" <?= $sex=="ชาย"?"selected":"" ?>>ชาย</option>
                <option value="หญิง" <?= $sex=="หญิง"?"selected":"" ?>>หญิง</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">เบอร์โทรศัพท์</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">อีเมล</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">วันเกิด</label>
            <input type="date" name="birthday" class="form-control" value="<?= $birthday ?>">
        </div>

        <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
        <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
    </form>

</body>
</html>