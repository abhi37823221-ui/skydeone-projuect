<?php
require_once 'includes/auth.php';
require_once 'includes/watchpay.php';
$pageTitle = 'Recharge';
$activeNav = 'home';
$subPage   = true;
$subTitle  = 'Recharge';
$userId    = (int)$currentUser['id'];
$balance   = (float)$currentUser['balance'];
$minDep    = (float)getSetting('min_deposit', '490');

$wp        = new WatchPay();
$hasAutoGw = $wp->isConfigured();

// Handle manual bank deposit (PAY-B)
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'manual_deposit') {
    requireCsrf();
    $amount = (float)($_POST['amount'] ?? 0);
    $txnId  = trim($_POST['transaction_id'] ?? '');
    if ($amount < $minDep)         { $error = 'Minimum recharge is ₹'.(int)$minDep.'.'; }
    elseif (empty($txnId))         { $error = 'Please enter your UTR / Transaction ID.'; }
    elseif (DB::scalar('SELECT COUNT(*) FROM deposits WHERE transaction_id=?', [$txnId]) > 0)
                                   { $error = 'This transaction ID has already been submitted.'; }
    else {
        DB::execute("INSERT INTO deposits (user_id,amount,transaction_id,status) VALUES (?,?,?,'pending')",
            [$userId, $amount, $txnId]);
        recordTransaction($userId, 'deposit', $amount, "Manual deposit — Ref: {$txnId}", $txnId, 'pending');
        auditLog('manual_deposit', "₹{$amount} txn {$txnId}", $userId);
        $success = 'Recharge submitted! Your balance will be credited within 30 minutes.';
    }
}
if (isset($_GET['status']) && $_GET['status'] === 'return') {
    $success = 'Payment submitted! Your balance will be credited shortly.';
}

$bankName  = getSetting('naira_bank_name', '');
$bankAccNo = getSetting('naira_account_number', '');
$bankAccNm = getSetting('naira_account_name', '');
$hasManual = ($bankName || $bankAccNo);

$recentDeps = DB::fetchAll(
    "SELECT * FROM deposits WHERE user_id=? ORDER BY created_at DESC LIMIT 5",
    [$userId]
);

// Preset amounts
$presets = [490, 1860, 4450, 11850, 16850, 35000, 55000];

include 'includes/header.php';
?>

