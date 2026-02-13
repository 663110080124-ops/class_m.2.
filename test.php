<?php session_start(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบทดสอบเทคโนโลยี - มิติทุ่งหญ้า 3D</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --sky: linear-gradient(180deg, #4facfe 0%, #00f2fe 100%);
            --grass: linear-gradient(to top, #1b5e20, #4caf50);
            --neon-border: linear-gradient(90deg, #ff00de, #00d2ff, #ff00de);
        }

        body { font-family: 'Kanit', sans-serif; margin: 0; background: var(--sky); min-height: 100vh; overflow-x: hidden; }

        /* --- Timer 3D Floating --- */
        #timer-container {
            position: fixed; top: 20px; right: 20px; z-index: 1000;
            background: rgba(255, 255, 255, 0.9); padding: 15px 25px;
            border-radius: 25px; border: 4px solid #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center; min-width: 150px;
            animation: floatTimer 3s infinite ease-in-out;
        }
        @keyframes floatTimer { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        #timer-display { font-size: 2rem; font-weight: 600; color: #2c3e50; }
        .timer-warning { color: #ff4757 !important; animation: blink 0.5s infinite; }
        @keyframes blink { 0% { opacity: 1; } 50% { opacity: 0.5; } 100% { opacity: 1; } }

        /* --- Page Transition Loader --- */
        #page-loader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: var(--grass); z-index: 9999;
            display: flex; justify-content: center; align-items: center;
            transition: transform 1s cubic-bezier(0.77, 0, 0.175, 1);
        }
        .loaded #page-loader { transform: translateY(-100%); }

        /* --- ก้อนเมฆปุยเมฆ 3D --- */
        .cloud-container { position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1; }
        .cloud-3d {
            position: absolute; width: 200px; height: 60px; background: #fff; border-radius: 50px;
            filter: drop-shadow(10px 10px 20px rgba(0,0,0,0.1));
            animation: cloudFloat 25s infinite linear; opacity: 0.9;
        }
        .cloud-3d::after, .cloud-3d::before, .cloud-bubble { content: ''; position: absolute; background: #fff; border-radius: 50%; }
        .cloud-3d::after { width: 100px; height: 100px; top: -50px; left: 30px; }
        .cloud-3d::before { width: 80px; height: 80px; top: -35px; left: 90px; }
        .cloud-bubble { width: 70px; height: 70px; top: -20px; left: -20px; }
        @keyframes cloudFloat { 0% { transform: translateX(-300px); } 100% { transform: translateX(calc(100vw + 300px)); } }

        /* --- น้องหมา 3D --- */
        .giant-dog {
            position: fixed; bottom: -20px; right: -50px; font-size: 250px; z-index: 100;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));
            animation: dogWag 3s infinite alternate ease-in-out;
        }
        @keyframes dogWag { from { transform: rotate(-5deg); } to { transform: rotate(5deg) scale(1.05); } }

        /* --- กรอบข้อสอบไฟวิ่ง --- */
        .question-box {
            position: relative; padding: 4px; border-radius: 20px;
            background: var(--neon-border); background-size: 200% 200%;
            animation: neonRun 4s linear infinite; margin-bottom: 25px;
            transition: all 0.5s;
        }
        @keyframes neonRun { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }
        .question-box.unanswered { background: linear-gradient(90deg, #ff4b2b, #ff416c); animation: shake 0.5s; }
        @keyframes shake { 0%, 100% {transform: translateX(0);} 25% {transform: translateX(-10px);} 75% {transform: translateX(10px);} }

        /* --- การ์ดและปุ่ม --- */
        .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s ease-out; }
        .reveal.active { opacity: 1; transform: translateY(0); }
        .custom-card {
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);
            border-radius: 40px; border: 6px solid #fff; padding: 40px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.2); position: relative; z-index: 10;
        }
        .btn-custom {
            background: linear-gradient(90deg, #ff00de, #00d2ff); border: none;
            border-bottom: 8px solid rgba(0,0,0,0.2); border-radius: 50px;
            color: white; font-weight: 600; font-size: 1.5rem; transition: 0.3s;
        }
        .btn-custom:active { transform: translateY(4px); border-bottom-width: 2px; }

        .fence { position: fixed; bottom: 12vh; width: 100%; height: 40px; background-image: repeating-linear-gradient(90deg, #8B4513 0, #8B4513 25px, transparent 25px, transparent 55px); z-index: 2; }
        .grass { position: fixed; bottom: 0; width: 100%; height: 13vh; background: var(--grass); z-index: 1; border-top: 5px solid #a5d6a7; }
        
        .quiz-info { color: #576574; font-size: 1.1rem; border-bottom: 2px dashed #ddd; padding-bottom: 20px; }
        .status-msg { font-weight: 600; color: #ff00de; }
    </style>
</head>
<body class="loading">

    <div id="timer-container">
        <div style="font-size: 0.9rem; color: #7f8c8d;">⏱️ เวลาที่เหลือ</div>
        <div id="timer-display">25:00</div>
    </div>

    <div id="page-loader"><div class="text-center text-white"><h1>🐕</h1><h2>กำลังสร้างโลก 3D...</h2></div></div>

    <div class="cloud-container">
        <div class="cloud-3d" style="top: 10%; animation-duration: 30s;"><div class="cloud-bubble"></div></div>
        <div class="cloud-3d" style="top: 25%; animation-duration: 45s; animation-delay: -10s; transform: scale(0.7);"><div class="cloud-bubble"></div></div>
        <div class="cloud-3d" style="top: 15%; animation-duration: 35s; animation-delay: -5s; transform: scale(1.2);"><div class="cloud-bubble"></div></div>
    </div>
    
    <div class="giant-dog">🐕</div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="custom-card reveal">
                    <h2 class="text-center mb-2" style="color: #2c3e50; font-weight: 600;">📝 แบบทดสอบ: การคาดการณ์เทคโนโลยี ม.2</h2>
                    
                    <div class="text-center quiz-info mb-5">
                        <p>ข้อสอบมีทั้งหมด <strong>20 ข้อ</strong> มีเวลาการทำ <strong>25 นาที</strong> <span class="status-msg">ตอบให้ครบกันด้วยนะ!</span></p>
                    </div>
                    
                    <form id="quizForm" action="database_regis/update_score.php" method="POST">
    <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">
    <input type="hidden" name="calculated_score" id="calculated_score" value="0">
                        <?php 
                        $questions = [
                            ["เทคโนโลยีในอนาคตข้อใดช่วยลดปัญหาการขาดแคลนอวัยวะในการปลูกถ่าย?", "การพิมพ์ชีวภาพ 3 มิติ (3D Bioprinting)", "การใช้พลาสติกปั้นรูปอวัยวะ", "การผ่าตัดผ่านวิดีโอคอล", "การกินยาสมุนไพร"],
                            ["การคาดการณ์เทคโนโลยีในอนาคตมีประโยชน์อย่างไร?", "เตรียมพร้อมรับมือกับการเปลี่ยนแปลง", "ทำให้เราถูกหวย", "ช่วยให้เครื่องคอมพิวเตอร์ไม่เสีย", "ทำให้โลกร้อนขึ้น"],
                            ["เทคโนโลยีการขนส่ง 'Hyperloop' ทำงานอย่างไร?", "เคลื่อนที่ในอุโมงค์สูญญากาศด้วยแรงแม่เหล็ก", "ใช้ถ่านหินเป็นเชื้อเพลิงหลัก", "วิ่งบนรางไม้ไผ่อัจฉริยะ", "บินไปบนอากาศด้วยใบพัด"],
                            ["ปัญญาประดิษฐ์ (AI) ในอนาคตจะช่วยด้านการเกษตรได้อย่างไร?", "วิเคราะห์สุขภาพพืชและปริมาณน้ำที่ต้องการ", "ช่วยเกษตรกรยกจอบ", "ทำให้ฝนตกตามสั่งได้ทุกนาที", "เปลี่ยนวัชพืชให้เป็นทองคำ"],
                            ["ในอนาคต แนวคิด 'Smart Home' จะส่งผลอย่างไรต่อการใช้พลังงาน?", "จัดการการเปิด-ปิดไฟและแอร์ให้ประหยัดที่สุด", "ทำให้ค่าไฟแพงขึ้นเพราะมีหุ่นยนต์มาก", "ทำให้ไม่ต้องจ่ายค่าไฟอีกต่อไป", "บ้านจะสว่างตลอด 24 ชั่วโมง"],
                            ["เทคโนโลยี 6G ในอนาคตคาดว่าจะมีความเร็วมากกว่า 5G ประมาณกี่เท่า?", "10 - 100 เท่า", "2 เท่า", "ไม่มีความแตกต่าง", "ช้ากว่าเดิมแต่เสถียรกว่า"],
                            ["เทคโนโลยีใดช่วยให้เราสามารถลองเสื้อผ้าได้โดยไม่ต้องสวมจริง?", "AR (Augmented Reality)", "การส่งจดหมาย", "การใช้เครื่องคิดเลข", "การสแกนลายนิ้วมือ"],
                            ["แนวคิด 'Vertical Farming' (ฟาร์มแนวตั้ง) เหมาะกับสภาพแวดล้อมใด?", "พื้นที่เมืองหลวงที่มีพื้นที่จำกัด", "กลางมหาสมุทร", "บนยอดเขาที่หนาวจัด", "ใต้ดินที่ไม่มีแสง"],
                            ["หุ่นยนต์ Nanobot ในทางการแพทย์อนาคตมีบทบาทอย่างไร?", "เข้าสู่ร่างกายเพื่อรักษาโรคในระดับเซลล์", "ใช้ขนย้ายเตียงคนไข้", "ใช้ทำความสะอาดโรงพยาบาล", "ใช้ทำอาหารให้คนไข้"],
                            ["เทคโนโลยี Blockchain ในอนาคตจะช่วยเรื่องความปลอดภัยของข้อมูลอย่างไร?", "ตรวจสอบการแก้ไขข้อมูลได้ยากและโปร่งใส", "ลบข้อมูลทิ้งได้เร็วที่สุด", "ทำให้ทุกคนเห็นรหัสผ่านของเรา", "ไม่ต้องใช้อินเทอร์เน็ตในการโอนเงิน"],
                            ["การเปลี่ยนขยะพลาสติกเป็นเชื้อเพลิงสะอาดจัดเป็นเทคโนโลยีด้านใด?", "เทคโนโลยีสิ่งแวดล้อม", "เทคโนโลยีการบันเทิง", "เทคโนโลยีอวกาศ", "เทคโนโลยีการสื่อสาร"],
                            ["รถยนต์ไร้คนขับ (Self-driving Car) ใช้สิ่งใดในการนำทาง?", "AI และเซ็นเซอร์รอบคัน", "รีโมทคอนโทรลจากระยะไกล", "แม่เหล็กขั้วบวกขั้วลบ", "ความจำคนขับเดิม"],
                            ["เทคโนโลยี 'Brain-Computer Interface' คืออะไร?", "การสั่งงานคอมพิวเตอร์ผ่านคลื่นสมอง", "การใส่คอมพิวเตอร์ไว้ในหมวกสวม", "การใช้คอมพิวเตอร์สอนวิชาเลข", "การต่อสายแลนเข้ากับศีรษะ"],
                            ["แนวคิด 'เมืองอัจฉริยะ' (Smart City) เน้นเรื่องใดเป็นสำคัญ?", "การใช้เทคโนโลยีเพื่อคุณภาพชีวิตที่ดีขึ้น", "การสร้างตึกให้สูงที่สุดในโลก", "การบังคับให้ทุกคนใช้หุ่นยนต์", "การยกเลิกการใช้รถยนต์ทั้งหมด"],
                            ["เนื้อสัตว์เพาะเลี้ยง (Lab-grown meat) มีจุดประสงค์เพื่ออะไร?", "ลดการทำปศุสัตว์และผลกระทบต่อสิ่งแวดล้อม", "ทำให้เนื้อมีรสชาติเหมือนผัก", "ทำให้คนเลิกกินเนื้อสัตว์", "ลดการใช้ไฟฟ้าในการปรุงอาหาร"],
                            ["Quantum Computing จะปฏิวัติวงการใดมากที่สุด?", "การคำนวณที่ซับซ้อนและการเข้ารหัส", "การวาดรูปศิลปะ", "การทำความสะอาดบ้าน", "การออกกำลังกาย"],
                            ["โดรนส่งของ (Delivery Drone) ช่วยแก้ปัญหาใดในอนาคต?", "ลดการจราจรติดขัดและการปล่อยมลพิษ", "ช่วยให้โดรนมีเพื่อนเล่นบนฟ้า", "ทำให้คนส่งของตกงาน", "ทำให้สินค้ามีราคาแพงขึ้น"],
                            ["การสวมใส่ชุด Exoskeleton ช่วยมนุษย์ได้อย่างไร?", "เพิ่มกำลังในการยกของและช่วยผู้พิการเดินได้", "ทำให้บินได้เหมือนนก", "ช่วยให้ไม่ต้องอาบน้ำ", "ทำให้มองเห็นในที่มืด"],
                            ["เทคโนโลยี 'Digital Twin' คืออะไร?", "การสร้างแบบจำลองเสมือนของวัตถุจริงเพื่อวิเคราะห์", "การมีพี่น้องฝาแฝดในโลกออนไลน์", "การทำรูปโปรไฟล์สองรูป", "การใช้โทรศัพท์สองเครื่องพร้อมกัน"],
                            ["จริยธรรมเทคโนโลยีในอนาคตเรื่องใดที่ต้องระวังที่สุด?", "ความเป็นส่วนตัวของข้อมูลและการคุกคามจาก AI", "ราคาของหุ่นยนต์ที่ถูกเกินไป", "การที่มีแอปพลิเคชันมากเกินไป", "การที่อินเทอร์เน็ตเร็วเกินไป"]
                        ];

                        foreach ($questions as $index => $q):
                            $i = $index + 1;
                        ?>
                        <div class="question-box reveal" id="box-q<?= $i ?>">
                            <div class="p-4 bg-white" style="border-radius:17px;">
                                <p class="h5 mb-3"><strong>ข้อที่ <?= $i ?>:</strong> <?= $q[0] ?></p>
                                <div class="options ml-3">
                                    <label class="d-block mb-2"><input type="radio" name="q<?= $i ?>" value="A"> ก. <?= $q[1] ?></label>
                                    <label class="d-block mb-2"><input type="radio" name="q<?= $i ?>" value="B"> ข. <?= $q[2] ?></label>
                                    <label class="d-block mb-2"><input type="radio" name="q<?= $i ?>" value="C"> ค. <?= $q[3] ?></label>
                                    <label class="d-block mb-2"><input type="radio" name="q<?= $i ?>" value="D"> ง. <?= $q[4] ?></label>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <button type="submit" class="btn btn-custom btn-lg w-100 p-4 mt-4">🚀 ส่งคำตอบและรับคะแนน</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="fence"></div>
    <div class="grass"></div>

    <script>
        // --- ระบบตัวนับเวลา 25 นาที ---
        let timeInMinutes = 25;
        let currentTime = timeInMinutes * 60;
        const display = document.querySelector('#timer-display');

        function startTimer() {
            const timerInterval = setInterval(function () {
                let minutes = Math.floor(currentTime / 60);
                let seconds = currentTime % 60;

                minutes = minutes < 10 ? '0' + minutes : minutes;
                seconds = seconds < 10 ? '0' + seconds : seconds;

                display.textContent = minutes + ':' + seconds;

                // แจ้งเตือนเมื่อเหลือ 5 นาที
                if (currentTime <= 300) {
                    display.classList.add('timer-warning');
                }

                if (--currentTime < 0) {
                    clearInterval(timerInterval);
                    alert("⏱️ หมดเวลาแล้ว! ระบบจะส่งคำตอบอัตโนมัติ");
                    calculateAndSubmit(); // ส่งคำตอบทันที
                }
            }, 1000);
        }

        function calculateAndSubmit() {
            let total = 20, score = 0;
            for (let i = 1; i <= total; i++) {
                let radios = document.getElementsByName('q' + i);
                for (let r of radios) { 
                    if (r.checked && r.value === 'A') score++; 
                }
            }
            document.getElementById('calculated_score').value = score;
            document.getElementById('quizForm').submit();
        }

        window.addEventListener('load', () => { 
            document.body.classList.add('loaded'); 
            reveal(); 
            startTimer(); // เริ่มจับเวลาเมื่อหน้าโหลดเสร็จ
        });

        window.addEventListener('scroll', reveal);
        function reveal() {
            var reveals = document.querySelectorAll('.reveal');
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var revealTop = reveals[i].getBoundingClientRect().top;
                if (revealTop < windowHeight - 100) { reveals[i].classList.add('active'); }
            }
        }

        document.getElementById('quizForm').onsubmit = function(e) {
            let total = 20, score = 0, unanswered = null;
            for (let i = 1; i <= total; i++) {
                let radios = document.getElementsByName('q' + i);
                let found = false;
                for (let r of radios) { 
                    if (r.checked) { 
                        found = true; 
                        if (r.value === 'A') score++; 
                        break; 
                    } 
                }
                let box = document.getElementById('box-q' + i);
                if (!found) { 
                    box.classList.add('unanswered'); 
                    if (!unanswered) unanswered = box; 
                } else { 
                    box.classList.remove('unanswered'); 
                }
            }
            if (unanswered) {
                e.preventDefault();
                alert("โฮ่ง! 🐕 เจ้านายลืมตอบบางข้อครับ!");
                unanswered.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else { 
                document.getElementById('calculated_score').value = score; 
            }
        };
    </script>
</body>
</html>