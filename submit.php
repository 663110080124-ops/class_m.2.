<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ภารกิจ AI สุดล้ำ - มิติทุ่งหญ้า 3D</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --sky: linear-gradient(180deg, #4facfe 0%, #00f2fe 100%);
            --grass: linear-gradient(to top, #1b5e20, #4caf50);
            --neon-pink: #ff00de;
            --neon-blue: #00d2ff;
        }

        body { font-family: 'Kanit', sans-serif; margin: 0; overflow-x: hidden; background: var(--sky); min-height: 100vh; }

        /* --- เอฟเฟกต์เปลี่ยนหน้าจอ --- */
        .page-transition { animation: zoomInSoft 1s cubic-bezier(0.34, 1.56, 0.64, 1) both; }
        @keyframes zoomInSoft { 0% { transform: scale(0.8); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }

        /* --- หุ่นยนต์และคำพูด --- */
        .robot-container { position: fixed; bottom: 15vh; left: 5%; z-index: 100; text-align: center; }
        .robot-full { 
            font-size: 150px; 
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.3));
            animation: robotFly 4s infinite alternate ease-in-out;
        }
        .speech-bubble {
            background: white; border-radius: 20px; padding: 10px 20px;
            position: absolute; top: -50px; left: 80px; width: 180px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1); font-weight: 600;
            animation: bubbleFloat 3s infinite ease-in-out;
        }
        .speech-bubble::after {
            content: ''; position: absolute; bottom: -10px; left: 20px;
            border-width: 10px 10px 0; border-style: solid; border-color: white transparent;
        }

        @keyframes robotFly { from { transform: translateY(0) rotate(-5deg); } to { transform: translateY(-40px) rotate(5deg); } }
        @keyframes bubbleFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

        /* --- กรอบไฟวิ่ง --- */
        .card-wrapper {
            position: relative; padding: 8px; border-radius: 58px;
            background: linear-gradient(90deg, var(--neon-pink), var(--neon-blue), var(--neon-pink));
            background-size: 200% 200%;
            animation: neonRun 3s linear infinite;
            box-shadow: 0 0 20px rgba(0, 210, 255, 0.5);
        }
        @keyframes neonRun {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }

        .custom-card {
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(15px); border-radius: 50px;
            padding: 40px; border: none; position: relative; z-index: 10;
        }

        /* --- ปุ่มกดสไตล์ Candy 3D --- */
        .btn-candy {
            border: none; border-radius: 20px; color: white !important; font-weight: 600;
            padding: 12px 25px; transition: 0.2s; position: relative; overflow: hidden;
            border-bottom: 6px solid rgba(0,0,0,0.2); margin: 5px;
        }
        .btn-gemini { background: #4285F4; }
        .btn-chatgpt { background: #10a37f; }
        .btn-notebook { background: #ff6d00; }
        .btn-drive { background: #f4b400; color: #000 !important; border-bottom-color: #c49000; }
        .btn-candy:active { transform: translateY(4px); border-bottom-width: 1px; }

        /* --- ปุ่มแบบทดสอบ (ล็อคได้) --- */
        .btn-test {
            background: linear-gradient(90deg, #28a745, #2ecc71);
            font-size: 1.5rem; padding: 20px 50px; border-radius: 100px;
            border: none; border-bottom: 8px solid #1e7e34; color: white;
            transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer; display: inline-block; text-decoration: none !important;
        }
        .btn-test:active { transform: translateY(6px); border-bottom-width: 2px; }
        
        /* สไตล์เมื่อปุ่มถูกล็อค */
        .btn-test.disabled {
            background: #bdc3c7 !important;
            border-bottom-color: #95a5a6 !important;
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
            filter: grayscale(1);
        }

        /* --- ช่องกรอกลิงก์ --- */
        .link-input {
            border-radius: 15px; border: 3px solid #f4b400; padding: 12px;
            width: 100%; max-width: 500px; margin: 10px auto; display: block;
            text-align: center; font-weight: 600; transition: 0.3s;
        }
        .link-input:focus { outline: none; box-shadow: 0 0 15px rgba(244, 180, 0, 0.5); transform: scale(1.02); }

        /* --- บรรยากาศ --- */
        .cloud-3d {
            position: absolute; width: 140px; height: 50px; background: #fff; border-radius: 50px;
            box-shadow: 10px 10px 30px rgba(0,0,0,0.1); animation: float3D 12s infinite ease-in-out;
        }
        .cloud-3d::after { content: ''; position: absolute; width: 80px; height: 80px; top: -40px; left: 30px; background: #fff; border-radius: 50%; }
        @keyframes float3D { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(80px, -30px); } }

        .fence { position: fixed; bottom: 12vh; width: 100%; height: 40px; background-image: repeating-linear-gradient(90deg, #8B4513 0, #8B4513 25px, transparent 25px, transparent 55px); z-index: 2; }
        .grass { position: fixed; bottom: 0; width: 100%; height: 13vh; background: var(--grass); z-index: 1; border-top: 6px solid #a5d6a7; }
    </style>
</head>
<body class="page-transition">

    <div class="robot-container">
        <div class="speech-bubble" id="robotTalk">วางลิงก์งานก่อนนะ ถึงจะไปต่อได้! 🤖</div>
        <div class="robot-full">🤖</div>
    </div>

    <div class="cloud-3d" style="left:10%; top:10%;"></div>
    <div class="cloud-3d" style="right:15%; top:20%; animation-delay: 2s;"></div>

    <div class="container py-5 text-center">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                
                <div class="card-wrapper">
                    <div class="custom-card">
                        <div style="font-size: 40px; font-weight: 800; color: #00d2ff; text-shadow: 0 0 10px rgba(0,210,255,0.3);">AI CREATOR MODE</div>
                        <h2 class="font-weight-bold mb-4" style="color: #2c3e50;">🎨 ภารกิจ: สร้างภาพอนาคตด้วย AI</h2>
                        
                        <div class="mb-5">
                            <a href="https://gemini.google.com/" target="_blank" class="btn btn-candy btn-gemini">Google Gemini</a>
                            <a href="https://chatgpt.com/" target="_blank" class="btn btn-candy btn-chatgpt">ChatGPT</a>
                            <a href="https://notebooklm.google.com/" target="_blank" class="btn btn-candy btn-notebook">NotebookLM</a>
                        </div>

                        <div class="p-4 mb-5" style="border: 4px dashed #f4b400; border-radius: 30px; background: rgba(244, 180, 0, 0.05);">
                            <p class="h5 mb-3 font-weight-bold">1. คลิกเพื่อส่งงานที่ Folder นี้</p>
                            <a href="https://drive.google.com/drive/folders/1Q5WGjWcaJNPiqlxzlzE1nR-ZKM711L_2" target="_blank" class="btn btn-candy btn-drive px-5 mb-4">
                                📂 เปิด Google Drive เพื่ออัปโหลด
                            </a>
                            
                            <hr style="border-top: 2px solid #f4b400; width: 50%;">
                            
                            <p class="h5 mt-4 mb-2 font-weight-bold">2. คัดลอก "ลิงก์รูปงาน" มาวางที่นี่</p>
                            <input type="url" id="workLink" class="link-input" placeholder="https://drive.google.com/file/d/..." oninput="checkLink()">
                            <small class="text-danger" id="warningText">*กรุณาวางลิงก์เพื่อปลดล็อคภารกิจถัดไป*</small>
                        </div>

                        <a href="test.php" id="nextStepBtn" class="btn btn-test disabled">
                            🚀 ไปทำแบบทดสอบหลังเรียน
                        </a>
                    </div>
                </div> 
            </div>
        </div>
    </div>

    <div class="fence"></div>
    <div class="grass"></div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function checkLink() {
            const linkInput = document.getElementById('workLink').value;
            const nextBtn = document.getElementById('nextStepBtn');
            const robotText = document.getElementById('robotTalk');
            const warningText = document.getElementById('warningText');

            // ตรวจสอบว่ามีการพิมพ์อะไรลงไปไหม (อย่างน้อย 10 ตัวอักษรเพื่อให้แน่ใจว่าเป็นลิงก์)
            if (linkInput.trim().length > 10) {
                nextBtn.classList.remove('disabled');
                robotText.innerText = "เก่งมาก! ลิงก์มาแล้ว ไปลุยแบบทดสอบกัน! 🌟";
                warningText.innerText = "✅ ลิงก์ถูกต้อง ปลดล็อคเรียบร้อย!";
                warningText.classList.remove('text-danger');
                warningText.classList.add('text-success');
            } else {
                nextBtn.classList.add('disabled');
                robotText.innerText = "วางลิงก์งานก่อนนะ ถึงจะไปต่อได้! 🤖";
                warningText.innerText = "*กรุณาวางลิงก์เพื่อปลดล็อคภารกิจถัดไป*";
                warningText.classList.remove('text-success');
                warningText.classList.add('text-danger');
            }
        }
    </script>
</body>
</html>