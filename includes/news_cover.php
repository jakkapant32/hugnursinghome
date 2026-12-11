<?php

/** ภาพปกข่าวชั่วคราวจาก Pexels เมื่อยังไม่ได้อัปโหลด (ใช้ชื่อข่าวเป็นตัวจับ) */
function hug_news_stock_covers(): array
{
    $q = 'auto=compress&cs=tinysrgb&w=800';
    return [
        'กิจกรรมออกกำลังกายยามเช้า' =>
            '/assets/images/news-cover-exercise-thai.jpg',
        'วันสงกรานต์ รดน้ำขอพรผู้สูงอายุ' =>
            '/assets/images/news-cover-songkran-thai.jpg',
        'ตรวจสุขภาพประจำปีฟรีสำหรับสมาชิก' =>
            'https://images.pexels.com/photos/4386466/pexels-photo-4386466.jpeg?' . $q,
    ];
}

function hug_news_cover_src(?string $cover, ?string $title = null): string
{
    $stock = hug_news_stock_covers();
    if ($title !== null && isset($stock[$title])) {
        $preferred = $stock[$title];
        // แทนที่ลิงก์สต็อกเก่าจาก Pexels ด้วยภาพไทยในโปรเจกต์
        if ($cover === null || $cover === '' || str_contains($cover, 'pexels.com/photos/6724259')
            || str_contains($cover, 'pexels.com/photos/3184418')
            || str_contains($cover, 'pexels.com/photos/4246174')
            || str_contains($cover, 'pexels.com/photos/3768131')
            || $cover === '/assets/images/news-placeholder.jpg') {
            return $preferred;
        }
    }
    if ($cover !== null && $cover !== '') {
        return $cover;
    }
    $stock = hug_news_stock_covers();
    if ($title !== null && isset($stock[$title])) {
        return $stock[$title];
    }
    return 'https://images.pexels.com/photos/18271866/pexels-photo-18271866.jpeg?auto=compress&cs=tinysrgb&w=800';
}