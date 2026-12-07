<?php
require '../header.php';
require '../config/db.php';

// نرفض أي طلب غير POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: list.php?msg=notfound");
    exit;
}

$id = isset($_POST["id"]) && is_string($_POST["id"]) ? trim($_POST["id"]) : "";
if ($id === "" || !ctype_digit($id)) {
    header("Location: list.php?msg=notfound");
    exit;
}
$id = (int)$id;

try {
    $stmt = $pdo->prepare("DELETE FROM registrations WHERE id = :id");
    $stmt->execute([":id" => $id]);

    if ($stmt->rowCount() === 0) {
        header("Location: list.php?msg=notfound");
    } else {
        header("Location: list.php?msg=deleted");
    }
    exit;
} catch (PDOException $e) {
    error_log('Delete failed: ' . $e->getMessage());
    header("Location: list.php?msg=notfound");
    exit;
}