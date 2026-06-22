<?php
require_once 'includes/auth.php';
$pageTitle = 'Team';
$activeNav = 'team';
$userId    = (int)$currentUser['id'];
$phone     = maskPhone($currentUser['phone']);
$teamStats = getTeamStats($userId);
$rates     = [
  1 => (float)getSetting('ref_level1_rate','25'),
  2 => (float)getSetting('ref_level2_rate','3'),
  3 => (float)getSetting('ref_level3_rate','2'),
];

function getLevelMembers(int $uid, int $level): array {
    if($level===1) return DB::fetchAll('SELECT id,phone,created_at FROM users WHERE referred_by=?',[$uid]);
    if($level===2){
        $l1=DB::fetchAll('SELECT id FROM users WHERE referred_by=?',[$uid]);
        $out=[];
        foreach($l1 as $a) foreach(DB::fetchAll('SELECT id,phone,created_at FROM users WHERE referred_by=?',[$a['id']]) as $u) $out[]=$u;
        return $out;
    }
    $l2=[];
    foreach(DB::fetchAll('SELECT id FROM users WHERE referred_by=?',[$uid]) as $a)
        foreach(DB::fetchAll('SELECT id FROM users WHERE referred_by=?',[$a['id']]) as $b)
            foreach(DB::fetchAll('SELECT id,phone,created_at FROM users WHERE referred_by=?',[$b['id']]) as $u) $l2[]=$u;
    return $l2;
}

$activeLvl = (int)($_GET['lv'] ?? 1);
$subPage   = $_GET['sub'] ?? '';

// Sub-page: view all members
if($subPage === 'members'){
    $lvData  = getLevelMembers($userId, $activeLvl);
    $subPage = true; $subTitle = "All LV.{$activeLvl} Members";
    include 'includes/header.php';
    if(empty($lvData)){
        echo '<div class="empty-card" style="margin:14px">No LV.'.$activeLvl.' team members yet.</div>';
    } else {
        echo '<div class="card" style="margin:14px;border-radius:16px">';
        foreach($lvData as $m){
            echo '<div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid #f5e6ff">';
            echo '<div style="font-size:13px;font-weight:500">'.maskPhone($m['phone']).'</div>';
            echo '<div style="font-size:12px;color:var(--t3)">'.date('d M Y',strtotime($m['created_at'])).'</div>';
            echo '</div>';
        }
        echo '</div>';
    }
    include 'includes/footer.php'; exit;
}

// Sub-page: subordinate recharge
if($subPage === 'recharge'){
    $subPage = true; $subTitle = "Recharge record LV{$activeLvl}";
    include 'includes/header.php';
    $lvMembers = getLevelMembers($userId, $activeLvl);
    if(empty($lvMembers)){
        echo '<div class="card" style="margin:14px"><p style="font-size:13px;padding:10px 0">No LV.'.$activeLvl.' team members yet.</p></div>';
    } else {
        $ids = array_column($lvMembers,'id');
        $placeholders = implode(',',array_fill(0,count($ids),'?'));
        $deps = DB::fetchAll("SELECT d.*,u.phone FROM deposits d JOIN users u ON u.id=d.user_id WHERE d.user_id IN ($placeholders) AND d.status='confirmed' ORDER BY d.created_at DESC",array_values($ids));
        if(empty($deps)){
            echo '<div class="card" style="margin:14px"><p style="font-size:13px;padding:10px 0">No recharge records found for your LV'.$activeLvl.' team.</p></div>';
        } else {
            echo '<div class="card" style="margin:14px;border-radius:16px">';
            foreach($deps as $d){
                echo '<div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid #f5e6ff">';
                echo '<div><div style="font-size:13px;font-weight:600">'.maskPhone($d['phone']).'</div><div style="font-size:11px;color:var(--t3)">'.timeAgo($d['created_at']).'</div></div>';
                echo '<div style="font-size:14px;font-weight:700;color:var(--primary)">'.formatINR((float)$d['amount']).'</div>';
                echo '</div>';
            }
            echo '</div>';
        }
    }
    include 'includes/footer.php'; exit;
}

include 'includes/header.php';
?>

<style>
/* ── PAGE WRAPPER ── */
.team-page {
  min-height: 100vh;
  background: #f3d6f8;
  font-family: 'Poppins', sans-serif;
  padding-bottom: 80px;
}

