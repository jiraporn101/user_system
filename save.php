<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $sex = $_POST['sex'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $birthday = $_POST['birthday'];

    if (empty($id)) {
        // เพิ่มข้อมูลใหม่ (INSERT)
        $stmt = $conn->prepare("INSERT INTO users (name, sex, phone, email, birthday) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $sex, $phone, $email, $birthday);
    } else {
        // แก้ไขข้อมูลเดิม (UPDATE)
        $stmt = $conn->prepare("UPDATE users SET name=?, sex=?, phone=?, email=?, birthday=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $sex, $phone, $email, $birthday, $id);
    }

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }

    $stmt->close();
}
$conn->close();
?>