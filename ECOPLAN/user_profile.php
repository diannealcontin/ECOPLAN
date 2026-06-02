<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';
requireLogin();

if (isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

date_default_timezone_set('Asia/Manila');
$user_id     = $_SESSION['user_id'];
$notif_count = countUnreadNotifications($conn, $user_id);

$success = '';
$error   = '';

// Fetch current user info
$stmt = $conn->prepare("SELECT id, full_name, email, created_at FROM users WHERE id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get user stats
$user_events     = getUserEvents($conn, $user_id);
$total_joined    = count($user_events);
$completed_count = count(array_filter($user_events, fn($e) => $e['attendance'] === 'completed'));

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ── Update Name & Email ──────────────────────────────
    if ($action === 'update_info') {
        $full_name = trim($_POST['full_name'] ?? '');
        $email     = trim($_POST['email']     ?? '');

        if (empty($full_name) || empty($email)) {
            $error = 'Please fill in all fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $check->bind_param('si', $email, $user_id);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $error = 'Email is already used by another account.';
            } else {
                $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
                $stmt->bind_param('ssi', $full_name, $email, $user_id);
                if ($stmt->execute()) {
                    $_SESSION['full_name'] = $full_name;
                    $_SESSION['email']     = $email;
                    $user['full_name']     = $full_name;
                    $user['email']         = $email;
                    $success = 'Profile updated successfully!';
                    logActivity($conn, $user_id, 'updated_profile', 'users', $user_id, 'User updated profile.');
                } else {
                    $error = 'Failed to update profile.';
                }
                $stmt->close();
            }
            $check->close();
        }
    }

    // ── Change Password ──────────────────────────────────
    if ($action === 'change_password') {
        $current_pass = $_POST['current_password'] ?? '';
        $new_pass     = $_POST['new_password']     ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';

        if (empty($current_pass) || empty($new_pass) || empty($confirm_pass)) {
            $error = 'Please fill in all password fields.';
        } elseif (strlen($new_pass) < 8) {
            $error = 'New password must be at least 8 characters.';
        } elseif ($new_pass !== $confirm_pass) {
            $error = 'New passwords do not match.';
        } else {
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!password_verify($current_pass, $row['password'])) {
                $error = 'Current password is incorrect.';
            } else {
                $hashed = password_hash($new_pass, PASSWORD_BCRYPT);
                $stmt   = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->bind_param('si', $hashed, $user_id);
                if ($stmt->execute()) {
                    $success = 'Password changed successfully!';
                    logActivity($conn, $user_id, 'changed_password', 'users', $user_id, 'User changed password.');
                } else {
                    $error = 'Failed to change password.';
                }
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>My Profile — EcoPlan</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
:root{
  --forest:#1a3a2a;--moss:#2d5a3d;--leaf:#4a8c5c;--sage:#7ab893;
  --mist:#b8d9c4;--cream:#f5f0e8;--sand:#e8dfc8;--earth:#8b6e4e;
  --sky:#5b9bbf;--sun:#e8a838;--alert:#d94f3d;--text:#1a2e22;--subtle:#5a7a65;
  --fs-xs:13px;--fs-sm:14px;--fs-base:15px;--fs-md:18px;--fs-lg:22px;--fs-hero:32px;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;font-size:var(--fs-base);background:var(--cream);color:var(--text);min-height:100vh;display:flex;}

/* SIDEBAR */
.sidebar{width:220px;height:100vh;background:var(--forest);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:100;overflow-y:auto;}
.logo-area{padding:28px 22px 18px;border-bottom:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:12px;}
.logo-icon{width:44px;height:44px;border-radius:12px;overflow:hidden;box-shadow:0 4px 14px rgba(74,140,92,.45);}
.logo-icon img{width:100%;height:100%;object-fit:cover;}
.logo-text{font-family:'Playfair Display',serif;font-size:var(--fs-lg);color:#fff;line-height:1.1;}
.nav{padding:16px 12px;flex:1;}
.nav-item{display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:10px;cursor:pointer;color:var(--mist);font-size:var(--fs-sm);font-weight:400;transition:all .2s;text-decoration:none;position:relative;}
.nav-item:hover{background:rgba(255,255,255,.06);color:#fff;}
.nav-item.active{background:linear-gradient(90deg,rgba(74,140,92,.35),rgba(74,140,92,.1));color:#fff;font-weight:500;}
.nav-item.active::before{content:'';position:absolute;left:0;top:20%;bottom:20%;width:3px;background:var(--sage);border-radius:0 3px 3px 0;}
.nav-icon{font-size:16px;width:20px;text-align:center;}
.user-card{margin:12px;background:rgba(255,255,255,.05);border-radius:12px;padding:14px;display:flex;align-items:center;gap:10px;border:1px solid rgba(255,255,255,.07);}
.avatar{width:38px;height:38px;background:linear-gradient(135deg,var(--leaf),var(--earth));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:600;color:#fff;flex-shrink:0;}
.user-name{font-size:var(--fs-sm);font-weight:500;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.notif-badge{background:var(--alert);color:#fff;font-size:9px;font-weight:700;width:16px;height:16px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-left:auto;flex-shrink:0;}

/* MAIN */
.main{margin-left:220px;flex:1;min-height:100vh;display:flex;flex-direction:column;}
.topbar{background:rgba(245,240,232,.95);backdrop-filter:blur(10px);padding:16px 32px;display:flex;align-items:center;border-bottom:1px solid var(--sand);position:sticky;top:0;z-index:50;}
.topbar-title{font-family:'Playfair Display',serif;font-size:var(--fs-lg);color:var(--forest);}
.topbar-sub{font-size:var(--fs-xs);color:var(--subtle);margin-top:2px;}
.content{padding:28px 32px;flex:1;}

/* PROFILE HEADER */
.profile-header{background:linear-gradient(135deg,var(--forest) 0%,var(--moss) 60%,#3a7a50 100%);border-radius:18px;padding:28px 32px;display:flex;align-items:center;gap:24px;margin-bottom:24px;position:relative;overflow:hidden;}
.profile-header::before{content:'';position:absolute;right:24px;top:50%;transform:translateY(-50%);font-size:80px;opacity:.12;pointer-events:none;}
.avatar-lg{width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,.15);border:3px solid rgba(255,255,255,.3);display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:#fff;flex-shrink:0;}
.profile-info h3{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:#fff;margin-bottom:4px;}
.profile-info p{font-size:13px;color:rgba(255,255,255,.7);}
.profile-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#8ed4a0;font-size:11px;font-weight:600;padding:4px 12px;border-radius:20px;margin-top:8px;}
.profile-stats{display:flex;gap:24px;margin-left:auto;}
.stat-item{text-align:center;}
.stat-num{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:#8ed4a0;}
.stat-lbl{font-size:11px;color:rgba(255,255,255,.55);}

/* CARDS */
.card{background:#fff;border-radius:14px;border:1px solid var(--sand);padding:24px;margin-bottom:20px;box-shadow:0 2px 8px rgba(26,58,42,.06);}
.card-title{font-family:'Playfair Display',serif;font-size:var(--fs-md);color:var(--forest);margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--sand);display:flex;align-items:center;gap:8px;}

/* FIELDS */
.f-label{font-size:13px;font-weight:500;color:var(--text);margin-bottom:5px;display:block;}
.f-input{width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid var(--sand);font-size:14px;font-family:'DM Sans',sans-serif;color:var(--text);background:#fff;outline:none;transition:all .2s;margin-bottom:14px;}
.f-input:focus{border-color:var(--leaf);box-shadow:0 0 0 3px rgba(74,140,92,.1);}
.f-hint{font-size:11px;color:var(--subtle);margin-top:-10px;margin-bottom:12px;}

/* INFO ROW */
.info-row{display:flex;align-items:center;padding:12px 0;border-bottom:1px solid var(--sand);}
.info-row:last-child{border-bottom:none;}
.info-label{font-size:12px;color:var(--subtle);width:140px;flex-shrink:0;}
.info-value{font-size:14px;color:var(--text);font-weight:500;}

/* BUTTONS */
.btn-save{background:var(--moss);color:#fff;border:none;padding:10px 24px;border-radius:10px;font-size:14px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .2s;}
.btn-save:hover{background:var(--forest);transform:translateY(-1px);}
.btn-danger{background:rgba(217,79,61,.1);color:var(--alert);border:1px solid rgba(217,79,61,.2);padding:10px 24px;border-radius:10px;font-size:14px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .2s;text-decoration:none;display:inline-block;}
.btn-danger:hover{background:var(--alert);color:#fff;}

/* ALERTS */
.alert-ok{background:rgba(74,140,92,.1);color:var(--moss);border:1px solid rgba(74,140,92,.2);border-radius:10px;padding:12px 16px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.alert-err{background:rgba(217,79,61,.1);color:var(--alert);border:1px solid rgba(217,79,61,.2);border-radius:10px;padding:12px 16px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}

/* STRENGTH */
.strength-bar{height:4px;background:var(--sand);border-radius:2px;margin-top:-10px;margin-bottom:14px;overflow:hidden;}
.strength-fill{height:100%;border-radius:2px;transition:all .3s;}

@media(max-width:768px){.sidebar{display:none;}.main{margin-left:0;}.content{padding:16px;}.profile-header{flex-direction:column;text-align:center;}.profile-stats{margin-left:0;}}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo-area">
    <div class="logo-icon"><img src="IMAGES/Home.png" alt="EcoPlan"/></div>
    <div class="logo-text">EcoPlan</div>
  </div>
  <nav class="nav">
    <a class="nav-item" href="user_dashboard.php">
      <span class="nav-icon">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9.5L12 3l9 6.5V21H3V9.5z"/></svg>
      </span>Dashboard
    </a>
    <a class="nav-item" href="Activities.php">
      <span class="nav-icon">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg>
      </span>Activities
    </a>
    <a class="nav-item" href="upload_user.php">
      <span class="nav-icon">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><rect x="3" y="5" width="18" height="14" rx="2"/></svg>
      </span>Upload Photo
    </a>
    <a class="nav-item" href="Educational.php">
      <span class="nav-icon">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19h16M4 5h16M12 5v14"/></svg>
      </span>Resources
    </a>
    <a class="nav-item active" href="user_profile.php">
      <span class="nav-icon">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M5.5 21a7.5 7.5 0 0 1 13 0"/></svg>
      </span>Profile
    </a>
  </nav>
  <div class="user-card">
    <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'],0,2)) ?></div>
    <div style="flex:1;overflow:hidden;">
      <div class="user-name"><?= htmlspecialchars($_SESSION['full_name']) ?></div>
      <div style="font-size:11px;"><a href="logout.php" style="color:var(--mist);text-decoration:none;">Logout</a></div>
    </div>
  </div>
</aside>

<!-- MAIN -->
<main class="main">
  <header class="topbar">
    <div>
      <div class="topbar-title">My Profile</div>
      <div class="topbar-sub">Manage your account information</div>
    </div>
  </header>

  <div class="content">

    <?php if($success): ?>
    <div class="alert-ok">✓ <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div class="alert-err">✗ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- PROFILE HEADER -->
    <div class="profile-header">
      <div class="avatar-lg"><?= strtoupper(substr($user['full_name'],0,2)) ?></div>
      <div class="profile-info">
        <h3><?= htmlspecialchars($user['full_name']) ?></h3>
        <p><?= htmlspecialchars($user['email']) ?></p>
        <div class="profile-badge">🌿 Community Volunteer · EcoPlan Davao del Norte</div>
      </div>
      <div class="profile-stats">
        <div class="stat-item">
          <div class="stat-num"><?= $total_joined ?></div>
          <div class="stat-lbl">Events Joined</div>
        </div>
        <div class="stat-item">
          <div class="stat-num"><?= $completed_count ?></div>
          <div class="stat-lbl">Completed</div>
        </div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

      <!-- LEFT -->
      <div>
        <!-- Account Info View -->
        <div class="card">
          <div class="card-title">👤 Account Information</div>
          <div class="info-row">
            <div class="info-label">Full Name</div>
            <div class="info-value"><?= htmlspecialchars($user['full_name']) ?></div>
          </div>
          <div class="info-row">
            <div class="info-label">Email Address</div>
            <div class="info-value"><?= htmlspecialchars($user['email']) ?></div>
          </div>
          <div class="info-row">
            <div class="info-label">Role</div>
            <div class="info-value">
              <span style="background:rgba(74,140,92,.12);color:var(--leaf);padding:2px 10px;border-radius:20px;font-size:12px;font-weight:600;">Volunteer</span>
            </div>
          </div>
          <div class="info-row">
            <div class="info-label">Member Since</div>
            <div class="info-value"><?= date('F j, Y', strtotime($user['created_at'])) ?></div>
          </div>
        </div>

        <!-- Edit Info -->
        <div class="card">
          <div class="card-title">✏️ Edit Information</div>
          <form method="POST">
            <input type="hidden" name="action" value="update_info"/>
            <label class="f-label">Full Name</label>
            <input type="text" name="full_name" class="f-input"
                   value="<?= htmlspecialchars($user['full_name']) ?>" required/>
            <label class="f-label">Email Address</label>
            <input type="email" name="email" class="f-input"
                   value="<?= htmlspecialchars($user['email']) ?>" required/>
            <button type="submit" class="btn-save">Save Changes</button>
          </form>
        </div>
      </div>

      <!-- RIGHT -->
      <div>
        <!-- Change Password -->
        <div class="card">
          <div class="card-title">🔒 Change Password</div>
          <form method="POST">
            <input type="hidden" name="action" value="change_password"/>
            <label class="f-label">Current Password</label>
            <input type="password" name="current_password" class="f-input"
                   placeholder="Enter current password" required/>
            <label class="f-label">New Password</label>
            <input type="password" name="new_password" id="newPass" class="f-input"
                   placeholder="Min. 8 characters" oninput="checkStrength(this.value)" required/>
            <div class="strength-bar"><div class="strength-fill" id="strengthBar"></div></div>
            <div class="f-hint" id="strengthText"></div>
            <label class="f-label">Confirm New Password</label>
            <input type="password" name="confirm_password" id="confirmPass" class="f-input"
                   placeholder="Re-enter new password" required/>
            <div class="f-hint" id="matchText"></div>
            <button type="submit" class="btn-save">Change Password</button>
          </form>
        </div>

        <!-- Danger Zone -->
        <div class="card">
          <div class="card-title" style="color:var(--alert);">⚠️ Account Actions</div>
          <p style="font-size:13px;color:var(--subtle);margin-bottom:16px;">Logging out will end your current session. You can log back in anytime.</p>
          <a href="logout.php" class="btn-danger">Logout of Account</a>
        </div>
      </div>

    </div>
  </div>
</main>

<script>
function checkStrength(val) {
  const bar  = document.getElementById('strengthBar');
  const text = document.getElementById('strengthText');
  let s = 0;
  if (val.length >= 8)           s++;
  if (/[A-Z]/.test(val))         s++;
  if (/[0-9]/.test(val))         s++;
  if (/[^A-Za-z0-9]/.test(val)) s++;
  const colors = ['#d94f3d','#e8a838','#4a8c5c','#1a3a2a'];
  const labels = ['Weak','Fair','Good','Strong'];
  const widths = ['25%','50%','75%','100%'];
  if (val.length === 0) { bar.style.width='0'; text.textContent=''; return; }
  bar.style.width      = widths[s-1]||'25%';
  bar.style.background = colors[s-1]||'#d94f3d';
  text.textContent     = 'Strength: ' + (labels[s-1]||'Weak');
  text.style.color     = colors[s-1]||'#d94f3d';
}
document.getElementById('confirmPass').addEventListener('input', function() {
  const m = document.getElementById('matchText');
  if (this.value === document.getElementById('newPass').value) {
    m.textContent='✓ Passwords match'; m.style.color='#4a8c5c';
  } else {
    m.textContent='✗ Passwords do not match'; m.style.color='#d94f3d';
  }
});
</script>
</body>
</html>