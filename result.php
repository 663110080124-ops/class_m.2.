<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียนเรียบร้อย - 3D Meadow</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --sky: linear-gradient(180deg, #4facfe 0%, #00f2fe 100%);
            --grass: linear-gradient(to top, #1b5e20, #4caf50);
            --success-green: #28a745;
        }

        body {
            font-family: 'Kanit', sans-serif;
            margin: 0;
            overflow: hidden;
            background: var(--sky);
            min-height: 100vh;
        }

        /* การปรากฏของหน้าจอแบบนุ่มนวล */
        .page-transition {
            animation: fadeInBody 1.5s ease-out forwards;
        }
        @keyframes fadeInBody {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* --- ใหม่: แอนิเมชันเครื่องหมายถูกสีเขียวแบบสมูท --- */
        .success-checkmark {
            width: 100px; height: 100px; margin: 0 auto 30px;
            display: block;
        }
        .check-icon {
            width: 100px; height: 100px; position: relative;
            border-radius: 50%; box-sizing: content-box; border: 4px solid var(--success-green);
        }
        .check-icon::after {
            content: ''; position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            width: 50px; height: 25px;
            border-left: 6px solid var(--success-green); border-bottom: 6px solid var(--success-green);
            animation: checkDraw 0.8s 0.5s cubic-bezier(.65,0,.45,1) both;
        }
        @keyframes checkDraw {
            0% { width: 0; height: 0; opacity: 0; }
            50% { width: 0; height: 25px; opacity: 1; }
            100% { width: 50px; height: 25px; opacity: 1; }
        }

        /* แสงรัศมีรอบวงกลม */
        .circle-glow {
            position: absolute; width: 100px; height: 100px;
            background: rgba(40, 167, 69, 0.2);
            border-radius: 50%; z-index: -1;
            animation: pulseGlow 2s infinite;
        }
        @keyframes pulseGlow {
            0% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(1.6); opacity: 0; }
        }

        /* ก้อนเมฆ 3D */
        .cloud-3d {
            position: absolute; width: 130px; height: 45px; background: #fff; border-radius: 50px;
            box-shadow: 10px 10px 25px rgba(0,0,0,0.1); animation: floatCloud 12s infinite ease-in-out;
        }
        .cloud-3d::after {
            content: ''; position: absolute; width: 80px; height: 80px; top: -40px; left: 30px;
            background: #fff; border-radius: 50%;
        }
        @keyframes floatCloud { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(60px, -25px); } }

        /* Card ดีไซน์ใหม่ มินิมอลสมูท */
        .custom-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 40px; border: none; padding: 50px;
            box-shadow: 0 40px 80px rgba(0,0,0,0.1);
            transform: translateY(30px); opacity: 0;
            animation: cardUp 1s 0.3s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
        }
        @keyframes cardUp { to { transform: translateY(0); opacity: 1; } }

        .btn-start {
            background: #007bff; color: white; border: none;
            border-radius: 50px; padding: 18px 45px; font-size: 1.3rem; font-weight: 600;
            box-shadow: 0 15px 35px rgba(0, 123, 255, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none; display: inline-block;
        }
        .btn-start:hover {
            transform: scale(1.08) translateY(-5px);
            box-shadow: 0 20px 45px rgba(0, 123, 255, 0.5);
            color: white; text-decoration: none;
        }

        /* พื้นหลังทุ่งหญ้า */
        .fence { position: fixed; bottom: 12vh; width: 100%; height: 40px; background-image: repeating-linear-gradient(90deg, #8B4513 0, #8B4513 25px, transparent 25px, transparent 55px); z-index: 2; }
        .grass { position: fixed; bottom: 0; width: 100%; height: 13vh; background: var(--grass); z-index: 1; border-top: 5px solid #a5d6a7; }
    </style>
</head>
<body class="page-transition">

    <div class="cloud-3d" style="left:10%; top:15%;"></div>
    <div class="cloud-3d" style="right:15%; top:20%; animation-delay: 3s;"></div>

    <div class="container d-flex align-items-center justify-content-center" style="min-height: 85vh;">
        <div class="custom-card text-center">
            
            <div class="success-checkmark">
                <div class="circle-glow"></div>
                <div class="check-icon"></div>
            </div>

            <h1 class="font-weight-bold mb-2" style="color: #2c3e50;">ลงทะเบียนสำเร็จ!</h1>
            <p class="text-muted mb-5" style="font-size: 1.1rem;">ระบบบันทึกข้อมูลของคุณเรียบร้อยแล้ว<br>พร้อมสำหรับการผจญภัยในโลกเทคโนโลยี</p>

            <a href="content.php" class="btn-start">
                เริ่มต้นบทเรียนเลย 🚀
            </a>
        </div>
    </div>

    <div class="fence"></div>
    <div class="grass"></div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>