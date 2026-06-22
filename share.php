<?php
require_once 'includes/auth.php';
$pageTitle = 'Share';
$activeNav = 'share';
$userId    = (int)$currentUser['id'];
$refCode   = $currentUser['referral_code'];
$refLink   = BASE_URL.'/index.php?ref='.$refCode;
$qrUrl     = generateQRUrl($refLink);
$rates     = [
  1 => (float)getSetting('ref_level1_rate','25'),
  2 => (float)getSetting('ref_level2_rate','3'),
  3 => (float)getSetting('ref_level3_rate','2'),
];
include 'includes/header.php';
?>

<style>
/* ── PAGE BACKGROUND ── */
.share-page {
  min-height: 100vh;
  background: #f3d6f8;
  font-family: 'Poppins', sans-serif;
  padding-bottom: 80px;
  position: relative;
}

/* ── CURVED PURPLE HEADER ── */
.share-header {
  position: relative;

  /* 🔥 SAME COLOR FAMILY (NO MIXING) */
  background: linear-gradient(180deg, #B000C8 0%, #C218D4 100%);
  box-shadow: inset 0 -18px 30px rgba(0,0,0,0.06);

  padding: 24px 20px 260px;
  text-align: center;

  border-bottom-left-radius: 50% 90px;
  border-bottom-right-radius: 50% 90px;

  margin-left: -2px;
  margin-right: -2px;
  z-index: 1;
}

.share-header-title {
  font-size: 20px;
  font-weight: 700;
  color: #fff;
  letter-spacing: 0.2px;
}

/* ── CARDS WRAPPER ── */
.share-cards {
  position: relative;
  z-index: 2;
  margin-top: -220px;
  padding: 0 14px;
}

/* ── QR CARD ── */
.qr-card {
  background: #fff;
  border-radius: 20px;
  padding: 22px 18px 20px;
  box-shadow: 0 6px 25px rgba(0,0,0,0.12);
  margin-bottom: 14px;
}

.qr-card-title {
  text-align: center;
  font-size: 15px;
  font-weight: 700;
  color: #222;
  margin-bottom: 16px;
}

.qr-img-wrap {
  display: flex;
  justify-content: center;
  margin-bottom: 20px;
}

.qr-img-wrap img {
  width: 190px;
  height: 190px;
  display: block;
  border-radius: 6px;
}

/* ── LINK ROW ── */
.qr-url-row {
  display: flex;
  align-items: center;
  border: 2px solid var(--primary, #C218D4);
  border-radius: 30px;
  padding: 7px 7px 7px 14px;
  gap: 8px;
  background: #fff;
}

.qr-url-row input[type="text"] {
  flex: 1;
  border: none;
  outline: none;
  font-size: 12px;
  color: #666;
  background: transparent;
  font-family: 'Poppins', sans-serif;
  min-width: 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.qr-url-row button {
  background: linear-gradient(135deg, #C218D4, #C218D4);
  color: #fff;
  border: none;
  border-radius: 22px;
  padding: 8px 20px;
  font-size: 13px;
  font-weight: 600;
  font-family: 'Poppins', sans-serif;
  cursor: pointer;
  flex-shrink: 0;
  transition: transform 0.15s, opacity 0.15s;
  -webkit-tap-highlight-color: transparent;
}

.qr-url-row button:active {
  transform: scale(0.96);
  opacity: 0.88;
}

/* ── COMMISSION CARD ── */
.commission-card {
  background: #fff;
  border-radius: 20px;
  padding: 18px 16px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.07);
  margin-bottom: 14px;
}

.commission-info {
  background: #F3E5F5;
  border-left: 3px solid var(--primary, #C218D4);
  border-radius: 0 10px 10px 0;
  padding: 12px 14px;
  font-size: 13px;
  font-weight: 600;
  color: #7B1FA2;
  line-height: 1.6;
  margin-bottom: 12px;
}

.commission-level {
  background: #F8EAFB;
  border-left: 3px solid var(--primary, #C218D4);
  border-radius: 0 10px 10px 0;
  padding: 13px 15px;
  font-size: 14px;
  font-weight: 600;
  color: #7B1FA2;
  margin-bottom: 10px;
}

.commission-level:last-child {
  margin-bottom: 0;
}
</style>

<div class="share-page">

  <div class="share-header">
    <div class="share-header-title">Share</div>
  </div>

  <div class="share-cards">

    <div class="qr-card">
      <div class="qr-card-title">My QR code</div>
      <div class="qr-img-wrap">
        <img src="<?= $qrUrl ?>" alt="QR Code">
      </div>
      <div class="qr-url-row">
        <input type="text" id="ref-link-input" value="<?= htmlspecialchars($refLink) ?>" readonly>
        <button onclick="copyRefLink()">Copy</button>
      </div>
    </div>

    <div class="commission-card">
      <div class="commission-info">
        Users who register through the link and purchase the plan will receive corresponding commissions.
      </div>
      <div class="commission-level">LV1-<?= $rates[1] ?>%</div>
      <div class="commission-level">LV2-<?= $rates[2] ?>%</div>
      <div class="commission-level">LV3-<?= $rates[3] ?>%</div>
    </div>

  </div>

</div>

<?php
$extraJs = "
function copyRefLink(){
  var el = document.getElementById('ref-link-input');
  var val = el.value;
  if(navigator.clipboard){
    navigator.clipboard.writeText(val).then(function(){
      showToast('Link copied!');
    }).catch(function(){
      fallbackCopy(el);
    });
  } else {
    fallbackCopy(el);
  }
}
function fallbackCopy(el){
  el.select();
  el.setSelectionRange(0, 9999);
  document.execCommand('copy');
  showToast('Link copied!');
}
function showToast(msg){
  var existing = document.getElementById('share-toast');
  if(existing) existing.remove();
  var t = document.createElement('div');
  t.id = 'share-toast';
  t.textContent = msg;
  t.style.cssText = 'position:fixed;bottom:82px;left:50%;transform:translateX(-50%);background:rgba(40,40,40,0.88);color:#fff;padding:9px 22px;border-radius:22px;font-size:13px;font-family:Poppins,sans-serif;z-index:9999;white-space:nowrap;pointer-events:none;transition:opacity 0.3s';
  document.body.appendChild(t);
  setTimeout(function(){
    t.style.opacity='0';
    setTimeout(function(){ t.remove(); }, 300);
  }, 1800);
}
";
?>
<?php include 'includes/footer.php'; ?>