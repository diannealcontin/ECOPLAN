<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';
requireAdmin();

$success = '';
$error   = '';

// Fetch current admin info
$stmt = $conn->prepare("SELECT id, full_name, email, created_at FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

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
            // Check if email is taken by another user
            $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $check->bind_param('si', $email, $_SESSION['user_id']);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $error = 'Email is already used by another account.';
            } else {
                $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
                $stmt->bind_param('ssi', $full_name, $email, $_SESSION['user_id']);
                if ($stmt->execute()) {
                    $_SESSION['full_name'] = $full_name;
                    $_SESSION['email']     = $email;
                    $admin['full_name']    = $full_name;
                    $admin['email']        = $email;
                    $success = 'Profile updated successfully!';
                    logActivity($conn, $_SESSION['user_id'], 'updated_profile', 'users',
                                $_SESSION['user_id'], 'Admin updated name/email.');
                } else {
                    $error = 'Failed to update profile. Please try again.';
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
            // Verify current password
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->bind_param('i', $_SESSION['user_id']);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!password_verify($current_pass, $row['password'])) {
                $error = 'Current password is incorrect.';
            } else {
                $hashed = password_hash($new_pass, PASSWORD_BCRYPT);
                $stmt   = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->bind_param('si', $hashed, $_SESSION['user_id']);
                if ($stmt->execute()) {
                    $success = 'Password changed successfully!';
                    logActivity($conn, $_SESSION['user_id'], 'changed_password', 'users',
                                $_SESSION['user_id'], 'Admin changed password.');
                } else {
                    $error = 'Failed to change password. Please try again.';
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
<title>Profile — EcoPlan Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
body{font-family:'DM Sans',sans-serif;background:#f4f6f2;}
.sidebar{width:220px;background:#1a5c2a;display:flex;flex-direction:column;min-height:100vh;position:fixed;top:0;left:0;bottom:0;}
.sidebar-logo{padding:22px 18px 16px;border-bottom:.5px solid rgba(255,255,255,.12);}
.logo-link{color:#fff;font-size:17px;font-weight:600;display:flex;align-items:center;gap:8px;text-decoration:none;}
.logo-dot{width:8px;height:8px;background:#7ed47e;border-radius:50%;}
.logo-sub{font-size:10px;color:rgba(255,255,255,.4);margin-top:2px;}
.sidebar-nav{padding:14px 0;flex:1;}
.nav-item{display:flex;align-items:center;gap:10px;padding:11px 18px;color:rgba(255,255,255,.65);font-size:13px;text-decoration:none;transition:background .15s;}
.nav-item:hover{background:rgba(255,255,255,.08);color:#fff;}
.nav-item.active{background:rgba(255,255,255,.15);color:#fff;}
.nav-icon{width:16px;height:16px;flex-shrink:0;}
.sidebar-bottom{padding:14px 18px;border-top:.5px solid rgba(255,255,255,.12);}
.avatar-sm{width:32px;height:32px;border-radius:50%;background:#3b9e4f;display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:600;}
.profile-name{color:rgba(255,255,255,.85);font-size:13px;font-weight:500;}
.profile-role a{font-size:11px;color:rgba(255,255,255,.4);text-decoration:none;}
.main{margin-left:210px;padding:32px;}
.page-title{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:#1a1a1a;}
.page-sub{font-size:13px;color:#666;margin-top:3px;}

/* PROFILE HEADER */
.profile-header{background:linear-gradient(135deg,#2c6e3f,#1e4d2b);border-radius:16px;padding:28px 32px;margin-bottom:24px;display:flex;align-items:center;gap:24px;position:relative;overflow:hidden;}
.profile-header::before{content:'';position:absolute;right:24px;top:50%;transform:translateY(-50%);font-size:80px;opacity:.1;}
.avatar-lg{width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,.15);border:3px solid rgba(255,255,255,.3);display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:#fff;flex-shrink:0;}
.profile-info h3{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:#fff;margin-bottom:4px;}
.profile-info p{font-size:13px;color:rgba(255,255,255,.7);}
.profile-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#8ed4a0;font-size:11px;font-weight:600;padding:4px 12px;border-radius:20px;margin-top:8px;}

/* CARDS */
.card{background:#fff;border-radius:14px;border:.5px solid rgba(0,0,0,.08);padding:24px;margin-bottom:20px;box-shadow:0 2px 8px rgba(0,0,0,.04);}
.card-title{font-size:15px;font-weight:600;color:#1a1a1a;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid rgba(0,0,0,.07);display:flex;align-items:center;gap:8px;}

/* FIELDS */
.f-label{font-size:13px;font-weight:500;color:#1a1a1a;margin-bottom:5px;display:block;}
.f-input{width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid rgba(0,0,0,.1);font-size:14px;font-family:'DM Sans',sans-serif;color:#1a1a1a;background:#fff;outline:none;transition:all .2s;margin-bottom:14px;}
.f-input:focus{border-color:#2d7a3a;box-shadow:0 0 0 3px rgba(45,122,58,.1);}
.f-input:disabled{background:#f8f8f8;color:#999;}
.f-hint{font-size:11px;color:#888;margin-top:-10px;margin-bottom:12px;}

/* BUTTONS */
.btn-save{background:#2d7a3a;color:#fff;border:none;padding:10px 24px;border-radius:10px;font-size:14px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .2s;}
.btn-save:hover{background:#1e4d2b;transform:translateY(-1px);}
.btn-danger{background:#fdecea;color:#8b1a1a;border:1px solid #f5b8b8;padding:10px 24px;border-radius:10px;font-size:14px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .2s;}
.btn-danger:hover{background:#e05252;color:#fff;}

/* ALERTS */
.alert-ok{background:#eaf3de;color:#2d5a1a;border:1px solid #c5e0a0;border-radius:10px;padding:12px 16px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.alert-err{background:#fdecea;color:#8b1a1a;border:1px solid #f5b8b8;border-radius:10px;padding:12px 16px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}

/* INFO ROW */
.info-row{display:flex;align-items:center;padding:12px 0;border-bottom:1px solid rgba(0,0,0,.06);}
.info-row:last-child{border-bottom:none;}
.info-label{font-size:12px;color:#888;width:140px;flex-shrink:0;}
.info-value{font-size:14px;color:#1a1a1a;font-weight:500;}

/* PASSWORD STRENGTH */
.strength-bar{height:4px;background:#e0e0e0;border-radius:2px;margin-top:-10px;margin-bottom:14px;overflow:hidden;}
.strength-fill{height:100%;border-radius:2px;transition:all .3s;}

@media(max-width:768px){.sidebar{display:none;}.main{margin-left:0;padding:16px;}.profile-header{flex-direction:column;text-align:center;}}
</style>
</head>
<body>
<div style="display:flex;min-height:100vh;">

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="sidebar-logo">
    <a href="Home.php" class="logo-link"><div class="logo-dot"></div>EcoPlan</a>
    <div class="logo-sub">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Dashboard
    </a>
    <a href="manage_events.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>Manage Events
    </a>
    <a href="participants.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>Participants
    </a>
    <a href="upload_admin.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>Upload Photos
    </a>
    <a href="admin_resources.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>Resources
    </a>
    <a href="admin_profile.php" class="nav-item active">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.9)" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>Profile
    </a>
  </nav>
  <div class="sidebar-bottom">
    <div style="display:flex;align-items:center;gap:10px;">
      <div class="avatar-sm"><?= strtoupper(substr($_SESSION['full_name'],0,2)) ?></div>
      <div>
        <div class="profile-name"><?= htmlspecialchars($_SESSION['full_name']) ?></div>
        <div class="profile-role"><a href="logout.php">Logout</a></div>
      </div>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="main" style="flex:1;">
  <div style="margin-bottom:24px;">
    <div class="page-title">My Profile</div>
    <div class="page-sub">Manage your account information — Davao del Norte</div>
  </div>

  <?php if($success): ?>
  <div class="alert-ok">
    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    <?= htmlspecialchars($success) ?>
  </div>
  <?php endif; ?>

  <?php if($error): ?>
  <div class="alert-err">
    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <!-- PROFILE HEADER -->
  <div class="profile-header">
    <div class="avatar-lg"><?= strtoupper(substr($admin['full_name'],0,2)) ?></div>
    <div class="profile-info">
      <h3><?= htmlspecialchars($admin['full_name']) ?></h3>
      <p><?= htmlspecialchars($admin['email']) ?></p>
      <div class="profile-badge">
        <svg width="10" height="10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        Administrator · EcoPlan Davao del Norte
      </div>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

    <!-- LEFT: Account Info -->
    <div>
      <!-- View Info -->
      <div class="card">
        <div class="card-title">
          <svg width="15" height="15" fill="none" stroke="#2d7a3a" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
          Account Information
        </div>
        <div class="info-row">
          <div class="info-label">Full Name</div>
          <div class="info-value"><?= htmlspecialchars($admin['full_name']) ?></div>
        </div>
        <div class="info-row">
          <div class="info-label">Email Address</div>
          <div class="info-value"><?= htmlspecialchars($admin['email']) ?></div>
        </div>
        <div class="info-row">
          <div class="info-label">Role</div>
          <div class="info-value"><span style="background:#eaf3de;color:#2d7a3a;padding:2px 10px;border-radius:20px;font-size:12px;font-weight:600;">Administrator</span></div>
        </div>
        <div class="info-row">
          <div class="info-label">Member Since</div>
          <div class="info-value"><?= date('F j, Y', strtotime($admin['created_at'])) ?></div>
        </div>
      </div>

      <!-- Edit Info -->
      <div class="card">
        <div class="card-title">
          <svg width="15" height="15" fill="none" stroke="#2d7a3a" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          Edit Information
        </div>
        <form method="POST">
          <input type="hidden" name="action" value="update_info"/>
          <label class="f-label">Full Name</label>
          <input type="text" name="full_name" class="f-input"
                 value="<?= htmlspecialchars($admin['full_name']) ?>" required/>
          <label class="f-label">Email Address</label>
          <input type="email" name="email" class="f-input"
                 value="<?= htmlspecialchars($admin['email']) ?>" required/>
          <button type="submit" class="btn-save">Save Changes</button>
        </form>
      </div>
    </div>

    <!-- RIGHT: Change Password -->
    <div>
      <div class="card">
        <div class="card-title">
          <svg width="15" height="15" fill="none" stroke="#2d7a3a" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          Change Password
        </div>
        <form method="POST" id="passForm">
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
        <div class="card-title">
          <svg width="15" height="15" fill="none" stroke="#e05252" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          <span style="color:#e05252;">Danger Zone</span>
        </div>
        <p style="font-size:13px;color:#888;margin-bottom:16px;">Once you logout, you will need your credentials to access the admin panel again.</p>
        <a href="logout.php" class="btn-danger" style="text-decoration:none;display:inline-block;">Logout of Account</a>
      </div>
    </div>

  </div>
</div>

<script>
function checkStrength(val) {
  const bar  = document.getElementById('strengthBar');
  const text = document.getElementById('strengthText');
  let strength = 0;
  if (val.length >= 8)               strength++;
  if (/[A-Z]/.test(val))             strength++;
  if (/[0-9]/.test(val))             strength++;
  if (/[^A-Za-z0-9]/.test(val))     strength++;

  const colors = ['#e05252','#ef9f27','#4caf6a','#2d7a3a'];
  const labels = ['Weak','Fair','Good','Strong'];
  const widths = ['25%','50%','75%','100%'];

  if (val.length === 0) {
    bar.style.width = '0'; text.textContent = '';
  } else {
    bar.style.width     = widths[strength - 1] || '25%';
    bar.style.background = colors[strength - 1] || '#e05252';
    text.textContent    = 'Strength: ' + (labels[strength - 1] || 'Weak');
    text.style.color    = colors[strength - 1] || '#e05252';
  }
}

document.getElementById('confirmPass').addEventListener('input', function() {
  const match = document.getElementById('matchText');
  if (this.value === document.getElementById('newPass').value) {
    match.textContent = '✓ Passwords match';
    match.style.color = '#2d7a3a';
  } else {
    match.textContent = '✗ Passwords do not match';
    match.style.color = '#e05252';
  }
});
</script>
</body>
</html>