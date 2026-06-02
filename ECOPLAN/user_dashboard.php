<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';
requireLogin();

if (isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

date_default_timezone_set('Asia/Manila');
$hour        = (int)date('H');
$displayDate = date('l, F j, Y');
$greeting    = $hour >= 5 && $hour < 12 ? 'Good morning 🌤'
             : ($hour >= 12 && $hour < 18 ? 'Good afternoon ☀️' : 'Good evening 🌙');

$user_id      = $_SESSION['user_id'];
$first_name   = explode(' ', $_SESSION['full_name'])[0];
$user_events  = getUserEvents($conn, $user_id);
$notif_count  = countUnreadNotifications($conn, $user_id);
$upcoming_evs = getUpcomingEvents($conn, 3);

// Summary
$total_joined    = count($user_events);
$completed_count = count(array_filter($user_events, fn($e) => $e['attendance'] === 'completed'));
$pending_count   = count(array_filter($user_events, fn($e) => $e['attendance'] === 'pending'));
$upcoming_count  = count(array_filter($user_events, fn($e) => $e['event_status'] === 'upcoming'));

// Category counts
$cat_counts = [];
foreach ($user_events as $e) {
    $cat = $e['category_name'] ?? 'Other';
    $cat_counts[$cat] = ($cat_counts[$cat] ?? 0) + 1;
}
$total_cat = array_sum($cat_counts) ?: 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>My Dashboard — EcoPlan</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
:root{
    --forest:#1a3a2a;
    --moss:#2d5a3d;
    --leaf:#4a8c5c;
    --sage:#7ab893;
    --mist:#b8d9c4;
    --cream:#f5f0e8;
    --sand:#e8dfc8;
    --earth:#8b6e4e;
    --sky:#5b9bbf;
    --sun:#e8a838;
    --alert:#d94f3d;
    --text:#1a2e22;
    --subtle:#5a7a65;
    --fs-xs:13px;
    --fs-sm:14px;
    --fs-base:15px;
    --fs-md:18px;
    --fs-lg:22px;
    --fs-xl:28px;
    --fs-hero:32px;}

*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;font-size:var(--fs-base);background:var(--cream);color:var(--text);min-height:100vh;display:flex;}

/* SIDEBAR */
.sidebar{width:220px;height:100vh;background:var(--forest);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:100;overflow-y:auto;}
.logo-area {
  padding: 28px 22px 18px;
  border-bottom: 1px solid rgba(255,255,255,.08);
  display: flex;          /* row layout */
  align-items: center;    /* vertical center */
  gap: 12px;              /* space between logo and text */
}

.logo-icon {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 14px rgba(74,140,92,.45);
  margin-bottom: 0;       /* remove bottom margin */
}

