<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pla_id = $_POST['pla_id'] ?? null;
    $pla_code = trim($_POST['pla_code']);
    $pla_name = trim($_POST['pla_name']);
    $cla_id = empty($_POST['cla_id']) ? null : $_POST['cla_id'];
    
    // รับค่าปีการศึกษาและภาคเรียน
    $pla_start_year = $_POST['pla_start_year']; 
    $pla_semester = $_POST['pla_semester'];     

    try {
        if ($pla_id) {
            // Update (แก้ไขแผนเดิม)
            $sql = "UPDATE study_plans SET pla_code=?, pla_name=?, cla_id=?, pla_start_year=?, pla_semester=? WHERE pla_id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$pla_code, $pla_name, $cla_id, $pla_start_year, $pla_semester, $pla_id]);
        } else {
            // Insert (สร้างแผนใหม่)
            $sql = "INSERT INTO study_plans (pla_code, pla_name, cla_id, pla_start_year, pla_semester) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$pla_code, $pla_name, $cla_id, $pla_start_year, $pla_semester]);
        }
        
        // บันทึกเสร็จแล้วกลับไปหน้ารายการ
        header("Location: manage_plans.php");
        exit();

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>