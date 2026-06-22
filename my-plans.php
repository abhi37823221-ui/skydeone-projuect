<?php
require_once 'includes/auth.php';
$pageTitle = 'My Plans';
$activeNav = 'me';
$subPage   = true;
$subTitle  = 'Devices';
$userId    = (int)$currentUser['id'];

$active    = DB::fetchAll("SELECT i.*,p.name AS plan_name FROM investments i JOIN plans p ON p.id=i.plan_id WHERE i.user_id=? AND i.status='active' ORDER BY i.created_at DESC", [$userId]);
$completed = DB::fetchAll("SELECT i.*,p.name AS plan_name FROM investments i JOIN plans p ON p.id=i.plan_id WHERE i.user_id=? AND i.status='completed' ORDER BY i.created_at DESC LIMIT 20", [$userId]);

include 'includes/header.php';
?>

<!-- SUMMARY -->
<div style="background:var(--primary);border-radius:var(--r);padding:18px;margin-bottom:14px;color:#fff;display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;text-align:center">
  <div>
    <div style="font-size:18px;font-weight:700"><?= count($active) ?></div>
    <div style="font-size:11px;opacity:.85;margin-top:2px">Active</div>
  </div>
  <div>
    <div style="font-size:18px;font-weight:700"><?= formatINR((float)$currentUser['total_income']) ?></div>
    <div style="font-size:11px;opacity:.85;margin-top:2px">Total Earned</div>
  </div>
  <div>
    <div style="font-size:18px;font-weight:700"><?= count($completed) ?></div>
    <div style="font-size:11px;opacity:.85;margin-top:2px">Completed</div>
  </div>
</div>

<!-- ACTIVE PLANS -->
<?php if(!empty($active)): ?>
<div style="font-size:13px;font-weight:700;color:var(--primary);margin-bottom:10px">Active Plans</div>
<?php foreach($active as $inv):
  $pct      = $inv['duration_days']>0 ? min(100,round($inv['days_credited']/$inv['duration_days']*100)) : 0;
  $daysLeft = max(0,(int)ceil((strtotime($inv['end_date'])-time())/86400));
?>
<div class="card" style="margin-bottom:12px">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
    <div>
      <div style="font-size:14px;font-weight:700;color:var(--primary)"><?= clean($inv['plan_name']) ?></div>
      <div style="font-size:11px;color:var(--t3);margin-top:2px"><?= $daysLeft ?> days remaining · Started <?= date('d M Y',strtotime($inv['start_date'])) ?></div>
    </div>
    <span class="badge badge-success">Active</span>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
    <div style="background:#edf8f0;border-radius:10px;padding:10px;text-align:center">
      <div style="font-size:14px;font-weight:700;color:var(--primary)"><?= formatINR((float)$inv['earned_so_far']) ?></div>
      <div style="font-size:10px;color:var(--t3);margin-top:2px">Earned so far</div>
    </div>
    <div style="background:#edf8f0;border-radius:10px;padding:10px;text-align:center">
      <div style="font-size:14px;font-weight:700;color:var(--primary)"><?= formatINR((float)$inv['daily_income']) ?></div>
      <div style="font-size:10px;color:var(--t3);margin-top:2px">Daily income</div>
    </div>
    <div style="background:#edf8f0;border-radius:10px;padding:10px;text-align:center">
      <div style="font-size:14px;font-weight:700;color:var(--t1)"><?= formatINR((float)$inv['total_income']) ?></div>
      <div style="font-size:10px;color:var(--t3);margin-top:2px">Total profit</div>
    </div>
    <div style="background:#edf8f0;border-radius:10px;padding:10px;text-align:center">
      <div style="font-size:14px;font-weight:700;color:var(--t1)"><?= formatINR((float)$inv['amount']) ?></div>
      <div style="font-size:10px;color:var(--t3);margin-top:2px">Invested</div>
    </div>
  </div>
  <div>
    <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--t3);margin-bottom:4px">
      <span>Progress</span><span><?= $pct ?>% · Day <?= $inv['days_credited'] ?>/<?= $inv['duration_days'] ?></span>
    </div>
    <div class="progress-bar"><div class="progress-fill" style="width:<?= $pct ?>%"></div></div>
  </div>
</div>
<?php endforeach; ?>
<?php else: ?>
<div class="empty-card" style="margin-bottom:14px">
  No active plans. <a href="<?= BASE_URL ?>/dashboard.php" style="color:var(--primary);font-weight:600">Browse plans →</a>
</div>
<?php endif; ?>

<!-- COMPLETED PLANS -->
<?php if(!empty($completed)): ?>
<div style="font-size:13px;font-weight:700;color:var(--t2);margin-bottom:10px;margin-top:6px">Completed Plans</div>
<?php foreach($completed as $inv): ?>
<div style="background:#fff;border-radius:var(--r);padding:14px;margin-bottom:8px;box-shadow:var(--sh);display:flex;justify-content:space-between;align-items:center">
  <div>
    <div style="font-size:13px;font-weight:600"><?= clean($inv['plan_name']) ?></div>
    <div style="font-size:11px;color:var(--t3);margin-top:2px"><?= date('d M Y',strtotime($inv['end_date'])) ?></div>
  </div>
  <div style="text-align:right">
    <div style="font-size:13px;font-weight:700;color:var(--ok)">+<?= formatINR((float)$inv['earned_so_far']) ?></div>
    <span class="badge badge-secondary" style="font-size:10px">Completed</span>
  </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