/* ── PURPLE HEADER ── */
.team-header {
  background: var(--primary, #C218D4);
  position: relative;
  height: 240px;
  overflow: visible;
  padding-top: 18px;
}

.team-header-title {
  font-size: 20px;
  font-weight: 700;
  color: #fff;
  text-align: center;
  position: relative;
  z-index: 1;
}

/* ── ILLUSTRATION ── */
.team-illustration {
  position: absolute;
  right: 14px;
  top: 36px;
  z-index: 2;
  pointer-events: none;
  line-height: 0;
}

.team-illustration img {
  width: 160px;
  height: 195px;
  object-fit: contain;
  object-position: bottom center;
  display: block;
}

/* ── WHITE PROFILE CARD ── */
.team-profile-card {
  background: #fff;
  border-radius: 22px 22px 0 0;
  margin-top: -28px;
  position: relative;
  z-index: 5;
  padding: 0 16px 20px 16px;
  display: block; /* Forces block layout */
}

/* ── AVATAR & PHONE ROW (TOP ROW) ── */
.team-profile-top {
  display: flex;
  align-items: center;
  margin-bottom: 20px; /* Space between phone and stats */
}

.team-avatar {
  width: 86px;
  height: 86px;
  border-radius: 50%;
  overflow: hidden;
  flex-shrink: 0;
  border: 4px solid #fff;
  background: linear-gradient(135deg, #0f7a37, #22c55e);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-top: -36px; /* Pulls avatar up to overlap header */
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.team-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.team-avatar-fallback {
  font-size: 24px;
  font-weight: 800;
  color: #fff;
}

.team-phone {
  font-size: 19px;
  font-weight: 700;
  color: #222;
  margin-left: 14px;
  margin-top: -10px; /* Aligns phone number nicely next to protruding avatar */
}

/* ── OVERALL STATS ROW (BOTTOM ROW) ── */
.team-overall-stats {
  display: flex;
  gap: 12px;
  width: 100%;
}

.team-stat-card {
  flex: 1; /* Makes both boxes take exactly 50% width */
  background: #F8EAFB;
  border-radius: 10px;
  padding: 16px 0;
  text-align: center;
}

.team-stat-card .stat-label {
  font-size: 13px;
  font-weight: 700;
  color: var(--primary, #C218D4);
  margin-bottom: 6px;
}

.team-stat-card .stat-value {
  font-size: 20px;
  font-weight: 700;
  color: var(--primary, #C218D4);
}

/* ── LEVEL TABS ── */
.lv-tabs-wrap {
  padding: 14px 14px 0;
  background: #f3d6f8;
}

.lv-tabs {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  border: 2px solid var(--primary, #C218D4);
  border-radius: 10px;
  overflow: hidden;
}

.lv-tab {
  background: #fff;
  border: none;
  padding: 12px 0;
  font-size: 14px;
  font-weight: 600;
  color: #555;
  font-family: 'Poppins', sans-serif;
  cursor: pointer;
  border-right: 2px solid var(--primary, #C218D4);
  transition: background 0.2s, color 0.2s;
  -webkit-tap-highlight-color: transparent;
}

.lv-tab:last-child { border-right: none; }

.lv-tab.active {
  background: var(--primary, #C218D4);
  color: #fff;
}

/* ── LV DETAIL STATS ── */
.lv-content-wrap {
  padding: 12px 14px 0;
}

.lv-stats-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-bottom: 12px;
}

.lv-stat-box {
  background: #F8EAFB;
  border-radius: 12px;
  padding: 18px 14px;
  text-align: center;
}

.lv-stat-box .lv-stat-val {
  font-size: 22px;
  font-weight: 700;
  color: #222;
  margin-bottom: 6px;
}

.lv-stat-box .lv-stat-lab {
  font-size: 12px;
  color: #888;
  font-weight: 500;
}

/* ── BUTTONS ── */
.btn-view-all {
  display: block;
  width: 100%;
  background: var(--primary, #C218D4);
  color: #fff;
  border: none;
  border-radius: 12px;
  padding: 15px;
  font-size: 15px;
  font-weight: 700;
  font-family: 'Poppins', sans-serif;
  text-align: center;
  text-decoration: none;
  cursor: pointer;
  margin-bottom: 12px;
  -webkit-tap-highlight-color: transparent;
  transition: opacity 0.15s, transform 0.15s;
  box-sizing: border-box;
}

.btn-view-all:active { opacity: 0.88; transform: scale(0.98); }

.btn-recharge {
  display: block;
  width: 100%;
  background: #fff;
  color: var(--primary, #C218D4);
  border: 2px solid var(--primary, #C218D4);
  border-radius: 12px;
  padding: 13px;
  font-size: 15px;
  font-weight: 700;
  font-family: 'Poppins', sans-serif;
  text-align: center;
  text-decoration: none;
  cursor: pointer;
  margin-bottom: 16px;
  -webkit-tap-highlight-color: transparent;
  transition: opacity 0.15s, transform 0.15s;
  box-sizing: border-box;
}

.btn-recharge:active { opacity: 0.88; transform: scale(0.98); }

/* ── COMMISSION SECTION ── */
.commission-wrap {
  padding: 0 14px 14px;
}

.commission-info-box {
  background: #F3E5F5;
  border-left: 4px solid var(--primary, #C218D4);
  border-radius: 0 10px 10px 0;
  padding: 13px 14px;
  font-size: 13px;
  font-weight: 600;
  color: #7B1FA2;
  line-height: 1.65;
  margin-bottom: 10px;
}

.commission-lv-row {
  background: #F8EAFB;
  border-left: 4px solid var(--primary, #C218D4);
  border-radius: 0 10px 10px 0;
  padding: 13px 15px;
  font-size: 14px;
  font-weight: 600;
  color: #7B1FA2;
  margin-bottom: 10px;
}

.commission-lv-row:last-child { margin-bottom: 0; }
</style>

<div class="team-page">

  <div class="team-header">
    <div class="team-header-title">Team</div>

    <div class="team-illustration">
      <img src="<?= BASE_URL ?>/uploads/team_illustration.png" alt="">
    </div>
  </div>

  <div class="team-profile-card">

    <div class="team-profile-top">
      <div class="team-avatar">
        <img src="<?= BASE_URL ?>/uploads/motto_logo_circle.png" alt="Logo"
             onerror="this.style.display='none';this.parentElement.innerHTML='<span class=\'team-avatar-fallback\'>M</span>'">
      </div>
      <div class="team-phone"><?= $phone ?></div>
    </div>

    <div class="team-overall-stats">
      <div class="team-stat-card">
        <div class="stat-label">Team size</div>
        <div class="stat-value"><?= $teamStats['total'] ?></div>
      </div>
      <div class="team-stat-card">
        <div class="stat-label">Team recharge</div>
        <div class="stat-value"><?= formatINR($teamStats['l1_recharge']+$teamStats['l2_recharge']+$teamStats['l3_recharge']) ?></div>
      </div>
    </div>

  </div><div class="lv-tabs-wrap">
    <div class="lv-tabs" id="lv-tabs">
      <button class="lv-tab <?= $activeLvl===1?'active':'' ?>" onclick="switchLv(1)">LV.1</button>
      <button class="lv-tab <?= $activeLvl===2?'active':'' ?>" onclick="switchLv(2)">LV.2</button>
      <button class="lv-tab <?= $activeLvl===3?'active':'' ?>" onclick="switchLv(3)">LV.3</button>
    </div>
  </div>

  <div class="lv-content-wrap" id="lv-content">
  <?php
  $lvKeys = ['l1','l2','l3'];
  for($i=1;$i<=3;$i++){
    $cnt       = $teamStats[$lvKeys[$i-1]];
    $investors = (int)DB::scalar("SELECT COUNT(*) FROM investments i JOIN users u ON u.id=i.user_id WHERE i.status='active' AND ".($i===1?"u.referred_by=?":($i===2?"u.referred_by IN (SELECT id FROM users WHERE referred_by=?)":"u.referred_by IN (SELECT id FROM users WHERE referred_by IN (SELECT id FROM users WHERE referred_by=?))")),[$userId]);
    $recharge  = $teamStats[$lvKeys[$i-1].'_recharge'];
    $commission= (float)DB::scalar("SELECT COALESCE(SUM(commission_amount),0) FROM referrals WHERE referrer_id=? AND level=?",[$userId,$i]);
  ?>
  <div id="lv-<?= $i ?>" <?= $activeLvl===$i?'':'style="display:none"' ?>>

    <div class="lv-stats-grid">
      <div class="lv-stat-box">
        <div class="lv-stat-val"><?= $cnt ?></div>
        <div class="lv-stat-lab">Team size</div>
      </div>
      <div class="lv-stat-box">
        <div class="lv-stat-val"><?= $investors ?></div>
        <div class="lv-stat-lab">Number of investors</div>
      </div>
      <div class="lv-stat-box">
        <div class="lv-stat-val"><?= formatINR($recharge) ?></div>
        <div class="lv-stat-lab">Team recharge</div>
      </div>
      <div class="lv-stat-box">
        <div class="lv-stat-val"><?= formatINR($commission) ?></div>
        <div class="lv-stat-lab">Team commission</div>
      </div>
    </div>

    <a href="<?= BASE_URL ?>/team.php?lv=<?= $i ?>&sub=members" class="btn-view-all">
      View all LV.<?= $i ?>
    </a>
    <a href="<?= BASE_URL ?>/team.php?lv=<?= $i ?>&sub=recharge" class="btn-recharge">
      Subordinate recharge LV.<?= $i ?>
    </a>

  </div>
  <?php } ?>
  </div>

  <div class="commission-wrap">
    <div class="commission-info-box">
      Users who register through the link and purchase the plan will receive corresponding commissions.
    </div>
    <div class="commission-lv-row">LV1-<?= $rates[1] ?>%</div>
    <div class="commission-lv-row">LV2-<?= $rates[2] ?>%</div>
    <div class="commission-lv-row">LV3-<?= $rates[3] ?>%</div>
  </div>

</div><?php
$extraJs = "
function switchLv(n){
  [1,2,3].forEach(function(i){
    document.getElementById('lv-'+i).style.display = i===n ? '' : 'none';
    document.querySelectorAll('#lv-tabs .lv-tab')[i-1].classList.toggle('active', i===n);
  });
}
";
?>
<?php include 'includes/footer.php'; ?>
