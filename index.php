<?php
// 1. SESSION & INCLUDES
require_once 'includes/config.php';  // config.php handles session_start() and BASE_URL
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (!empty($_SESSION['user_id'])) { 
    header('Location: '.BASE_URL.'/dashboard.php'); 
    exit; 
}

$error      = ''; 
$success    = ''; 
$active_tab = 'login'; // controls which tab shows after a page reload

// 2. FORM HANDLING
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = trim($_POST['action']   ?? '');
    $phone    = trim($_POST['phone']    ?? '');
    $password = $_POST['password']      ?? '';

    // ── LOGIN ────────────────────────────────────────────────────────────────
    if ($action === 'login') {
        $active_tab = 'login';
        try {
            $user = DB::fetchOne("SELECT * FROM users WHERE phone = ? LIMIT 1", [$phone]);

            if ($user && password_verify($password, $user['password'])) {
                if (!$user['is_active']) {
                    $error = "Your account has been suspended. Please contact support.";
                } else {
                    $_SESSION['user_id']     = $user['id'];
                    $_SESSION['fingerprint'] = md5(($_SERVER['HTTP_USER_AGENT'] ?? '') . getClientIp());
                    header('Location: '.BASE_URL.'/dashboard.php');
                    exit;
                }
            } else {
                $error = "Invalid phone number or password.";
            }
        } catch (PDOException $e) {
            $error = "System error. Please try again later.";
            error_log("Login PDO error: " . $e->getMessage());
        }

    // ── REGISTER ─────────────────────────────────────────────────────────────
    } elseif ($action === 'register') {
        $active_tab      = 'register';
        $confirm         = $_POST['confirm_password']    ?? '';
        $withdraw        = $_POST['withdrawal_password'] ?? '';
        $invitation_code = strtoupper(trim($_POST['invitation_code'] ?? ''));

        if (empty($phone) || empty($password) || empty($confirm) || empty($withdraw)) {
            $error = "All fields are required.";
        } elseif (strlen(preg_replace('/\D/', '', $phone)) < 10) {
            $error = "Please enter a valid 10-digit phone number.";
        } elseif ($password !== $confirm) {
            $error = "Passwords do not match.";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters.";
        } else {
            try {
                // Check if phone already registered
                $existing = DB::fetchOne("SELECT id FROM users WHERE phone = ?", [$phone]);
                if ($existing) {
                    $error = "This phone number is already registered.";
                } else {
                    // Resolve invitation code → referred_by user ID
                    $referred_by = null;
                    if (!empty($invitation_code)) {
                        $referrer = getUserByReferralCode($invitation_code);
                        if ($referrer) {
                            $referred_by = $referrer['id'];
                        } else {
                            $error = "Invalid invitation code. Please check and try again.";
                        }
                    }

                    if (empty($error)) {
                        $username        = generateUsername($phone);
                        $referral_code   = generateReferralCode();
                        $hashed_pw       = password_hash($password, PASSWORD_DEFAULT);
                        $hashed_withdraw = password_hash($withdraw, PASSWORD_DEFAULT);

                        DB::execute(
                            "INSERT INTO users 
                                (phone, username, password, withdrawal_password, referral_code, referred_by, balance)
                             VALUES (?, ?, ?, ?, ?, ?, 0.00)",
                            [$phone, $username, $hashed_pw, $hashed_withdraw, $referral_code, $referred_by]
                        );

                        $success    = "Registration successful! You can now login.";
                        $active_tab = 'login';
                    }
                }
            } catch (PDOException $e) {
                $error = "Registration failed. Please try again.";
                error_log("Registration PDO error: " . $e->getMessage());
            }
        }
    }
}

