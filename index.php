<?php session_start(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียนเข้าสู่ห้องเรียนอวกาศ 3D</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { 
            --sky: linear-gradient(180deg, #4facfe 0%, #00f2fe 100%); 
            --neon-blue: #00d2ff; 
            --neon-pink: #ff00de;
            --btn-green: #2ecc71; 
            --btn-blue: #00d2ff; 
        }
        body, html { height: 100%; margin: 0; font-family: 'Kanit', sans-serif; overflow: hidden; }
        .meadow-theme { background: var(--sky); height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; }

        /* --- เพิ่มไฟวิ่งรอบ Card --- */
        .neon-border-box {
            position: relative;
            padding: 6px; /* ความหนาของเส้นไฟวิ่งรอบกรอบ */
            border-radius: 46px;
            background: linear-gradient(90deg, var(--neon-blue), var(--neon-pink), var(--neon-blue));
            background-size: 200% 200%;
            animation: borderFlow 3s linear infinite;
            box-shadow: 0 0 30px rgba(0, 210, 255, 0.4);
            z-index: 10;
        }
        @keyframes borderFlow {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }

        .custom-card { 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(15px); 
            border-radius: 40px; 
            padding: 30px 40px; 
            position: relative; 
            max-width: 480px; 
            width: 100%; 
            animation: zoomIn 0.8s cubic-bezier(0.23, 1, 0.32, 1); 
        }

        /* --- ปุ่มพร้อมไฟวิ่งรอบปุ่มแบบ Conic --- */
        .btn-wrapper { 
            position: relative; 
            padding: 4px; 
            border-radius: 22px; 
            overflow: hidden; 
            display: inline-block; 
            width: 100%; 
            z-index: 1; 
            margin-top: 10px; 
            transition: 0.3s cubic-bezier(0.68, -0.6, 0.32, 1.6); /* เด้งดึ๋ง */
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .btn-wrapper::before { 
            content: ''; 
            position: absolute; 
            top: -50%; left: -50%; 
            width: 200%; height: 200%; 
            background: conic-gradient(transparent, transparent, transparent, #fff); 
            animation: rotateNeon 2s linear infinite; 
            z-index: -1; 
        }
        @keyframes rotateNeon { 100% { transform: rotate(360deg); } }

        .btn-3d-neon { 
            border: none; 
            border-radius: 18px; 
            padding: 12px; 
            font-weight: 600; 
            font-size: 1.2rem; 
            background: var(--btn-green); 
            color: white; 
            width: 100%; 
            box-shadow: 0 6px 0 #27ae60; 
            transition: 0.2s; 
            outline: none !important; 
        }
        .btn-wrapper:hover { transform: translateY(-5px) scale(1.02); }
        .btn-wrapper:hover .btn-3d-neon { background: var(--btn-blue); box-shadow: 0 6px 0 #0097a7; }
        .btn-wrapper:active { transform: scale(0.92); }
        .btn-wrapper:active .btn-3d-neon { box-shadow: 0 0 0 #0097a7; transform: translateY(4px); }

        /* --- องค์ประกอบตกแต่งอื่นคงเดิม --- */
        .cloud-group { position: absolute; width: 150px; height: 50px; animation: floatHorizontally 30s infinite linear; z-index: 1; }
        .cloud-part { position: absolute; background: #fff; border-radius: 50%; }
        .c1 { width: 80px; height: 80px; top: -40px; left: 10px; }
        .c2 { width: 100px; height: 100px; top: -60px; left: 40px; }
        .c3 { width: 70px; height: 70px; top: -35px; left: 90px; }
        .cloud-base { width: 150px; height: 40px; background: #fff; border-radius: 40px; position: absolute; bottom: 0; }
        @keyframes floatHorizontally { from { left: -200px; } to { left: 110%; } }
        
        .tree-container { position: fixed; bottom: 10vh; z-index: 2; display: flex; flex-direction: column; align-items: center; }
        .trunk { width: 40px; height: 180px; background: #5d4037; border-radius: 5px; z-index: 1; }
        .foliage-wrap { position: absolute; bottom: 120px; width: 220px; height: 250px; display: flex; justify-content: center; align-items: flex-end; animation: treeSway 6s infinite ease-in-out; z-index: 5; }
        .leaf-blob { position: absolute; background: #2e7d32; border-radius: 50%; box-shadow: inset -10px -10px 30px rgba(0,0,0,0.4); }
        .b1 { width: 200px; height: 130px; bottom: 0; background: #1b5e20; }
        .b2 { width: 170px; height: 140px; bottom: 50px; background: #2e7d32; }
        .b3 { width: 120px; height: 110px; bottom: 120px; background: #4caf50; }
        @keyframes treeSway { 0%, 100% { transform: rotate(-1deg); } 50% { transform: rotate(2deg); } }

        .pet-3d { position: fixed; bottom: 15vh; z-index: 6; font-size: 150px; filter: drop-shadow(0 20px 30px rgba(0,0,0,0.3)); }
        .dog { left: 10%; animation: petBounce 3s infinite alternate ease-in-out; }
        .cat { right: 10%; animation: petBounce 3s infinite alternate-reverse ease-in-out; }
        @keyframes petBounce { from { transform: translateY(0); } to { transform: translateY(-30px); } }
        
        .robot { font-size: 80px; margin-bottom: 5px; animation: robotMove 2s infinite alternate; }
        @keyframes robotMove { from { transform: rotate(-5deg); } to { transform: rotate(5deg) translateY(-10px); } }
        
        .grass { position: fixed; bottom: 0; width: 100%; height: 13vh; background: linear-gradient(to top, #1b5e20, #4caf50); z-index: 1; border-top: 4px solid #a5d6a7; }
        .fence { position: fixed; bottom: 12vh; width: 100%; height: 40px; background-image: repeating-linear-gradient(90deg, #8B4513 0, #8B4513 25px, transparent 25px, transparent 55px); z-index: 3; }
        .form-control { border-radius: 12px; border: 2px solid #eee; transition: 0.3s; }
        .form-control:focus { border-color: var(--neon-blue); box-shadow: 0 0 10px rgba(0, 210, 255, 0.2); }
        @keyframes zoomIn { 0% { transform: scale(0.8); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
    </style>
</head>
<body class="meadow-theme">

    <div class="cloud-group" style="top:10%; left: 5%;">
        <div class="cloud-part c1"></div><div class="cloud-part c2"></div><div class="cloud-part c3"></div><div class="cloud-base"></div>
    </div>

    <div class="tree-container" style="left: 2%;">
        <div class="foliage-wrap">
            <div class="leaf-blob b1"></div><div class="leaf-blob b2"></div><div class="leaf-blob b3"></div>
        </div>
        <div class="trunk"></div>
    </div>
    
    <div class="tree-container" style="right: 2%;">
        <div class="foliage-wrap">
            <div class="leaf-blob b1"></div><div class="leaf-blob b2"></div><div class="leaf-blob b3"></div>
        </div>
        <div class="trunk"></div>
    </div>

    <div class="pet-3d dog">🐶</div>
    <div class="pet-3d cat">🐱</div>

    <div class="neon-border-box">
        <div class="custom-card text-center">
            <div class="robot">🤖</div>
            <h3 style="font-weight:600; color:#333; font-size: 1.5rem;">ระบบลงทะเบียนห้องเรียนอนาคต</h3>
            
            <form action="database_regis/insert.php" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-2 text-left">
                        <label class="small font-weight-bold">รหัสนักเรียน</label>
                        <input type="text" name="student_id" class="form-control shadow-sm" placeholder="64XXX" required>
                    </div>
                    <div class="col-md-6 mb-2 text-left">
                        <label class="small font-weight-bold">ชื่อ-นามสกุล</label>
                        <input type="text" name="full_name" class="form-control shadow-sm" placeholder="ระบุชื่อจริง" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-2 text-left">
                        <label class="small font-weight-bold">เลขที่</label>
                        <input type="number" name="student_no" class="form-control shadow-sm" required>
                    </div>
                    <div class="col-md-8 mb-2 text-left">
                        <label class="small font-weight-bold">ห้องเรียน</label>
                        <select name="class_room" class="form-control shadow-sm">
                            <?php for($i=1;$i<=20;$i++) echo "<option value='ม.2/$i'>ม.2/$i</option>"; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-2 text-left">
                    <label class="small font-weight-bold">อีเมล (E-mail)</label>
                    <input type="email" name="email" class="form-control shadow-sm" placeholder="student@example.com" required>
                </div>

                <div class="mb-3 text-left">
                    <label class="small font-weight-bold">เบอร์โทรศัพท์ (Phone)</label>
                    <input type="tel" name="phone" class="form-control shadow-sm" placeholder="08X-XXX-XXXX" required>
                </div>
                
                <div class="btn-wrapper">
                    <button type="submit" name="register" class="btn-3d-neon">ลงทะเบียนเรียนกันเลย! 🚀</button>
                </div>
            </form>
        </div>
    </div>

    <div class="fence"></div>
    <div class="grass"></div>

</body>
</html>