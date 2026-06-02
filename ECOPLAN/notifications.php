<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';
requireAdmin();

// Mark all as read when page is opened
markNotificationsRead($conn, $_SESSION['user_id']);

// Fetch all notifications for admin
$stmt = $conn->prepare("
    SELECT n.id, n.title, n.message, n.type, n.is_read,
           n.related_id, n.created_at
    FROM notifications n
    WHERE n.user_id = ?
    ORDER BY n.created_at DESC
");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$notifications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Group by today, yesterday, older
$today     = [];
$yesterday = [];
$older     = [];

foreach ($notifications as $n) {
    $date = date('Y-m-d', strtotime($n['created_at']));
    if ($date === date('Y-m-d'))                          $today[]     = $n;
    elseif ($date === date('Y-m-d', strtotime('-1 day'))) $yesterday[] = $n;
    else                                                   $older[]     = $n;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Notifications — EcoPlan Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
body{font-family:'DM Sans',sans-serif;background:#f4f6f2;display:flex;min-height:100vh;}
.sidebar{width:210px;background:#1a5c2a;display:flex;flex-direction:column;min-height:100vh;position:fixed;top:0;left:0;bottom:0;}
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

/* NOTIF ITEMS */
.notif-group-label{font-size:12px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:.08em;margin-bottom:12px;margin-top:20px;}
.notif-item{background:#fff;border-radius:12px;border:.5px solid rgba(0,0,0,.08);padding:16px 18px;margin-bottom:10px;display:flex;align-items:flex-start;gap:14px;transition:box-shadow .2s;}
.notif-item:hover{box-shadow:0 4px 14px rgba(0,0,0,.08);}
.notif-icon{width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.ni-event{background:#eaf3de;}
.ni-attendance{background:#e6f1fb;}
.ni-status{background:#faeeda;}
.ni-system{background:#f0edfb;}
.notif-content{flex:1;}
.notif-title{font-size:14px;font-weight:600;color:#1a1a1a;margin-bottom:3px;}
.notif-message{font-size:13px;color:#666;line-height:1.5;}
.notif-time{font-size:11px;color:#aaa;margin-top:5px;}
.notif-link{font-size:12px;color:#2d7a3a;text-decoration:none;font-weight:500;margin-top:6px;display:inline-block;}
.notif-link:hover{text-decoration:underline;}

/* EMPTY */
.empty-state{text-align:center;padding:60px 20px;}
.empty-icon{width:72px;height:72px;background:#eaf3de;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:28px;}

/* STATS */
.notif-stats{display:flex;gap:14px;margin-bottom:24px;}
.stat-pill{background:#fff;border-radius:10px;border:.5px solid rgba(0,0,0,.08);padding:12px 18px;display:flex;align-items:center;gap:10px;}
.stat-pill-num{font-size:20px;font-weight:700;color:#1a1a1a;}
.stat-pill-label{font-size:12px;color:#888;}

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
    <a href="upload_admin.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>Upload Photos
    </a>
    <a href="resources.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>Resources
    </a>
    <a href="notifications.php" class="nav-item active">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.9)" stroke-width="1.8" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>Notifications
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
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
    <div>
      <div class="page-title">Notifications</div>
      <div class="page-sub">All system notifications — Davao del Norte</div>
    </div>
    <a href="dashboard.php" style="font-size:13px;color:#2d7a3a;text-decoration:none;font-weight:500;">← Back to Dashboard</a>
  </div>

  <!-- STATS -->
  <div class="notif-stats">
    <div class="stat-pill">
      <div>
        <div class="stat-pill-num"><?= count($notifications) ?></div>
        <div class="stat-pill-label">Total</div>
      </div>
    </div>
    <div class="stat-pill">
      <div>
        <div class="stat-pill-num"><?= count($today) ?></div>
        <div class="stat-pill-label">Today</div>
      </div>
    </div>
    <div class="stat-pill">
      <div>
        <div class="stat-pill-num"><?= count(array_filter($notifications, fn($n) => $n['type']==='event')) ?></div>
        <div class="stat-pill-label">New Events</div>
      </div>
    </div>
    <div class="stat-pill">
      <div>
        <div class="stat-pill-num"><?= count(array_filter($notifications, fn($n) => $n['type']==='attendance')) ?></div>
        <div class="stat-pill-label">Attendance</div>
      </div>
    </div>
  </div>

  <?php if(empty($notifications)): ?>
  <div class="empty-state">
    <div class="empty-icon">🔔</div>
    <div style="font-size:16px;font-weight:600;color:#555;margin-bottom:6px;">No notifications yet</div>
    <div style="font-size:13px;color:#aaa;">Notifications will appear here when users join events or attendance is marked.</div>
  </div>
  <?php else: ?>

  <?php
  $groups = [
    'Today'     => $today,
    'Yesterday' => $yesterday,
    'Older'     => $older,
  ];

  $type_icons = [
    'event'      => ['icon' => '🌿', 'class' => 'ni-event'],
    'attendance' => ['icon' => '✅', 'class' => 'ni-attendance'],
    'status'     => ['icon' => '📋', 'class' => 'ni-status'],
    'system'     => ['icon' => '⚙️', 'class' => 'ni-system'],
  ];

  foreach($groups as $label => $group):
    if(empty($group)) continue;
  ?>
  <div class="notif-group-label"><?= $label ?></div>
  <?php foreach($group as $n):
    $ti = $type_icons[$n['type']] ?? ['icon'=>'🔔','class'=>'ni-system'];
    $time_str = date('g:i A', strtotime($n['created_at']));
    if($label === 'Older') $time_str = date('M j, Y', strtotime($n['created_at']));
  ?>
  <div class="notif-item">
    <div class="notif-icon <?= $ti['class'] ?>"><?= $ti['icon'] ?></div>
    <div class="notif-content">
      <div class="notif-title"><?= htmlspecialchars($n['title']) ?></div>
      <div class="notif-message"><?= htmlspecialchars($n['message']) ?></div>
      <div class="notif-time"><?= $time_str ?></div>
      <?php if($n['related_id'] && $n['type']==='event'): ?>
      <a href="manage_events.php" class="notif-link">View Event →</a>
      <?php elseif($n['related_id'] && $n['type']==='attendance'): ?>
      <a href="participants.php" class="notif-link">View Participants →</a>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endforeach; ?>

  <?php endif; ?>
</div>

</body>
</html>