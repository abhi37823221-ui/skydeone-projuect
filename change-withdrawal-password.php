<?php
require_once 'includes/auth.php';
$pageTitle = 'Change Withdrawal Password';
$activeNav = 'me';
$subPage   = true;
$subTitle  = 'Change Withdrawal Password';
$userId    = (int)$currentUser['id'];
$success = $error = '';

if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='change_wpw'){
    requireCsrf();
    $old  = $_POST['old_password']??'';
    $new  = $_POST['new_password']??'';
    $new2 = $_POST['new_password2']??'';
    if(!$old||!$new||!$new2){ $error='Please fill in all fields.'; }
    elseif(empty($currentUser['withdrawal_password'])||!password_verify($old,$currentUser['withdrawal_password'])){ $error='Old withdrawal password is incorrect.'; }
    elseif(strlen($new)<4){ $error='New password must be at least 4 characters.'; }
    elseif($new!==$new2){ $error='Passwords do not match.'; }
    else{
        DB::execute('UPDATE users SET withdrawal_password=? WHERE id=?',[password_hash($new,PASSWORD_BCRYPT),$userId]);
        auditLog('change_wpw','',$userId);
        $success='Withdrawal password changed successfully.';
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
  <input type="hidden" name="action" value="change_wpw">
  <div class="form-group">
    <label>Old Withdrawal Password</label>
    <input type="password" name="old_password" placeholder="Please enter old withdrawal password" required>
  </div>
  <div class="form-group">
    <label>New Withdrawal Password</label>
    <input type="password" name="new_password" placeholder="Please enter new withdrawal password" required minlength="4">
  </div>
  <div class="form-group">
    <label>Confirm New Password</label>
    <input type="password" name="new_password2" placeholder="Please confirm new withdrawal password" required>
  </div>
  <button type="submit" class="btn-primary" style="margin-top:8px">Confirm</button>
</form>

<?php include 'includes/footer.php'; ?>
