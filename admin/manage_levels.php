<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAdmin();

// 1. Logic การลบข้อมูล
if (isset($_GET['delete'])) {
    try {
        $pdo->prepare("DELETE FROM levels WHERE lev_id = ?")->execute([$_GET['delete']]);
        header("Location: manage_levels.php"); 
        exit();
    } catch (Exception $e) {
        // ดักจับ Error กรณีข้อมูลถูกใช้อยู่ (Foreign Key Constraint)
        echo "<script>alert('ไม่สามารถลบข้อมูลได้ เนื่องจากมีการใช้งานระดับชั้นนี้ในระบบแล้ว'); window.location='manage_levels.php';</script>"; 
        exit();
    }
}

// 2. Logic การดึงข้อมูลเพื่อแก้ไข
$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM levels WHERE lev_id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch();
}

// 3. Logic การบันทึกข้อมูล (เพิ่ม/แก้ไข)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['lev_id'] ?? null;
    $code = trim($_POST['lev_code']);
    $name = trim($_POST['lev_name']);

    if ($id) {
        // Update
        $stmt = $pdo->prepare("UPDATE levels SET lev_code=?, lev_name=? WHERE lev_id=?");
        $stmt->execute([$code, $name, $id]);
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO levels (lev_code, lev_name) VALUES (?, ?)");
        $stmt->execute([$code, $name]);
    }
    header("Location: manage_levels.php"); 
    exit();
}

// 4. ดึงข้อมูลทั้งหมดมาแสดง
$levels = $pdo->query("SELECT * FROM levels ORDER BY lev_code ASC")->fetchAll();

require_once '../includes/header.php';
?>

<div class="max-w-6xl mx-auto pb-12">
    
    <div class="mb-8">
        <a href="dashboard.php" class="inline-flex items-center text-slate-400 hover:text-cvc-blue transition text-xs font-bold uppercase tracking-wider mb-2">
            <i class="fa-solid fa-arrow-left mr-2"></i> Dashboard
        </a>
        <h1 class="text-3xl font-serif font-bold text-slate-800">
            ข้อมูลระดับการศึกษา <span class="text-slate-400 text-lg font-sans font-normal">(Education Levels)</span>
        </h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <div class="lg:col-span-1">    
            <div class="card-premium p-6 sticky top-24 border-t-4 border-t-cyan-500">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-bold text-lg text-slate-700 flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-cyan-50 text-cyan-600 flex items-center justify-center">
                            <i class="fa-solid <?php echo $edit_data ? 'fa-pen-to-square' : 'fa-plus'; ?>"></i>
                        </div>
                        <?php echo $edit_data ? 'แก้ไขข้อมูล' : 'เพิ่มระดับชั้น'; ?>
                    </h2>
                    <?php if($edit_data): ?>
                        <a href="manage_levels.php" class="text-xs text-slate-400 hover:text-red-500 transition"><i class="fa-solid fa-xmark"></i> ยกเลิก</a>
                    <?php endif; ?>
                </div>
                
                <form method="POST" class="space-y-5">
                    <?php if($edit_data): ?>
                        <input type="hidden" name="lev_id" value="<?php echo $edit_data['lev_id']; ?>">
                    <?php endif; ?>
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1 ml-1 uppercase">รหัสระดับชั้น <span class="text-red-500">*</span></label>
                        <input type="text" name="lev_code" required 
                               value="<?php echo $edit_data['lev_code'] ?? ''; ?>" 
                               class="w-full font-mono font-bold text-slate-700 tracking-wider bg-slate-50 border-slate-200 focus:bg-white transition"
                               placeholder="เช่น 01, 02">
                        <p class="text-[10px] text-slate-400 mt-1 ml-1">ใช้สำหรับสร้างรหัสกลุ่มเรียนอัตโนมัติ</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1 ml-1 uppercase">ชื่อระดับชั้น <span class="text-red-500">*</span></label>
                        <input type="text" name="lev_name" required 
                               value="<?php echo $edit_data['lev_name'] ?? ''; ?>" 
                               class="w-full bg-slate-50 border-slate-200 focus:bg-white transition"
                               placeholder="เช่น ปวช., ปวส.">
                    </div>
                    
                    <div class="pt-2">
                        <button type="submit" class="btn-cvc w-full justify-center shadow-md">
                            <i class="fa-solid fa-save mr-2"></i> บันทึกข้อมูล
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="card-premium overflow-hidden border-0 shadow-lg">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-50 to-white border-b border-slate-200">
                                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase w-24 text-center">รหัส</th>
                                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">ชื่อระดับชั้น</th>
                                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase text-center w-28">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <?php if(count($levels) > 0): ?>
                                <?php foreach($levels as $row): ?>
                                <tr class="hover:bg-cyan-50/30 transition duration-150 group <?php echo ($edit_data && $edit_data['lev_id'] == $row['lev_id']) ? 'bg-cyan-50 ring-2 ring-inset ring-cyan-100' : ''; ?>">
                                    
                                    <td class="px-6 py-4 text-center align-middle">
                                        <span class="font-mono font-bold text-cyan-600 bg-cyan-50 px-2 py-1 rounded border border-cyan-100 shadow-sm">
                                            <?php echo $row['lev_code']; ?>
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4 align-middle">
                                        <span class="font-bold text-slate-700 text-base">
                                            <?php echo htmlspecialchars($row['lev_name']); ?>
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4 text-center align-middle">
                                        <div class="flex justify-center gap-2 opacity-80 group-hover:opacity-100 transition">
                                            <a href="?edit=<?php echo $row['lev_id']; ?>" 
                                               class="w-8 h-8 rounded-lg border border-slate-200 text-amber-500 hover:bg-amber-50 hover:border-amber-200 flex items-center justify-center transition shadow-sm"
                                               title="แก้ไข">
                                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                                            </a>
                                            <a href="?delete=<?php echo $row['lev_id']; ?>" 
                                               onclick="return confirm('ยืนยันการลบข้อมูล?');" 
                                               class="w-8 h-8 rounded-lg border border-slate-200 text-red-500 hover:bg-red-50 hover:border-red-200 flex items-center justify-center transition shadow-sm"
                                               title="ลบ">
                                                <i class="fa-solid fa-trash-can text-xs"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-slate-400 font-light border-dashed border-2 border-slate-100 m-4 rounded-xl">
                                        <i class="fa-solid fa-layer-group text-3xl mb-2 opacity-50"></i>
                                        <p>ยังไม่มีข้อมูลระดับชั้น</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-4 flex gap-4 text-xs text-slate-400">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>รหัสระดับชั้นจะถูกนำไปใช้เป็น 2 หลักที่ 3-4 ของรหัสกลุ่มเรียน (เช่น 68<strong>01</strong>...)</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>