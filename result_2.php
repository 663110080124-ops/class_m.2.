<?php
session_start(); 
include('database_regis/connect.php'); 

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM tb_regist WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_array($result);

$score = $row['score']; 
$full_name = $row['full_name']; 
$total = 20;
$passing_score = 14; 
$is_passed = ($score >= $passing_score);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการทดสอบ - มิติทุ่งหญ้า 3D</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --sky-pass: linear-gradient(180deg, #134e5e 0%, #71b280 100%);
            --sky-fail: linear-gradient(180deg, #8e0e00 0%, #1f1c18 100%);
            --grass: linear-gradient(to top, #1b5e20, #4caf50);
            --pass-color: #2ecc71;
            --fail-color: #ff4757;
        }
        body { font-family: 'Kanit', sans-serif; margin: 0; min-height: 100vh; overflow: hidden; display: flex; align-items: center; justify-content: center; }
        .bg-pass { background: var(--sky-pass); }
        .bg-fail { background: var(--sky-fail); }
        
        /* --- Fireworks --- */
        .firework { position: absolute; width: 5px; height: 5px; border-radius: 50%; box-shadow: 0 0 #fff, 0 0 #fff, 0 0 #fff; animation: fireworks 2s infinite; z-index: 0; }
        @keyframes fireworks { 0% { transform: translateY(100vh); opacity: 1; } 100% { transform: translateY(-50vh); box-shadow: -100px -100px 0 5px #ff0, 100px -100px 0 5px #f0f, 100px 100px 0 5px #0ff, -100px 100px 0 5px #0f0; opacity: 0; } }

        /* --- Card --- */
        .result-card { background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(15px); border-radius: 50px; border: 8px solid #fff; padding: 50px 30px; box-shadow: 0 40px 80px rgba(0,0,0,0.4); position: relative; z-index: 10; text-align: center; max-width: 580px; width: 90%; animation: zoomIn 0.8s cubic-bezier(0.34, 1.56, 0.64, 1); }
        @keyframes zoomIn { from { opacity: 0; transform: scale(0.5); } to { opacity: 1; transform: scale(1); } }

        .symbol-3d { font-size: 110px; margin-bottom: 15px; display: inline-block; filter: drop-shadow(0 15px 25px rgba(0,0,0,0.2)); animation: bounce3d 2.5s infinite ease-in-out; }
        @keyframes bounce3d { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }

        /* --- อัปเกรดปุ่มไฟวิ่ง 4 ทิศทาง --- */
        .btn-neon { 
            position: relative; padding: 15px 30px; font-size: 1.1rem; font-weight: 600; color: white !important; 
            text-decoration: none !important; transition: 0.5s; letter-spacing: 1px; border-radius: 15px; 
            overflow: hidden; display: inline-block; border: none; background: #222; margin: 10px 5px; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }
        .btn-neon:hover { background: var(--clr); color: #fff; box-shadow: 0 0 35px var(--clr); }
        
        .btn-neon span { position: absolute; display: block; }
        /* เส้นบน */
        .btn-neon span:nth-child(1) { top: 0; left: -100%; width: 100%; height: 4px; background: linear-gradient(90deg, transparent, #fff); animation: run1 1.5s linear infinite; }
        @keyframes run1 { 0% { left: -100%; } 50%, 100% { left: 100%; } }
        /* เส้นขวา */
        .btn-neon span:nth-child(2) { top: -100%; right: 0; width: 4px; height: 100%; background: linear-gradient(180deg, transparent, #fff); animation: run2 1.5s linear infinite; animation-delay: 0.75s; }
        @keyframes run2 { 0% { top: -100%; } 50%, 100% { top: 100%; } }
        /* เส้นล่าง */
        .btn-neon span:nth-child(3) { bottom: 0; right: -100%; width: 100%; height: 4px; background: linear-gradient(270deg, transparent, #fff); animation: run3 1.5s linear infinite; }
        @keyframes run3 { 0% { right: -100%; } 50%, 100% { right: 100%; } }
        /* เส้นซ้าย */
        .btn-neon span:nth-child(4) { bottom: -100%; left: 0; width: 4px; height: 100%; background: linear-gradient(360deg, transparent, #fff); animation: run4 1.5s linear infinite; animation-delay: 0.75s; }
        @keyframes run4 { 0% { bottom: -100%; } 50%, 100% { bottom: 100%; } }

        .fence { position: fixed; bottom: 12vh; width: 100%; height: 40px; background-image: repeating-linear-gradient(90deg, #8B4513 0, #8B4513 25px, transparent 25px, transparent 55px); z-index: 2; }
        .grass { position: fixed; bottom: 0; width: 100%; height: 13vh; background: var(--grass); z-index: 1; border-top: 6px solid #a5d6a7; }
    </style>
</head>

<body class="<?= $is_passed ? 'bg-pass' : 'bg-fail' ?>">

    <?php if($is_passed): ?>
        <div class="firework" style="left: 15%; animation-delay: 0s;"></div>
        <div class="firework" style="left: 50%; animation-delay: 0.4s;"></div>
        <div class="firework" style="left: 85%; animation-delay: 0.8s;"></div>
    <?php endif; ?>

    <div class="result-card shadow">
        <h4 class="text-muted">ผู้เข้าสอบ: <?= htmlspecialchars($full_name) ?></h4>

        <?php if($is_passed): ?>
            <div class="symbol-3d">✅</div>
            <h1 style="color: var(--pass-color); font-weight: 800; font-size: 3rem;">ยินดีด้วย! คุณสอบผ่าน</h1>
            <p class="h4 text-muted mb-4">ทำคะแนนได้เยี่ยมมาก: <b><?= $score ?></b> / <?= $total ?></p>
            
            <a href="index.php" class="btn-neon" style="--clr: #2ecc71;">
                <span></span><span></span><span></span><span></span>
                🚀 FINISH (เสร็จสิ้น)
            </a>

        <?php else: ?>
            <div class="symbol-3d">✖️</div>
            <h1 style="color: var(--fail-color); font-weight: 800; font-size: 2.5rem;">พยายามอีกครั้งนะ!</h1>
            <p class="h4 text-muted mb-2">คุณได้คะแนน <b><?= $score ?></b> / <?= $total ?></p>
            <p class="text-danger mb-4" style="font-weight: 600;">(คะแนนยังไม่ถึง 70% ต้องได้ 14 ข้อขึ้นไป)</p>
            
            <div class="d-flex flex-column flex-md-row justify-content-center">
                <a href="learning.php" class="btn-neon" style="--clr: #3498db;">
                    <span></span><span></span><span></span><span></span>
                    📚 ทบทวนบทเรียน
                </a>

                <a href="test.php" class="btn-neon" style="--clr: #f39c12;">
                    <span></span><span></span><span></span><span></span>
                    🔄 ทำแบบทดสอบใหม่
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="fence"></div>
    <div class="grass"></div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>