// Handle session expiration / suspension messages via GET
if (isset($_GET['error']) && empty($error)) {
    $msgs = [
        'session_invalid'   => 'Session expired. Please login again.',
        'account_suspended' => 'Your account has been suspended.',
    ];
    $error = $msgs[$_GET['error']] ?? '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,user-scalable=no,initial-scale=1.0,maximum-scale=1.0,minimum-scale=1.0">
  <title>My MoTTo — Login</title>
  <style>
    :root {
      --main-purple: #16a34a;
      --main-dark: #0f7a37;
      --main-light: #22c55e;
      --input-bg: #f3f8f4;
    }

    body, html {
      margin: 0;
      padding: 0;
      background: linear-gradient(155deg, #0b5f2b 0%, var(--main-purple) 48%, #3ad06c 100%);
      font-family: -apple-system, system-ui, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    .container {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* BANNER SECTION */
    .banner {
      width: 100%;
      height: min(68vw, 430px);
      background: url('<?= BASE_URL ?>/uploads/login_banner.jpg') no-repeat top center;
      background-size: 100% auto; 
    }

    /* SPACER */
    .spacer { height: 1px; }

    /* CONTENT SECTION */
    .form-wrapper {
      padding: 0 20px 40px;
      margin-top: 0; 
      position: relative;
      z-index: 10;
    }

    .card {
      background: #ffffff;
      border-radius: 28px;
      padding: 35px 28px 45px;
      box-shadow: 0 22px 55px rgba(4, 61, 25, 0.28);
      max-width: 500px;
      margin: 0 auto;
    }

    /* TABS */
    .tabs {
      display: flex;
      justify-content: space-between;
      margin-bottom: 30px;
      padding: 0 10px;
    }

    .tab-item {
      font-size: 22px;
      font-weight: 700;
      color: #233128;
      cursor: pointer;
      position: relative;
    }

    .tab-item.active::after {
      content: '';
      position: absolute;
      bottom: -6px;
      left: 0;
      width: 45px;
      height: 4px;
      background: var(--main-purple);
      border-radius: 2px;
    }

    /* INPUTS */
    .input-group {
      background: var(--input-bg);
      border: 1.5px solid transparent;
      border-radius: 50px;
      display: flex;
      align-items: center;
      padding: 16px 22px;
      margin-bottom: 16px;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .input-group:focus-within { background:#fff; border-color:var(--main-light); box-shadow:0 0 0 4px rgba(34,197,94,.12); }

    .country-code {
      color: #888;
      font-size: 16px;
      padding-right: 15px;
      border-right: 1px solid #ddd;
      margin-right: 15px;
      white-space: nowrap;
    }

    input {
      border: none;
      background: transparent;
      outline: none;
      width: 100%;
      font-size: 16px;
      color: #000;
    }

    input::placeholder { color: #aaa; }

    /* BUTTON */
    .btn-submit {
      background: linear-gradient(90deg, var(--main-dark), var(--main-light));
      color: white;
      border: none;
      width: 100%;
      padding: 16px;
      border-radius: 50px;
      font-size: 18px;
      font-weight: 600;
      margin-top: 10px;
      cursor: pointer;
      box-shadow: 0 10px 24px rgba(22, 163, 74, 0.30);
      transition: transform .2s, box-shadow .2s;
    }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 14px 30px rgba(22,163,74,.38); }
    .btn-submit:active { transform:translateY(0); }
    @media (min-width: 760px) {
      .container { align-items:center; justify-content:center; padding:36px 20px; }
      .banner { width:100%; max-width:500px; height:280px; border-radius:28px 28px 0 0; }
      .form-wrapper { width:100%; margin-top:-26px; }
    }

    .footer-link {
      text-align: center;
      margin-top: 25px;
      font-size: 14px;
      color: #444;
    }

    .footer-link span {
      color: var(--main-purple);
      font-weight: 700;
      cursor: pointer;
    }

    .alert {
      margin: 10px 24px;
      padding: 10px 16px;
      border-radius: 12px;
      text-align: center;
      font-size: 14px;
    }
    .alert-error   { background: #fee2e2; color: #dc2626; }
    .alert-success { background: #dcfce7; color: #16a34a; }
  </style>
</head>
<body>

<div class="container">
  <div class="banner"></div>
  <div class="spacer"></div>

  <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <div class="form-wrapper">
    <div class="card">
      <div class="tabs">
        <div id="tab-login"    class="tab-item <?= $active_tab === 'login'    ? 'active' : '' ?>" onclick="switchTab('login')">Login</div>
        <div id="tab-register" class="tab-item <?= $active_tab === 'register' ? 'active' : '' ?>" onclick="switchTab('register')">Register</div>
      </div>

      <form method="POST" id="main-form">
        <input type="hidden" name="action" value="<?= htmlspecialchars($active_tab) ?>" id="form-action">
        
        <!-- Phone: shared by both tabs -->
        <div class="input-group">
          <div class="country-code">+91</div>
          <input type="tel" name="phone"
                 placeholder="Enter phone number"
                 maxlength="10"
                 value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                 required
                 oninput="this.value=this.value.replace(/\D/g,'')">
        </div>

        <!-- Password: shared -->
        <div class="input-group">
          <input type="password" name="password" placeholder="Enter password" required>
        </div>

        <!-- Register-only fields -->
        <div id="register-fields" style="display:<?= $active_tab === 'register' ? 'block' : 'none' ?>">
          <div class="input-group">
            <input type="password" name="confirm_password" placeholder="Confirm password">
          </div>
          <div class="input-group">
            <input type="password" name="withdrawal_password" placeholder="Withdrawal password">
          </div>
          <div class="input-group">
            <input type="text" name="invitation_code"
                   placeholder="Invitation code (optional)"
                   maxlength="10"
                   value="<?= htmlspecialchars($_POST['invitation_code'] ?? '') ?>"
                   style="text-transform:uppercase"
                   oninput="this.value=this.value.toUpperCase()">
          </div>
        </div>

        <button type="submit" class="btn-submit" id="btn-text">
          <?= $active_tab === 'register' ? 'Register' : 'Login' ?>
        </button>

        <div class="footer-link" id="footer-toggle">
          <?php if ($active_tab === 'register'): ?>
            Already have an account? <span onclick="switchTab('login')">Login</span>
          <?php else: ?>
            No account? <span onclick="switchTab('register')">Register</span>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Toggle required on register-only fields so browser validation doesn't block login
function setRegisterRequired(on) {
  var fields = ['confirm_password', 'withdrawal_password'];
  fields.forEach(function(name) {
    var el = document.querySelector('[name="' + name + '"]');
    if (el) { on ? el.setAttribute('required','required') : el.removeAttribute('required'); }
  });
}

function switchTab(mode) {
  var isLogin = mode === 'login';
  document.getElementById('tab-login').classList.toggle('active', isLogin);
  document.getElementById('tab-register').classList.toggle('active', !isLogin);
  document.getElementById('register-fields').style.display = isLogin ? 'none' : 'block';
  document.getElementById('form-action').value = mode;
  document.getElementById('btn-text').innerText = isLogin ? 'Login' : 'Register';
  document.getElementById('footer-toggle').innerHTML = isLogin
    ? 'No account? <span onclick="switchTab(\'register\')">Register</span>'
    : 'Already have an account? <span onclick="switchTab(\'login\')">Login</span>';

  setRegisterRequired(!isLogin);

  // Hide any alert messages when switching tabs
  document.querySelectorAll('.alert').forEach(function(a) { a.style.display = 'none'; });
}

// On page load, set correct required state
(function() {
  var tab = document.getElementById('form-action').value;
  setRegisterRequired(tab === 'register');
})();
</script>

</body>
</html>
