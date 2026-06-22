<?php
require_once 'includes/auth.php';
$pageTitle = 'Home';
$activeNav = 'home';
$userId    = (int)$currentUser['id'];

$balance     = (float)$currentUser['balance'];
$plans       = DB::fetchAll("SELECT * FROM plans WHERE is_active=1 ORDER BY sort_order,price ASC");
$csLink      = getSetting('cs_direct_link', getSetting('support_whatsapp', ''));

$activePurchases = DB::fetchAll("SELECT plan_id, COUNT(*) as cnt FROM investments WHERE user_id=? AND status='active' GROUP BY plan_id", [$userId]);
$activeCounts    = array_column($activePurchases, 'cnt', 'plan_id');

include 'includes/header.php';
?>

<?php if(isset($_GET['invested'])): ?>
<div class="alert alert-success" style="margin:14px 14px 0">
  <i class="fa-solid fa-circle-check"></i> Plan purchased! Daily earnings start tomorrow.
</div>
<?php endif; ?>

<!-- PAGE BACKGROUND — very light pink -->
<div style="background:linear-gradient(180deg,#eef9f1 0%,#f8fcf9 52%,#f4faf6 100%);min-height:100vh;padding-bottom:80px">

<!-- BANNER SLIDER — sits directly on background, no card wrapper -->
<div style="padding:14px 14px 10px">
  <div id="banner-slider" style="width:100%;height:185px;overflow:hidden;position:relative;border-radius:18px;">
    <div id="banner-track" style="display:flex;width:200%;height:185px;transition:transform 0.55s ease-in-out;will-change:transform">
      <div style="width:50%;height:185px;flex-shrink:0">
        <img src="<?= BASE_URL ?>/uploads/banner_1.jpg" alt="Molto"
             style="width:100%;height:185px;object-fit:cover;display:block;border-radius:18px"
             onerror="this.style.display='none'">
      </div>
      <div style="width:50%;height:185px;flex-shrink:0">
        <img src="<?= BASE_URL ?>/uploads/banner_2.jpg" alt="Molto"
             style="width:100%;height:185px;object-fit:cover;display:block;border-radius:18px"
             onerror="this.style.display='none'">
      </div>
    </div>
    <!-- Dot indicators -->
    <div style="position:absolute;bottom:10px;left:50%;transform:translateX(-50%);display:flex;gap:6px">
      <div class="banner-dot" id="dot-0" style="width:8px;height:8px;border-radius:50%;background:#fff;opacity:1;transition:opacity .3s;cursor:pointer" onclick="goSlide(0)"></div>
      <div class="banner-dot" id="dot-1" style="width:8px;height:8px;border-radius:50%;background:#fff;opacity:.4;transition:opacity .3s;cursor:pointer" onclick="goSlide(1)"></div>
    </div>
  </div>
</div>

<!-- QUICK ACTIONS — floats in centre with side margins, full rounded corners, not touching walls -->
<div style="background:var(--primary);border-radius:18px;margin:0 14px 12px;padding:6px 0 10px;overflow:hidden">
  <!-- QUICK ACTIONS — 5 items with box icons on purple bg -->
  <div class="quick-actions" style="margin:0;padding-bottom:0">
    <a href="<?= BASE_URL ?>/deposit.php" class="quick-action-item">
      <div class="qa-icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
          <line x1="6" y1="15" x2="10" y2="15"/>
        </svg>
      </div>
      <span>Recharge</span>
    </a>
    <?php if(featureEnabled('withdrawal_enabled')): ?>
    <a href="<?= BASE_URL ?>/withdraw.php" class="quick-action-item">
      <div class="qa-icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M12 10v4M10 12h4"/>
        </svg>
      </div>
      <span>Withdraw</span>
    </a>
    <?php else: ?>
    <a href="#" class="quick-action-item" style="opacity:.5;pointer-events:none">
      <div class="qa-icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M12 10v4M10 12h4"/>
        </svg>
      </div>
      <span>Withdraw</span>
    </a>
    <?php endif; ?>
    <?php
    $channelLink = getSetting('channel_link','');
    $channelHref = $channelLink ?: BASE_URL.'/share.php';
    ?>
    <a href="<?= clean($channelHref) ?>" <?= $channelLink?'target="_blank" rel="noopener"':'' ?> class="quick-action-item">
      <div class="qa-icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
        </svg>
      </div>
      <span>Channel</span>
    </a>
    <a href="<?= $csLink ? clean($csLink) : BASE_URL.'/customer-service.php' ?>"
       <?= $csLink?'target="_blank" rel="noopener"':'' ?> class="quick-action-item">
      <div class="qa-icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 18v-6a9 9 0 0118 0v6"/><path d="M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3z"/>
        </svg>
      </div>
      <span>Service</span>
    </a>
    <a href="<?= BASE_URL ?>/me.php" class="quick-action-item">
      <div class="qa-icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
      </div>
      <span>Download</span>
    </a>
  </div>
