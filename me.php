<?php
require_once 'includes/auth.php';
$pageTitle = 'My';
$activeNav = 'me';
$userId    = (int)$currentUser['id'];
$phone     = maskPhone($currentUser['phone']);
$balance   = (float)$currentUser['balance'];
$totalInc  = (float)$currentUser['total_income'];
$totalRech = (float)$currentUser['total_recharge'];
$vip       = getVipLevel($totalRech);
$totalPkgs = (int)DB::scalar("SELECT COUNT(*) FROM investments WHERE user_id=?",[$userId]);

include 'includes/header.php';
?>

<!-- PAGE WRAPPER — white background full page -->
<div style="background:#fff;min-height:100vh;padding-bottom:80px">

<!-- PROFILE HEADER — full-width purple gradient, extra bottom padding so white card can overlap -->
<div style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-l) 100%);padding:22px 16px 60px;position:relative">
  <div style="display:flex;align-items:center;gap:16px">
    <!-- Square rounded avatar -->
    <?php
      $avatarBg = !empty($currentUser['avatar'])
        ? BASE_URL.'/uploads/avatars/'.clean($currentUser['avatar'])
        : BASE_URL.'/uploads/Screenshot_20260331-211248_Gallery.jpg';
    ?>
    <div style="width:70px;height:70px;border-radius:0;flex-shrink:0;border:3px solid #fff;background-image:url('<?= $avatarBg ?>');background-size:cover;background-position:center;background-repeat:no-repeat;background-color:rgba(255,255,255,.2)"></div>
    <div>
      <div style="font-size:15px;color:rgba(255,255,255,.9);margin-bottom:6px;font-weight:500">ID : <?= $phone ?></div>
      <span class="badge-vip">VIP<?= $vip ?></span>
    </div>
  </div>

  <!-- 3 stat boxes -->
  <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-top:18px">
    <div style="background:#fff;border-radius:12px;padding:13px 8px;text-align:center">
      <div style="font-size:16px;font-weight:800;color:var(--t1)">₹<?= number_format($balance,0) ?></div>
      <div style="font-size:11px;color:var(--t3);margin-top:4px">Balance</div>
    </div>
    <div style="background:#fff;border-radius:12px;padding:13px 8px;text-align:center">
      <div style="font-size:16px;font-weight:800;color:var(--t1)">₹<?= number_format($totalInc,0) ?></div>
      <div style="font-size:11px;color:var(--t3);margin-top:4px">Total income</div>
    </div>
    <div style="background:#fff;border-radius:12px;padding:13px 8px;text-align:center">
      <div style="font-size:16px;font-weight:800;color:var(--t1)">₹<?= number_format($totalRech,0) ?></div>
      <div style="font-size:11px;color:var(--t3);margin-top:4px">Recharge</div>
    </div>
  </div>
</div>

<!-- MENU LIST — white card overlapping the purple header via negative margin-top -->
<div style="background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 4px 20px rgba(140,0,140,.10);margin:-36px 14px 16px;position:relative;z-index:10;background-color:#fff">

  <a href="<?= BASE_URL ?>/my-plans.php" class="me-option">
    <div class="me-option-icon purple">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="5" y="2" width="14" height="20" rx="2"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="13" y2="15"/>
      </svg>
    </div>
    <div class="me-option-text"><div class="me-option-title">Devices</div></div>
    <i class="fa-solid fa-chevron-right me-option-arrow"></i>
  </a>

  <a href="<?= BASE_URL ?>/personal-info.php" class="me-option">
    <div class="me-option-icon purple">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
      </svg>
    </div>
    <div class="me-option-text"><div class="me-option-title">Personal information</div></div>
    <i class="fa-solid fa-chevron-right me-option-arrow"></i>
  </a>

  <a href="<?= BASE_URL ?>/income-details.php" class="me-option">
    <div class="me-option-icon purple">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
      </svg>
    </div>
    <div class="me-option-text"><div class="me-option-title">Income details</div></div>
    <i class="fa-solid fa-chevron-right me-option-arrow"></i>
  </a>

  <a href="<?= BASE_URL ?>/withdraw.php" class="me-option">
    <div class="me-option-icon purple">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
      </svg>
    </div>
    <div class="me-option-text"><div class="me-option-title">Withdrawal details</div></div>
    <i class="fa-solid fa-chevron-right me-option-arrow"></i>
  </a>

  <a href="<?= BASE_URL ?>/about.php" class="me-option">
    <div class="me-option-icon purple">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
      </svg>
    </div>
    <div class="me-option-text"><div class="me-option-title">About us</div></div>
    <i class="fa-solid fa-chevron-right me-option-arrow"></i>
  </a>

  <a href="<?= BASE_URL ?>/me.php" class="me-option">
    <div class="me-option-icon purple">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
      </svg>
    </div>
    <div class="me-option-text"><div class="me-option-title">Download</div></div>
    <i class="fa-solid fa-chevron-right me-option-arrow"></i>
  </a>

  <a href="<?= BASE_URL ?>/logout.php" class="me-option" style="border-bottom:none">
    <div class="me-option-icon danger">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
    </div>
    <div class="me-option-text"><div class="me-option-title" style="color:var(--err)">Logout</div></div>
    <i class="fa-solid fa-chevron-right me-option-arrow" style="color:var(--err)"></i>
  </a>

</div>

</div><!-- /PAGE WRAPPER -->

<?php include 'includes/footer.php'; ?>
