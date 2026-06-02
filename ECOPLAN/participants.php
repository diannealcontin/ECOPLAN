<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';
requireAdmin();

// Get all events for dropdown
$all_events = getAllEvents($conn);
$selected_event = (int)($_GET['event_id'] ?? 0);
$participants   = [];
$event_info     = null;

if ($selected_event) {
    $participants = getEventParticipants($conn, $selected_event);
    $event_info   = getEventById($conn, $selected_event);
}

// Handle attendance marking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'mark_attendance') {
        $result = markAttendance(
            $conn,
            (int)$_POST['participant_id'],
            $_POST['attendance'],
            $_SESSION['user_id'],
            $_POST['notes'] ?? ''
        );
        $_SESSION['msg'] = $result;
        header('Location: participants.php?event_id=' . $_POST['event_id']);
        exit;
    }
    if ($_POST['action'] === 'mark_all') {
        $att      = $_POST['attendance_all'];
        $event_id = (int)$_POST['event_id'];
        $stmt     = $conn->prepare("SELECT id FROM participants WHERE event_id = ?");
        $stmt->bind_param('i', $event_id);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($rows as $r) {
            markAttendance($conn, $r['id'], $att, $_SESSION['user_id'], 'Bulk marked');
        }
        $_SESSION['msg'] = 'SUCCESS: All participants marked as ' . $att . '.';
        header('Location: participants.php?event_id=' . $event_id);
        exit;
    }
}

