<?php
require_once __DIR__ . '/icons.php';
$displayName = $_SESSION['full_name'] ?? 'ผู้ใช้';
?>
<div class="admin-topbar">
  <button type="button" class="admin-nav-toggle" id="admin-nav-toggle" aria-label="เปิดเมนู" aria-expanded="false" aria-controls="admin-sidebar">
    <?= hug_icon('menu', 22) ?>
  </button>
  <h2 class="admin-topbar-title"><?= htmlspecialchars($topbar_title ?? 'แดชบอร์ด') ?></h2>
  <div class="admin-user-menu" id="admin-user-menu">
    <button type="button" class="admin-user-trigger" id="admin-user-trigger"
            aria-expanded="false" aria-controls="admin-user-panel" aria-haspopup="menu">
      <span class="avatar"><?= hug_icon('user-badge', 18) ?></span>
      <span class="admin-user-name"><?= htmlspecialchars($displayName) ?></span>
      <span class="admin-user-chevron"><?= hug_icon('chevron-down', 16) ?></span>
    </button>
    <div class="admin-user-panel" id="admin-user-panel" role="menu" hidden>
      <p class="admin-user-panel-name"><?= htmlspecialchars($displayName) ?></p>
      <a href="logout.php" role="menuitem" class="admin-user-logout">ออกจากระบบ</a>
    </div>
  </div>
</div>