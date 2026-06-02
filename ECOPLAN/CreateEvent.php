<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';
requireAdmin();

$success    = '';
$error      = '';
$barangays  = getAllBarangays($conn);
$categories = getAllCategories($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title'          => sanitize($_POST['title']          ?? ''),
        'category_id'    => (int)($_POST['category_id']       ?? 0),
        'description'    => sanitize($_POST['description']    ?? ''),
        'barangay_id'    => (int)($_POST['barangay_id']       ?? 0),
        'purok'          => sanitize($_POST['purok']          ?? ''),
        'full_address'   => sanitize($_POST['full_address']   ?? ''),
        'event_date'     => $_POST['event_date']              ?? '',
        'event_time'     => $_POST['event_time']              ?? '',
        'max_volunteers' => (int)($_POST['max_volunteers']    ?? 50),
        'image_path'     => '',
    ];

    // Validate required
    if (empty($data['title']) || !$data['category_id'] || !$data['barangay_id']
        || empty($data['purok']) || empty($data['event_date']) || empty($data['event_time'])) {
        $error = 'Please fill in all required fields.';
    }

    // Handle image upload
if (empty($error) && isset($_FILES['event_image']) && $_FILES['event_image']['error'] === 0) {
    $ext = strtolower(pathinfo($_FILES['event_image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];

    if (in_array($ext, $allowed)) {
        $upload_dir = 'IMAGES/events/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $filename = 'event_' . time() . '_' . uniqid() . '.' . $ext;
        $targetFile = $upload_dir . $filename;

        if (move_uploaded_file($_FILES['event_image']['tmp_name'], $targetFile)) {
            $data['image_path'] = $targetFile;
        } else {
            $error = 'Failed to move uploaded file.';
        }
    } else {
        $error = 'Invalid image format. Use JPG, PNG, or WEBP.';
    }
}

    if (empty($error)) {
        $result = createEvent($conn, $data, $_SESSION['user_id']);
        if ($result['success']) {
            logActivity($conn, $_SESSION['user_id'], 'created_event', 'events',
                        $result['event_id'], 'Created event: ' . $data['title']);
            $success = 'Event "' . $data['title'] . '" created successfully!';
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Create Event — EcoPlan Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
:root{
  --green-dark:#1a5c2a;
  --green-mid:#2d7a3a;
  --green-pale:#eaf3de;
  --green-soft:#f4f9ef;
  --text:#1a1a1a;
  --text-muted:#666;
  --white:#fff;
  --border:rgba(0,0,0,0.09);
  --sidebar-w:220px;}

*{
  box-sizing:border-box;
  margin:0;
  padding:0;}

body{
  font-family:'DM Sans',sans-serif;
  background:#f4f6f2;
  color:var(--text);
  display:flex;
  min-height:100vh;}

.sidebar{
  width:var(--sidebar-w);
  background:var(--green-dark);
  display:flex;
  flex-direction:column;
  min-height:100vh;
  position:fixed;
  top:0;left:0;
  bottom:0;}

.sidebar-logo{
  padding:22px 18px 16px;
  border-bottom:.5px solid rgba(255,255,255,.12);}

.logo-link{
  color:#fff;
  font-size:17px;
  font-weight:600;
  display:flex;
  align-items:center;
  gap:8px;
  text-decoration:none;}

.logo-dot{
  width:8px;
  height:8px;
  background:#7ed47e;
  border-radius:50%;}

.logo-sub{
  font-size:10px;
  color:rgba(255,255,255,.4);
  margin-top:2px;}

.sidebar-nav{
  padding:14px 0;
  flex:1;}

.nav-item{
  display:flex;
  align-items:center;
  gap:10px;
  padding:11px 18px;
  color:rgba(255,255,255,.65);
  font-size:13px;
  text-decoration:none;
  transition:background .15s;}

.nav-item:hover{
  background:rgba(255,255,255,.08);
  color:#fff;}

.nav-icon{
  width:16px;
  height:16px;
  flex-shrink:0;}

.sidebar-bottom{
  padding:14px 18px;
  border-top:.5px solid rgba(255,255,255,.12);}

.profile-mini{
  display:flex;
  align-items:center;
  gap:10px;}

.avatar{
  width:32px;
  height:32px;
  border-radius:50%;
  background:#3b9e4f;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#fff;
  font-size:11px;
  font-weight:600;}

.profile-name{
  color:rgba(255,255,255,.85);
  font-size:13px;
  font-weight:500;}

.profile-role a{
  font-size:11px;
  color:rgba(255,255,255,.4);
  text-decoration:none;}

.main{
  margin-left:var(--sidebar-w);
  flex:1;padding:32px;}

.topbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:24px;}
  
.page-title{
  font-family:'Playfair Display',serif;
  font-size:24px;
  font-weight:700;}

.page-sub{
  font-size:13px;
  color:var(--text-muted);
  margin-top:3px;}

.back-btn{
  display:flex;
  align-items:center;
  gap:6px;
  font-size:13px;
  font-weight:500;
  color:var(--green-mid);
  text-decoration:none;
  padding:8px 16px;
  border-radius:8px;
  border:1.5px solid var(--green-mid);}

.back-btn:hover{
  background:var(--green-pale);}

.alert{
  padding:14px 18px;
  border-radius:10px;
  font-size:14px;
  margin-bottom:20px;
  display:flex;
  align-items:center;
  gap:10px;}

.alert-success{
  background:#eaf3de;
  color:#2d5a1a;
  border:1px solid #c5e0a0;}

.alert-error{
  background:#fdecea;
  color:#8b1a1a;
  border:1px solid #f5b8b8;}

.form-grid{
  display:grid;
  grid-template-columns:1.4fr 1fr;
  gap:20px;align-items:start;}

.form-card{
  background:var(--white);
  border-radius:16px;
  border:1px solid var(--border);
  padding:24px;
  margin-bottom:20px;
  box-shadow:0 2px 8px rgba(0,0,0,.04);}

.card-title{
  font-size:14px;
  font-weight:600;
  margin-bottom:18px;
  padding-bottom:12px;
  border-bottom:1px solid var(--border);
  display:flex;
  align-items:center;
  gap:8px;color:var(--text);}

.field{margin-bottom:16px;}

.field label{
  display:block;
  font-size:13px;
  font-weight:500;
  margin-bottom:6px;}

.req{color:#e05252;margin-left:2px;}

.field input,.field select,.field textarea{
  width:100%;
  padding:10px 14px;
  border-radius:10px;
  border:1.5px solid var(--border);
  font-size:14px;
  font-family:'DM Sans',sans-serif;
  color:var(--text);
  background:var(--white);
  outline:none;
  transition:border-color .2s,box-shadow .2s;}

.field input:focus,.field select:focus,.field textarea:focus{
  border-color:var(--green-mid);
  box-shadow:0 0 0 3px rgba(45,122,58,.1);}

.field textarea{
  resize:vertical;
  min-height:80px;}

.field-hint{
  font-size:11px;
  color:var(--text-muted);
  margin-top:4px;}

.field-row{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:12px;}

.type-grid{
  display:grid;
  grid-template-columns:repeat(2,1fr);
  gap:8px;margin-top:4px;}
  
.type-opt input[type=radio]{display:none;}

.type-opt label{
  display:flex;
  align-items:center;
  gap:8px;padding:10px 12px;
  border-radius:10px;
  border:1.5px solid var(--border);
  font-size:13px;
  font-weight:500;
  cursor:pointer;
  transition:all .2s;
  color:var(--text-muted);}

.type-opt input:checked+label{
  border-color:var(--green-mid);
  background:var(--green-pale);
  color:var(--green-dark);}

.type-dot{
  width:8px;
  height:8px;
  border-radius:50%;
  flex-shrink:0;}

.vol-row{
  display:flex;
  align-items:center;
  gap:8px;}

.vol-btn{
  width:34px;
  height:34px;
  border-radius:8px;
  border:1.5px solid var(--border);
  background:var(--white);
  font-size:18px;
  cursor:pointer;
  color:var(--green-mid);
  transition:all .2s;
  flex-shrink:0;}

.vol-btn:hover{
  background:var(--green-pale);
  border-color:var(--green-mid);}

.vol-input{
  text-align:center;
  width:80px!important;
  font-weight:600;}

.upload-area{
  border:2px dashed #c5d9be;
  border-radius:12px;
  padding:24px;
  text-align:center;
  cursor:pointer;
  background:var(--green-soft);
  position:relative;transition:all .2s;}

.upload-area:hover{
  border-color:var(--green-mid);}

.upload-area input{
  position:absolute;
  inset:0;opacity:0;
  cursor:pointer;
  width:100%;
  height:100%;}

.upload-txt{
  font-size:13px;
  color:var(--text-muted);
  margin-top:8px;}

.upload-txt strong{
  color:var(--green-mid);}

#preview-wrap{
  display:none;
  margin-top:12px;}

#preview-wrap img{
  width:100%;
  border-radius:10px;
  max-height:180px;
  object-fit:cover;}

.preview-card{
  background:var(--white);
  border-radius:12px;
  border:1px solid var(--border);
  overflow:hidden;}

.pv-img{
  width:100%;
  height:140px;
  background:var(--green-pale);
  display:flex;
  align-items:center;
  justify-content:center;
  overflow:hidden;}

.pv-img img{
  width:100%;
  height:100%;
  object-fit:cover;}

.pv-body{padding:14px;}

.pv-badge{
  display:inline-block;
  font-size:10px;
  font-weight:700;
  text-transform:uppercase;
  padding:3px 10px;
  border-radius:20px;
  margin-bottom:8px;}

.pv-title{
  font-size:14px;
  font-weight:600;
  margin-bottom:8px;}

.pv-meta{
  font-size:12px;
  color:var(--text-muted);
  display:flex;
  flex-direction:column;
  gap:3px;}

.btn-submit{
  width:100%;
  padding:13px;
  border-radius:10px;
  background:var(--green-mid);
  color:#fff;border:none;
  font-size:15px;
  font-weight:600;
  cursor:pointer;
  margin-top:12px;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:8px;transition:all .2s;}

.btn-submit:hover{
  background:var(--green-dark);
  transform:translateY(-1px);}
  
</style>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-logo">
    <a href="Home.php" class="logo-link"><div class="logo-dot"></div>EcoPlan</a>
    <div class="logo-sub">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Dashboard
    </a>
    <a href="manage_events.php" class="nav-item active">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.9)" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>Manage Events
    </a>
    <a href="participants.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>Participants
    </a>
    <a href="upload_photos.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>Upload Photos
    </a>
    <a href="admin_resources.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>Resources
    </a>

    <a href="admin_profile.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>Profile
    </a>

  </nav>
  <div class="sidebar-bottom">
    <div class="profile-mini">
      <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'], 0, 2)) ?></div>
      <div>
        <div class="profile-name"><?= htmlspecialchars($_SESSION['full_name']) ?></div>
        <div class="profile-role"><a href="logout.php">Logout</a></div>
      </div>
    </div>
  </div>
</div>

<div class="main">
  <div class="topbar">
    <div>
      <div class="page-title">Create New Event</div>
      <div class="page-sub">Fill in the details to publish a climate activity in Davao del Norte</div>
    </div>
    <a href="manage_events.php" class="back-btn">← Back to Events</a>
  </div>

  <?php if ($success): ?>
  <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?>
    <a href="manage_events.php" style="margin-left:8px;color:var(--green-dark);font-weight:600;">View Events →</a>
  </div>
  <?php endif; ?>
  <?php if ($error): ?>
  <div class="alert alert-error">✗ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" id="eForm">
  <div class="form-grid">
    <div>
      <!-- Basic Info -->
      <div class="form-card">
        <div class="card-title">📝 Event Information</div>
        <div class="field">
          <label>Event Title <span class="req">*</span></label>
          <input type="text" name="title" id="f_title" placeholder="e.g. Community Tree Planting Drive" required value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"/>
        </div>
        <div class="field">
          <label>Event Type <span class="req">*</span></label>
          <div class="type-grid">
            <?php foreach ($categories as $cat): ?>
            <div class="type-opt">
              <input type="radio" name="category_id" id="cat_<?= $cat['id'] ?>"
                     value="<?= $cat['id'] ?>"
                     data-color="<?= $cat['color_hex'] ?>"
                     data-name="<?= htmlspecialchars($cat['name']) ?>"
                     <?= (($_POST['category_id'] ?? '') == $cat['id']) ? 'checked' : '' ?>
                     required/>
              <label for="cat_<?= $cat['id'] ?>">
                <span class="type-dot" style="background:<?= $cat['color_hex'] ?>"></span>
                <?= htmlspecialchars($cat['name']) ?>
              </label>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="field">
          <label>Description</label>
          <textarea name="description" placeholder="Describe the activity..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
      </div>

      <!-- Location -->
      <div class="form-card">
        <div class="card-title">📍 Location — Davao del Norte</div>
        <div class="field">
          <label>Barangay <span class="req">*</span></label>
          <select name="barangay_id" id="f_barangay" required>
            <option value="">— Select Barangay —</option>
            <?php
            $cur_muni = '';
            foreach ($barangays as $b):
              if ($b['municipality'] !== $cur_muni):
                if ($cur_muni) echo '</optgroup>';
                echo '<optgroup label="' . htmlspecialchars($b['municipality']) . '">';
                $cur_muni = $b['municipality'];
              endif;
            ?>
            <option value="<?= $b['id'] ?>" <?= (($_POST['barangay_id'] ?? '') == $b['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($b['barangay_name']) ?>
            </option>
            <?php endforeach; echo '</optgroup>'; ?>
          </select>
        </div>
        <div class="field">
          <label>Purok <span class="req">*</span></label>
          <input type="text" name="purok" id="f_purok" placeholder="e.g. Purok 3" required value="<?= htmlspecialchars($_POST['purok'] ?? '') ?>"/>
        </div>
        <div class="field">
          <label>Full Address</label>
          <input type="text" name="full_address" id="f_addr" placeholder="Auto-filled or type manually" value="<?= htmlspecialchars($_POST['full_address'] ?? '') ?>"/>
        </div>
      </div>

      <!-- Schedule -->
      <div class="form-card">
        <div class="card-title">📅 Schedule & Volunteers</div>
        <div class="field-row">
          <div class="field">
            <label>Date <span class="req">*</span></label>
            <input type="date" name="event_date" required min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['event_date'] ?? '') ?>"/>
          </div>
          <div class="field">
            <label>Time <span class="req">*</span></label>
            <input type="time" name="event_time" required value="<?= htmlspecialchars($_POST['event_time'] ?? '') ?>"/>
          </div>
        </div>
        <div class="field">
          <label>Maximum Volunteers <span class="req">*</span></label>
          <div class="vol-row">
            <button type="button" class="vol-btn" onclick="changeVol(-5)">−</button>
            <input type="number" name="max_volunteers" id="f_vol" class="vol-input" value="<?= htmlspecialchars($_POST['max_volunteers'] ?? '50') ?>" min="1" max="500" required/>
            <button type="button" class="vol-btn" onclick="changeVol(5)">+</button>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT -->
    <div>
      <!-- Image -->
      <div class="form-card">
        <div class="card-title">🖼️ Event Photo</div>
        <div class="upload-area">
          <input type="file" name="event_image" accept="image/*" onchange="previewImg(this)"/>
          <svg width="32" height="32" fill="none" stroke="#2d7a3a" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          <div class="upload-txt"><strong>Click to upload</strong> or drag & drop</div>
          <div style="font-size:11px;color:#aaa;margin-top:4px;">JPG, PNG, WEBP up to 5MB</div>
        </div>
        <div id="preview-wrap"><img id="preview-img" src="" alt="Preview"/></div>
      </div>

      <!-- Live Preview -->
      <div class="form-card">
        <div class="card-title">👁️ Card Preview</div>
        <p style="font-size:12px;color:#aaa;margin-bottom:12px;">How it will look on Activities page</p>
        <div class="preview-card">
          <div class="pv-img" id="pv_img">
            <svg width="32" height="32" fill="none" stroke="#b0c8b0" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          </div>
          <div class="pv-body">
            <div class="pv-badge" id="pv_badge" style="background:#eaf3de;color:#3b6d11;">Category</div>
            <div class="pv-title" id="pv_title">Event Title</div>
            <div class="pv-meta">
              <span id="pv_date">📅 Date & Time</span>
              <span id="pv_loc">📍 Location</span>
              <span id="pv_vol">👥 Volunteers</span>
            </div>
          </div>
        </div>
        <button type="submit" class="btn-submit">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          Publish Event
        </button>
      </div>
    </div>
  </div>
  </form>
</div>

<script>
function updatePreview() {
  const title   = document.getElementById('f_title').value || 'Event Title';
  const brgyEl  = document.getElementById('f_barangay');
  const brgy    = brgyEl.options[brgyEl.selectedIndex]?.text || '';
  const purok   = document.getElementById('f_purok').value;
  const dateVal = document.querySelector('[name="event_date"]').value;
  const timeVal = document.querySelector('[name="event_time"]').value;
  const vol     = document.getElementById('f_vol').value || '50';
  const catEl   = document.querySelector('input[name="category_id"]:checked');

  document.getElementById('pv_title').textContent = title;

  if (catEl) {
    const color = catEl.dataset.color;
    const name  = catEl.dataset.name;
    const badge = document.getElementById('pv_badge');
    badge.textContent    = name;
    badge.style.background = color + '22';
    badge.style.color      = color;
  }

  if (dateVal) {
    const d = new Date(dateVal + 'T' + (timeVal || '00:00'));
    document.getElementById('pv_date').textContent = '📅 ' +
      d.toLocaleDateString('en-PH', {month:'long', day:'numeric', year:'numeric'}) +
      (timeVal ? ' · ' + d.toLocaleTimeString('en-PH', {hour:'2-digit', minute:'2-digit'}) : '');
  }

  const loc = [purok, brgy && brgy !== '— Select Barangay —' ? brgy : ''].filter(Boolean).join(', ');
  document.getElementById('pv_loc').textContent = '📍 ' + (loc || 'Location');
  document.getElementById('pv_vol').textContent = '👥 ' + vol + ' volunteer slots';
}

function updateAddress() {
  const brgyEl  = document.getElementById('f_barangay');
  const brgy    = brgyEl.options[brgyEl.selectedIndex]?.text || '';
  const muni    = brgyEl.options[brgyEl.selectedIndex]?.parentElement?.label || '';
  const purok   = document.getElementById('f_purok').value;
  const parts   = [purok, brgy !== '— Select Barangay —' ? brgy : '', muni, 'Davao del Norte'].filter(Boolean);
  document.getElementById('f_addr').value = parts.join(', ');
  updatePreview();
}

function changeVol(delta) {
  const el  = document.getElementById('f_vol');
  el.value  = Math.max(1, Math.min(500, parseInt(el.value || 50) + delta));
  updatePreview();
}

function previewImg(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('preview-wrap').style.display = 'block';
      document.getElementById('preview-img').src = e.target.result;
      document.getElementById('pv_img').innerHTML =
        '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover"/>';
    };
    reader.readAsDataURL(input.files[0]);
  }
}

document.querySelectorAll('#f_title,#f_purok,[name="event_date"],[name="event_time"],#f_vol')
        .forEach(el => el.addEventListener('input', updatePreview));
document.querySelectorAll('input[name="category_id"]')
        .forEach(el => el.addEventListener('change', updatePreview));
document.getElementById('f_barangay').addEventListener('change', updateAddress);
document.getElementById('f_purok').addEventListener('input', updateAddress);
</script>
</body>
</html>