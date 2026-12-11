<?php
/**
 * ช่องกรอกรหัสผ่านพร้อมปุ่มแสดง/ซ่อน (ต้องโหลด icons.php ก่อน)
 *
 * @param array<string, string> $attrs แอตทริบิวต์เพิ่ม เช่น required, autocomplete
 */
function hug_password_field(string $id, string $name, array $attrs = []): void
{
    $parts = [];
    foreach ($attrs as $key => $value) {
        if ($value === null || $value === false) {
            continue;
        }
        if ($value === true) {
            $parts[] = htmlspecialchars($key);
        } else {
            $parts[] = htmlspecialchars($key) . '="' . htmlspecialchars((string) $value) . '"';
        }
    }
    $extra = $parts ? ' ' . implode(' ', $parts) : '';
    ?>
    <div class="password-input-wrap">
      <input type="password" id="<?= htmlspecialchars($id) ?>" name="<?= htmlspecialchars($name) ?>"<?= $extra ?>>
      <button type="button" class="password-toggle-btn" data-password-toggle
              aria-label="แสดงรหัสผ่าน" aria-pressed="false">
        <span class="password-toggle-show"><?= hug_icon('eye', 20) ?></span>
        <span class="password-toggle-hide" hidden><?= hug_icon('eye-off', 20) ?></span>
      </button>
    </div>
    <?php
}