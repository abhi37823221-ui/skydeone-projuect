<?php
require_once 'includes/auth.php';
$pageTitle  = 'Withdraw';
$activeNav  = 'home';
$subPage    = true;
$subTitle   = 'Withdraw';
$userId     = (int)$currentUser['id'];
$minWdr     = (float)getSetting('min_withdrawal','120');
$feePct     = (float)getSetting('withdrawal_fee_percent','0');
$startHour  = (int)getSetting('withdrawal_start_hour','7');
$endHour    = (int)getSetting('withdrawal_end_hour','17');
$isOpen     = isWithdrawalHour();
$success = $error = '';

if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='withdraw'){
    requireCsrf();
    if(!featureEnabled('withdrawal_enabled')){ $error='Withdrawals are currently disabled.'; }
    elseif(!$isOpen){ $error="Withdrawals are only open ".sprintf('%02d:00am-%02d:00pm',$startHour,$endHour-12)."."; }
    else{
        $wpw    = $_POST['withdrawal_password']??'';
        $amount = (float)($_POST['amount']??0);
        $fresh  = DB::fetchOne('SELECT balance,withdrawal_password,account_name,account_number,ifsc FROM users WHERE id=?',[$userId]);
        $balance = (float)$fresh['balance'];
        if(empty($fresh['account_number'])){ $error='Please bind your bank card first before withdrawing.'; }
        elseif(empty($fresh['withdrawal_password'])||!password_verify($wpw,$fresh['withdrawal_password'])){ $error='Incorrect withdrawal password.'; }
        elseif($amount<=0){ $error='Please enter a valid amount.'; }
        elseif($amount<$minWdr){ $error='Minimum withdrawal is ₹'.number_format($minWdr,0).'.'; }
        elseif($amount>$balance){ $error='Insufficient balance (₹'.number_format($balance,2).').'; }
        else{
            $fee=$round=round($amount*$feePct/100,2);
            $net=round($amount-$fee,2);
            $pdo=DB::getInstance(); $pdo->beginTransaction();
            try{
                $stmt=DB::executeStmt('UPDATE users SET balance=balance-?,total_withdrawn=total_withdrawn+? WHERE id=? AND balance>=?',[$amount,$amount,$userId,$amount]);
                if($stmt->rowCount()<1){ $pdo->rollBack(); $error='Insufficient balance.'; }
                else{
                    DB::execute("INSERT INTO withdrawals (user_id,amount,fee,net_amount,account_name,account_number,ifsc,status) VALUES (?,?,?,?,?,?,?,'pending')",
                        [$userId,$amount,$fee,$net,$fresh['account_name'],$fresh['account_number'],$fresh['ifsc']??'']);
                    recordTransaction($userId,'withdrawal',$amount,'Withdrawal — ₹'.number_format($amount,2),generateRef('WDR'),'pending');
                    auditLog('withdrawal',"₹{$amount}",$userId);
                    $pdo->commit();
                    $success='Withdrawal of ₹'.number_format($net,2).' submitted! Processing within 1-24 hours.';
                    $currentUser=getUserById($userId);
                }
            }catch(Exception $e){ $pdo->rollBack(); $error='Withdrawal failed. Please try again.'; }
        }
    }
}

$balance = (float)$currentUser['balance'];
$history = DB::fetchAll("SELECT * FROM withdrawals WHERE user_id=? ORDER BY created_at DESC LIMIT 6",[$userId]);
include 'includes/header.php';
?>

<!-- PAGE WRAPPER — white background -->
<div style="background:#fff;min-height:100vh;padding:16px;padding-bottom:80px">

<!-- RECHARGE/WITHDRAW TABS — white bg, active tab filled purple -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:0;border-radius:10px;overflow:hidden;margin-bottom:16px;box-shadow:0 2px 8px rgba(0,0,0,.08)">
  <a href="<?= BASE_URL ?>/deposit.php"
     style="background:#fff;color:var(--primary);padding:14px;text-align:center;font-size:14px;font-weight:700;display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none">
    <i class="fa-solid fa-credit-card"></i> Recharge
  </a>
  <div style="background:var(--primary);color:#fff;padding:14px;text-align:center;font-size:14px;font-weight:700;display:flex;align-items:center;justify-content:center;gap:8px">
    <i class="fa-solid fa-circle-dollar-to-slot"></i> Withdraw
  </div>
</div>

<?php if($error):?><div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i><?= clean($error)?></div><?php endif;?>
<?php if($success):?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i><?= clean($success)?></div><?php endif;?>

<?php if(!$isOpen): ?>
<div class="alert alert-warning"><i class="fa-solid fa-clock"></i>
  Withdrawals open <?= sprintf('%02d:00am-%02d:00pm',$startHour,$endHour-12) ?> only.
</div>
<?php endif; ?>

