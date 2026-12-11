<?php
require_once __DIR__ . '/icons.php';
?>
<div class="admin-topbar">
  <button type="button" class="admin-nav-toggle" id="admin-nav-toggle" aria-label="เปิดเมนู" aria-expanded="false" aria-controls="admin-sidebar">
    <?= hug_icon('menu', 22) ?>
  </button>
  <h2 class="admin-topbar-title"><?= htmlspecialchars($topbar_title ?? 'แดชบอร์ด') ?></h2>
  <div class="who">
    <div class="avatar"><?= hug_icon('user-badge', 18) ?></div>
    <span><?= htmlspecialchars($_SESSION['full_name']) ?> · <a href="logout.php">ออกจากระบบ</a></span>
  </div>
</div>
