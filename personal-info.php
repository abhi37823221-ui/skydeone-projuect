<?php
require_once 'includes/auth.php';
$pageTitle = 'Personal Information';
$activeNav = 'me';
$subPage   = true;
$subTitle  = 'Personal Information';
include 'includes/header.php';
?>

<div style="background:#fff;border-radius:var(--r);overflow:hidden;box-shadow:var(--sh)">

  <a href="<?= BASE_URL ?>/bind-bank.php" class="me-option">
    <div class="me-option-icon orange"><i class="fa-solid fa-credit-card"></i></div>
    <div class="me-option-text"><div class="me-option-title">Bind Bank Card</div></div>
    <i class="fa-solid fa-chevron-right me-option-arrow"></i>
  </a>

  <a href="<?= BASE_URL ?>/change-password.php" class="me-option">
    <div class="me-option-icon success"><i class="fa-solid fa-lock"></i></div>
    <div class="me-option-text"><div class="me-option-title">Change Password</div></div>
    <i class="fa-solid fa-chevron-right me-option-arrow"></i>
  </a>

  <a href="<?= BASE_URL ?>/change-withdrawal-password.php" class="me-option" style="border-bottom:none">
    <div class="me-option-icon info"><i class="fa-solid fa-lock"></i></div>
    <div class="me-option-text"><div class="me-option-title">Change Withdrawal Password</div></div>
    <i class="fa-solid fa-chevron-right me-option-arrow"></i>
  </a>

</div>

<?php include 'includes/footer.php'; ?>
