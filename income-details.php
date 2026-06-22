<?php
require_once 'includes/auth.php';
$pageTitle = 'Income Details';
$activeNav = 'me';
$subPage   = true;
$subTitle  = 'Income Details';
$userId    = (int)$currentUser['id'];
$balance   = (float)$currentUser['balance'];

$myIncome  = DB::fetchAll("SELECT * FROM transactions WHERE user_id=? AND type IN ('earning','bonus','referral') ORDER BY created_at DESC LIMIT 30",[$userId]);
$subIncome = DB::fetchAll("SELECT r.*,u.phone as from_phone FROM referrals r JOIN users u ON u.id=r.referred_id WHERE r.referrer_id=? ORDER BY r.created_at DESC LIMIT 30",[$userId]);

include 'includes/header.php';
?>

<!-- PAGE WRAPPER — white background -->
<div style="background:#fff;min-height:100vh;padding-bottom:80px">

  <!-- CURRENT BALANCE — full-width purple card -->
  <div style="background:var(--primary);margin:16px;border-radius:14px;padding:20px 18px">
    <div style="font-size:13px;font-weight:600;color:rgba(255,255,255,.85);margin-bottom:8px">Current Balance</div>
    <div style="font-size:28px;font-weight:800;color:#fff">₹ <?= number_format($balance,2) ?></div>
  </div>

  <!-- PILL TABS — purple container, active = white pill -->
  <div style="margin:0 16px 16px;background:var(--primary);border-radius:10px;padding:5px;display:grid;grid-template-columns:1fr 1fr" id="income-tabs">
    <button onclick="switchIncomeTab('my')"
            id="tab-my"
            style="background:#fff;color:var(--primary);border:none;border-radius:7px;padding:11px;font-size:14px;font-weight:700;cursor:pointer">
      My Income
    </button>
    <button onclick="switchIncomeTab('sub')"
            id="tab-sub"
            style="background:transparent;color:#fff;border:none;border-radius:7px;padding:11px;font-size:14px;font-weight:600;cursor:pointer">
      Subordinate Income
    </button>
  </div>

  <!-- MY INCOME -->
  <div id="income-my" style="padding:0 16px">
    <?php if(empty($myIncome)): ?>
    <div style="border:1.5px dashed #ddd;border-radius:12px;padding:30px;text-align:center;color:var(--t3);font-size:14px">
      No Data Available
    </div>
    <?php else: ?>
    <?php foreach($myIncome as $t): ?>
    <div style="background:#fff;border-radius:12px;padding:14px;margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,.06)">
      <div>
        <div style="font-size:13px;font-weight:500"><?= clean($t['description']) ?></div>
        <div style="font-size:11px;color:var(--t3);margin-top:3px"><?= timeAgo($t['created_at']) ?></div>
      </div>
      <div style="font-size:15px;font-weight:700;color:var(--ok)">+<?= formatINR((float)$t['amount']) ?></div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- SUBORDINATE INCOME -->
  <div id="income-sub" style="display:none;padding:0 16px">
    <?php if(empty($subIncome)): ?>
    <div style="border:1.5px dashed #ddd;border-radius:12px;padding:30px;text-align:center;color:var(--t3);font-size:14px">
      No Data Available
    </div>
    <?php else: ?>
    <?php foreach($subIncome as $r): ?>
    <div style="background:#fff;border-radius:12px;padding:14px;margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,.06)">
      <div>
        <div style="font-size:13px;font-weight:500">Level <?= $r['level'] ?> — <?= maskPhone($r['from_phone']) ?></div>
        <div style="font-size:11px;color:var(--t3);margin-top:3px"><?= timeAgo($r['created_at']) ?></div>
      </div>
      <div style="font-size:15px;font-weight:700;color:var(--ok)">+<?= formatINR((float)$r['commission_amount']) ?></div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>

</div><!-- /PAGE WRAPPER -->

<?php
$extraJs = "
function switchIncomeTab(tab){
  document.getElementById('income-my').style.display  = tab==='my'  ? '' : 'none';
  document.getElementById('income-sub').style.display = tab==='sub' ? '' : 'none';

  var myBtn  = document.getElementById('tab-my');
  var subBtn = document.getElementById('tab-sub');

  if(tab==='my'){
    myBtn.style.background  = '#fff';
    myBtn.style.color       = 'var(--primary)';
    myBtn.style.fontWeight  = '700';
    subBtn.style.background = 'transparent';
    subBtn.style.color      = '#fff';
    subBtn.style.fontWeight = '600';
  } else {
    subBtn.style.background = '#fff';
    subBtn.style.color      = 'var(--primary)';
    subBtn.style.fontWeight = '700';
    myBtn.style.background  = 'transparent';
    myBtn.style.color       = '#fff';
    myBtn.style.fontWeight  = '600';
  }
}
";
?>
<?php include 'includes/footer.php'; ?>
