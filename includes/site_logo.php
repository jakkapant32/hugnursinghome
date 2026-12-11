<?php
/**
 * โลโก้เว็บ — ใช้ PNG ไดคัทถ้ามี ไม่เช่นนั้นใช้ JPG
 */
function hug_logo_file_path(): string
{
    $base = __DIR__ . '/../assets/images/logo-hug-nursing-home';
    if (is_readable($base . '.png')) {
        return $base . '.png';
    }
    if (is_readable($base . '.jpg')) {
        return $base . '.jpg';
    }

    return '';
}

function hug_logo_src(): string
{
    static $src;
    if ($src !== null) {
        return $src;
    }
    $path = hug_logo_file_path();
    if ($path !== '' && str_ends_with($path, '.png')) {
        $src = '/assets/images/logo-hug-nursing-home.png';
    } elseif ($path !== '') {
        $src = '/assets/images/logo-hug-nursing-home.jpg';
    } else {
        $src = '';
    }
    return $src;
}

function hug_logo_tag(int $heightPx = 44, string $class = 'site-logo-img', ?string $alt = null): string
{
  if (hug_logo_src() === '') {
      require_once __DIR__ . '/icons.php';
      return '<span class="' . htmlspecialchars($class) . ' logo-fallback" aria-hidden="true">'
          . hug_icon('heart', min(28, $heightPx)) . '</span>';
  }
    if ($alt === null) {
        if (!function_exists('hug_t')) {
            require_once __DIR__ . '/i18n.php';
        }
        $alt = hug_t('site.brand_name');
    }
    $h = max(24, (int) $heightPx);
    $classes = trim('site-logo-img ' . $class);

    $path = hug_logo_file_path();
    $src = hug_logo_src();
    if ($path !== '') {
        $src .= '?v=' . filemtime($path);
    }

    return sprintf(
        '<img src="%s" alt="%s" class="%s" height="%d" width="%d" decoding="async">',
        htmlspecialchars($src),
        htmlspecialchars($alt),
        htmlspecialchars($classes),
        $h,
        $h
    );
}