</div>

<!-- PLAN CARDS — on light pink background -->
<div style="padding-top:6px">
<?php if(empty($plans)): ?>
  <div class="empty-card" style="margin:0 14px">No plans available right now.</div>
<?php else: ?>
<?php foreach($plans as $p):
  $userCount  = (int)($activeCounts[$p['id']] ?? 0);
  $limitTotal = (int)$p['limit_per_user'];
  $isPresale  = (bool)($p['is_presale'] ?? 0);
  $atLimit    = ($limitTotal > 0 && $userCount >= $limitTotal);
  $imgSrc = !empty($p['image']) ? BASE_URL.'/uploads/plans/'.clean($p['image']) : '';
?>
<div class="plan-card">
  <!-- Product image area — purple gradient bg with image on top -->
  <div class="plan-card-img">
    <?php if(!empty($p['image'])): ?>
      <img src="<?= $imgSrc ?>" alt="<?= clean($p['name']) ?>"
           onerror="this.style.display='none'">
    <?php endif; ?>
    <div class="plan-limit">Limit <?= $userCount ?>/<?= $limitTotal ?></div>
  </div>

  <!-- 2x2 stats grid -->
  <div class="plan-stats-grid">
    <div class="plan-stat">
      <div class="plan-stat-val"><?= formatINR((float)$p['price']) ?></div>
      <div class="plan-stat-lab">Price</div>
    </div>
    <div class="plan-stat">
      <div class="plan-stat-val"><?= formatINR((float)$p['daily_income']) ?></div>
      <div class="plan-stat-lab">Daily income</div>
    </div>
    <div class="plan-stat">
      <div class="plan-stat-val"><?= $p['duration_days'] ?></div>
      <div class="plan-stat-lab">Days</div>
    </div>
    <div class="plan-stat">
      <div class="plan-stat-val"><?= formatINR((float)$p['total_income']) ?></div>
      <div class="plan-stat-lab">Total profit</div>
    </div>
  </div>

  <?php if($isPresale): ?>
  <button class="plan-buy-btn" style="background:#9e9e9e;cursor:not-allowed" disabled>Pre-sale</button>
  <?php elseif($atLimit): ?>
  <button class="plan-buy-btn" style="background:#9e9e9e;cursor:not-allowed" disabled>Limit Reached</button>
  <?php else: ?>
  <button class="plan-buy-btn"
          onclick="buyPlan(<?= $p['id'] ?>,<?= (float)$p['price'] ?>,<?= $limitTotal ?>,'<?= clean($p['name']) ?>')">
    <i class="fa-solid fa-cart-shopping"></i> Buy now
  </button>
  <?php endif; ?>
</div>
<?php endforeach; ?>
<?php endif; ?>

</div><!-- /plan cards -->
</div><!-- /PAGE WRAPPER -->

