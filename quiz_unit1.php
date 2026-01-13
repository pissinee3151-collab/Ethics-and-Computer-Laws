<style>
    /* จัดการ Layout ของหน้า Quiz ให้สอดคล้องกับ index.php */
    .quiz-main-container {
        display: flex;
        flex-direction: column;
        gap: 25px; /* ระยะห่างระหว่างบท */
        margin: 0;
        width: 100%;
    }

    .quiz-simple-wrapper {
        background-color: white;
        padding: 30px 40px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        /* เปลี่ยนขอบด้านซ้ายเป็นสีขาวตามที่ต้องการ */
        border-left: 8px solid white; 
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .quiz-simple-wrapper:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .content-left {
        text-align: left;
        margin-bottom: 20px;
        border-bottom: 1px solid #f8f9fa;
        padding-bottom: 15px;
    }

    .content-left h2 {
        font-size: 1.8em;
        color: #084298; /* สีน้ำเงินหลักของวิชา */
        margin: 0;
    }

    .content-left p {
        color: #555;
        margin-top: 8px;
        font-weight: 500;
        line-height: 1.4;
    }

    .button-group {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn-action {
        flex: 1;
        min-width: 180px;
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
        text-align: center;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 1em;
    }

    /* สไตล์ปุ่มแบบทดสอบก่อนเรียน (ขอบสีน้ำเงิน) */
    .pre-btn {
        border: 2px solid #007bff;
        color: #007bff !important;
        background-color: white;
    }
    .pre-btn:hover {
        background-color: #007bff;
        color: white !important;
    }

    /* สไตล์ปุ่มแบบทดสอบหลังเรียน (ขอบสีเหลือง) */
    .post-btn {
        border: 2px solid #ffc107;
        color: #856404 !important;
        background-color: white;
    }
    .post-btn:hover {
        background-color: #ffc107;
        color: white !important;
    }

    .nav-footer {
        margin: 40px 0;
        text-align: center;
    }
    .nav-footer a {
        display: inline-block;
        color: #084298;
        text-decoration: none;
        font-weight: bold;
        padding: 12px 30px;
        border: 2px solid #084298;
        border-radius: 50px;
        transition: 0.3s;
    }
    .nav-footer a:hover {
        background: #084298;
        color: white;
    }
</style>

<div class="quiz-main-container">

    <?php
    // ข้อมูลแบบทดสอบทั้ง 6 หน่วย
    $quiz_data = [
        1 => [
            "title" => "ความรู้เกี่ยวกับหลักการบริหารจัดการความปลอดภัยเทคโนโลยีสารสนเทศ",
            "pre"   => "https://forms.gle/ZJjMipVhkbVca8Ck6", 
            "post"  => "https://forms.gle/FKgHg1CvDQKBFccu5"
        ],
        2 => [
            "title" => "ทรัพย์สินทางปัญญาเเละจรรยาบรรณของเทคโนโลยีสารสนเทศ",
            "pre"   => "https://forms.gle/aaHbHryBYBi4SX4P6",
            "post"  => "https://forms.gle/hsjpz5eS6GLoSCXeA"
        ],
        3 => [
            "title" => "ระบบบริหารความปลอดภัยของข้อมูล ISO 27001",
            "pre"   => "https://forms.gle/ca6ryRnapTUtaqj97",
            "post"  => "https://forms.gle/5vFrmXzrfvfMESzZ8"
        ],
        4 => [
            "title" => "การกระทำความผิดเกี่ยวกับคอมพิวเตอร์",
            "pre"   => "https://forms.gle/MGiEtnqGJtrZS2Ru7",
            "post"  => "https://forms.gle/zGxCqTRWu17GueD89"
        ],
        5 => [
            "title" => "การรักษาความปลอดภัยของข้อมูลสารสนเทศในระบบเครือข่ายเเละอินเทอร์เน็ต เเละการใช้คอมพิวเตอร์โดยคำนึงถึงความปลอดภัย",
            "pre"   => "https://forms.gle/PCtadMCSN1rQbrZJ9",
            "post"  => "https://forms.gle/F2ZHzxNnzXH6wmcU8"
        ],
        6 => [
            "title" => "ค่านิยมที่ดีในการใช้คอมพิวเตอร์",
            "pre"   => "https://forms.gle/To66NJHmynt5kFuG7",
            "post"  => "https://forms.gle/jvjfQgB92eqYNfMp7"
        ]
    ];

    foreach ($quiz_data as $no => $info) :
    ?>
        <div class="quiz-simple-wrapper">
            <div class="content-left">
                <h2>หน่วยที่ <?php echo $no; ?></h2>
                <p><?php echo $info['title']; ?></p>
            </div>

            <div class="button-group">
                <a href="<?php echo $info['pre']; ?>" target="_blank" class="btn-action pre-btn">
                    แบบทดสอบก่อนเรียน
                </a>

                <a href="<?php echo $info['post']; ?>" target="_blank" class="btn-action post-btn">
                    แบบทดสอบหลังเรียน
                </a>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="nav-footer">
        <a href="index.php">⬅ กลับไปหน้าบทเรียน</a>
    </div>
</div>