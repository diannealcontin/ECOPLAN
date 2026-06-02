<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';
requireAdmin();

$success = '';
$error   = '';

// Handle approve/reject
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'approve') {
        $stmt = $conn->prepare("UPDATE photos SET is_approved = 1 WHERE id = ?");
        $stmt->bind_param('i', $_POST['photo_id']);
        $stmt->execute();
        $success = 'Photo approved successfully!';
    }
    if ($_POST['action'] === 'reject') {
        // Get file path first
        $stmt = $conn->prepare("SELECT file_path FROM photos WHERE id = ?");
        $stmt->bind_param('i', $_POST['photo_id']);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row && file_exists($row['file_path'])) unlink($row['file_path']);
        $stmt = $conn->prepare("DELETE FROM photos WHERE id = ?");
        $stmt->bind_param('i', $_POST['photo_id']);
        $stmt->execute();
        $success = 'Photo removed successfully!';
    }
    if ($_POST['action'] === 'upload') {
        $event_id = (int)$_POST['event_id'];
        $caption  = trim($_POST['caption'] ?? '');
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $allowed = ['image/jpeg','image/png','image/jpg','image/webp'];
            if (in_array($_FILES['photo']['type'], $allowed)) {
                $upload_dir = 'IMAGES/gallery/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                $ext      = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                $filename = 'photo_' . time() . '_' . uniqid() . '.' . strtolower($ext);
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir . $filename)) {
                    $path = $upload_dir . $filename;
                    $stmt = $conn->prepare("INSERT INTO photos (event_id, uploaded_by, file_path, caption, is_approved) VALUES (?, ?, ?, ?, 1)");
                    $stmt->bind_param('iiss', $event_id, $_SESSION['user_id'], $path, $caption);
                    $stmt->execute();
                    $success = 'Photo uploaded and approved!';
                } else { $error = 'Failed to upload photo.'; }
            } else { $error = 'Invalid format. Use JPG, PNG, or WEBP.'; }
        } else { $error = 'Please select a photo.'; }
    }
}

