<?php
require_once 'config/db.php';
// ดึงข้อมูลกลุ่มเรียนและครูสำหรับ Dropdown ค้นหาด่วน
$classes = $pdo->query("SELECT * FROM class_groups ORDER BY cla_id ASC")->fetchAll();
$teachers = $pdo->query("SELECT * FROM teachers ORDER BY tea_fullname ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบบริการการศึกษา - วิทยาลัยอาชีวศึกษาเชียงราย</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Sarabun', 'sans-serif'], serif: ['Playfair Display', 'serif'] },
                    colors: { cvc: { blue: '#1e40af', sky: '#38bdf8', navy: '#0f172a', gold: '#d4af37' } }
                }
            }
        }
    </script>
    <style>
        body { background-color: #f8fafc; font-family: 'Sarabun', sans-serif; }
        .hero-bg {
            background-image: linear-gradient(to right bottom, rgba(30, 64, 175, 0.9), rgba(15, 23, 42, 0.9)), 
                              url('https://images.unsplash.com/photo-1562774053-701939374585?q=80&w=2586&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }
        .card-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }
        .card-glass:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="absolute top-0 w-full z-50 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="/smart_schedule/images/cvc_logo.png" class="w-12 h-12 object-contain drop-shadow-md">
                <div class="text-white leading-tight">
                    <h1 class="text-lg font-serif font-bold tracking-wide">CVC SmartSystem</h1>
                    <p class="text-[10px] text-blue-200 uppercase tracking-widest">Chiang Rai Vocational College</p>
                </div>
            </div>
            <a href="login.php" class="bg-white/10 hover:bg-white/20 text-white border border-white/30 px-6 py-2 rounded-full text-sm font-bold transition backdrop-blur-sm">
                เข้าสู่ระบบ <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>
        </div>
    </nav>

    <div class="hero-bg flex-grow flex flex-col items-center justify-center text-white px-4 relative overflow-hidden min-h-[600px]">
        <div class="absolute top-0 left-0 w-96 h-96 bg-blue-500 rounded-full blur-[120px] opacity-20 -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-cvc-gold rounded-full blur-[120px] opacity-20 translate-x-1/2 translate-y-1/2"></div>

        <div class="relative z-10 text-center max-w-4xl mx-auto mt-16">
            <div class="inline-block mb-4 px-4 py-1 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-xs font-bold uppercase tracking-widest backdrop-blur-md">
                Academic Service Platform
            </div>
            <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6 leading-tight text-transparent bg-clip-text bg-gradient-to-b from-white to-blue-200">
                ระบบบริหารจัดการ<br>ตารางเรียนออนไลน์
            </h1>
            <p class="text-lg text-blue-100/80 mb-12 font-light max-w-2xl mx-auto">
                ยกระดับการศึกษาด้วยเทคโนโลยีที่ทันสมัย สะดวก รวดเร็ว เชื่อมโยงข้อมูลตารางเรียนและตารางสอนสำหรับนักเรียนและบุคลากร
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-3xl mx-auto text-left">
                
                <div class="card-glass rounded-2xl p-1 relative group overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-cvc-blue"></div>
                    <div class="bg-white rounded-xl p-6 h-full flex flex-col">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 rounded-full bg-blue-50 text-cvc-blue flex items-center justify-center text-xl"><i class="fa-solid fa-user-graduate"></i></div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">สำหรับนักเรียน</h3>
                                <p class="text-xs text-slate-500">ตรวจสอบตารางเรียนรายกลุ่ม</p>
                            </div>
                        </div>
                        <form action="public_schedule.php" method="GET" class="mt-auto relative">
                            <input type="hidden" name="mode" value="class">
                            <select name="id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-cvc-blue outline-none cursor-pointer appearance-none text-slate-700 font-bold" onchange="this.form.submit()">
                                <option value="">-- ค้นหาตารางเรียนของคุณ --</option>
                                <?php foreach($classes as $c): ?>
                                    <option value="<?php echo $c['cla_id']; ?>"><?php echo $c['cla_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <i class="fa-solid fa-search absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                        </form>
                    </div>
                </div>

                <div class="card-glass rounded-2xl p-1 relative group overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-cvc-gold"></div>
                    <div class="bg-white rounded-xl p-6 h-full flex flex-col">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 rounded-full bg-yellow-50 text-cvc-gold flex items-center justify-center text-xl"><i class="fa-solid fa-chalkboard-user"></i></div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">สำหรับครูผู้สอน</h3>
                                <p class="text-xs text-slate-500">ตรวจสอบตารางสอนอาจารย์</p>
                            </div>
                        </div>
                        <form action="public_schedule.php" method="GET" class="mt-auto relative">
                            <input type="hidden" name="mode" value="teacher">
                            <select name="id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-cvc-gold outline-none cursor-pointer appearance-none text-slate-700 font-bold" onchange="this.form.submit()">
                                <option value="">-- ค้นหาชื่ออาจารย์ --</option>
                                <?php foreach($teachers as $t): ?>
                                    <option value="<?php echo $t['tea_id']; ?>"><?php echo $t['tea_fullname']; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <i class="fa-solid fa-search absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <footer class="bg-slate-900 text-slate-400 py-8 text-center text-xs relative z-10 border-t border-white/5">
        <div class="flex justify-center items-center gap-2 mb-2">
            <img src="/smart_schedule/images/cvc_logo.png" class="w-6 h-6 grayscale opacity-50">
            <span class="font-bold text-slate-300">วิทยาลัยอาชีวศึกษาเชียงราย</span>
        </div>
        <p>&copy; <?php echo date("Y"); ?> CVC Smart System. All rights reserved.</p>
    </footer>

</body>
</html>