<!-- FLOATING CUSTOMER SERVICE — animated avatar style -->
<?php
$csTarget   = $csLink ?: (BASE_URL.'/customer-service.php');
$csExternal = !empty($csLink);
?>
<a href="<?= clean($csTarget) ?>" <?= $csExternal?'target="_blank" rel="noopener"':'' ?>
   style="position:fixed;bottom:200px;right:14px;z-index:90;width:60px;height:60px;display:block;text-decoration:none;filter:drop-shadow(0 4px 12px rgba(0,0,0,.35))">
  <div style="width:60px;height:60px;border-radius:50%;overflow:hidden;background:linear-gradient(135deg,#f97316,#fb923c)">
    <img src="<?= BASE_URL ?>/uploads/cs_logo.png" alt="Support"
         style="width:60px;height:60px;object-fit:cover;object-position:center top;display:block;border-radius:50%"
         onerror="this.style.display='none';this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;width:60px;height:60px\'><svg width=\'28\' height=\'28\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'#fff\' stroke-width=\'2.2\'><path d=\'M3 18v-6a9 9 0 0118 0v6\'/><path d=\'M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3z\'/></svg></div>'">
  </div>
</a>

<!-- BUY CONFIRM MODAL -->
<div id="buy-modal" class="modal-overlay" style="display:none">
  <div class="modal-box">
    <button class="modal-close" onclick="document.getElementById('buy-modal').style.display='none'">
      <i class="fa-solid fa-xmark"></i>
    </button>
    <div style="font-size:16px;font-weight:700;margin-bottom:6px" id="modal-plan-name">Buy Plan</div>
    <div style="font-size:13px;color:var(--t3);margin-bottom:10px">
      Your balance: <strong style="color:var(--primary)"><?= formatINR($balance) ?></strong>
    </div>
    <div style="font-size:14px;margin-bottom:4px">Price: <strong id="modal-plan-price" style="color:var(--primary)"></strong></div>
    <div style="font-size:12px;color:var(--err);margin-bottom:14px;min-height:18px" id="modal-balance-status"></div>
    <form method="POST" action="<?= BASE_URL ?>/api/invest.php" id="buy-form">
      <?= csrfField() ?>
      <input type="hidden" name="plan_id" id="modal-plan-id">
      <button type="submit" class="btn-primary" id="buy-submit-btn">
        <i class="fa-solid fa-cart-shopping"></i> Confirm Purchase
      </button>
    </form>
    <button type="button" onclick="document.getElementById('buy-modal').style.display='none'"
            class="btn-outline" style="margin-top:10px">Cancel</button>
  </div>
</div>

<?php
$extraJs = "
var currentSlide=0,totalSlides=2,sliderTimer=null;
function goSlide(n){
  currentSlide=n;
  var t=document.getElementById('banner-track');
  if(t) t.style.transform='translateX(-'+(n*50)+'%)';
  document.querySelectorAll('.banner-dot').forEach(function(d,i){d.style.opacity=i===n?'1':'0.4';});
}
function nextSlide(){goSlide((currentSlide+1)%totalSlides);}
function startSlider(){sliderTimer=setInterval(nextSlide,3500);}
startSlider();
var sl=document.getElementById('banner-slider');
if(sl){sl.addEventListener('touchstart',function(){clearInterval(sliderTimer);});sl.addEventListener('touchend',function(){startSlider();});}
function buyPlan(id,price,limit,name){
  document.getElementById('modal-plan-id').value=id;
  document.getElementById('modal-plan-name').textContent=name;
  document.getElementById('modal-plan-price').textContent='₹'+price.toLocaleString('en-IN',{minimumFractionDigits:2});
  var bal=".number_format($balance,2,'.',''). ";
  var ok=bal>=price;
  document.getElementById('modal-balance-status').textContent=ok?'':'Insufficient balance — please recharge first.';
  document.getElementById('buy-submit-btn').disabled=!ok;
  document.getElementById('buy-modal').style.display='flex';
}
document.getElementById('buy-form').addEventListener('submit',function(){
  document.getElementById('buy-submit-btn').disabled=true;
  document.getElementById('buy-submit-btn').innerHTML='<i class=\"fa-solid fa-circle-notch fa-spin\"></i> Processing...';
});
";
?>
<?php include 'includes/footer.php'; ?>
