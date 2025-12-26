<?php
include '../config/db.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id']; // pastikan integer

    $stmt = $conn->prepare("DELETE FROM guru WHERE id_guru = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
?>