<?php if ($error):  ?><div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i> <?= clean($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= clean($success) ?></div><?php endif; ?>

<!-- RECHARGE / WITHDRAW TABS -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;background:#fff;border-radius:12px;padding:8px;margin-bottom:16px;box-shadow:0 2px 8px rgba(0,0,0,.08)">
  <div style="background:var(--primary);color:#fff;padding:16px 14px;text-align:center;font-size:15px;font-weight:700;display:flex;align-items:center;justify-content:center;gap:8px;border-radius:10px">
    <i class="fa-solid fa-credit-card"></i> Recharge
  </div>
  <a href="<?= BASE_URL ?>/withdraw.php"
    style="background:#fff;color:var(--primary);padding:16px 14px;text-align:center;font-size:15px;font-weight:700;display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;border-radius:10px">
    <i class="fa-solid fa-wallet"></i> Withdraw
  </a>
</div>

<!-- PRESET AMOUNT BUTTONS (6 presets, 3×2 grid) -->
<div class="card" style="margin-bottom:14px;padding:14px">
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:16px">
    <?php foreach ($presets as $idx => $preset): ?>
    <button type="button"
            id="preset-<?= $preset ?>"
            onclick="selectPreset(<?= $preset ?>)"
            style="padding:14px 8px;border-radius:8px;border:1.5px solid #ddd;background:<?= $idx===0?'var(--primary)':'#f5f5f5' ?>;color:<?= $idx===0?'#fff':'#333' ?>;font-size:15px;font-weight:700;cursor:pointer;font-family:inherit;transition:all .15s">
      <?= number_format($preset) ?>
    </button>
    <?php endforeach; ?>
  </div>

  <!-- Balance display -->
  <div style="font-size:14px;color:#333;margin-bottom:12px;font-weight:500">
    Balance : <span style="color:var(--primary)">₹ <?= number_format($balance, 2) ?></span>
  </div>

  <!-- Amount input with ₹ prefix -->
  <div style="display:flex;align-items:center;background:#f5f5f5;border-radius:10px;padding:14px 16px;margin-bottom:16px">
    <span style="font-size:18px;color:#999;margin-right:10px;font-weight:500">₹</span>
    <input type="number" id="recharge-amount"
           placeholder="Enter Recharge Amount"
           value="<?= $presets[0] ?>"
           min="<?= $minDep ?>" step="1" inputmode="numeric"
           style="flex:1;border:none;background:transparent;font-size:15px;color:#333;outline:none;font-family:inherit"
           oninput="onAmountInput(this.value)">
  </div>

  <!-- PAY-A / PAY-B Selection -->
  <div style="background:#fff;border:1.5px solid #eee;border-radius:12px;padding:4px;margin-bottom:16px">
    <!-- PAY-A -->
    <div id="payopt-A"
         onclick="selectPayMethod('A')"
         style="display:flex;align-items:center;gap:12px;padding:14px;border-radius:10px;background:var(--primary);cursor:pointer;margin-bottom:4px">
      <div style="width:22px;height:22px;border-radius:4px;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0">
        <i class="fa-solid fa-check" id="check-A" style="color:var(--primary);font-size:13px"></i>
      </div>
      <span id="paylabel-A" style="font-size:15px;font-weight:700;color:#fff">PAY-A</span>
    </div>
    <!-- PAY-B -->
    <div id="payopt-B"
         onclick="selectPayMethod('B')"
         style="display:flex;align-items:center;gap:12px;padding:14px;border-radius:10px;background:#fff;cursor:pointer;border:1.5px solid #eee">
      <div style="width:22px;height:22px;border-radius:4px;border:2px solid #ccc;display:flex;align-items:center;justify-content:center;flex-shrink:0">
        <i class="fa-solid fa-check" id="check-B" style="color:transparent;font-size:13px"></i>
      </div>
      <span id="paylabel-B" style="font-size:15px;font-weight:700;color:#333">PAY-B</span>
    </div>
  </div>

  <!-- Hidden inputs -->
  <input type="hidden" id="selected-pay-method" value="A">
  <?= csrfField() ?>

  <!-- PAY BUTTON — dynamic label -->
  <button type="button" id="pay-btn" onclick="submitRecharge()"
    style="width:100%;padding:16px;border-radius:50px;background:linear-gradient(135deg,var(--primary),var(--primary-l));color:#fff;border:none;font-size:17px;font-weight:700;cursor:pointer;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:8px;transition:opacity .2s">
    Pay <?= number_format($presets[0]) ?>rs
  </button>
</div>

<!-- PAY-B MANUAL BANK FORM (hidden by default, shown when PAY-B selected) -->
<?php if ($hasManual): ?>
<div id="payb-form" style="display:none">
  <div class="card" style="margin-bottom:14px">
    <div style="font-size:13px;font-weight:700;margin-bottom:12px">Bank Transfer Details</div>
    <div style="background:#edf8f0;border-radius:12px;padding:12px;margin-bottom:14px">
      <?php if ($bankName): ?>
      <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #e8d0e8">
        <span style="font-size:12px;color:var(--t3)">Bank</span>
        <span style="font-size:13px;font-weight:600"><?= clean($bankName) ?></span>
      </div>
      <?php endif; ?>
      <?php if ($bankAccNo): ?>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #e8d0e8">
        <span style="font-size:12px;color:var(--t3)">Account No</span>
        <div style="display:flex;align-items:center;gap:8px">
          <span style="font-size:13px;font-weight:700;color:var(--primary)"><?= clean($bankAccNo) ?></span>
          <button onclick="copyText('<?= clean($bankAccNo) ?>')" type="button"
                  style="background:var(--primary);color:#fff;border:none;border-radius:6px;padding:3px 10px;font-size:11px;cursor:pointer">Copy</button>
        </div>
      </div>
      <?php endif; ?>
      <?php if ($bankAccNm): ?>
      <div style="display:flex;justify-content:space-between;padding:6px 0">
        <span style="font-size:12px;color:var(--t3)">Name</span>
        <span style="font-size:13px;font-weight:600"><?= clean($bankAccNm) ?></span>
      </div>
      <?php endif; ?>
    </div>
    <form method="POST">
      <?= csrfField() ?>
      <input type="hidden" name="action" value="manual_deposit">
      <div class="form-group" style="margin-bottom:12px">
        <label>Amount (₹)</label>
        <input type="number" name="amount" id="manual-amount" placeholder="Min: ₹<?= (int)$minDep ?>" min="<?= $minDep ?>" step="1" required inputmode="numeric">
      </div>
      <div class="form-group" style="margin-bottom:14px">
        <label>UTR / Transaction ID</label>
        <input type="text" name="transaction_id" placeholder="Your bank reference number" required>
      </div>
      <button type="submit" class="btn-primary">
        <i class="fa-solid fa-paper-plane"></i> Submit Recharge
      </button>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- RECENT HISTORY -->
<?php if (!empty($recentDeps)): ?>
<div class="card">
  <div style="font-size:13px;font-weight:700;margin-bottom:12px">Recent Recharges</div>
  <?php foreach ($recentDeps as $d): ?>
  <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #f5e6ff">
    <div>
      <div style="font-size:13px;font-weight:600"><?= formatINR((float)$d['amount']) ?></div>
      <div style="font-size:11px;color:var(--t3)"><?= clean($d['transaction_id'] ?? '—') ?> · <?= timeAgo($d['created_at']) ?></div>
    </div>
    <?= statusBadge($d['status']) ?>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php
$csrfTokenVal = csrfToken();
$presetJson   = json_encode($presets);
$minDepVal    = (int)$minDep;
$apiUrl       = BASE_URL.'/api/watchpay-deposit.php';
$hasAutoGwInt = $hasAutoGw ? 1 : 0;
$hasManualInt = $hasManual ? 1 : 0;

$extraJs = <<<JS
var selectedPreset = {$presets[0]};
var selectedMethod = 'A';
var presets = {$presetJson};
var minDep  = {$minDepVal};
var hasAutoGw = {$hasAutoGwInt};
var hasManual = {$hasManualInt};
var csrfToken = '{$csrfTokenVal}';
var apiUrl = '{$apiUrl}';

function selectPreset(val){
  selectedPreset = val;
  // Update button styles
  presets.forEach(function(p){
    var btn = document.getElementById('preset-'+p);
    if(btn){
      btn.style.background = (p===val) ? 'var(--primary)' : '#f5f5f5';
      btn.style.color      = (p===val) ? '#fff' : '#333';
      btn.style.border     = (p===val) ? '1.5px solid var(--primary)' : '1.5px solid #ddd';
    }
  });
  document.getElementById('recharge-amount').value = val;
  // Sync manual form amount if visible
  var ma = document.getElementById('manual-amount');
  if(ma) ma.value = val;
  updatePayBtn(val);
}

function onAmountInput(val){
  var num = parseInt(val)||0;
  // Deselect all presets
  presets.forEach(function(p){
    var btn = document.getElementById('preset-'+p);
    if(btn){ btn.style.background='#f5f5f5'; btn.style.color='#333'; btn.style.border='1.5px solid #ddd'; }
  });
  // Highlight if matches a preset
  if(document.getElementById('preset-'+num)){
    document.getElementById('preset-'+num).style.background='var(--primary)';
    document.getElementById('preset-'+num).style.color='#fff';
    document.getElementById('preset-'+num).style.border='1.5px solid var(--primary)';
    selectedPreset=num;
  }
  updatePayBtn(num);
}

function updatePayBtn(val){
  var btn=document.getElementById('pay-btn');
  if(btn) btn.innerHTML='<i class="fa-solid fa-bolt"></i> Pay '+formatNum(val)+'rs';
}

function formatNum(n){
  return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
}

function selectPayMethod(m){
  selectedMethod = m;
  // Update visual state
  var optA = document.getElementById('payopt-A');
  var optB = document.getElementById('payopt-B');
  var chkA = document.getElementById('check-A');
  var chkB = document.getElementById('check-B');
  var lblA = document.getElementById('paylabel-A');
  var lblB = document.getElementById('paylabel-B');
  var paybForm = document.getElementById('payb-form');

  if(m==='A'){
    optA.style.background='var(--primary)';
    optB.style.background='#fff';
    chkA.style.color='var(--primary)';
    chkB.style.color='transparent';
    lblA.style.color='#fff';
    lblB.style.color='#333';
    optA.style.border='none';
    optB.style.border='1.5px solid #eee';
    if(paybForm) paybForm.style.display='none';
  } else {
    optB.style.background='var(--primary)';
    optA.style.background='#fff';
    chkB.style.color='var(--primary)';
    chkA.style.color='transparent';
    lblB.style.color='#fff';
    lblA.style.color='#333';
    optB.style.border='none';
    optA.style.border='1.5px solid #eee';
    if(paybForm) paybForm.style.display = hasManual ? 'block' : 'none';
  }
  document.getElementById('selected-pay-method').value = m;
}

function submitRecharge(){
  var amount = parseFloat(document.getElementById('recharge-amount').value)||0;
  if(amount < minDep){
    alert('Minimum recharge is ₹' + minDep);
    return;
  }
  // PAY-B = manual bank
  if(selectedMethod === 'B'){
    var f = document.getElementById('payb-form');
    if(f){ f.style.display='block'; f.scrollIntoView({behavior:'smooth'}); }
    return;
  }
  // PAY-A = WatchPay auto
  if(!hasAutoGw){
    alert('Payment gateway not configured. Please use PAY-B (bank transfer).');
    return;
  }
  var btn = document.getElementById('pay-btn');
  btn.disabled = true;
  btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Processing...';

  var fd = new FormData();
  fd.append('_csrf_token', csrfToken);
  fd.append('amount', amount);
  fd.append('pay_method', 'PAY-A');

  fetch(apiUrl, {method:'POST', body:fd})
    .then(function(r){ return r.json(); })
    .then(function(data){
      if(data.success && data.pay_url){
        window.location.href = data.pay_url;
      } else {
        alert(data.message || 'Payment error. Please try PAY-B (bank transfer).');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-bolt"></i> Pay '+formatNum(amount)+'rs';
      }
    })
    .catch(function(e){
      alert('Network error. Please try PAY-B (bank transfer).');
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-bolt"></i> Pay '+formatNum(amount)+'rs';
    });
}

function copyText(txt){
  navigator.clipboard.writeText(txt).then(function(){
    var t=document.createElement('div');
    t.textContent='Copied!';
    t.style.cssText='position:fixed;bottom:80px;left:50%;transform:translateX(-50%);background:#333;color:#fff;padding:10px 20px;border-radius:20px;font-size:13px;z-index:9999';
    document.body.appendChild(t);
    setTimeout(function(){t.remove();},2000);
  });
}
JS;
?>
<?php include 'includes/footer.php'; ?>
