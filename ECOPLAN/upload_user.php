<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';
requireLogin();

if (isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$user_id     = $_SESSION['user_id'];
$notif_count = countUnreadNotifications($conn, $user_id);
$success     = '';
$error       = '';

// Get only events the user has joined
$user_events = getUserEvents($conn, $user_id);

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = (int)($_POST['event_id'] ?? 0);
    $caption  = trim($_POST['caption']   ?? '');

    if (!$event_id) {
        $error = 'Please select an event.';
    } elseif (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== 0) {
        $error = 'Please select a photo to upload.';
    } else {
        $allowed = ['image/jpeg','image/png','image/jpg','image/webp'];
        if (!in_array($_FILES['photo']['type'], $allowed)) {
            $error = 'Invalid format. Please use JPG, PNG, or WEBP.';
        } elseif ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
            $error = 'File too large. Maximum size is 5MB.';
        } else {
            $upload_dir = 'IMAGES/gallery/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $ext      = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $filename = 'photo_' . time() . '_' . uniqid() . '.' . strtolower($ext);
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir . $filename)) {
                $path = $upload_dir . $filename;
                $stmt = $conn->prepare("INSERT INTO photos (event_id, uploaded_by, file_path, caption, is_approved) VALUES (?, ?, ?, ?, 0)");
                $stmt->bind_param('iiss', $event_id, $user_id, $path, $caption);
                if ($stmt->execute()) {
                    $success = 'Photo uploaded successfully! Waiting for admin approval.';
                    logActivity($conn, $user_id, 'uploaded_photo', 'photos', $stmt->insert_id, 'User uploaded photo for event ID: ' . $event_id);
                } else {
                    $error = 'Failed to save photo. Please try again.';
                }
                $stmt->close();
            } else {
                $error = 'Failed to upload photo. Please try again.';
            }
        }
    }
}

// Get user's uploaded photos
$my_photos_sql = "
    SELECT p.id, p.file_path, p.caption, p.is_approved, p.uploaded_at,
           e.title AS event_title
    FROM photos p
    JOIN events e ON p.event_id = e.id
    WHERE p.uploaded_by = ?
    ORDER BY p.uploaded_at DESC
