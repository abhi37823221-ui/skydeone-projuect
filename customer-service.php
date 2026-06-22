<?php
require_once 'includes/auth.php';
$pageTitle = 'Service';
$activeNav = 'me';
$subPage   = true;
$subTitle  = 'Customer Service';
$wa  = getSetting('support_whatsapp','');
$tg  = getSetting('support_telegram','');
$ch  = getSetting('channel_link','');
include 'includes/header.php';
?>

<div class="card" style="text-align:center;padding:30px 20px">
  <div style="width:70px;height:70px;border-radius:50%;background:var(--primary-soft);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:30px;color:var(--primary)">
    <i class="fa-solid fa-headset"></i>
  </div>
  <div style="font-size:16px;font-weight:700;margin-bottom:8px">Customer Support</div>
  <div style="font-size:13px;color:var(--t3);margin-bottom:24px">Reach us via any of the channels below</div>

  <?php if($wa): ?>
  <a href="<?= clean($wa) ?>" target="_blank" rel="noopener"
     style="display:flex;align-items:center;gap:12px;padding:14px 16px;background:#dcfce7;border:1px solid #86efac;border-radius:12px;color:#15803d;text-decoration:none;margin-bottom:10px;font-size:14px;font-weight:600">
    <i class="fa-brands fa-whatsapp" style="font-size:22px"></i> WhatsApp Support
  </a>
  <?php endif; ?>

  <?php if($tg): ?>
  <a href="<?= clean($tg) ?>" target="_blank" rel="noopener"
     style="display:flex;align-items:center;gap:12px;padding:14px 16px;background:#dbeafe;border:1px solid #93c5fd;border-radius:12px;color:#1d4ed8;text-decoration:none;margin-bottom:10px;font-size:14px;font-weight:600">
    <i class="fa-brands fa-telegram" style="font-size:22px"></i> Telegram Support
  </a>
  <?php endif; ?>

  <?php if($ch): ?>
  <a href="<?= clean($ch) ?>" target="_blank" rel="noopener"
     style="display:flex;align-items:center;gap:12px;padding:14px 16px;background:var(--primary-soft);border:1px solid var(--primary-border);border-radius:12px;color:var(--primary);text-decoration:none;margin-bottom:10px;font-size:14px;font-weight:600">
    <i class="fa-solid fa-paper-plane" style="font-size:22px"></i> Join Channel
  </a>
  <?php endif; ?>

  <?php if(!$wa&&!$tg&&!$ch): ?>
  <div style="font-size:13px;color:var(--t3)">Support links not configured yet.</div>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
