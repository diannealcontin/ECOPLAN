<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';
requireAdmin();

$summary      = getDashboardSummary($conn);
$recent_parts = getRecentParticipants($conn, 5);
$upcoming     = getUpcomingEventsSidebar($conn, 4);
$notif_count  = countUnreadNotifications($conn, $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Dashboard — EcoPlan Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
:root{--green-dark:#1a5c2a;--green-mid:#2d7a3a;--green-pale:#eaf3de;--green-soft:#f4f9ef;--text:#1a1a1a;--text-muted:#666;--white:#fff;--border:rgba(0,0,0,0.08);--sidebar-w:220px;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:#f4f6f2;color:var(--text);display:flex;min-height:100vh;}
/* SIDEBAR */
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
/* MAIN */
.main{margin-left:var(--sidebar-w);flex:1;padding:32px;}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;}
.page-title{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;}
.page-sub{font-size:13px;color:var(--text-muted);margin-top:3px;}
.topbar-right{display:flex;align-items:center;gap:12px;}
.notif-btn{position:relative;width:38px;height:38px;border-radius:10px;background:var(--white);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;text-decoration:none;}
.notif-badge{position:absolute;top:-4px;right:-4px;width:16px;height:16px;background:#e05252;border-radius:50%;font-size:9px;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;}
.add-btn{background:var(--green-mid);color:#fff;border:none;padding:9px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.add-btn:hover{background:var(--green-dark);}
/* CARDS */
.cards{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
.card{background:var(--white);border-radius:12px;border:.5px solid var(--border);padding:16px;transition:box-shadow .2s;}
.card:hover{box-shadow:0 4px 16px rgba(0,0,0,.08);}
.card-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;}
.ci-green{background:#eaf3de;}.ci-blue{background:#e6f1fb;}.ci-amber{background:#faeeda;}.ci-teal{background:#e1f5ee;}
.card-label{font-size:12px;color:#888;margin-bottom:4px;}
.card-val{font-size:24px;font-weight:600;}
.card-sub{font-size:12px;color:var(--green-mid);margin-top:4px;font-weight:500;}
/* PANELS */
.row{display:grid;grid-template-columns:1.5fr 1fr;gap:14px;}
.panel{background:var(--white);border-radius:12px;border:.5px solid var(--border);padding:16px;}
.panel-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;}
.panel-title{font-size:14px;font-weight:600;}
.see-all{font-size:12px;color:var(--green-mid);text-decoration:none;font-weight:500;}
.tbl{width:100%;border-collapse:collapse;font-size:13px;}
.tbl th{color:#888;font-weight:500;text-align:left;padding:4px 8px 10px;border-bottom:.5px solid var(--border);}
.tbl td{padding:8px;border-bottom:.5px solid rgba(0,0,0,.05);}
.tbl tr:last-child td{border-bottom:none;}
.tbl tr:hover td{background:#f9fbf7;}
.badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;}
.b-green{background:#eaf3de;color:#3b6d11;}
.b-amber{background:#faeeda;color:#854f0b;}
.b-blue{background:#e6f1fb;color:#185fa5;}
.b-red{background:#fdecea;color:#8b1a1a;}
.event-item{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:.5px solid rgba(0,0,0,.06);}
.event-item:last-child{border-bottom:none;}
.event-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
.event-name{font-size:13px;font-weight:500;}
.event-meta{font-size:11px;color:#888;margin-top:1px;}
.event-count{margin-left:auto;font-size:12px;color:#666;background:#f5f5f5;padding:3px 8px;border-radius:20px;}
.empty{text-align:center;padding:24px;color:#aaa;font-size:13px;}
</style>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-logo">
    <a href="Home.php" class="logo-link"><div class="logo-dot"></div>EcoPlan</a>
    <div class="logo-sub">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="nav-item active">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.9)" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Dashboard
    </a>
    <a href="manage_events.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>Manage Events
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
      <div class="page-title">Dashboard</div>
      <div class="page-sub">Welcome back, <?= htmlspecialchars($_SESSION['full_name']) ?> — Davao del Norte</div>
    </div>
    <div class="topbar-right">
      <?php if ($notif_count > 0): ?>
      <a href="notifications.php" class="notif-btn">
        <svg width="16" height="16" fill="none" stroke="#555" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="notif-badge"><?= $notif_count ?></span>
      </a>
      <?php endif; ?>
      <a href="CreateEvent.php" class="add-btn">+ Add New Event</a>
    </div>
  </div>

  <!-- STAT CARDS -->
  <div class="cards">
    <div class="card">
      <div class="card-icon ci-green">
        <svg width="18" height="18" fill="none" stroke="#3b6d11" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22V12M12 12C12 7 7 4 3 6c0 5 4 8 9 6z"/><path d="M12 12c0-5 5-8 9-6-1 5-5 8-9 6z"/></svg>
      </div>
      <div class="card-label">Total Events</div>
      <div class="card-val"><?= number_format($summary['total_events'] ?? 0) ?></div>
      <div class="card-sub"><?= $summary['upcoming_events'] ?? 0 ?> upcoming</div>
    </div>
    <div class="card">
      <div class="card-icon ci-blue">
        <svg width="18" height="18" fill="none" stroke="#185fa5" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
      </div>
      <div class="card-label">Completed Events</div>
      <div class="card-val"><?= number_format($summary['completed_events'] ?? 0) ?></div>
      <div class="card-sub">Successfully done</div>
    </div>
    <div class="card">
      <div class="card-icon ci-teal">
        <svg width="18" height="18" fill="none" stroke="#0f6e56" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
      </div>
      
      <div class="card-label">Total Volunteers</div>
      <div class="card-val"><?= number_format($summary['total_joins'] ?? 0) ?></div>
      <div class="card-sub"><?= $summary['completed_participants'] ?? 0 ?> completed</div>
    </div>
  </div>

  <!-- TABLE + EVENTS -->
  <div class="row">
    <div class="panel">
      <div class="panel-head">
        <span class="panel-title">Recent Participants</span>
        <a href="participants.php" class="see-all">See all</a>
      </div>
      <?php if (empty($recent_parts)): ?>
        <div class="empty">No participants yet. Create an event to get started!</div>
      <?php else: ?>
      <table class="tbl">
        <thead>
          <tr><th>Name</th><th>Event</th><th>Barangay</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recent_parts as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['full_name']) ?></td>
            <td><?= htmlspecialchars($p['event_title']) ?></td>
            <td><?= htmlspecialchars($p['barangay_name']) ?></td>
            <td><span class="badge <?= getAttendanceBadgeClass($p['attendance']) ?>">
              <?= ucfirst($p['attendance']) ?>
            </span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>

    <div class="panel">
      <div class="panel-head">
        <span class="panel-title">Upcoming Events</span>
        <a href="manage_events.php" class="see-all">View all</a>
      </div>
      <?php if (empty($upcoming)): ?>
        <div class="empty">No upcoming events. <a href="create_event.php" style="color:var(--green-mid)">Create one!</a></div>
      <?php else: ?>
        <?php foreach ($upcoming as $ev): ?>
        <div class="event-item">
          <div class="event-dot" style="background:<?= htmlspecialchars($ev['color_hex']) ?>"></div>
          <div>
            <div class="event-name"><?= htmlspecialchars($ev['title']) ?></div>
            <div class="event-meta">
              <?= formatDate($ev['event_date']) ?> · <?= htmlspecialchars($ev['barangay_name']) ?>
            </div>
          </div>
          <div class="event-count"><?= $ev['current_volunteers'] ?> joined</div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>