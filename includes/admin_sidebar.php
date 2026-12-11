<?php
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/site_logo.php';
$active = $active ?? '';
$isAdmin = (($_SESSION['role'] ?? '') === 'admin');
$navItems = require __DIR__ . '/admin_nav.php';
?>
<div class="admin-sidebar-backdrop" id="admin-sidebar-backdrop" aria-hidden="true" hidden></div>
<aside class="admin-sidebar" id="admin-sidebar">
  <div class="admin-brand">
    <?= hug_logo_tag(36, 'mark site-logo-admin') ?>
    <span class="admin-brand-text">Hug Nursing Home</span>
  </div>
  <ul class="admin-nav">
    <?php foreach ($navItems as [$key, $href, $icon, $label, $adminOnly]): ?>
      <?php if ($adminOnly && !$isAdmin) continue; ?>
    <li>
      <a href="<?= htmlspecialchars($href) ?>" class="<?= $active === $key ? 'active' : '' ?>">
        <span class="nav-ico"><?= hug_icon($icon, 18) ?></span>
        <?= htmlspecialchars($label) ?>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
</aside>
<script src="/assets/js/admin-mobile.js" defer></script>