";
$stmt      = $conn->prepare($my_photos_sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$my_photos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Upload Photo — EcoPlan</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
:root{
  --forest:#1a3a2a;--moss:#2d5a3d;--leaf:#4a8c5c;--sage:#7ab893;
  --mist:#b8d9c4;--cream:#f5f0e8;--sand:#e8dfc8;--earth:#8b6e4e;
  --sky:#5b9bbf;--sun:#e8a838;--alert:#d94f3d;--text:#1a2e22;--subtle:#5a7a65;
  --fs-xs:13px;--fs-sm:14px;--fs-base:15px;--fs-md:18px;--fs-lg:22px;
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
.topbar{background:rgba(245,240,232,.95);backdrop-filter:blur(10px);padding:16px 32px;border-bottom:1px solid var(--sand);position:sticky;top:0;z-index:50;}
.topbar-title{font-family:'Playfair Display',serif;font-size:var(--fs-lg);color:var(--forest);}
.topbar-sub{font-size:var(--fs-xs);color:var(--subtle);margin-top:2px;}
.content{padding:28px 32px;flex:1;}

/* CARDS */
.card{background:#fff;border-radius:16px;border:1px solid var(--sand);padding:24px;margin-bottom:24px;box-shadow:0 2px 8px rgba(26,58,42,.06);}
.card-title{font-family:'Playfair Display',serif;font-size:var(--fs-md);color:var(--forest);margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--sand);}

/* UPLOAD AREA */
.upload-area{border:2px dashed #c8dab8;border-radius:14px;padding:32px;text-align:center;background:rgba(74,140,92,.04);position:relative;cursor:pointer;transition:all .2s;}
.upload-area:hover{border-color:var(--leaf);background:rgba(74,140,92,.07);}
.upload-area input{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
.upload-icon{width:48px;height:48px;background:rgba(74,140,92,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;}
.upload-text{font-size:14px;color:var(--subtle);}
.upload-text strong{color:var(--leaf);}
.upload-hint{font-size:12px;color:#aaa;margin-top:4px;}
#preview-wrap{display:none;margin-top:16px;}
#preview-img{width:100%;border-radius:12px;max-height:220px;object-fit:cover;}
#preview-name{font-size:12px;color:var(--subtle);text-align:center;margin-top:6px;}

/* FIELDS */
.f-label{font-size:13px;font-weight:500;color:var(--text);margin-bottom:5px;display:block;}
.f-select,.f-input{width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid var(--sand);font-size:14px;font-family:'DM Sans',sans-serif;color:var(--text);background:#fff;outline:none;transition:all .2s;margin-bottom:14px;}
.f-select:focus,.f-input:focus{border-color:var(--leaf);box-shadow:0 0 0 3px rgba(74,140,92,.1);}

/* BTN */
.btn-upload{background:var(--moss);color:#fff;border:none;padding:12px 28px;border-radius:10px;font-size:14px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .2s;width:100%;}
.btn-upload:hover{background:var(--forest);transform:translateY(-1px);}

/* ALERTS */
.alert-ok{background:rgba(74,140,92,.1);color:var(--moss);border:1px solid rgba(74,140,92,.2);border-radius:10px;padding:12px 16px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:8px;}
.alert-err{background:rgba(217,79,61,.1);color:var(--alert);border:1px solid rgba(217,79,61,.2);border-radius:10px;padding:12px 16px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:8px;}

/* MY PHOTOS */
.photo-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:14px;}
.photo-card{border-radius:12px;overflow:hidden;border:1px solid var(--sand);background:#fff;transition:box-shadow .2s;}
.photo-card:hover{box-shadow:0 4px 16px rgba(26,58,42,.1);}
.photo-card img{width:100%;height:130px;object-fit:cover;}
.photo-card-body{padding:10px;}
.photo-event{font-size:12px;font-weight:600;color:var(--text);margin-bottom:3px;}
.photo-date{font-size:11px;color:var(--subtle);}
.badge-pending{background:rgba(232,168,56,.15);color:#8a5f10;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:600;display:inline-block;margin-top:4px;}
.badge-approved{background:rgba(74,140,92,.12);color:var(--leaf);padding:2px 8px;border-radius:20px;font-size:10px;font-weight:600;display:inline-block;margin-top:4px;}

/* EMPTY */
.empty-state{text-align:center;padding:40px 20px;}

@media(max-width:768px){.sidebar{display:none;}.main{margin-left:0;}.content{padding:16px;}}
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
    <a class="nav-item" href="user_activity.php">
      <span class="nav-icon">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg>
      </span>Activities
    </a>
    <a class="nav-item active" href="user_upload.php">
      <span class="nav-icon">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><rect x="3" y="5" width="18" height="14" rx="2"/></svg>
      </span>Upload Photo
    </a>
    <a class="nav-item" href="Educational.php">
      <span class="nav-icon">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19h16M4 5h16M12 5v14"/></svg>
      </span>Resources
    </a>
    <a class="nav-item" href="user_profile.php">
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
      <div class="topbar-title">Upload Photo</div>
      <div class="topbar-sub">Share your activity photos for documentation</div>
    </div>
  </header>

  <div class="content">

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

    <div style="display:grid;grid-template-columns:1fr 1.4fr;gap:24px;align-items:start;">

      <!-- UPLOAD FORM -->
      <div class="card">
        <div class="card-title">📤 Upload Proof Photo</div>
        <?php if(empty($user_events)): ?>
        <div class="empty-state">
          <div style="font-size:36px;margin-bottom:12px;">📅</div>
          <div style="font-size:15px;font-weight:600;color:var(--subtle);margin-bottom:6px;">No events joined yet</div>
          <div style="font-size:13px;color:#aaa;margin-bottom:16px;">Join an activity first before uploading photos!</div>
          <a href="Activities.php" style="background:var(--moss);color:#fff;padding:10px 20px;border-radius:10px;text-decoration:none;font-size:13px;font-weight:600;">Browse Activities</a>
        </div>
        <?php else: ?>
        <form method="POST" enctype="multipart/form-data">
          <label class="f-label">Select Event <span style="color:#d94f3d;">*</span></label>
          <select name="event_id" class="f-select" required>
            <option value="">— Choose an Event —</option>
            <?php foreach($user_events as $ev): ?>
            <option value="<?= $ev['event_id'] ?>">
              <?= htmlspecialchars($ev['title']) ?> — <?= formatDate($ev['event_date']) ?>
            </option>
            <?php endforeach; ?>
          </select>

          <label class="f-label">Caption (optional)</label>
          <input type="text" name="caption" class="f-input"
                 placeholder="Describe your photo..."/>

          <label class="f-label">Photo <span style="color:#d94f3d;">*</span></label>
          <div class="upload-area">
            <input type="file" name="photo" accept="image/*" onchange="previewPhoto(this)" required/>
            <div class="upload-icon">
              <svg width="22" height="22" fill="none" stroke="var(--leaf)" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            </div>
            <div class="upload-text"><strong>Click to upload</strong> or drag & drop</div>
            <div class="upload-hint">JPG, PNG, WEBP — Max 5MB</div>
          </div>
          <div id="preview-wrap">
            <img id="preview-img" src="" alt="Preview"/>
            <div id="preview-name"></div>
          </div>
          <button type="submit" class="btn-upload" style="margin-top:16px;">
            📤 Upload Photo
          </button>
          <p style="font-size:12px;color:var(--subtle);text-align:center;margin-top:10px;">
            ⏳ Photos will be reviewed by admin before appearing in the gallery.
          </p>
        </form>
        <?php endif; ?>
      </div>

      <!-- MY UPLOADED PHOTOS -->
      <div class="card">
        <div class="card-title">🖼️ My Uploaded Photos (<?= count($my_photos) ?>)</div>
        <?php if(empty($my_photos)): ?>
        <div class="empty-state">
          <div style="font-size:36px;margin-bottom:12px;">📷</div>
          <div style="font-size:14px;font-weight:600;color:var(--subtle);margin-bottom:4px;">No photos uploaded yet</div>
          <div style="font-size:13px;color:#aaa;">Upload your first activity photo!</div>
        </div>
        <?php else: ?>
        <div class="photo-grid">
          <?php foreach($my_photos as $p): ?>
          <div class="photo-card">
            <img src="<?= htmlspecialchars($p['file_path']) ?>" alt=""/>
            <div class="photo-card-body">
              <div class="photo-event"><?= htmlspecialchars($p['event_title']) ?></div>
              <div class="photo-date"><?= date('M j, Y', strtotime($p['uploaded_at'])) ?></div>
              <?php if($p['is_approved']): ?>
                <span class="badge-approved">✓ Approved</span>
              <?php else: ?>
                <span class="badge-pending">⏳ Pending</span>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</main>

<script>
function previewPhoto(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('preview-wrap').style.display = 'block';
      document.getElementById('preview-img').src = e.target.result;
      document.getElementById('preview-name').textContent = input.files[0].name;
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
</body>
</html>