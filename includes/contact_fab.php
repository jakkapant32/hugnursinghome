<?php
/** ปุ่มลอยช่องทางติดต่อ — ต้องมี $site จาก hug_load_site_settings() แล้ว */
$fabPhone = hug_phone_tel($site['contact_phone'] ?? '');
$fabPhone2 = hug_phone_tel($site['contact_phone_2'] ?? '');
$hasPhone1 = !empty($site['contact_phone']);
$hasPhone2 = !empty($site['contact_phone_2']);
$hasTwoPhones = $hasPhone1 && $hasPhone2;
?>
<div class="contact-fab" id="contact-fab">
  <div class="contact-fab-panel" id="contact-fab-panel" role="menu" hidden>
    <?php if ($hasPhone1 || $hasPhone2): ?>
    <div class="contact-fab-phone" id="contact-fab-phone">
      <?php if ($hasTwoPhones): ?>
      <div class="contact-fab-phone-menu" id="contact-fab-phone-menu" role="menu" hidden>
        <a href="tel:<?= htmlspecialchars($fabPhone) ?>" class="contact-fab-phone-option" role="menuitem">
          <?= hug_icon('phone', 18) ?>
          <span><?= htmlspecialchars($site['contact_phone']) ?></span>
        </a>
        <a href="tel:<?= htmlspecialchars($fabPhone2) ?>" class="contact-fab-phone-option" role="menuitem">
          <?= hug_icon('phone', 18) ?>
          <span><?= htmlspecialchars($site['contact_phone_2']) ?></span>
        </a>
      </div>
      <button type="button" class="contact-fab-link contact-fab-link--phone contact-fab-phone-toggle"
              id="contact-fab-phone-toggle" role="menuitem"
              aria-expanded="false" aria-controls="contact-fab-phone-menu"
              aria-label="เลือกเบอร์โทรศัพท์" title="โทรศัพท์">
        <?= hug_icon('phone', 22) ?>
      </button>
      <?php elseif ($hasPhone1): ?>
      <a href="tel:<?= htmlspecialchars($fabPhone) ?>" class="contact-fab-link contact-fab-link--phone" role="menuitem"
         title="<?= htmlspecialchars($site['contact_phone']) ?>" aria-label="โทร <?= htmlspecialchars($site['contact_phone']) ?>">
        <?= hug_icon('phone', 22) ?>
      </a>
      <?php else: ?>
      <a href="tel:<?= htmlspecialchars($fabPhone2) ?>" class="contact-fab-link contact-fab-link--phone" role="menuitem"
         title="<?= htmlspecialchars($site['contact_phone_2']) ?>" aria-label="โทร <?= htmlspecialchars($site['contact_phone_2']) ?>">
        <?= hug_icon('phone', 22) ?>
      </a>
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php if (!empty($site['line_url'])): ?>
    <a href="<?= htmlspecialchars($site['line_url']) ?>" class="contact-fab-link contact-fab-link--line" role="menuitem"
       target="_blank" rel="noopener noreferrer" aria-label="Line">
      <?= hug_line_icon(26) ?>
    </a>
    <?php endif; ?>
    <?php if (!empty($site['facebook_url'])): ?>
    <a href="<?= htmlspecialchars($site['facebook_url']) ?>" class="contact-fab-link contact-fab-link--facebook" role="menuitem"
       target="_blank" rel="noopener noreferrer" aria-label="Facebook">
      <span class="contact-fab-letter" aria-hidden="true">f</span>
    </a>
    <?php endif; ?>
    <?php if (!empty($site['tiktok_url'])): ?>
    <a href="<?= htmlspecialchars($site['tiktok_url']) ?>" class="contact-fab-link contact-fab-link--tiktok" role="menuitem"
       target="_blank" rel="noopener noreferrer" aria-label="TikTok">
      <span class="contact-fab-letter contact-fab-letter--tt" aria-hidden="true">♪</span>
    </a>
    <?php endif; ?>
    <?php if (!empty($site['maps_url'])): ?>
    <a href="<?= htmlspecialchars($site['maps_url']) ?>" class="contact-fab-link contact-fab-link--maps" role="menuitem"
       target="_blank" rel="noopener noreferrer" aria-label="Google Maps">
      <?= hug_icon('pin', 22) ?>
    </a>
    <?php endif; ?>
  </div>
  <button type="button" class="contact-fab-trigger" id="contact-fab-trigger"
          aria-expanded="false" aria-controls="contact-fab-panel" aria-label="เปิดช่องทางติดต่อ">
    <span class="contact-fab-icon contact-fab-icon--open"><?= hug_icon('message', 24) ?></span>
    <span class="contact-fab-icon contact-fab-icon--close" hidden><?= hug_icon('close', 24) ?></span>
  </button>
</div>