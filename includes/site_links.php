<?php
/** @deprecated ใช้ hug_line_url($pdo) จาก site_settings.php */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/site_settings.php';

const HUG_LINE_URL = 'https://lin.ee/s3FSTNw';

function hug_legacy_line_url(): string
{
    global $pdo;
    if (isset($pdo)) {
        return hug_line_url($pdo);
    }

    return HUG_LINE_URL;
}