<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>วิชาจริยธรรมและกฎหมายคอมพิวเตอร์</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        /* CSS เพิ่มเติมเพื่อจัดการ Footer และป้องกัน UI ทับกัน */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* ให้หน้าเว็บสูงเต็มจอเสมอ */
            margin: 0;
        }

        .container {
            flex: 1; /* ดัน Footer ให้ไปอยู่ล่างสุดเสมอแม้เนื้อหาน้อย */
            padding: 40px 20px;
            max-width: 900px;
            margin: 0 auto;
            width: 100%;
            box-sizing: border-box;
        }

        footer {
            background-color: #084298; /* สีน้ำเงินเข้มตามตัวอย่าง */
            color: white;
            text-align: center;
            padding: 25px 20px;
            width: 100%;
            clear: both;
            border-top-left-radius: 30px;
            border-top-right-radius: 30px;
            box-shadow: 0 -5px 15px rgba(0,0,0,0.1);
            font-size: 0.95em;
            line-height: 1.6;
        }
        
        /* สไตล์สำหรับกล่องเนื้อหาในหน้า Home */
        .box {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            margin-bottom: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .box-subtitle {
            font-size: 1.3em;
            font-weight: bold;
            color: #084298;
            margin-bottom: 15px;
        }

        .list-style {
            list-style-type: none;
            padding-left: 0;
        }

        .list-item {
            padding: 8px 0;
            border-bottom: 1px dashed #ddd;
        }
    </style>
</head>
<body>

<header>
    <h1>วิชาจริยธรรมและกฎหมายคอมพิวเตอร์</h1>
    <h2>(Ethics and Computer Laws)</h2>
</header>

<nav>
    <a href="index.php">หน้าแรก</a>
    <a href="?unit=1">หน่วยที่ 1</a>
    <a href="?unit=2">หน่วยที่ 2</a>
    <a href="?unit=3">หน่วยที่ 3</a>
    <a href="?unit=4">หน่วยที่ 4</a>
    <a href="?unit=5">หน่วยที่ 5</a>
    <a href="?unit=6">หน่วยที่ 6</a>
    <a href="?unit=quiz1">แบบทดสอบ</a>
    <a href="?unit=contact">ติดต่อ</a>
</nav>

<div class="container">
    <?php
    // ตรวจสอบค่าตัวแปร unit จาก URL
    $unit = isset($_GET['unit']) ? $_GET['unit'] : 'home';
    $file = "units/home.php"; // ค่าเริ่มต้นคือหน้า Home

    // เลือกไฟล์เนื้อหาตามหน่วยที่ส่งมา
    switch ($unit) {
        case '1': $file = "units/unit1.php"; break;
        case '2': $file = "units/unit2.php"; break;
        case '3': $file = "units/unit3.php"; break;
        case '4': $file = "units/unit4.php"; break;
        case '5': $file = "units/unit5.php"; break;
        case '6': $file = "units/unit6.php"; break;
        case 'quiz1': $file = "quiz_unit1.php"; break;
        case 'contact': $file = "contact.php"; break;
        default:  $file = "units/home.php"; break;
    }

    // ตรวจสอบว่ามีไฟล์อยู่จริงหรือไม่ก่อนทำการ Include
    if (file_exists($file)) {
        include($file);
    } else {
        echo "<div class='box'><h3>ไม่พบไฟล์เนื้อหา: $file</h3></div>";
    }
    ?>
</div>

<footer>
    <div style="max-width: 900px; margin: 0 auto;">
        © 2026 วิชาจริยธรรมเเละกฎหมายคอมพิวเตอร์ Computer Ethics & Law  
        <br>พัฒนาโดย <b>[นางสาวพิชญ์สินี นนวงษ์ษา] [นางสาวภัทรภรณ์ เนินสนิท]</b>
    </div>
</footer>

</body>
</html>