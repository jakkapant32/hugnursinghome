<?php
/** อัปเดตข้อมูลติดต่อล่าสุดใน site_settings — รัน: php database/apply_contact_defaults.php */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/site_settings.php';

hug_save_site_settings($pdo, hug_site_setting_defaults());

echo "อัปเดตข้อมูลติดต่อและชื่อศูนย์แล้ว\n";
foreach (hug_site_setting_defaults() as $k => $v) {
    if ($v !== '') {
        echo "  {$k}: {$v}\n";
    }
}