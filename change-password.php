<?php
require_once 'includes/auth.php';
$pageTitle = 'Change Password';
$activeNav = 'me';
$subPage   = true;
$subTitle  = 'Infolist Change Password';
$userId    = (int)$currentUser['id'];
$success = $error = '';

if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='change_pw'){
    requireCsrf();
    $old  = $_POST['old_password']??'';
    $new  = $_POST['new_password']??'';
    $new2 = $_POST['new_password2']??'';
    if(!$old||!$new||!$new2){ $error='Please fill in all fields.'; }
    elseif(!password_verify($old,$currentUser['password'])){ $error='Old password is incorrect.'; }
    elseif(strlen($new)<6){ $error='New password must be at least 6 characters.'; }
    elseif($new!==$new2){ $error='New passwords do not match.'; }
    else{
        DB::execute('UPDATE users SET password=? WHERE id=?',[password_hash($new,PASSWORD_BCRYPT),$userId]);
        auditLog('change_password','',$userId);
        $success='Password changed successfully.';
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
  <input type="hidden" name="action" value="change_pw">
  <div class="form-group">
    <label>Old Infolist Password</label>
    <input type="password" name="old_password" placeholder="Please enter your old Infolist Password" required>
  </div>
  <div class="form-group">
    <label>New Infolist Password</label>
    <input type="password" name="new_password" placeholder="Please new Infolist Password" required minlength="6">
  </div>
  <div class="form-group">
    <label>New Infolist Password 2</label>
    <input type="password" name="new_password2" placeholder="Please new Infolist Password again" required>
  </div>
  <button type="submit" class="btn-primary" style="margin-top:8px">Confirm</button>
</form>

<?php include 'includes/footer.php'; ?>
