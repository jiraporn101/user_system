<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: index.php");
    } else {
        echo "ไม่สามารถลบข้อมูลได้: " . $conn->error;
    }
    $stmt->close();
}

$conn->close();
?>