// Fetch all photos (pending + approved)
$photos_pending  = $conn->query("SELECT p.*, e.title AS event_title, u.full_name FROM photos p JOIN events e ON p.event_id=e.id JOIN users u ON p.uploaded_by=u.id WHERE p.is_approved=0 ORDER BY p.uploaded_at DESC")->fetch_all(MYSQLI_ASSOC);
$photos_approved = $conn->query("SELECT p.*, e.title AS event_title, u.full_name FROM photos p JOIN events e ON p.event_id=e.id JOIN users u ON p.uploaded_by=u.id WHERE p.is_approved=1 ORDER BY p.uploaded_at DESC")->fetch_all(MYSQLI_ASSOC);
$all_events      = getAllEvents($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Upload Photos — EcoPlan Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
body{font-family:'DM Sans',sans-serif;background:#f4f6f2;display:flex;min-height:100vh;}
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
.main{margin-left:210px;flex:1;padding:32px;}
.page-title{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:#1a1a1a;}
.page-sub{font-size:13px;color:#666;margin-top:3px;margin-bottom:24px;}
.card{background:#fff;border-radius:14px;border:.5px solid rgba(0,0,0,.08);padding:24px;margin-bottom:24px;}
.card-title{font-size:15px;font-weight:600;color:#1a1a1a;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid rgba(0,0,0,.07);}
.alert-ok{background:#eaf3de;color:#2d5a1a;border:1px solid #c5e0a0;border-radius:10px;padding:11px 15px;font-size:13px;margin-bottom:16px;}
.alert-err{background:#fdecea;color:#8b1a1a;border:1px solid #f5b8b8;border-radius:10px;padding:11px 15px;font-size:13px;margin-bottom:16px;}
.upload-area{border:2px dashed #c5d9be;border-radius:12px;padding:28px;text-align:center;background:#f4f9ef;position:relative;cursor:pointer;transition:all .2s;}
.upload-area:hover{border-color:#2d7a3a;}
.upload-area input{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
select,input[type=text]{width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid rgba(0,0,0,.1);font-size:14px;font-family:'DM Sans',sans-serif;outline:none;margin-bottom:14px;}
select:focus,input:focus{border-color:#2d7a3a;box-shadow:0 0 0 3px rgba(45,122,58,.1);}
.btn-upload{background:#2d7a3a;color:#fff;border:none;padding:10px 24px;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;}
.btn-upload:hover{background:#1e4d2b;}
/* PHOTO GRID */
.photo-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px;}
.photo-card{border-radius:12px;overflow:hidden;border:1px solid rgba(0,0,0,.08);background:#fff;}
.photo-card img{width:100%;height:140px;object-fit:cover;}
.photo-card-body{padding:10px;}
.photo-event{font-size:12px;font-weight:600;color:#1a1a1a;margin-bottom:2px;}
.photo-by{font-size:11px;color:#888;margin-bottom:8px;}
.btn-approve{background:#eaf3de;color:#2d7a3a;border:none;padding:5px 12px;border-radius:7px;font-size:12px;font-weight:600;cursor:pointer;margin-right:4px;}
.btn-approve:hover{background:#2d7a3a;color:#fff;}
.btn-reject{background:#fdecea;color:#8b1a1a;border:none;padding:5px 12px;border-radius:7px;font-size:12px;font-weight:600;cursor:pointer;}
.btn-reject:hover{background:#e05252;color:#fff;}
.badge-pending{background:#faeeda;color:#854f0b;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:600;}
.badge-approved{background:#eaf3de;color:#2d7a3a;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:600;}
#preview-img{display:none;width:100%;border-radius:10px;max-height:180px;object-fit:cover;margin-top:12px;}
@media(max-width:768px){.sidebar{display:none;}.main{margin-left:0;padding:16px;}}
</style>
</head>
<body>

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
    <a href="upload_admin.php" class="nav-item active">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.9)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>Upload Photos
    </a>
    <a href="admin_resources.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>Resources
    </a>
    <a href="admin_profile.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>Profile
    </a>
  </nav>
  <div class="sidebar-bottom">
    <div style="display:flex;align-items:center;gap:10px;">
      <div class="avatar-sm"><?= strtoupper(substr($_SESSION['full_name'],0,2)) ?></div>
      <div>
        <div style="color:rgba(255,255,255,.85);font-size:13px;font-weight:500;"><?= htmlspecialchars($_SESSION['full_name']) ?></div>
        <div><a href="logout.php" style="font-size:11px;color:rgba(255,255,255,.4);text-decoration:none;">Logout</a></div>
      </div>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="main">
  <div class="page-title">Upload Photos</div>
  <div class="page-sub">Manage event photos — approve, reject, or upload new ones</div>

  <?php if($success): ?><div class="alert-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
  <?php if($error): ?><div class="alert-err">✗ <?= htmlspecialchars($error) ?></div><?php endif; ?>

  <div style="display:grid;grid-template-columns:1fr 1.5fr;gap:24px;">

    <!-- UPLOAD FORM -->
    <div class="card">
      <div class="card-title">📤 Upload New Photo</div>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="upload"/>
        <label style="font-size:13px;font-weight:500;display:block;margin-bottom:6px;">Select Event</label>
        <select name="event_id" required>
          <option value="">— Choose Event —</option>
          <?php foreach($all_events as $ev): ?>
          <option value="<?= $ev['id'] ?>"><?= htmlspecialchars($ev['title']) ?> (<?= ucfirst($ev['status']) ?>)</option>
          <?php endforeach; ?>
        </select>
        <label style="font-size:13px;font-weight:500;display:block;margin-bottom:6px;">Caption (optional)</label>
        <input type="text" name="caption" placeholder="Describe the photo..."/>
        <label style="font-size:13px;font-weight:500;display:block;margin-bottom:6px;">Photo</label>
        <div class="upload-area">
          <input type="file" name="photo" accept="image/*" onchange="previewPhoto(this)" required/>
          <svg width="32" height="32" fill="none" stroke="#2d7a3a" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          <div style="font-size:13px;color:#666;margin-top:8px;"><strong style="color:#2d7a3a;">Click to upload</strong> or drag & drop</div>
          <div style="font-size:11px;color:#aaa;margin-top:4px;">JPG, PNG, WEBP up to 5MB</div>
        </div>
        <img id="preview-img" src="" alt="Preview"/>
        <br/>
        <button type="submit" class="btn-upload" style="margin-top:12px;">Upload & Approve</button>
      </form>
    </div>

    <!-- PENDING APPROVAL -->
    <div class="card">
      <div class="card-title">⏳ Pending Approval (<?= count($photos_pending) ?>)</div>
      <?php if(empty($photos_pending)): ?>
      <div style="text-align:center;padding:32px;color:#aaa;font-size:13px;">No pending photos! ✅</div>
      <?php else: ?>
      <div class="photo-grid">
        <?php foreach($photos_pending as $p): ?>
        <div class="photo-card">
          <img src="<?= htmlspecialchars($p['file_path']) ?>" alt=""/>
          <div class="photo-card-body">
            <div class="photo-event"><?= htmlspecialchars($p['event_title']) ?></div>
            <div class="photo-by">by <?= htmlspecialchars($p['full_name']) ?></div>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="photo_id" value="<?= $p['id'] ?>"/>
              <input type="hidden" name="action" value="approve"/>
              <button type="submit" class="btn-approve">✓ Approve</button>
            </form>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="photo_id" value="<?= $p['id'] ?>"/>
              <input type="hidden" name="action" value="reject"/>
              <button type="submit" class="btn-reject" onclick="return confirm('Delete this photo?')">✕</button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- APPROVED PHOTOS -->
  <div class="card">
    <div class="card-title">✅ Approved Photos (<?= count($photos_approved) ?>)</div>
    <?php if(empty($photos_approved)): ?>
    <div style="text-align:center;padding:32px;color:#aaa;font-size:13px;">No approved photos yet.</div>
    <?php else: ?>
    <div class="photo-grid">
      <?php foreach($photos_approved as $p): ?>
      <div class="photo-card">
        <img src="<?= htmlspecialchars($p['file_path']) ?>" alt=""/>
        <div class="photo-card-body">
          <div class="photo-event"><?= htmlspecialchars($p['event_title']) ?></div>
          <div class="photo-by">by <?= htmlspecialchars($p['full_name']) ?></div>
          <span class="badge-approved">✓ Approved</span>
          <form method="POST" style="display:inline;margin-left:4px;">
            <input type="hidden" name="photo_id" value="<?= $p['id'] ?>"/>
            <input type="hidden" name="action" value="reject"/>
            <button type="submit" class="btn-reject" onclick="return confirm('Remove this photo?')" style="padding:2px 8px;font-size:11px;">✕ Remove</button>
          </form>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
function previewPhoto(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      const img = document.getElementById('preview-img');
      img.src = e.target.result;
      img.style.display = 'block';
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
</body>
</html>