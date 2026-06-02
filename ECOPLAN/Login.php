<?php
session_start();
if (!isset($_SERVER['HTTP_REFERER']) ||
    (strpos($_SERVER['HTTP_REFERER'], 'login_process') === false)) {
    unset($_SESSION['login_error'], $_SESSION['register_error']);
}
$login_error    = $_SESSION['login_error']      ?? '';
$register_error = $_SESSION['register_error']   ?? '';
$success        = $_SESSION['register_success'] ?? '';
unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['register_success']);
$active_tab = $register_error ? 'register' : 'login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
body{font-family:'DM Sans',sans-serif;background:#f5f7f2;min-height:100vh;display:flex;}
.left-panel{width:45%;min-height:100vh;background:linear-gradient(160deg,#2c6e3f 0%,#1e4d2b 60%,#163820 100%);position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:40px 48px;}
.left-panel::before{content:'';position:absolute;inset:0;background:url('https://images.unsplash.com/photo-1448375240586-882707db888b?w=900&q=80') center/cover;opacity:.2;}
.left-content{position:relative;z-index:2;}
.brand{display:flex;align-items:center;gap:10px;text-decoration:none;margin-bottom:48px;}
.brand img{width:38px;height:38px;object-fit:contain;}
.brand-name{font-family:'Playfair Display',serif;font-size:22px;color:#fff;font-weight:700;}
.left-headline{font-family:'Playfair Display',serif;font-size:clamp(24px,3vw,36px);font-weight:700;color:#fff;line-height:1.2;margin-bottom:14px;}
.left-headline em{font-style:normal;color:#8ed4a0;}
.left-sub{font-size:14px;color:rgba(255,255,255,.65);line-height:1.7;margin-bottom:28px;}
.step{display:flex;align-items:flex-start;gap:12px;margin-bottom:14px;}
.step-num{width:26px;height:26px;border-radius:50%;background:rgba(142,212,160,.2);border:1px solid rgba(142,212,160,.4);color:#8ed4a0;font-size:11px;font-weight:600;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;}
.step-title{font-size:13px;font-weight:500;color:rgba(255,255,255,.9);}
.step-sub{font-size:12px;color:rgba(255,255,255,.5);}
.left-stats{position:relative;z-index:2;display:flex;gap:28px;padding-top:20px;border-top:1px solid rgba(255,255,255,.1);}
.ls-num{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:#8ed4a0;}
.ls-label{font-size:11px;color:rgba(255,255,255,.45);}
.right-panel{flex:1;display:flex;align-items:center;justify-content:center;padding:40px 32px;overflow-y:auto;background:#fff;}
.form-box{width:100%;max-width:420px;}
.tab-switch{display:flex;background:#eff4eb;border-radius:12px;padding:4px;margin-bottom:28px;}
.tab-btn{flex:1;padding:10px;border-radius:9px;border:none;font-size:14px;font-weight:600;cursor:pointer;transition:all .25s;background:transparent;color:#666;font-family:'DM Sans',sans-serif;}
.tab-btn.active{background:#fff;color:#1e4d2b;box-shadow:0 2px 8px rgba(0,0,0,.08);}
.form-section{display:none;}
.form-section.active{display:block;animation:fadeUp .3s ease both;}
.form-tag{display:inline-block;font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:#2d7a3a;background:#eaf3de;padding:4px 12px;border-radius:20px;}
.form-title{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;margin:10px 0 4px;}
.form-sub{font-size:13px;color:#666;}
.alert-err{background:#fdecea;color:#8b1a1a;border:1px solid #f5b8b8;border-radius:10px;font-size:13px;padding:11px 15px;margin-bottom:16px;}
.alert-ok{background:#eaf3de;color:#2d5a1a;border:1px solid #c5e0a0;border-radius:10px;font-size:13px;padding:11px 15px;margin-bottom:16px;}
.f-label{font-size:13px;font-weight:500;color:#1a1a1a;margin-bottom:5px;display:block;}
.f-input{width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid rgba(0,0,0,.1);font-size:14px;font-family:'DM Sans',sans-serif;outline:none;transition:all .2s;margin-bottom:14px;}
.f-input:focus{border-color:#2d7a3a;box-shadow:0 0 0 3px rgba(45,122,58,.1);}
.f-input.err{border-color:#e05252;}
.f-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.forgot{display:block;text-align:right;font-size:12px;color:#2d7a3a;text-decoration:none;margin-bottom:16px;}
.btn-sub{width:100%;padding:12px;border-radius:10px;background:#2d7a3a;color:#fff;border:none;font-size:15px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .2s;margin-bottom:14px;}
.btn-sub:hover{background:#1e4d2b;transform:translateY(-1px);}
.bottom-link{text-align:center;font-size:13px;color:#666;}
.bottom-link a{color:#2d7a3a;font-weight:600;cursor:pointer;text-decoration:none;}
  .hero-btns { 
    display: flex; 
    gap: 14px; 
    flex-wrap: wrap;
  }
    .btn-hero-secondary {
    padding: 8px 15px; 
    border-radius: 10px; 
    font-size: 15px; 
    font-weight: 600;
    background: rgba(255, 255, 255, 0.12); 
    color: var(--white);
    border: 1.5px solid rgba(255,255,255,0.35); 
    cursor: pointer;
    transition: all 0.2s; 
    text-decoration: none; 
    display: inline-block;
    backdrop-filter: blur(4px);
  }

  .btn-hero-secondary:hover { 
    background: rgba(255,255,255,0.2); 
    transform: translateY(-1px); }

    .my-text {
  color: white;
}



@keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
@media(max-width:768px){.left-panel{display:none;}.right-panel{padding:28px 20px;}}
</style>
</head>
<body>

<!-- LEFT PANEL -->
<div class="left-panel">
  <div class="left-content">
    <a href="Home.php" class="brand">
      <img src="IMAGES/Home.png" alt="EcoPlan"/>
      <span class="brand-name">EcoPlan</span>
    </a>
    <h1 class="left-headline">Join the <em>Climate Action</em> Movement</h1>
    <p class="left-sub">Help protect Davao del Norte through organized tree planting, clean-ups, and disaster drills.</p>
    <div class="step"><div class="step-num">1</div><div><div class="step-title">Create your account</div><div class="step-sub">Sign up as a volunteer</div></div></div>
    <div class="step"><div class="step-num">2</div><div><div class="step-title">Browse activities</div><div class="step-sub">Find events near your barangay</div></div></div>
    <div class="step"><div class="step-num">3</div><div><div class="step-title">Join & make an impact</div><div class="step-sub">Track your contributions</div></div></div><br>
      <a href="Home.php" class="btn-hero-secondary my-text"><-Back</a>
  </div>
</div>

<!-- RIGHT PANEL -->
<div class="right-panel">
  <div class="form-box">

    <!-- TAB SWITCH -->
    <div class="tab-switch">
      <button class="tab-btn <?= $active_tab==='login'?'active':'' ?>" onclick="switchTab('login')" type="button">Login</button>
      <button class="tab-btn <?= $active_tab==='register'?'active':'' ?>" onclick="switchTab('register')" type="button">Sign Up</button>
    </div>

    <!-- LOGIN FORM -->
    <div class="form-section <?= $active_tab==='login'?'active':'' ?>" id="tab-login">
      <span class="form-tag">Welcome Back</span>
      <h2 class="form-title">Login to EcoPlan</h2>
      <p class="form-sub">Enter your credentials to continue</p><br/>

      <?php if($login_error): ?>
      <div class="alert-err"><?= htmlspecialchars($login_error) ?></div>
      <?php endif; ?>

      <?php if($success): ?>
      <div class="alert-ok"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form action="login_process.php" method="POST">
        <input type="hidden" name="form_type" value="login"/>
        <label class="f-label">Email Address</label>
        <input type="email" name="email" class="f-input <?= $login_error?'err':'' ?>" placeholder="you@email.com" required/>
        <label class="f-label">Password</label>
        <input type="password" name="password" class="f-input <?= $login_error?'err':'' ?>" placeholder="Enter your password" required/>
        <a href="#" class="forgot">Forgot password?</a>
        <button type="submit" class="btn-sub">Login</button>
      </form>
      <div class="bottom-link">No account yet? <a onclick="switchTab('register')">Sign Up here</a></div>
    </div>

    <!-- SIGN UP FORM -->
    <div class="form-section <?= $active_tab==='register'?'active':'' ?>" id="tab-register">
      <span class="form-tag">Get Started</span>
      <h2 class="form-title">Create an Account</h2>
      <p class="form-sub">Join the EcoPlan community today</p><br/>

      <?php if($register_error): ?>
      <div class="alert-err"><?= htmlspecialchars($register_error) ?></div>
      <?php endif; ?>

      <form action="login_process.php" method="POST">
        <input type="hidden" name="form_type" value="register"/>
        <label class="f-label">Full Name</label>
        <input type="text" name="fullname" class="f-input <?= $register_error?'err':'' ?>"
               placeholder="Juan Dela Cruz"
               value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>" required/>
        <label class="f-label">Email Address</label>
        <input type="email" name="email" class="f-input <?= $register_error?'err':'' ?>"
               placeholder="you@email.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required/>
        <div class="f-row">
          <div>
            <label class="f-label">Password</label>
            <input type="password" name="password" class="f-input <?= $register_error?'err':'' ?>" placeholder="Min. 8 chars" required/>
          </div>
          <div>
            <label class="f-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="f-input <?= $register_error?'err':'' ?>" placeholder="Re-enter" required/>
          </div>
        </div>
        <button type="submit" class="btn-sub">Create Account</button>
      </form>
      <div class="bottom-link">Already have an account? <a onclick="switchTab('login')">Login here</a></div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function switchTab(tab) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
  document.getElementById('tab-' + tab).classList.add('active');
  document.querySelectorAll('.tab-btn')[tab==='login'?0:1].classList.add('active');
}
</script>
</body>
</html>