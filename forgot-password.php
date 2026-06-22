<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
if(!empty($_SESSION['user_id'])){ header('Location: '.BASE_URL.'/dashboard.php'); exit; }
?>
<!DOCTYPE html>
<html><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Forgot Password — My MoTTo</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head><body style="background:var(--primary-bg);display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px">
<div style="background:#fff;border-radius:20px;padding:30px 24px;width:100%;max-width:380px;box-shadow:0 12px 36px rgba(22,163,74,.15)">
  <div style="text-align:center;margin-bottom:20px">
    <div style="font-size:20px;font-weight:800;color:var(--primary)">My MoTTo</div>
    <div style="font-size:13px;color:var(--t3);margin-top:4px">Contact support to reset your password</div>
  </div>
  <div class="alert alert-warning"><i class="fa-solid fa-triangle-exclamation"></i> Please contact customer service to reset your password via WhatsApp or Telegram.</div>
  <a href="<?= BASE_URL ?>/customer-service.php" class="btn-primary" style="text-decoration:none;margin-bottom:10px;display:flex;align-items:center;justify-content:center;gap:8px">Contact Support</a>
  <a href="<?= BASE_URL ?>/index.php" style="display:block;text-align:center;font-size:13px;color:var(--t3);margin-top:10px">← Back to Login</a>
</div>
</body></html>
