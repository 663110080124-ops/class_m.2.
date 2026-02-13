<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บทเรียนมิติทุ่งหญ้า 3D - ม.2</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --sky: linear-gradient(180deg, #4facfe 0%, #00f2fe 100%);
            --grass: linear-gradient(to top, #1b5e20, #4caf50);
            --neon-border: linear-gradient(90deg, #ff00de, #00d2ff, #2ecc71, #ff00de);
            --neon-yellow: #fff200;
            --btn-grad: linear-gradient(45deg, #28a745, #2ecc71);
            --btn-hover-grad: linear-gradient(45deg, #00d2ff, #3a7bd5);
        }

        body {
            font-family: 'Kanit', sans-serif;
            margin: 0;
            overflow-x: hidden;
            background: var(--sky);
            min-height: 100vh;
        }

        /* --- Page Transition --- */
        .page-transition { animation: slideInUp 1s cubic-bezier(0.23, 1, 0.32, 1) both; }
        @keyframes slideInUp {
            0% { transform: translateY(50px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        /* --- ก้อนเมฆลอยแนว 3D --- */
        .cloud-3d {
            position: absolute; width: 120px; height: 40px; background: #fff; border-radius: 50px;
            box-shadow: 10px 10px 30px rgba(0,0,0,0.1); 
            animation: cloudFloat3D 12s infinite ease-in-out;
            z-index: 1;
            opacity: 0.9;
        }
        .cloud-3d::before, .cloud-3d::after { content: ''; position: absolute; background: #fff; border-radius: 50%; }
        .cloud-3d::before { width: 50px; height: 50px; top: -25px; left: 15px; }
        .cloud-3d::after { width: 70px; height: 70px; top: -35px; left: 40px; }
        
        @keyframes cloudFloat3D {
            0%, 100% { transform: translate(0, 0) scale(1) rotate(0deg); }
            33% { transform: translate(50px, -20px) scale(1.1) rotate(2deg); }
            66% { transform: translate(-30px, 10px) scale(0.95) rotate(-1deg); }
        }

        /* --- ต้นไม้ 3D --- */
        .tree-container { position: fixed; bottom: 13vh; z-index: 3; display: flex; flex-direction: column; align-items: center; }
        .foliage-3d {
            width: 0; height: 0; border-left: 50px solid transparent; border-right: 50px solid transparent;
            border-bottom: 100px solid #2e7d32; position: relative; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.3));
            animation: treeSway 4s infinite ease-in-out;
        }
        .foliage-3d::before { content: ''; position: absolute; top: 30px; left: -40px; border-left: 40px solid transparent; border-right: 40px solid transparent; border-bottom: 80px solid #1b5e20; }
        .trunk-3d { width: 20px; height: 40px; background: #5d4037; box-shadow: inset -5px 0 10px rgba(0,0,0,0.5); }
        .tree-shadow { width: 80px; height: 15px; background: rgba(0,0,0,0.2); border-radius: 50%; position: absolute; bottom: -10px; z-index: -1; filter: blur(5px); }
        @keyframes treeSway { 0%, 100% { transform: rotate(-2deg); } 50% { transform: rotate(2deg); } }

        /* --- กรอบไฟวิ่งรอบ Card วิดีโอ --- */
        .neon-wrapper {
            position: relative; padding: 5px; background: var(--neon-border); background-size: 300% 300%;
            border-radius: 30px; animation: neonFlow 4s linear infinite;
        }
        @keyframes neonFlow { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .content-card { background: rgba(255, 255, 255, 0.95); border-radius: 25px; overflow: hidden; height: 100%; transition: 0.3s; }

        /* --- ปุ่ม Hyper 3D พร้อมไฟวิ่งรอบปุ่ม --- */
        .btn-hyper {
            position: relative;
            display: inline-block;
            padding: 3px; /* พื้นที่สำหรับไฟวิ่ง */
            background: linear-gradient(90deg, #ff00de, #00d2ff, #ff00de);
            background-size: 200% 100%;
            border-radius: 30px;
            animation: neonFlow 2s linear infinite;
            text-decoration: none !important;
            transition: transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-bounce {
            position: relative;
            display: block;
            padding: 18px 45px;
            font-size: 1.4rem;
            font-weight: 600;
            color: white !important;
            background: var(--btn-grad);
            border-radius: 28px;
            box-shadow: 0 8px 0 #1e7e34;
            transition: all 0.3s ease;
            text-decoration: none !important;
            border: none;
            cursor: pointer;
        }

        /* ลูกเล่นเมื่อเมาส์มาใกล้ปุ่ม */
        .btn-hyper:hover {
            transform: scale(1.1) translateY(-5px);
        }

        .btn-hyper:hover .btn-bounce {
            background: var(--btn-hover-grad); /* เปลี่ยนสีเมื่อเมาส์ใกล้ */
            box-shadow: 0 10px 20px rgba(0, 210, 255, 0.5), 0 8px 0 #2a5298;
            text-shadow: 0 0 10px rgba(255,255,255,0.8);
        }

        .btn-hyper:active {
            transform: translateY(4px);
        }
        
        .btn-hyper:active .btn-bounce {
            box-shadow: 0 2px 0 #2a5298;
        }

        .glow-text {
            color: #fff; text-shadow: 0 0 10px rgba(255,255,255,0.8), 0 0 20px #00d2ff;
            transition: 0.3s;
        }

        /* --- สภาพแวดล้อม --- */
        .fence { position: fixed; bottom: 12vh; width: 100%; height: 40px; background-image: repeating-linear-gradient(90deg, #8B4513 0, #8B4513 25px, transparent 25px, transparent 55px); z-index: 2; border-top: 2px solid #5d4037; }
        .grass { position: fixed; bottom: 0; width: 100%; height: 13vh; background: var(--grass); z-index: 1; border-top: 5px solid #a5d6a7; }
    </style>
</head>
<body class="page-transition">

    <div class="cloud-3d" style="left:5%; top:10%;"></div>
    <div class="cloud-3d" style="right:15%; top:15%; animation-delay: -2s;"></div>
    <div class="cloud-3d" style="left:40%; top:5%; animation-delay: -5s;"></div>
    <div class="cloud-3d" style="right:45%; top:25%; animation-delay: -8s;"></div>

    <div class="tree-container" style="left: 4%;">
        <div class="foliage-3d"></div>
        <div class="trunk-3d"></div>
        <div class="tree-shadow"></div>
    </div>
    <div class="tree-container" style="right: 4%;">
        <div class="foliage-3d" style="border-bottom-color: #1b5e20;"></div>
        <div class="trunk-3d"></div>
        <div class="tree-shadow"></div>
    </div>

    <div class="container py-5" style="position: relative; z-index: 10;">
        <div class="text-center mb-5">
            <h1 class="glow-text display-4">🚀 โลกเทคโนโลยีแห่งอนาคต</h1>
            <p class="text-white h5">ยินดีต้อนรับเข้าสู่บทเรียนออนไลน์ เรื่อง คาดการณ์เทคโนโลยีในอนาคต</p>
        </div>

        <div class="row">
            <?php 
            $vids = [
                "บทที่ 1 : พื้นฐานเทคโนโลยี" => "EHQwUj5_RHA",
                "บทที่ 2 : นวัตกรรมเปลี่ยนโลก" => "51km4Rb8dcA",
                "บทที่ 3 : ปัญญาประดิษฐ์ AI" => "dufuWW2GEgo",
                "บทที่ 4 : โลกยุคดิจิทัล" => "LcFKXrIrlpM"
            ];

            foreach($vids as $title => $id): ?>
            <div class="col-md-6 mb-5">
                <div class="neon-wrapper">
                    <div class="content-card p-3 text-center">
                        <h5 class="mb-3" style="font-weight:600; color:#2c3e50;"><?= $title ?></h5>
                        <div class="embed-responsive embed-responsive-16by9" style="border-radius: 15px; overflow: hidden; border: 2px solid #ddd;">
                            <iframe class="embed-responsive-item" 
                                    src="https://www.youtube.com/embed/<?= $id ?>?rel=0&modestbranding=1" 
                                    allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5 mb-5">
            <a href="submit.php" class="btn-hyper">
                <span class="btn-bounce">
                    🌟 ไปหน้าส่งงาน / ทำกิจกรรม AI 🚀
                </span>
            </a>
        </div>
    </div>

    <div class="fence"></div>
    <div class="grass"></div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>