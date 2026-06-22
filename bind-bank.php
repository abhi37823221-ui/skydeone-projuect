<?php
require_once 'includes/auth.php';
$pageTitle = 'Bind Bank Card';
$activeNav = 'me';
$subPage   = true;
$subTitle  = 'Bind Wallet Address';
$userId    = (int)$currentUser['id'];
$success = $error = '';

if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='bind_bank'){
    requireCsrf();
    $name   = trim($_POST['account_name']??'');
    $ifsc   = strtoupper(trim($_POST['ifsc']??''));
    $accNo  = trim($_POST['account_number']??'');
    if(!$name||!$ifsc||!$accNo){ $error='Please fill in all fields.'; }
    else {
        DB::execute('UPDATE users SET account_name=?,ifsc=?,account_number=? WHERE id=?',[$name,$ifsc,$accNo,$userId]);
        auditLog('bind_bank','Bank card bound',$userId);
        $success='Bank card bound successfully.';
        $currentUser['account_name']=$name;
        $currentUser['ifsc']=$ifsc;
        $currentUser['account_number']=$accNo;
    }
}
include 'includes/header.php';
?>

<?php if($error):?><div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i><?= clean($error)?></div><?php endif;?>
<?php if($success):?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i><?= clean($success)?></div><?php endif;?>

<img src="<?= BASE_URL ?>/uploads/banner_1.jpg"
     onerror="this.src='<?= BASE_URL ?>/uploads/banner_2.jpg'"
     alt="Molto" class="page-banner" style="max-height:150px;object-fit:cover">

<form method="POST">
  <?= csrfField() ?>
  <input type="hidden" name="action" value="bind_bank">
  <div class="form-group">
    <label>Real Name</label>
    <input type="text" name="account_name" placeholder="Enter your real name" value="<?= clean($currentUser['account_name']??'') ?>" required>
  </div>
  <div class="form-group">
    <label>IFSC</label>
    <input type="text" name="ifsc" placeholder="Enter IFSC" value="<?= clean($currentUser['ifsc']??'') ?>" style="text-transform:uppercase" required>
  </div>
  <div class="form-group">
    <label>Bank Account Number</label>
    <input type="text" name="account_number" placeholder="Enter Bank Account Number" value="<?= clean($currentUser['account_number']??'') ?>" inputmode="numeric" required>
  </div>
  <button type="submit" class="btn-primary" style="margin-top:8px">Confirm</button>
</form>

<?php include 'includes/footer.php'; ?>
