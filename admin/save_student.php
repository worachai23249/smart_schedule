<?php
//
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stu_id = $_POST['stu_id'] ?? null;
    $stu_fullname = trim($_POST['stu_fullname']);
    $cla_id = $_POST['cla_id'];
    $stu_gender = $_POST['stu_gender'];
    $stu_username = trim($_POST['stu_username']);
    $stu_password = $_POST['stu_password'];

    try {
        if ($stu_id) {
            // --- Update (แก้ไขข้อมูล) ---
            $sql = "UPDATE students SET stu_fullname=?, cla_id=?, stu_gender=?, stu_username=? WHERE stu_id=?";
            $params = [$stu_fullname, $cla_id, $stu_gender, $stu_username, $stu_id];
            
            // ถ้ามีการเปลี่ยนรหัสผ่าน
            if (!empty($stu_password)) {
                $hash = password_hash($stu_password, PASSWORD_DEFAULT);
                $sql = "UPDATE students SET stu_fullname=?, cla_id=?, stu_gender=?, stu_username=?, stu_password=? WHERE stu_id=?";
                $params = [$stu_fullname, $cla_id, $stu_gender, $stu_username, $hash, $stu_id];
            }
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            $_SESSION['success'] = "อัปเดตข้อมูลนักเรียนเรียบร้อยแล้ว";

        } else {
            // --- Insert (เพิ่มข้อมูลใหม่) ---
            // ตรวจสอบ username ซ้ำก่อน (Option เสริม)
            $chk = $pdo->prepare("SELECT COUNT(*) FROM students WHERE stu_username = ?");
            $chk->execute([$stu_username]);
            if($chk->fetchColumn() > 0){
                $_SESSION['error'] = "Username นี้ถูกใช้งานแล้ว";
                header("Location: manage_student_form.php");
                exit();
            }

            $hash = password_hash($stu_password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO students (stu_fullname, cla_id, stu_gender, stu_username, stu_password) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$stu_fullname, $cla_id, $stu_gender, $stu_username, $hash]);
            
            $_SESSION['success'] = "เพิ่มข้อมูลนักเรียนใหม่เรียบร้อยแล้ว";
        }

        // สำเร็จ -> กลับหน้ารายการ
        header("Location: manage_students.php");
        exit();

    } catch (PDOException $e) {
        // เกิด Error -> ส่งข้อความ error กลับไปแสดงผล
        $_SESSION['error'] = "ระบบเกิดข้อผิดพลาด: " . $e->getMessage();
        header("Location: manage_students.php");
        exit();
    }
} else {
    // ถ้าเข้าไฟล์นี้โดยตรง (ไม่ใช่ POST)
    header("Location: manage_students.php");
    exit();
}
?>