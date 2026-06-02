<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit;
}

if (isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

date_default_timezone_set('Asia/Manila');
$displayDate = date("l, F j, Y");
$user_id     = $_SESSION['user_id'];
$notif_count = countUnreadNotifications($conn, $user_id);

// Get filter
$filter     = $_GET['type'] ?? 'all';
$categories = getAllCategories($conn);

// Build query
if ($filter !== 'all') {
    $stmt = $conn->prepare("SELECT * FROM view_upcoming_events WHERE category_slug = ? ORDER BY event_date ASC");
    $stmt->bind_param('s', $filter);
    $stmt->execute();
    $events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $events = getUpcomingEvents($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Activities — EcoPlan</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
:root{
  --forest:#1a3a2a;--moss:#2d5a3d;--leaf:#4a8c5c;--sage:#7ab893;
  --mist:#b8d9c4;--cream:#f5f0e8;--sand:#e8dfc8;--earth:#8b6e4e;
  --sky:#5b9bbf;--sun:#e8a838;--alert:#d94f3d;--text:#1a2e22;--subtle:#5a7a65;
  --green-mid:#2d7a3a;--green-dark:#1e4d2b;--green-pale:#eaf3de;
  --white:#ffffff;--border:rgba(0,0,0,0.08);
  --fs-xs:13px;--fs-sm:14px;--fs-base:15px;--fs-md:18px;--fs-lg:22px;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--text);min-height:100vh;display:flex;}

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
.nav-icon{width:20px;text-align:center;}
.user-card{margin:12px;background:rgba(255,255,255,.05);border-radius:12px;padding:14px;display:flex;align-items:center;gap:10px;border:1px solid rgba(255,255,255,.07);}
.avatar{width:38px;height:38px;background:linear-gradient(135deg,var(--leaf),var(--earth));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:600;color:#fff;flex-shrink:0;}
.user-name{font-size:var(--fs-sm);font-weight:500;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.notif-badge{background:var(--alert);color:#fff;font-size:9px;font-weight:700;width:16px;height:16px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-left:auto;flex-shrink:0;}

/* MAIN */
.main{margin-left:220px;flex:1;min-height:100vh;display:flex;flex-direction:column;}
.topbar{background:rgba(245,240,232,.95);backdrop-filter:blur(10px);padding:16px 32px;display:flex;align-items:center;border-bottom:1px solid var(--sand);position:sticky;top:0;z-index:50;}
.topbar-title{font-family:'Playfair Display',serif;font-size:var(--fs-lg);color:var(--forest);}
.topbar-sub{font-size:var(--fs-xs);color:var(--subtle);margin-top:2px;}

/* FILTERS */
.filters-bar{background:#fff;border-bottom:1px solid var(--sand);padding:12px 28px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;position:sticky;top:61px;z-index:40;}
.filter-tab{padding:6px 16px;border-radius:20px;font-size:13px;font-weight:500;border:1.5px solid var(--sand);background:#fff;color:var(--subtle);cursor:pointer;text-decoration:none;transition:all .2s;}
.filter-tab:hover,.filter-tab.active{background:var(--green-pale);border-color:var(--green-mid);color:var(--green-dark);}

/* CONTENT */
.content{padding:24px 28px;flex:1;}
.results-count{font-size:13px;color:var(--subtle);margin-bottom:20px;}

/* EVENT GRID */
.events-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}

/* EVENT CARD */
.event-card{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 2px 10px rgba(26,58,42,.07);transition:all .25s;border:1px solid var(--sand);}
.event-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(26,58,42,.12);}
.event-img{width:100%;height:170px;overflow:hidden;position:relative;background:var(--green-pale);}
.event-img img{width:100%;height:100%;object-fit:cover;transition:transform .3s;}
.event-card:hover .event-img img{transform:scale(1.05);}
.event-img-placeholder{width:100%;height:100%;display:flex;align-items:center;justify-content:center;}
.slots-pill{position:absolute;top:10px;right:10px;background:rgba(0,0,0,.55);color:#fff;font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;}
.slots-full{background:rgba(217,79,61,.8);}
.event-body{padding:16px;}
.event-type-badge{display:inline-block;font-size:10px;font-weight:700;text-transform:uppercase;padding:3px 10px;border-radius:20px;margin-bottom:8px;}
.event-title{font-size:15px;font-weight:600;color:var(--text);margin-bottom:10px;line-height:1.3;}
.event-meta{display:flex;flex-direction:column;gap:4px;margin-bottom:12px;}
.event-meta-row{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--subtle);}
.meta-icon{width:12px;height:12px;flex-shrink:0;}
.slots-bar-wrap{margin-bottom:12px;}
.slots-label{display:flex;justify-content:space-between;font-size:11px;color:var(--subtle);margin-bottom:4px;}
.slots-bar{height:4px;background:var(--sand);border-radius:2px;overflow:hidden;}
.slots-fill{height:100%;border-radius:2px;}

/* BUTTONS */
.btn-join{width:100%;padding:10px;border-radius:8px;font-size:14px;font-weight:600;border:none;cursor:pointer;transition:all .2s;font-family:'DM Sans',sans-serif;}
.btn-join-active{background:var(--moss);color:#fff;}
.btn-join-active:hover{background:var(--forest);}
.btn-join-full{background:#f0f0f0;color:#aaa;cursor:not-allowed;}
.btn-joined{background:var(--green-pale);color:var(--green-dark);cursor:default;}

/* EMPTY STATE */
.empty-state{grid-column:1/-1;text-align:center;padding:60px 20px;}
.empty-icon{width:64px;height:64px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;}

/* MODAL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;align-items:center;justify-content:center;backdrop-filter:blur(3px);}
.modal-overlay.show{display:flex;}
.modal-box{background:#fff;border-radius:20px;padding:28px;max-width:440px;width:90%;animation:fadeUp .3s ease;}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.modal-icon{width:52px;height:52px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;}
.modal-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:700;text-align:center;margin-bottom:6px;color:var(--forest);}
.modal-sub{font-size:13px;color:var(--subtle);text-align:center;margin-bottom:16px;line-height:1.6;}
.modal-event-card{background:var(--green-pale);border-radius:12px;padding:14px;margin-bottom:18px;font-size:13px;}
.modal-event-title{font-weight:600;margin-bottom:6px;color:var(--forest);}
.modal-event-meta{color:var(--subtle);display:flex;flex-direction:column;gap:3px;}
.modal-btns{display:flex;gap:10px;}
.btn-confirm{flex:1;padding:11px;border-radius:10px;background:var(--moss);color:#fff;border:none;font-size:14px;font-weight:600;cursor:pointer;transition:all .2s;font-family:'DM Sans',sans-serif;}
.btn-confirm:hover{background:var(--forest);}
.btn-cancel-m{flex:1;padding:11px;border-radius:10px;background:#f0f0f0;color:var(--text);border:none;font-size:14px;cursor:pointer;font-family:'DM Sans',sans-serif;}

/* TOAST */
.toast{position:fixed;bottom:24px;right:24px;background:#1a1a1a;color:#fff;padding:14px 20px;border-radius:12px;font-size:14px;display:flex;align-items:center;gap:10px;z-index:300;transform:translateY(80px);opacity:0;transition:all .3s;}
.toast.show{transform:translateY(0);opacity:1;}
.toast-success{border-left:4px solid #4a8c5c;}
.toast-error{border-left:4px solid var(--alert);}

/* RESPONSIVE */
@media(max-width:1024px){.events-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:768px){
  .sidebar{display:none;}
  .main{margin-left:0;}
  .content{padding:16px;}
  .events-grid{grid-template-columns:1fr;}
  .filters-bar{top:61px;padding:10px 16px;}
}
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
      <span class="nav-icon"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9.5L12 3l9 6.5V21H3V9.5z"/></svg></span>
      Dashboard
    </a>
    <a class="nav-item active" href="user_activity.php">
      <span class="nav-icon"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg></span>
      Activities
    </a>
    <a class="nav-item" href="upload_user.php">
      <span class="nav-icon"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><rect x="3" y="5" width="18" height="14" rx="2"/></svg></span>
      Upload Photo
    </a>
    <a class="nav-item" href="Educational.php">
      <span class="nav-icon"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19h16M4 5h16M12 5v14"/></svg></span>
      Resources
    </a>
    <a class="nav-item" href="user_profile.php">
      <span class="nav-icon"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M5.5 21a7.5 7.5 0 0 1 13 0"/></svg></span>
      Profile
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
      <div class="topbar-title">Activities</div>
      <div class="topbar-sub"><?= $displayDate ?> · Davao del Norte</div>
    </div>
  </header>

  <!-- FILTERS -->
  <div class="filters-bar">
    <a href="user_activity.php" class="filter-tab <?= $filter==='all'?'active':'' ?>">All Events</a>
    <?php foreach($categories as $cat): ?>
    <a href="user_activity.php?type=<?= htmlspecialchars($cat['slug']) ?>"
       class="filter-tab <?= $filter===$cat['slug']?'active':'' ?>">
      <?= htmlspecialchars($cat['name']) ?>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- CONTENT -->
  <div class="content">
    <div class="results-count">
      Showing <strong><?= count($events) ?></strong> upcoming event<?= count($events)!==1?'s':'' ?> in Davao del Norte
    </div>

    <div class="events-grid">
      <?php if(empty($events)): ?>
      <div class="empty-state">
        <div class="empty-icon">
          <svg width="28" height="28" fill="none" stroke="#4a8c5c" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        </div>
        <div style="font-size:16px;font-weight:600;color:var(--subtle);margin-bottom:6px;">No events found</div>
        <div style="font-size:13px;color:#aaa;">Check back soon for new activities!</div>
      </div>
      <?php else: ?>
      <?php foreach($events as $ev):
        $pct       = $ev['max_volunteers'] > 0 ? round(($ev['current_volunteers']/$ev['max_volunteers'])*100) : 0;
        $is_full   = $ev['slots_remaining'] <= 0;
        $is_joined = hasUserJoined($conn, $_SESSION['user_id'], $ev['id']);
        $color     = $ev['category_color'] ?? '#2d7a3a';
      ?>
      <div class="event-card">
        <div class="event-img">
          <?php if(!empty($ev['image_path']) && file_exists($ev['image_path'])): ?>
            <img src="<?= htmlspecialchars($ev['image_path']) ?>" alt="<?= htmlspecialchars($ev['title']) ?>"/>
          <?php else: ?>
            <div class="event-img-placeholder">
              <svg width="40" height="40" fill="none" stroke="#b8d9c4" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </div>
          <?php endif; ?>
          <div class="slots-pill <?= $is_full?'slots-full':'' ?>">
            <?= $is_full ? 'Full' : $ev['slots_remaining'].' slots left' ?>
          </div>
        </div>
        <div class="event-body">
          <span class="event-type-badge" style="background:<?= $color ?>22;color:<?= $color ?>">
            <?= htmlspecialchars($ev['category_name']) ?>
          </span>
          <div class="event-title"><?= htmlspecialchars($ev['title']) ?></div>
          <div class="event-meta">
            <div class="event-meta-row">
              <svg class="meta-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
              <?= formatDate($ev['event_date']) ?> · <?= formatTime($ev['event_time']) ?>
            </div>
            <div class="event-meta-row">
              <svg class="meta-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <?= htmlspecialchars($ev['purok']) ?>, <?= htmlspecialchars($ev['barangay_name']) ?>
            </div>
            <div class="event-meta-row">
              <svg class="meta-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
              <?= $ev['current_volunteers'] ?>/<?= $ev['max_volunteers'] ?> volunteers
            </div>
          </div>
          <div class="slots-bar-wrap">
            <div class="slots-label"><span>Slots filled</span><span><?= $pct ?>%</span></div>
            <div class="slots-bar"><div class="slots-fill" style="width:<?= $pct ?>%;background:<?= $color ?>"></div></div>
          </div>
          <?php if($is_joined): ?>
            <button class="btn-join btn-joined">✓ Already Joined</button>
          <?php elseif($is_full): ?>
            <button class="btn-join btn-join-full" disabled>Event Full</button>
          <?php else: ?>
            <button class="btn-join btn-join-active"
                    onclick="openJoinModal(<?= $ev['id'] ?>,'<?= addslashes($ev['title']) ?>','<?= addslashes($ev['purok'].', '.$ev['barangay_name']) ?>','<?= formatDate($ev['event_date']) ?> · <?= formatTime($ev['event_time']) ?>',<?= $ev['slots_remaining'] ?>)">
              Join Activity
            </button>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</main>

<!-- MODAL -->
<div class="modal-overlay" id="joinModal">
  <div class="modal-box">
    <div class="modal-icon">
      <svg width="26" height="26" fill="none" stroke="#4a8c5c" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    </div>
    <h2 class="modal-title">Confirm Your Join</h2>
    <p class="modal-sub">Are you sure you want to join this activity? Your name will be added to the participant list.</p>
    <div class="modal-event-card">
      <div class="modal-event-title" id="m-title"></div>
      <div class="modal-event-meta">
        <span id="m-date"></span>
        <span id="m-loc"></span>
        <span id="m-slots"></span>
      </div>
    </div>
    <div class="modal-btns">
      <button class="btn-cancel-m" onclick="closeModal()">Cancel</button>
      <button class="btn-confirm" id="confirmBtn" onclick="confirmJoin()">Yes, Join Activity!</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<script>
let currentEventId = null;

function openJoinModal(id, title, loc, date, slots) {
  currentEventId = id;
  document.getElementById('m-title').textContent  = title;
  document.getElementById('m-date').textContent   = '📅 ' + date;
  document.getElementById('m-loc').textContent    = '📍 ' + loc;
  document.getElementById('m-slots').textContent  = '👥 ' + slots + ' slots remaining';
  document.getElementById('joinModal').classList.add('show');
}

function closeModal() {
  document.getElementById('joinModal').classList.remove('show');
  currentEventId = null;
}

function confirmJoin() {
  if (!currentEventId) return;
  const btn = document.getElementById('confirmBtn');
  btn.textContent = 'Joining...';
  btn.disabled    = true;

  fetch('join_event.php', {
    method : 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body   : 'event_id=' + currentEventId
  })
  .then(r => r.json())
  .then(data => {
    closeModal();
    showToast(data.success ? '✓ ' + data.message : '✗ ' + data.message, data.success ? 'success' : 'error');
    if (data.success) setTimeout(() => location.reload(), 1500);
  })
  .catch(() => showToast('Something went wrong. Please try again.', 'error'))
  .finally(() => { btn.textContent = 'Yes, Join Activity!'; btn.disabled = false; });
}

function showToast(msg, type) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className   = 'toast toast-' + type + ' show';
  setTimeout(() => t.classList.remove('show'), 3000);
}

document.getElementById('joinModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});
</script>
</body>
</html>