.logo-icon img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.logo-text {
  font-family: 'Playfair Display', serif;
  font-size: var(--fs-lg);
  color: #fff;
  line-height: 1.1;
}
.logo-sub{font-size:11px;color:var(--mist);letter-spacing:1.5px;text-transform:uppercase;margin-top:3px;}
.nav{padding:16px 12px;flex:1;}
.nav-label{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:rgba(184,217,196,.5);padding:0 12px;margin-bottom:6px;margin-top:16px;}
.nav-item{display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:10px;cursor:pointer;color:var(--mist);font-size:var(--fs-sm);font-weight:400;transition:all .2s;text-decoration:none;position:relative;}
.nav-item:hover{background:rgba(255,255,255,.06);color:#fff;}
.nav-item.active{background:linear-gradient(90deg,rgba(74,140,92,.35),rgba(74,140,92,.1));color:#fff;font-weight:500;}
.nav-item.active::before{content:'';position:absolute;left:0;top:20%;bottom:20%;width:3px;background:var(--sage);border-radius:0 3px 3px 0;}
.nav-icon{font-size:16px;width:20px;text-align:center;}
.user-card{margin:12px;background:rgba(255,255,255,.05);border-radius:12px;padding:14px;display:flex;align-items:center;gap:10px;border:1px solid rgba(255,255,255,.07);}
.avatar{width:38px;height:38px;background:linear-gradient(135deg,var(--leaf),var(--earth));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:600;color:#fff;flex-shrink:0;}
.user-name{font-size:var(--fs-sm);font-weight:500;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.user-role{font-size:11px;color:var(--mist);margin-top:1px;}
.notif-badge{background:var(--alert);color:#fff;font-size:9px;font-weight:700;width:16px;height:16px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-left:auto;flex-shrink:0;}

/* MAIN */
.main{margin-left:240px;flex:1;min-height:100vh;display:flex;flex-direction:column;}
.topbar{background:rgba(245,240,232,.95);backdrop-filter:blur(10px);padding:16px 32px;display:flex;align-items:center;gap:16px;border-bottom:1px solid var(--sand);position:sticky;top:0;z-index:50;}
.topbar-title{font-family:'Playfair Display',serif;font-size:var(--fs-lg);color:var(--forest);}
.topbar-sub{font-size:var(--fs-xs);color:var(--subtle);margin-top:2px;}
.content{padding:28px 32px;flex:1;}

/* WELCOME */
.welcome-banner{background:linear-gradient(135deg,var(--forest) 0%,var(--moss) 60%,#3a7a50 100%);border-radius:18px;padding:28px 32px;display:flex;align-items:center;gap:24px;margin-bottom:24px;position:relative;overflow:hidden;}
.welcome-banner::before{content:'';position:absolute;right:24px;top:50%;transform:translateY(-50%);font-size:80px;opacity:.12;pointer-events:none;}
.greeting-tag{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--sage);margin-bottom:6px;}
.welcome-text h2{font-family:'Playfair Display',serif;font-size:var(--fs-hero);color:#fff;margin-bottom:6px;line-height:1.15;}
.welcome-text p{font-size:var(--fs-sm);color:var(--mist);line-height:1.6;}
.welcome-btn{background:var(--sun);color:var(--forest);border:none;padding:12px 22px;border-radius:20px;font-size:var(--fs-sm);font-weight:600;cursor:pointer;margin-left:auto;white-space:nowrap;transition:all .2s;font-family:'DM Sans',sans-serif;flex-shrink:0;text-decoration:none;display:inline-block;}
.welcome-btn:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(232,168,56,.4);}

/* STATS */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
.stat-card{background:#fff;border-radius:14px;padding:18px;border:1px solid var(--sand);transition:all .2s;cursor:pointer;}
.stat-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(26,58,42,.1);}
.stat-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
.stat-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;}
.stat-icon.green{background:rgba(74,140,92,.12);}
.stat-icon.blue{background:rgba(91,155,191,.12);}
.stat-icon.sun{background:rgba(232,168,56,.12);}
.stat-icon.alert{background:rgba(217,79,61,.12);}
.stat-value{font-family:'Playfair Display',serif;font-size:30px;color:var(--forest);line-height:1;margin-bottom:3px;}
.stat-label{font-size:var(--fs-xs);color:var(--subtle);}

/* TWO COL */
.two-col{display:grid;grid-template-columns:1fr 340px;gap:18px;margin-bottom:18px;}
.card{background:#fff;border-radius:16px;border:1px solid var(--sand);overflow:hidden;}
.card-header{padding:18px 22px 0;display:flex;align-items:center;justify-content:space-between;}
.card-title{font-family:'Playfair Display',serif;font-size:var(--fs-md);color:var(--forest);}
.card-action{font-size:var(--fs-xs);color:var(--leaf);cursor:pointer;font-weight:500;text-decoration:none;}
.card-body{padding:14px 22px 18px;}

/* ACTIVITY LIST */
.activity-item{display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid var(--sand);}
.activity-item:last-child{border-bottom:none;}
.act-icon{width:42px;height:42px;border-radius:11px;background:rgba(74,140,92,.1);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;overflow:hidden;}
.act-icon img{width:100%;height:100%;object-fit:cover;}
.act-title{font-size:var(--fs-sm);font-weight:500;color:var(--text);margin-bottom:2px;}
.act-meta{font-size:var(--fs-xs);color:var(--subtle);}
.act-status{font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;white-space:nowrap;}
.status-completed{background:rgba(74,140,92,.12);color:var(--leaf);}
.status-pending{background:rgba(232,168,56,.12);color:var(--sun);}
.status-incomplete{background:rgba(217,79,61,.12);color:var(--alert);}

/* SDG PROGRESS */
.sdg-item{margin-bottom:14px;}
.sdg-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;}
.sdg-label{font-size:var(--fs-sm);font-weight:500;color:var(--text);}
.sdg-val{font-size:var(--fs-sm);font-weight:600;color:var(--forest);}
.progress-bar{height:6px;background:var(--sand);border-radius:10px;overflow:hidden;}
.progress-fill{height:100%;border-radius:10px;transition:width 1s ease;}

/* THREE COL */
.three-col{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;}
.quick-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:14px 20px 18px;}
.qa-btn{display:flex;flex-direction:column;align-items:center;gap:5px;background:var(--cream);border:1px solid var(--sand);border-radius:10px;padding:14px 8px;cursor:pointer;font-size:11px;font-weight:500;color:var(--text);transition:all .2s;font-family:'DM Sans',sans-serif;text-decoration:none;text-align:center;}
.qa-btn:hover{background:var(--mist);border-color:var(--leaf);transform:translateY(-2px);}
.qa-icon{font-size:20px;}

/* EVENTS */
.event-item{display:flex;gap:12px;padding:12px 0;border-bottom:1px solid var(--sand);}
.event-item:last-child{border-bottom:none;}
.event-date{width:40px;text-align:center;flex-shrink:0;}
.event-day{font-family:'Playfair Display',serif;font-size:20px;color:var(--forest);line-height:1;}
.event-month{font-size:10px;text-transform:uppercase;color:var(--subtle);letter-spacing:1px;}
.event-divider{width:1px;background:var(--sand);flex-shrink:0;}
.event-title-text{font-size:var(--fs-sm);font-weight:500;margin-bottom:3px;}
.event-detail{font-size:11px;color:var(--subtle);display:flex;gap:8px;flex-wrap:wrap;}
.event-tag{display:inline-block;font-size:10px;padding:2px 8px;border-radius:8px;margin-top:4px;font-weight:500;}
.join-btn{background:var(--forest);color:#fff;border:none;padding:6px 14px;border-radius:18px;font-size:11px;font-weight:600;cursor:pointer;align-self:center;transition:all .2s;font-family:'DM Sans',sans-serif;flex-shrink:0;text-decoration:none;}
.join-btn:hover{background:var(--moss);color:#fff;}

/* ANNOUNCE */
.announce-item{display:flex;gap:10px;padding:11px 0;border-bottom:1px solid var(--sand);}
.announce-item:last-child{border-bottom:none;}
.announce-dot{width:7px;height:7px;border-radius:50%;margin-top:5px;flex-shrink:0;}
.announce-title{font-size:var(--fs-sm);font-weight:500;margin-bottom:2px;}
.announce-body{font-size:var(--fs-xs);color:var(--subtle);line-height:1.5;}
.announce-time{font-size:11px;color:var(--mist);margin-top:3px;}

/* EMPTY */
.empty-state{text-align:center;padding:32px 16px;}
.empty-icon{font-size:36px;margin-bottom:10px;}

@keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
.welcome-banner{animation:fadeUp .35s ease both;}
.stats-grid{animation:fadeUp .4s ease both;}
.two-col{animation:fadeUp .45s ease both;}
.three-col{animation:fadeUp .5s ease both;}

@media(max-width:1024px){.stats-grid{grid-template-columns:repeat(2,1fr);}.two-col{grid-template-columns:1fr;}.three-col{grid-template-columns:1fr 1fr;}}
@media(max-width:768px){.sidebar{display:none;}.main{margin-left:0;}.content{padding:16px;}.stats-grid{grid-template-columns:1fr 1fr;}.three-col{grid-template-columns:1fr;}}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo-area">
    <div class="logo-icon">
      <img src="IMAGES/Home.png" alt="EcoPlan"/>
    </div>
    <div class="logo-text">EcoPlan</div>
  </div>
  <nav class="nav">
  <a class="nav-item active" href="user_dashboard.php">
    <span class="nav-icon">
      <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M3 9.5L12 3l9 6.5V21H3V9.5z"/>
      </svg>
    </span>
    Dashboard
  </a>

  <a class="nav-item" href="user_activity.php">
    <span class="nav-icon">
      <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <rect x="3" y="4" width="18" height="18" rx="2"/>
        <line x1="16" y1="2" x2="16" y2="6"/>
        <line x1="8" y1="2" x2="8" y2="6"/>
      </svg>
    </span>
    Activities
  </a>

  <a class="nav-item" href="upload_user.php">
    <span class="nav-icon">
      <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="3"/>
        <rect x="3" y="5" width="18" height="14" rx="2"/>
      </svg>
    </span>
    Upload Photo
  </a>

  <a class="nav-item" href="Educational.php">
    <span class="nav-icon">
      <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M4 19h16M4 5h16M12 5v14"/>
      </svg>
    </span>
    Resources
  </a>

  <a class="nav-item" href="user_profile.php">
    <span class="nav-icon">
      <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="7" r="4"/>
        <path d="M5.5 21a7.5 7.5 0 0 1 13 0"/>
      </svg>
    </span>
    Profile
  </a>
</nav>

  <div class="user-card">
    <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'],0,2)) ?></div>
    <div style="flex:1;overflow:hidden;">
      <div class="user-name"><?= htmlspecialchars($_SESSION['full_name']) ?></div>
      <div class="user-role"><a href="logout.php" style="color:var(--mist);text-decoration:none;font-size:11px;">Logout</a></div>
    </div>
  </div>
</aside>

<!-- MAIN -->
<main class="main">
  <header class="topbar">
    <div>
      <div class="topbar-title">My Dashboard</div>
      <div class="topbar-sub"><?= $displayDate ?> · Davao del Norte</div>
    </div>
  </header>

  <div class="content">

    <!-- WELCOME -->
    <div class="welcome-banner">
      <div>
        <div class="greeting-tag"><?= $greeting ?></div>
        <div class="welcome-text">
          <h2>Welcome back, <?= htmlspecialchars($first_name) ?>!</h2>
          <p>You have <strong style="color:var(--sage);"><?= $upcoming_count ?> upcoming activit<?= $upcoming_count == 1 ? 'y' : 'ies' ?></strong> this week.<br>Keep up the great work for our climate!</p>
        </div>
      </div>
      <a href="user_activity.php" class="welcome-btn">+ Register for Activity</a>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
  <div class="stat-card">
    <div class="stat-header">
      <div class="stat-icon green">
        <!-- Calendar Icon -->
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="3" y="4" width="18" height="18" rx="2"/>
          <line x1="16" y1="2" x2="16" y2="6"/>
          <line x1="8" y1="2" x2="8" y2="6"/>
        </svg>
      </div>
    </div>
    <div class="stat-value"><?= $total_joined ?></div>
    <div class="stat-label">Activities Joined</div>
  </div>

  <div class="stat-card">
    <div class="stat-header">
      <div class="stat-icon green">
        <!-- Check Icon -->
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
      </div>
    </div>
    <div class="stat-value"><?= $completed_count ?></div>
    <div class="stat-label">Completed</div>
  </div>

  <div class="stat-card">
    <div class="stat-header">
      <div class="stat-icon sun">
        <!-- Hourglass Icon -->
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M6 2h12v6l-4 4 4 4v6H6v-6l4-4-4-4V2z"/>
        </svg>
      </div>
    </div>
    <div class="stat-value"><?= $pending_count ?></div>
    <div class="stat-label">Pending</div>
  </div>

  <div class="stat-card">
    <div class="stat-header">
      <div class="stat-icon blue">
        <!-- Upcoming Icon (Calendar Page) -->
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="3" y="4" width="18" height="18" rx="2"/>
          <line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
      </div>
    </div>
    <div class="stat-value"><?= $upcoming_count ?></div>
    <div class="stat-label">Upcoming</div>
  </div>
</div>


    <!-- TWO COL -->
    <div class="two-col">

      <!-- MY ACTIVITIES -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">My Joined Activities</div>
          <a href="user_activity.php" class="card-action">Browse more →</a>
        </div>
        <div class="card-body">
          <?php if(empty($user_events)): ?>
          <div class="empty-state">
            <div class="empty-icon">📋</div>
            <div style="font-size:14px;font-weight:600;color:#555;margin-bottom:6px;">No activities joined yet</div>
            <div style="font-size:12px;color:#888;margin-bottom:14px;">Start making an impact by joining a climate activity!</div>
            <a href="Activities.php" style="background:var(--forest);color:#fff;padding:8px 18px;border-radius:18px;text-decoration:none;font-size:13px;font-weight:600;">Browse Activities</a>
          </div>
          <?php else: ?>
          <?php foreach(array_slice($user_events, 0, 5) as $ev): ?>
          <div class="activity-item">
            <div class="act-icon">
              <?php if(!empty($ev['image_path']) && file_exists($ev['image_path'])): ?>
                <img src="<?= htmlspecialchars($ev['image_path']) ?>" alt=""/>
              <?php else: ?>
                <?= $ev['category_name'] === 'Tree Planting' ? '🌳' : ($ev['category_name'] === 'Clean-Up Drive' ? '🧹' : '🚨') ?>
              <?php endif; ?>
            </div>
            <div style="flex:1;">
              <div class="act-title"><?= htmlspecialchars($ev['title']) ?></div>
              <div class="act-meta">📍 <?= htmlspecialchars($ev['barangay_name']) ?> · <?= formatDate($ev['event_date']) ?></div>
            </div>
            <span class="act-status status-<?= $ev['attendance'] ?>"><?= ucfirst($ev['attendance']) ?></span>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- MY REGISTERED ACTIVITIES by category -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">My Registered Activities</div>
          <a href="user_activity.php" class="card-action">View all</a>
        </div>
        <div class="card-body">
          <div style="font-size:12px;color:var(--subtle);margin-bottom:14px;">Activities you have signed up for</div>
          <?php if(empty($cat_counts)): ?>
          <div style="text-align:center;padding:20px;color:#aaa;font-size:13px;">No activities yet</div>
          <?php else: ?>
          <?php
          $cat_icons = ['Tree Planting'=>'🌳','Clean-Up Drive'=>'🧹','Disaster Drill'=>'🚨'];
          $cat_colors = ['Tree Planting'=>'var(--leaf)','Clean-Up Drive'=>'var(--sky)','Disaster Drill'=>'var(--sun)'];
          foreach($cat_counts as $cat => $count):
            $pct = round(($count / $total_cat) * 100);
            $color = $cat_colors[$cat] ?? 'var(--sage)';
            $icon  = $cat_icons[$cat] ?? '📋';
          ?>
          <div class="sdg-item">
            <div class="sdg-row">
              <span class="sdg-label"><?= $icon ?> <?= htmlspecialchars($cat) ?></span>
              <span class="sdg-val"><?= $count ?> event<?= $count > 1 ? 's' : '' ?></span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width:<?= $pct ?>%;background:<?= $color ?>;"></div>
            </div>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
          <div style="margin-top:16px;background:rgba(26,58,42,.05);border-radius:10px;padding:12px;text-align:center;">
            <div style="font-size:12px;color:var(--subtle);margin-bottom:3px;">Total Activities Joined</div>
            <div style="font-family:'Playfair Display',serif;font-size:28px;color:var(--forest);line-height:1;"><?= $total_joined ?></div>
            <div style="font-size:12px;color:var(--leaf);font-weight:600;margin-top:3px;">🌿 Keep going, Climate Champion!</div>
          </div>
        </div>
      </div>
    </div>

    <!-- THREE COL -->
    <div class="one-col">


      <!-- UPCOMING EVENTS from DB -->
      <div class="card">
  <div class="card-header">
    <div class="card-title">Upcoming</div>
    <a href="user_activity.php" class="card-action">See all</a>
  </div>
  <div class="card-body">
    <?php if(empty($upcoming_evs)): ?>
      <div style="text-align:center;padding:20px;color:#aaa;font-size:13px;">No upcoming events</div>
    <?php else: ?>
      <?php foreach($upcoming_evs as $ev): ?>
        <div class="event-item">
          <div class="event-date">
            <div class="event-day"><?= date('j', strtotime($ev['event_date'])) ?></div>
            <div class="event-month"><?= date('M', strtotime($ev['event_date'])) ?></div>
          </div>
          <div class="event-divider"></div>
          <div style="flex:1;">
            <div class="event-title-text"><?= htmlspecialchars($ev['title']) ?></div>
            <div class="event-detail">
              <span>📍 <?= htmlspecialchars($ev['barangay_name']) ?></span>
              <span>⏰ <?= formatTime($ev['event_time']) ?></span>
            </div>
          </div>
          <div>
            <?php
            $uid = $_SESSION['user_id'] ?? null;
            $eid = $ev['id'];
            $joined = false;
            if ($uid) {
              $check = $conn->query("SELECT 1 FROM participants WHERE event_id=$eid AND user_id=$uid");
              $joined = $check && $check->num_rows > 0;
            }
            ?>
            <!-- <?php if ($joined): ?>
              <button class="joined-btn" disabled>✔ Joined</button>
            <?php else: ?>
              <button class="join-btn"
                onclick="openJoinModal('<?= $ev['id'] ?>','<?= htmlspecialchars($ev['title']) ?>','<?= $ev['event_date'] ?>','<?= $ev['barangay_name'] ?>','<?= $ev['max_volunteers'] - $ev['current_volunteers'] ?>')">
                ✅ Join
              </button>
            <?php endif; ?> -->
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>



    </div>
  </div>
</main>
</body>
</html>