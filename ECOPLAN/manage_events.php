<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';
requireAdmin();


// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $result = updateEventStatus($conn, (int)$_POST['event_id'], $_POST['status'], $_SESSION['user_id']);
        $_SESSION['msg'] = $result;
    } elseif ($_POST['action'] === 'delete') {
        $deleted = deleteEvent($conn, (int)$_POST['event_id']);
        $_SESSION['msg'] = $deleted ? 'SUCCESS: Event deleted successfully.' : 'ERROR: Failed to delete event.';
    }
    header('Location: manage_events.php');
    exit;
}

$filter = $_GET['status'] ?? 'all';
$events = getAllEvents($conn, $filter === 'all' ? null : $filter);
$msg    = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);



?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Manage Events — EcoPlan Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
:root{--green-dark:#1a5c2a;--green-mid:#2d7a3a;--green-pale:#eaf3de;--green-soft:#f4f9ef;--text:#1a1a1a;--text-muted:#666;--white:#fff;--border:rgba(0,0,0,0.08);--sidebar-w:220px;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:#f4f6f2;color:var(--text);display:flex;min-height:100vh;}
.sidebar{width:var(--sidebar-w);background:var(--green-dark);display:flex;flex-direction:column;min-height:100vh;position:fixed;top:0;left:0;bottom:0;}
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
.profile-mini{display:flex;align-items:center;gap:10px;}
.avatar{width:32px;height:32px;border-radius:50%;background:#3b9e4f;display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:600;}
.profile-name{color:rgba(255,255,255,.85);font-size:13px;font-weight:500;}
.profile-role a{font-size:11px;color:rgba(255,255,255,.4);text-decoration:none;}
.main{margin-left:var(--sidebar-w);flex:1;padding:32px;}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;}
.page-title{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;}
.page-sub{font-size:13px;color:var(--text-muted);margin-top:3px;}
.add-btn{background:var(--green-mid);color:#fff;border:none;padding:9px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.add-btn:hover{background:var(--green-dark);}
.alert{padding:12px 18px;border-radius:10px;font-size:14px;margin-bottom:20px;}
.alert-success{background:#eaf3de;color:#2d5a1a;border:1px solid #c5e0a0;}
.alert-error{background:#fdecea;color:#8b1a1a;border:1px solid #f5b8b8;}
.filter-bar{display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;}
.filter-btn{padding:7px 16px;border-radius:20px;font-size:13px;font-weight:500;border:1.5px solid var(--border);background:var(--white);color:var(--text-muted);cursor:pointer;text-decoration:none;transition:all .2s;}
.filter-btn:hover,.filter-btn.active{background:var(--green-pale);border-color:var(--green-mid);color:var(--green-dark);}
.events-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.event-card{background:var(--white);border-radius:14px;border:.5px solid var(--border);overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.05);transition:box-shadow .2s;}
.event-card:hover{box-shadow:0 6px 20px rgba(0,0,0,.09);}
.event-img{width:100%;height:150px;object-fit:cover;background:var(--green-pale);display:flex;align-items:center;justify-content:center;overflow:hidden;}
.event-img img{width:100%;height:100%;object-fit:cover;}
.event-body{padding:14px;}
.event-cat{display:inline-block;font-size:10px;font-weight:700;text-transform:uppercase;padding:3px 10px;border-radius:20px;margin-bottom:8px;}
.event-title{font-size:15px;font-weight:600;margin-bottom:8px;}
.event-meta{font-size:12px;color:var(--text-muted);display:flex;flex-direction:column;gap:3px;margin-bottom:12px;}
.event-meta span{display:flex;align-items:center;gap:5px;}
.status-row{display:flex;align-items:center;justify-content:space-between;padding-top:12px;border-top:1px solid var(--border);}
.status-select{padding:5px 10px;border-radius:8px;border:1.5px solid var(--border);font-size:12px;font-family:'DM Sans',sans-serif;background:var(--white);cursor:pointer;outline:none;}
.status-select:focus{border-color:var(--green-mid);}
.action-btns{display:flex;gap:6px;}
.btn-view{padding:5px 12px;border-radius:7px;font-size:12px;font-weight:500;background:var(--green-pale);color:var(--green-dark);border:none;cursor:pointer;text-decoration:none;}
.btn-del{padding:5px 12px;border-radius:7px;font-size:12px;font-weight:500;background:#fdecea;color:#8b1a1a;border:none;cursor:pointer;}
.btn-del:hover{background:#f5b8b8;}
.badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;}
.b-blue{background:#e6f1fb;color:#185fa5;}
.b-green{background:#eaf3de;color:#3b6d11;}
.b-amber{background:#faeeda;color:#854f0b;}
.b-red{background:#fdecea;color:#8b1a1a;}
.b-gray{background:#f0f0f0;color:#666;}
.vol-bar{height:4px;background:#e0e0e0;border-radius:2px;margin-top:8px;overflow:hidden;}
.vol-fill{height:100%;border-radius:2px;}
.empty{text-align:center;padding:48px;color:#aaa;grid-column:1/-1;}
.empty-icon{font-size:40px;margin-bottom:12px;}
/* MODAL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;align-items:center;justify-content:center;}
.modal-overlay.show{display:flex;}
.modal{background:var(--white);border-radius:16px;padding:28px;max-width:400px;width:90%;}
.modal-title{font-size:18px;font-weight:600;margin-bottom:8px;}
.modal-sub{font-size:14px;color:var(--text-muted);margin-bottom:20px;}
.modal-btns{display:flex;gap:10px;}
.btn-confirm-del{flex:1;padding:11px;border-radius:10px;background:#e05252;color:#fff;border:none;font-size:14px;font-weight:600;cursor:pointer;}
.btn-cancel{flex:1;padding:11px;border-radius:10px;background:#f0f0f0;color:var(--text);border:none;font-size:14px;cursor:pointer;}
@media(max-width:768px){.events-grid{grid-template-columns:1fr;}.main{margin-left:0;padding:16px;}.sidebar{display:none;}}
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
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>Participants
    </a>
    <a href="upload_admin.php" class="nav-item">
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
      <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'],0,2)) ?></div>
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
      <div class="page-title">Manage Events</div>
      <div class="page-sub">Create, update, and monitor climate activities — Davao del Norte</div>
    </div>
    <a href="CreateEvent.php" class="add-btn">+ Add New Event</a>
  </div>

  <?php if ($msg): ?>
  <div class="alert <?= str_starts_with($msg,'SUCCESS') ? 'alert-success' : 'alert-error' ?>">
    <?= htmlspecialchars(str_replace(['SUCCESS: ','ERROR: '],'',$msg)) ?>
  </div>
  <?php endif; ?>

  <div class="filter-bar">
    <?php foreach(['all'=>'All Events','upcoming'=>'Upcoming','ongoing'=>'Ongoing','completed'=>'Completed','cancelled'=>'Cancelled'] as $val=>$label): ?>
    <a href="?status=<?= $val ?>" class="filter-btn <?= $filter===$val?'active':'' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>

  <div class="events-grid">
    <?php if (empty($events)): ?>
    <div class="empty">
      <div class="empty-icon">📅</div>
      <div style="font-size:16px;font-weight:600;color:#555;margin-bottom:6px;">No events found</div>
      <div style="font-size:13px;">Try a different filter or <a href="CreateEvent.php" style="color:var(--green-mid)">create a new event</a>.</div>
    </div>
    <?php else: ?>
    <?php foreach($events as $ev):
      $pct = $ev['max_volunteers']>0 ? round(($ev['current_volunteers']/$ev['max_volunteers'])*100) : 0;
    ?>
    <div class="event-card">
      <div class="event-img">
       <?php if (!empty($ev['image_path'])): ?>
          <img src="<?= htmlspecialchars($ev['image_path']) ?>" alt=""/>
        <?php else: ?>
          <svg width="36" height="36" fill="none" stroke="#b0c8b0" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        <?php endif; ?>
      </div>
      <div class="event-body">
        </span>
        <div class="event-title"><?= htmlspecialchars($ev['title']) ?></div>
        <div class="event-meta">
          <span>📅 <?= formatDate($ev['event_date']) ?> · <?= formatTime($ev['event_time']) ?></span>
          <span>📍 <?= htmlspecialchars($ev['purok']) ?>, <?= htmlspecialchars($ev['barangay_name']) ?></span>
          <span>👥 <?= $ev['current_volunteers'] ?>/<?= $ev['max_volunteers'] ?> volunteers</span>
        </div>
        <div class="vol-bar">
          <div class="vol-fill" style="width:<?= $pct ?>%;background:<?= $ev['category_color'] ?>"></div>
        </div>
        <div class="status-row">
          <form method="POST" style="display:flex;align-items:center;gap:6px;">
            <input type="hidden" name="action" value="update_status"/>
            <input type="hidden" name="event_id" value="<?= $ev['id'] ?>"/>
            <select name="status" class="status-select" onchange="this.form.submit()">
              <?php foreach(['upcoming','ongoing','completed','cancelled'] as $s): ?>
              <option value="<?= $s ?>" <?= $ev['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
          </form>
          <div class="action-btns">
            <a href="participants.php?id=<?= $ev['id'] ?>" class="btn-view">👥 View</a>
            <button class="btn-del" onclick="confirmDelete(<?= $ev['id'] ?>,'<?= addslashes($ev['title']) ?>')">🗑</button>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal-overlay" id="delModal">
  <div class="modal">
    <div class="modal-title">🗑️ Delete Event</div>
    <div class="modal-sub">Are you sure you want to delete "<span id="del-title"></span>"? This action cannot be undone and will also remove all participants.</div>
    <div class="modal-btns">
      <button class="btn-cancel" onclick="document.getElementById('delModal').classList.remove('show')">Cancel</button>
      <form method="POST" style="flex:1;">
        <input type="hidden" name="action" value="delete"/>
        <input type="hidden" name="event_id" id="del-id"/>
        <button type="submit" class="btn-confirm-del" style="width:100%;">Yes, Delete</button>
      </form>
    </div>
  </div>
</div>

<script>
function confirmDelete(id, title) {
  document.getElementById('del-id').value   = id;
  document.getElementById('del-title').textContent = title;
  document.getElementById('delModal').classList.add('show');
}
document.getElementById('delModal').addEventListener('click', function(e) {
  if (e.target === this) this.classList.remove('show');
});
</script>
</body>
</html>