<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAdmin();

if (isset($_GET['id'])) {
    $pla_id = $_GET['pla_id']; // รับมาเพื่อ redirect กลับถูกหน้า
    $stmt = $pdo->prepare("DELETE FROM plan_subjects WHERE pls_id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: manage_plan_subjects.php?pla_id=$pla_id");
} else {
    header("Location: manage_plans.php");
}
?>