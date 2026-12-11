<?php

function hug_site_setting_defaults(): array
{
    return [
        'site_name' => 'ฮักเนอร์ซิ่งโฮม',
        'footer_description' => 'ศูนย์ดูแลผู้สูงอายุขอนแก่น',
        'contact_address' => '973 บ้านโนนม่วง ซ.ตาต่วน ต.ศิลา อ.เมือง จ.ขอนแก่น',
        'contact_address_detail' => '973 บ้านโนนม่วง ซ.ตาต่วน ต.ศิลา อ.เมือง จ.ขอนแก่น',
        'contact_phone' => '081-514-1522',
        'contact_phone_2' => '089-698-7834',
        'contact_email' => '',
        'contact_hours' => 'ติดต่อสอบถามได้ตามเบอร์โทรด้านล่าง',
        'line_url' => 'https://lin.ee/s3FSTNw',
        'maps_url' => 'https://www.google.com/maps?cid=9342446539320825075',
        'facebook_url' => 'https://www.facebook.com/hugnursinghome',
        'tiktok_url' => 'https://www.tiktok.com/@hug.nursing.home',
    ];
}

function hug_clear_site_settings_cache(): void
{
    unset($GLOBALS['_hug_site_settings']);
}

/** @return array<string,string> */
function hug_load_site_settings(PDO $pdo): array
{
    if (isset($GLOBALS['_hug_site_settings']) && is_array($GLOBALS['_hug_site_settings'])) {
        return $GLOBALS['_hug_site_settings'];
    }

    $settings = hug_site_setting_defaults();
    try {
        $rows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
        if ($rows) {
            foreach ($rows as $key => $value) {
                if (array_key_exists($key, $settings)) {
                    $settings[$key] = (string) $value;
                }
            }
        }
    } catch (PDOException) {
        // ตารางยังไม่มี — ใช้ค่า default
    }

    $GLOBALS['_hug_site_settings'] = $settings;

    return $settings;
}

function hug_site_setting(PDO $pdo, string $key): string
{
    $all = hug_load_site_settings($pdo);

    return $all[$key] ?? '';
}

function hug_phone_tel(string $phoneDisplay): string
{
    return preg_replace('/\D+/', '', $phoneDisplay) ?: $phoneDisplay;
}

function hug_maps_embed_url(string $mapsUrl): string
{
    if (preg_match('/[?&]cid=(\d+)/', $mapsUrl, $m)) {
        return 'https://maps.google.com/maps?q=cid:' . $m[1] . '&output=embed';
    }
    if ($mapsUrl !== '') {
        return 'https://maps.google.com/maps?q=' . rawurlencode($mapsUrl) . '&output=embed';
    }

    return 'https://maps.google.com/maps?q=Khon%20Kaen&output=embed';
}

/** @param array<string,string> $values */
function hug_save_site_settings(PDO $pdo, array $values): void
{
    $allowed = array_keys(hug_site_setting_defaults());
    $stmt = $pdo->prepare(
        'INSERT INTO site_settings (setting_key, setting_value, updated_at)
         VALUES (:k, :v, CURRENT_TIMESTAMP)
         ON CONFLICT (setting_key) DO UPDATE SET
           setting_value = EXCLUDED.setting_value,
           updated_at = CURRENT_TIMESTAMP'
    );

    foreach ($allowed as $key) {
        if (!array_key_exists($key, $values)) {
            continue;
        }
        $stmt->execute([':k' => $key, ':v' => trim($values[$key])]);
    }
    hug_clear_site_settings_cache();
}

function hug_line_url(PDO $pdo): string
{
    return hug_site_setting($pdo, 'line_url');
}