<style>
    /* จัดระเบียบ Box เนื้อหาหลัก */
    .box {
        background-color: white;
        padding: 40px; 
        margin-bottom: 30px;
        border-radius: 25px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.05);
        max-width: 1220px; /* ตามความกว้าง UI ใหม่ที่คุณกำหนด */
        margin-left: auto;
        margin-right: auto;
    }

    .box-subtitle { 
        font-size: 1.8em; 
        font-weight: bold; 
        margin-bottom: 30px; 
        color: #084298; 
        display: flex;
        align-items: center;
        gap: 15px;
    }

    /* --- ส่วนที่แก้ไข: ปรับสัดส่วนกรอบ --- */
    .contact-grid {
        display: grid;
        /* สัดส่วน 1fr : 2fr : 1fr ทำให้อีเมล (อันกลาง) กว้างกว่าอันอื่น 2 เท่า */
        grid-template-columns: 1fr 2fr 1fr; 
        gap: 20px;
        margin-bottom: 30px;
        width: 100%;
    }

    .contact-item {
        background: #f8faff; 
        padding: 40px 15px; 
        border-radius: 20px;
        border-bottom: 6px solid #084298;
        text-align: center;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 280px;
    }

    .contact-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .contact-icon {
        font-size: 3em;
        margin-bottom: 20px;
        display: block;
    }

    .contact-info h4 {
        margin: 0 0 15px 0;
        color: #084298;
        font-size: 1.4em;
    }

    .contact-info p {
        color: #444;
        margin: 0;
        line-height: 1.6;
        font-size: 1.05em;
        /* ป้องกันอีเมลล้น แม้จะขยายกรอบแล้ว */
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    /* ปรับให้แสดงผลแถวเดียวเมื่อดูในมือถือ */
    @media (max-width: 900px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }
    }

    /* แผนที่ */
    .map-wrapper {
        width: 100%;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #eee;
        line-height: 0;
    }

    .map-wrapper iframe {
        width: 100%;
        height: 450px;
        border: 0;
    }
</style>

<div class="box">
    <div class="box-subtitle">📞 ช่องทางการติดต่อ</div>
    
    <div class="contact-grid">
        <div class="contact-item">
            <span class="contact-icon">📍</span>
            <div class="contact-info">
                <h4>ที่อยู่</h4>
                <p>เลขที่ 60 หมู่ 11 ต.แวง<br>อ.โพนทอง จ.ร้อยเอ็ด 452110</p>
            </div>
        </div>

        <div class="contact-item">
            <span class="contact-icon">📧</span>
            <div class="contact-info">
                <h4>อีเมล</h4>
                <p>nangsawphathrphrnneinsnith@gmail.com<br>pissinee3151@gmail.com</p>
            </div>
        </div>

        <div class="contact-item">
            <span class="contact-icon">📞</span>
            <div class="contact-info">
                <h4>เบอร์โทรศัพท์</h4>
                <p>093-496-6898<br>093-541-5703</p>
            </div>
        </div>
    </div>
</div>

<div class="box">
    <div class="box-subtitle">🗺️ แผนที่การเดินทาง</div>
    <div class="map-wrapper">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3829.4741272795013!2d103.98945917492208!3d16.29870088441448!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x313d694555555555%3A0xca6368615ba4782c!2z4Lin4Li04LiX4Lii4Liy4Lil4Lix4Lii4LiB4Liy4Lij4Lit4Liy4LiK4Li14Lie4LmC4Lie4LiZ4LiX4Lit4LiH!5e0!3m2!1sth!2sth!4v1768118401548!5m2!1sth!2sth" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>