$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Participants — EcoPlan Admin</title>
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
.alert{padding:12px 18px;border-radius:10px;font-size:14px;margin-bottom:20px;}
.alert-success{background:#eaf3de;color:#2d5a1a;border:1px solid #c5e0a0;}
.alert-error{background:#fdecea;color:#8b1a1a;border:1px solid #f5b8b8;}
/* EVENT SELECTOR */
.event-selector{background:var(--white);border-radius:14px;border:.5px solid var(--border);padding:20px;margin-bottom:24px;display:flex;align-items:center;gap:14px;flex-wrap:wrap;}
.event-selector label{font-size:14px;font-weight:500;white-space:nowrap;}
.event-selector select{flex:1;min-width:200px;padding:10px 14px;border-radius:10px;border:1.5px solid var(--border);font-size:14px;font-family:'DM Sans',sans-serif;outline:none;background:var(--white);}
.event-selector select:focus{border-color:var(--green-mid);}
.btn-go{padding:10px 20px;border-radius:10px;background:var(--green-mid);color:#fff;border:none;font-size:14px;font-weight:600;cursor:pointer;}
/* EVENT INFO CARD */
.event-info{background:linear-gradient(135deg,#2c6e3f,#1e4d2b);border-radius:14px;padding:20px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;}
.ei-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:#fff;}
.ei-meta{font-size:13px;color:rgba(255,255,255,.7);margin-top:4px;}
.ei-stats{display:flex;gap:20px;}
.ei-stat{text-align:center;}
.ei-num{font-size:22px;font-weight:700;color:#8ed4a0;}
.ei-label{font-size:11px;color:rgba(255,255,255,.55);}
/* BULK ACTION */
.bulk-bar{background:var(--white);border-radius:12px;border:.5px solid var(--border);padding:14px 18px;margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;}
.bulk-left{font-size:14px;font-weight:500;}
.bulk-right{display:flex;gap:8px;align-items:center;}
.bulk-select{padding:7px 12px;border-radius:8px;border:1.5px solid var(--border);font-size:13px;font-family:'DM Sans',sans-serif;outline:none;}
.bulk-btn{padding:7px 16px;border-radius:8px;background:var(--green-mid);color:#fff;border:none;font-size:13px;font-weight:600;cursor:pointer;}
/* TABLE */
.table-wrap{background:var(--white);border-radius:14px;border:.5px solid var(--border);overflow:hidden;}
.tbl{width:100%;border-collapse:collapse;font-size:13px;}
.tbl th{color:#888;font-weight:500;text-align:left;padding:12px 16px;border-bottom:.5px solid var(--border);background:#fafafa;}
.tbl td{padding:12px 16px;border-bottom:.5px solid rgba(0,0,0,.05);}
.tbl tr:last-child td{border-bottom:none;}
.tbl tr:hover td{background:#f9fbf7;}
.badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;}
.b-green{background:#eaf3de;color:#3b6d11;}
.b-amber{background:#faeeda;color:#854f0b;}
.b-red{background:#fdecea;color:#8b1a1a;}
.b-blue{background:#e6f1fb;color:#185fa5;}
.att-form{display:flex;align-items:center;gap:6px;}
.att-select{padding:5px 8px;border-radius:7px;border:1.5px solid var(--border);font-size:12px;font-family:'DM Sans',sans-serif;outline:none;cursor:pointer;}
.att-select:focus{border-color:var(--green-mid);}
.btn-mark{padding:5px 12px;border-radius:7px;font-size:12px;font-weight:600;background:var(--green-pale);color:var(--green-dark);border:none;cursor:pointer;}
.btn-mark:hover{background:var(--green-mid);color:#fff;}
.notes-input{padding:5px 10px;border-radius:7px;border:1.5px solid var(--border);font-size:12px;font-family:'DM Sans',sans-serif;outline:none;width:120px;}
.notes-input:focus{border-color:var(--green-mid);}
.empty-state{text-align:center;padding:48px;color:#aaa;}
@media(max-width:768px){.main{margin-left:0;padding:16px;}.sidebar{display:none;}.tbl th:nth-child(3),.tbl td:nth-child(3){display:none;}}
</style>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-logo">
    <a href="../Home.php" class="logo-link"><div class="logo-dot"></div>EcoPlan</a>
    <div class="logo-sub">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Dashboard
    </a>
    <a href="manage_events.php" class="nav-item">
      <svg class="nav-icon" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>Manage Events
    </a>
    <a href="participants.php" class="nav-item active">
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
      <div class="page-title">Participants</div>
      <div class="page-sub">View and mark attendance per event — Davao del Norte</div>
    </div>
  </div>

  <?php if ($msg): ?>
  <div class="alert <?= str_starts_with($msg,'SUCCESS')?'alert-success':'alert-error' ?>">
    <?= htmlspecialchars(str_replace(['SUCCESS: ','ERROR: '],'',$msg)) ?>
  </div>
  <?php endif; ?>

  <!-- EVENT SELECTOR -->
  <form method="GET" action="participants.php">
    <div class="event-selector">
      <label>Select Event:</label>
      <select name="event_id">
        <option value="">— Choose an Event —</option>
        <?php foreach($all_events as $ev): ?>
        <option value="<?= $ev['id'] ?>" <?= $selected_event===$ev['id']?'selected':'' ?>>
          <?= htmlspecialchars($ev['title']) ?> — <?= formatDate($ev['event_date']) ?>
          (<?= ucfirst($ev['status']) ?>)
        </option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn-go">View Participants</button>
    </div>
  </form>

  <?php if ($event_info): ?>
  <!-- EVENT INFO -->
  <div class="event-info">
    <div>
      <div class="ei-title"><?= htmlspecialchars($event_info['title']) ?></div>
      <div class="ei-meta">
        📅 <?= formatDate($event_info['event_date']) ?> · <?= formatTime($event_info['event_time']) ?>
        &nbsp;|&nbsp;
        📍 <?= htmlspecialchars($event_info['purok']) ?>, <?= htmlspecialchars($event_info['barangay_name']) ?>
        &nbsp;|&nbsp;
        <span class="badge b-<?= $event_info['status']==='completed'?'green':($event_info['status']==='upcoming'?'blue':'amber') ?>"
              style="font-size:11px;">
          <?= ucfirst($event_info['status']) ?>
        </span>
      </div>
    </div>
    <div class="ei-stats">
      <div class="ei-stat">
        <div class="ei-num"><?= count($participants) ?></div>
        <div class="ei-label">Volunteers</div>
      </div>
      <div class="ei-stat">
        <div class="ei-num"><?= count(array_filter($participants, fn($p) => $p['attendance']==='completed')) ?></div>
        <div class="ei-label">Completed</div>
      </div>
      <div class="ei-stat">
        <div class="ei-num"><?= count(array_filter($participants, fn($p) => $p['attendance']==='incomplete')) ?></div>
        <div class="ei-label">Incomplete</div>
      </div>
      <div class="ei-stat">
        <div class="ei-num"><?= count(array_filter($participants, fn($p) => $p['attendance']==='pending')) ?></div>
        <div class="ei-label">Pending</div>
      </div>
    </div>
  </div>

  <?php if (!empty($participants)): ?>
  <!-- BULK ACTION -->
  <form method="POST">
    <input type="hidden" name="action" value="mark_all"/>
    <input type="hidden" name="event_id" value="<?= $selected_event ?>"/>
    <div class="bulk-bar">
      <div class="bulk-left">Total: <strong><?= count($participants) ?></strong> participant<?= count($participants)!==1?'s':'' ?></div>
      <div class="bulk-right">
        <span style="font-size:13px;color:var(--text-muted);">Mark all as:</span>
        <select name="attendance_all" class="bulk-select">
          <option value="completed">Completed</option>
          <option value="incomplete">Incomplete</option>
          <option value="pending">Pending</option>
        </select>
        <button type="submit" class="bulk-btn"
                onclick="return confirm('Mark ALL participants? This cannot be undone easily.')">
          Apply to All
        </button>
      </div>
    </div>
  </form>

  <!-- PARTICIPANTS TABLE -->
  <div class="table-wrap">
    <table class="tbl">
      <thead>
        <tr>
          <th>#</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Joined</th>
          <th>Attendance</th>
          <th>Notes</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($participants as $i => $p): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><strong><?= htmlspecialchars($p['full_name']) ?></strong></td>
          <td><?= htmlspecialchars($p['email']) ?></td>
          <td><?= date('M j, Y', strtotime($p['joined_at'])) ?></td>
          <td>
            <span class="badge <?= getAttendanceBadgeClass($p['attendance']) ?>">
              <?= ucfirst($p['attendance']) ?>
            </span>
          </td>
          <td><?= htmlspecialchars($p['notes'] ?? '—') ?></td>
          <td>
            <form method="POST" class="att-form">
              <input type="hidden" name="action" value="mark_attendance"/>
              <input type="hidden" name="participant_id" value="<?= $p['participant_id'] ?>"/>
              <input type="hidden" name="event_id" value="<?= $selected_event ?>"/>
              <select name="attendance" class="att-select">
                <option value="completed"  <?= $p['attendance']==='completed' ?'selected':'' ?>>Completed</option>
                <option value="incomplete" <?= $p['attendance']==='incomplete'?'selected':'' ?>>Incomplete</option>
                <option value="pending"    <?= $p['attendance']==='pending'   ?'selected':'' ?>>Pending</option>
              </select>
              <input type="text" name="notes" class="notes-input"
                     placeholder="Notes..." value="<?= htmlspecialchars($p['notes'] ?? '') ?>"/>
              <button type="submit" class="btn-mark">Save</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="empty-state">
    <div style="font-size:36px;margin-bottom:12px;">👥</div>
    <div style="font-size:16px;font-weight:600;color:#555;margin-bottom:6px;">No participants yet</div>
    <div style="font-size:13px;">No one has joined this event yet.</div>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>