<!-- WITHDRAW FORM — white card -->
<div style="background:#fff;border-radius:14px;padding:18px;margin-bottom:14px;box-shadow:0 2px 12px rgba(0,0,0,.07)">
  <form method="POST">
    <?= csrfField() ?>
    <input type="hidden" name="action" value="withdraw">

    <div style="font-size:13px;font-weight:600;color:var(--t2);margin-bottom:10px">Amount</div>

    <!-- Amount input -->
    <div style="display:flex;align-items:center;border:1.5px solid #e8e8e8;border-radius:10px;background:#f7f7f7;padding:13px 14px;gap:10px;margin-bottom:10px">
      <span style="font-size:18px;color:var(--t3)">₹</span>
      <input type="number" name="amount" placeholder="Enter Amount" min="<?= $minWdr ?>" max="<?= $balance ?>"
             step="1" required inputmode="numeric"
             style="border:none;background:transparent;font-size:14px;outline:none;flex:1;font-family:inherit;color:var(--t1)">
    </div>

    <div style="font-size:13px;color:var(--t2);margin-bottom:14px">
      Balance: <strong style="color:var(--t1)">₹<?= number_format($balance,2) ?></strong>
    </div>

    <!-- Withdrawal password -->
    <div style="display:flex;align-items:center;border:1.5px solid #e8e8e8;border-radius:10px;background:#f7f7f7;padding:13px 14px;gap:10px;margin-bottom:18px">
      <i class="fa-solid fa-lock" style="color:#bbb;font-size:16px"></i>
      <input type="password" name="withdrawal_password" placeholder="Withdrawal password"
             style="border:none;background:transparent;font-size:14px;outline:none;flex:1;font-family:inherit;color:var(--t1)" required>
    </div>

    <button type="submit"
            style="width:100%;background:var(--primary);color:#fff;border:none;border-radius:10px;padding:15px;font-size:15px;font-weight:700;cursor:pointer"
            <?= (!$isOpen||!featureEnabled('withdrawal_enabled'))?'disabled':'' ?>>
      Withdraw
    </button>
  </form>
</div>

<!-- BANK DETAILS CARD — white card -->
<div style="background:#fff;border-radius:14px;padding:18px;margin-bottom:14px;box-shadow:0 2px 12px rgba(0,0,0,.07)">
  <?php if(!empty($currentUser['account_number'])): ?>
  <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f0f0">
    <span style="font-size:13px;color:var(--t2)">Real Name</span>
    <span style="font-size:13px;font-weight:600"><?= clean($currentUser['account_name']??'—') ?></span>
  </div>
  <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f0f0">
    <span style="font-size:13px;color:var(--t2)">IFSC</span>
    <span style="font-size:13px;font-weight:600"><?= clean($currentUser['ifsc']??'—') ?></span>
  </div>
  <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f0f0">
    <span style="font-size:13px;color:var(--t2)">Account Number</span>
    <span style="font-size:13px;font-weight:600"><?= clean($currentUser['account_number']) ?></span>
  </div>
  <?php endif; ?>
  <a href="<?= BASE_URL ?>/bind-bank.php"
     style="display:flex;align-items:center;justify-content:center;gap:8px;padding:14px 0 4px;color:var(--primary);font-size:14px;font-weight:600;text-decoration:none">
    <i class="fa-solid fa-gear"></i> Bind Bank Card
  </a>
</div>

<!-- INFO NOTES -->
<div style="border-left:4px solid var(--primary);background:#fff;padding:12px 14px;border-radius:0 8px 8px 0;margin-bottom:8px;font-size:13px;font-weight:600;color:var(--primary)">
  Minimum withdrawal: <?= number_format($minWdr,0) ?>rs
</div>
<div style="border-left:4px solid var(--primary);background:#fff;padding:12px 14px;border-radius:0 8px 8px 0;margin-bottom:8px;font-size:13px;font-weight:600;color:var(--primary)">
  Withdrawal time: <?= sprintf('%02d:00am-%02d:00pm',$startHour,$endHour-12) ?>
</div>
<div style="border-left:4px solid var(--primary);background:#fff;padding:12px 14px;border-radius:0 8px 8px 0;margin-bottom:14px;font-size:13px;font-weight:600;color:var(--primary)">
  Funds will arrive within 1-24 hours after withdrawal.
</div>

<!-- HISTORY -->
<?php if(!empty($history)): ?>
<div style="background:#fff;border-radius:14px;padding:18px;box-shadow:0 2px 12px rgba(0,0,0,.07)">
  <div style="font-size:13px;font-weight:700;margin-bottom:12px">Withdrawal History</div>
  <?php foreach($history as $w): ?>
  <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #f0f0f0">
    <div>
      <div style="font-size:13px;font-weight:600">₹<?= number_format((float)$w['amount'],2) ?></div>
      <div style="font-size:11px;color:var(--t3)"><?= timeAgo($w['created_at']) ?></div>
    </div>
    <?= statusBadge($w['status']) ?>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

</div><!-- /PAGE WRAPPER -->

<?php include 'includes/footer.php'; ?>
