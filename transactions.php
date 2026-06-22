<?php
require_once 'includes/auth.php';
$pageTitle = 'Transactions';
$activeNav = 'me';
$subPage   = true;
$subTitle  = 'Transaction History';
$userId    = (int)$currentUser['id'];
$txns = DB::fetchAll("SELECT * FROM transactions WHERE user_id=? ORDER BY created_at DESC LIMIT 50",[$userId]);
include 'includes/header.php';
?>

<?php if(empty($txns)): ?>
<div class="empty-card">No transactions yet.</div>
<?php else: ?>
<?php
$icons=['deposit'=>['fa-arrow-down-to-line','success'],'withdrawal'=>['fa-arrow-up-from-line','danger'],'investment'=>['fa-bolt','warning'],'referral'=>['fa-people-group','info'],'bonus'=>['fa-gift','info'],'earning'=>['fa-circle-dollar-to-slot','success'],'refund'=>['fa-rotate-left','warning']];
foreach($txns as $t):
  $ic=$icons[$t['type']]??['fa-circle','info'];
  $debit=in_array($t['type'],['withdrawal','investment']);
?>
<div style="background:#fff;border-radius:var(--r);padding:14px;margin-bottom:8px;display:flex;align-items:center;gap:12px;box-shadow:var(--sh)">
  <div style="width:40px;height:40px;border-radius:50%;background:var(--primary-soft);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--primary);font-size:16px">
    <i class="fa-solid <?= $ic[0] ?>"></i>
  </div>
  <div style="flex:1;min-width:0">
    <div style="font-size:13px;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= clean($t['description']) ?></div>
    <div style="font-size:11px;color:var(--t3);margin-top:2px"><?= timeAgo($t['created_at']) ?></div>
  </div>
  <div style="text-align:right;flex-shrink:0">
    <div style="font-size:14px;font-weight:700;color:<?= $debit?'var(--err)':'var(--ok)' ?>"><?= $debit?'-':'+' ?><?= formatINR((float)$t['amount']) ?></div>
    <?= statusBadge($t['status']) ?>
  </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
