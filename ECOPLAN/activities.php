<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';

// Get filter
$filter   = $_GET['type'] ?? 'all';
$search   = $_GET['search'] ?? '';
$events   = [];

// Build query based on filter
if ($filter !== 'all' || !empty($search)) {
    $sql = "SELECT * FROM view_upcoming_events WHERE 1=1";
    $params = [];
    $types  = '';

    if ($filter !== 'all') {
        $sql .= " AND category_slug = ?";
        $params[] = $filter;
        $types   .= 's';

    }
    $sql .= " ORDER BY event_date ASC";
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $events = getUpcomingEvents($conn);
}

$categories = getAllCategories($conn);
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
  --green-dark:#1e4d2b;
  --green-mid:#2d7a3a;
  --green-light:#4caf6a;
  --green-pale:#eaf3de;
  --green-soft:#f4f9ef;
  --blue:#1a6fa8;
  --text:#1a1a1a;
  --text-muted:#666;
  --white:#fff;
  --bg:#f5f7f2;
  --border:rgba(0,0,0,0.08);}

*{
  box-sizing:border-box;
  margin:0;
  padding:0;}

body{
  font-family:'DM Sans',sans-serif;
  color:var(--text);
  background:var(--bg);}

/* NAV */
nav{position:fixed;top:0;left:0;right:0;z-index:100;display:flex;align-items:center;justify-content:space-between;padding:0 48px;height:64px;background:rgba(255,255,255,0.95);backdrop-filter:blur(8px);border-bottom:.5px solid rgba(0,0,0,0.08);}
.logo{display:flex;align-items:center;gap:8px;text-decoration:none;}
.logo img{width:36px;height:36px;object-fit:contain;}
.logo-text{font-family:'Playfair Display',serif;font-size:20px;color:var(--green-dark);font-weight:700;}
.nav-links{display:flex;align-items:center;gap:32px;}
.nav-links a{text-decoration:none;font-size:14px;font-weight:500;color:var(--text);position:relative;padding-bottom:4px;}
.nav-links a.active::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--green-mid);border-radius:2px;}
.nav-links a:hover{color:var(--green-mid);}
.nav-btns{display:flex;gap:10px;}
.btn-login{padding:8px 20px;border-radius:8px;font-size:14px;font-weight:500;border:1.5px solid var(--green-mid);color:var(--green-mid);background:transparent;cursor:pointer;text-decoration:none;transition:all .2s;}
.btn-login:hover{background:var(--green-pale);}
.btn-register{padding:8px 20px;border-radius:8px;font-size:14px;font-weight:500;border:none;color:#fff;background:var(--blue);cursor:pointer;text-decoration:none;}
.btn-register:hover{background:#135080;}
/* HERO */
.page-hero{padding:100px 48px 48px;background:linear-gradient(135deg,#2c6e3f 0%,#1e4d2b 100%);position:relative;overflow:hidden;}
.page-hero::before{content:'';position:absolute;inset:0;background:url('IMAGES/ACT.jpg');background-size:cover;background-position:center;opacity:.15;}
.hero-inner{position:relative;z-index:1;max-width:1100px;margin:0 auto;}
.hero-tag{display:inline-flex;align-items:center;gap:6px;font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:#8ed4a0;margin-bottom:12px;}
.hero-title{font-family:'Playfair Display',serif;font-size:clamp(28px,4vw,44px);font-weight:700;color:#fff;margin-bottom:12px;}
.hero-sub{font-size:15px;color:rgba(255,255,255,.7);max-width:480px;line-height:1.7;}
/* FILTERS */
.filters-wrap{background:var(--white);border-bottom:1px solid var(--border);padding:16px 48px;position:sticky;top:64px;z-index:90;}
.filters-inner{max-width:1100px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;}
.filter-tabs{display:flex;gap:8px;flex-wrap:wrap;}
.filter-tab{padding:7px 16px;border-radius:20px;font-size:13px;font-weight:500;border:1.5px solid var(--border);background:var(--white);color:var(--text-muted);cursor:pointer;text-decoration:none;transition:all .2s;}
.filter-tab:hover,.filter-tab.active{background:var(--green-pale);border-color:var(--green-mid);color:var(--green-dark);}
.search-wrap{display:flex;align-items:center;gap:8px;background:var(--bg);border:1.5px solid var(--border);border-radius:10px;padding:8px 14px;min-width:240px;}
.search-wrap input{border:none;background:transparent;font-size:14px;font-family:'DM Sans',sans-serif;outline:none;flex:1;color:var(--text);}
/* CONTENT */
.content{max-width:1100px;margin:0 auto;padding:40px 48px;}
.results-count{font-size:14px;color:var(--text-muted);margin-bottom:20px;}
.results-count strong{color:var(--text);}
.events-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
/* EVENT CARD */
.event-card{background:var(--white);border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06);transition:all .25s;}
.event-card:hover{transform:translateY(-5px);box-shadow:0 12px 32px rgba(0,0,0,.12);}
.event-img{width:100%;height:190px;overflow:hidden;position:relative;background:var(--green-pale);}
.event-img img{width:100%;height:100%;object-fit:cover;transition:transform .3s;}
.event-card:hover .event-img img{transform:scale(1.05);}
.event-img-placeholder{width:100%;height:100%;display:flex;align-items:center;justify-content:center;}
.slots-pill{position:absolute;top:12px;right:12px;background:rgba(0,0,0,.55);color:#fff;font-size:11px;font-weight:600;padding:4px 10px;border-radius:20px;backdrop-filter:blur(4px);}
.slots-full{background:rgba(224,82,82,.8);}
.event-body{padding:18px;}
.event-type-badge{display:inline-block;font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;padding:3px 10px;border-radius:20px;margin-bottom:10px;}
.event-title{font-size:16px;font-weight:600;color:var(--text);margin-bottom:12px;line-height:1.3;}
.event-meta{display:flex;flex-direction:column;gap:5px;margin-bottom:16px;}
.event-meta-row{display:flex;align-items:center;gap:7px;font-size:12px;color:var(--text-muted);}
.meta-icon{width:13px;height:13px;flex-shrink:0;}
.slots-bar-wrap{margin-bottom:14px;}
.slots-label{display:flex;justify-content:space-between;font-size:11px;color:var(--text-muted);margin-bottom:4px;}
.slots-bar{height:4px;background:#e0e0e0;border-radius:2px;overflow:hidden;}
.slots-fill{height:100%;border-radius:2px;transition:width .4s;}
.btn-join{width:100%;padding:10px;border-radius:8px;font-size:14px;font-weight:600;border:none;cursor:pointer;transition:all .2s;}
.btn-join-active{background:var(--green-mid);color:#fff;}
.btn-join-active:hover{background:var(--green-dark);}
.btn-join-full{background:#f0f0f0;color:#aaa;cursor:not-allowed;}
.btn-joined{background:var(--green-pale);color:var(--green-dark);cursor:default;}
/* EMPTY STATE */
.empty-state{grid-column:1/-1;text-align:center;padding:60px 20px;}
.empty-icon{width:64px;height:64px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
.empty-title{font-size:18px;font-weight:600;color:var(--text);margin-bottom:8px;}
.empty-sub{font-size:14px;color:var(--text-muted);}
/* MODAL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;align-items:center;justify-content:center;backdrop-filter:blur(3px);}
.modal-overlay.show{display:flex;}
.modal{background:var(--white);border-radius:20px;padding:32px;max-width:460px;width:90%;animation:fadeUp .3s ease;}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.modal-icon{width:56px;height:56px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
.modal-title{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;text-align:center;margin-bottom:8px;}
.modal-sub{font-size:14px;color:var(--text-muted);text-align:center;margin-bottom:20px;line-height:1.6;}
.modal-event-card{background:var(--green-soft);border-radius:12px;padding:14px;margin-bottom:20px;font-size:13px;}
.modal-event-title{font-weight:600;margin-bottom:6px;}
.modal-event-meta{color:var(--text-muted);display:flex;flex-direction:column;gap:3px;}
.modal-btns{display:flex;gap:10px;}
.btn-confirm{flex:1;padding:12px;border-radius:10px;background:var(--green-mid);color:#fff;border:none;font-size:14px;font-weight:600;cursor:pointer;transition:all .2s;}
.btn-confirm:hover{background:var(--green-dark);}
.btn-cancel{flex:1;padding:12px;border-radius:10px;background:#f0f0f0;color:var(--text);border:none;font-size:14px;font-weight:500;cursor:pointer;}
.btn-cancel:hover{background:#e0e0e0;}
/* TOAST */
.toast{position:fixed;bottom:24px;right:24px;background:#1a1a1a;color:#fff;padding:14px 20px;border-radius:12px;font-size:14px;display:flex;align-items:center;gap:10px;z-index:300;transform:translateY(80px);opacity:0;transition:all .3s;}
.toast.show{transform:translateY(0);opacity:1;}
.toast-success{border-left:4px solid #4caf6a;}
.toast-error{border-left:4px solid #e05252;}
  /* FOOTER */
  footer {
    background: #111d14; 
    padding: 48px 48px 28px;
    color: rgba(255,255,255,0.6);
  }
  .footer-grid {
    display: grid; 
    grid-template-columns: 1.5fr 1fr 1fr; 
    gap: 40px;
    max-width: 1100px; 
    margin: 0 auto 36px;
  }

  .footer-logo { 
    font-family: 'Playfair Display', serif; 
    font-size: 22px; 
    color: var(--white); 
    margin-bottom: 10px; }

  .footer-desc { 
    font-size: 13px; 
    line-height: 1.7; }

  .footer-col h4 { 
    font-size: 13px; 
    font-weight: 600; 
    color: var(--white); 
    margin-bottom: 14px; 
    letter-spacing: 0.04em; }

  .footer-col p, .footer-col a {
    font-size: 13px; 
    color: rgba(255,255,255,0.55); 
    display: block; 
    margin-bottom: 8px;
    text-decoration: none; 
    transition: color 0.2s;
  }

  .footer-col a:hover { color: #7ed47e; }

  .social-row { 
    display: flex; 
    gap: 10px; 
    margin-top: 8px; }

  .social-btn {
    width: 36px; 
    height: 36px; 
    border-radius: 50%;
    background: rgba(255,255,255,0.08); 
    border: 1px solid rgba(255,255,255,0.1);
    display: flex; 
    align-items: center; 
    justify-content: center; 
    cursor: pointer;
    transition: all 0.2s; 
    text-decoration: none;
  }

  .social-btn:hover { 
    background: var(--green-mid); 
    border-color: var(--green-mid); }

  .footer-bottom {
    max-width: 1100px; 
    margin: 0 auto;
    padding-top: 20px; 
    border-top: 1px solid rgba(255,255,255,0.08);
    display: flex; 
    justify-content: space-between; 
    align-items: center;
    font-size: 12px; 
    color: rgba(255,255,255,0.3);
  }
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a class="logo" href="Home.php">
    <img src="IMAGES/Home.png" alt="EcoPlan"/>
    <span class="logo-text">EcoPlan</span>
  </a>
  <div class="nav-links">
    <a href="Home.php">Home</a>
    <a href="activities.php" class="active">Activities</a>
    <a href="Resources.php">Resources</a>
    <a href="AboutUs.php">AboutUs</a>
  </div>
  <div class="nav-btns">
      <a href="Login.php" class="btn-register">Login</a>
  </div>
</nav>

<!-- HERO -->
<section class="page-hero">
  <div class="hero-inner">
    <div class="hero-tag">
      <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 19.72A1 1 0 004.69 21 9.58 9.58 0 008 20c4-2 6-6 9-8s5-2 5-2-3 2-5 8c0 0 3-4 4-9 0 0-3 0-4-3z"/></svg>
      Davao del Norte Climate Activities
    </div>
    <h1 class="hero-title">Join a Climate Action Near You</h1>
    <p class="hero-sub">Browse upcoming tree planting drives, clean-ups, and disaster drills happening across Davao del Norte.</p>
  </div>
</section>

<!-- FILTERS -->
<div class="filters-wrap">
  <div class="filters-inner">
    <div class="filter-tabs">
      <a href="activities.php" class="filter-tab <?= $filter === 'all' ? 'active' : '' ?>">All Events</a>
      <?php foreach ($categories as $cat): ?>
      <a href="activities.php?type=<?= $cat['slug'] ?>" class="filter-tab <?= $filter === $cat['slug'] ? 'active' : '' ?>">
        <?= htmlspecialchars($cat['name']) ?>
      </a>
      <?php endforeach; ?>
    </div>
    <form method="GET" action="activities.php">
      <?php if ($filter !== 'all'): ?>
        <input type="hidden" name="type" value="<?= htmlspecialchars($filter) ?>"/>
      <?php endif; ?>
    </form>
  </div>
</div>

<!-- EVENTS GRID -->
<div class="content">
  <div class="results-count">
    Showing <strong><?= count($events) ?></strong> upcoming event<?= count($events) !== 1 ? 's' : '' ?>
    <?= !empty($search) ? ' for "' . htmlspecialchars($search) . '"' : '' ?>
    in Davao del Norte
  </div>

  <div class="events-grid">
    <?php if (empty($events)): ?>
    <div class="empty-state">
      <div class="empty-icon">
        <svg width="28" height="28" fill="none" stroke="#2d7a3a" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
      </div>
      <div class="empty-title">No events found</div>
      <div class="empty-sub">Try a different filter or check back soon for new activities!</div>
    </div>
    <?php else: ?>
    <?php foreach ($events as $ev):
      $pct       = $ev['max_volunteers'] > 0
                 ? round(($ev['current_volunteers'] / $ev['max_volunteers']) * 100) : 0;
      $is_full   = $ev['slots_remaining'] <= 0;
      $is_joined = isLoggedIn() ? hasUserJoined($conn, $_SESSION['user_id'], $ev['id']) : false;
    ?>
    <div class="event-card">
      <div class="event-img">
        <?php if (!empty($ev['image_path'])): ?>
          <img src="<?= htmlspecialchars($ev['image_path']) ?>" alt="<?= htmlspecialchars($ev['title']) ?>"/>
           <?php else: ?>
          <div class="event-img-placeholder">
            <svg width="40" height="40" fill="none" stroke="#b0c8b0" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          </div>
        <?php endif; ?>
        <div class="slots-pill <?= $is_full ? 'slots-full' : '' ?>">
          <?= $is_full ? 'Full' : $ev['slots_remaining'] . ' slots left' ?>
        </div>
      </div>
      <div class="event-body">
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
            <?= $ev['current_volunteers'] ?> / <?= $ev['max_volunteers'] ?> volunteers
          </div>
        </div>
        <div class="slots-bar-wrap">
          <div class="slots-label">
            <span>Slots filled</span>
            <span><?= $pct ?>%</span>
          </div>
          <div class="slots-bar">
            <div class="slots-fill" style="width:<?= $pct ?>%;background:<?= $ev['category_color'] ?>"></div>
          </div>
        </div>
        <?php if ($is_joined): ?>
          <button class="btn-join btn-joined">✓ Already Joined</button>
        <?php elseif ($is_full): ?>
          <button class="btn-join btn-join-full" disabled>Event Full</button>
        <?php else: ?>
          <button class="btn-join btn-join-active"
                  onclick="openJoinModal(<?= $ev['id'] ?>, '<?= addslashes($ev['title']) ?>', '<?= addslashes($ev['barangay_name']) ?>', '<?= formatDate($ev['event_date']) ?>',<?= $ev['slots_remaining'] ?>)">
            Login to Join 
          </button>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- JOIN CONFIRMATION MODAL -->
<div class="modal-overlay" id="joinModal">
  <div class="modal">
    <div class="modal-icon">
      <svg width="26" height="26" fill="none" stroke="#2d7a3a" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    </div>
    <h2 class="modal-title">Confirm Your Join</h2>
    <p class="modal-sub">Are you sure you want to join this activity? Once confirmed, your name will be added to the participant list.</p>
    <div class="modal-event-card">
      <div class="modal-event-title" id="modal-event-title">Event Title</div>
      <div class="modal-event-meta">
        <span id="modal-event-date">Date</span>
        <span id="modal-event-loc">Location</span>
        <span id="modal-event-slots">Slots remaining</span>
      </div>
    </div>
    <div class="modal-btns">
      <button class="btn-cancel" onclick="closeModal()">Cancel</button>
      <button class="btn-confirm" onclick="confirmJoin()">Yes, Join Activity!</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div>
      <div class="footer-logo">EcoPlan</div>
      <p class="footer-desc">Promoting climate action and disaster preparedness across Davao del Norte, Philippines.</p>
    </div>
    <div class="footer-col">
      <h4>Contact Us</h4>
      <p>Email: info@ecoplan.com</p>
      <p>Phone: 09052122143</p>
      <p>Davao del Norte, Philippines</p>
    </div>
    <div class="footer-col">
      <h4>Follow Us</h4>
      <div class="social-row">
        <a href="#" class="social-btn">
          <svg width="16" height="16" fill="#fff" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
        </a>
        <a href="#" class="social-btn">
          <svg width="16" height="16" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53A4.48 4.48 0 0 0 22.43.36a9 9 0 0 1-2.88 1.1A4.52 4.52 0 0 0 11.07 8a12.82 12.82 0 0 1-9.3-4.71 4.52 4.52 0 0 0 1.4 6.03A4.48 4.48 0 0 1 1 8.87v.06a4.51 4.51 0 0 0 3.62 4.42 4.54 4.54 0 0 1-2.04.08 4.52 4.52 0 0 0 4.22 3.13A9.05 9.05 0 0 1 1 19.54a12.77 12.77 0 0 0 6.92 2"/></svg>
        </a>
        <a href="#" class="social-btn">
          <svg width="16" height="16" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
        </a>
        <a href="#" class="social-btn">
          <svg width="16" height="16" fill="#fff" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 0 0 1.46 6.42 29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.95 1.95C5.12 20 12 20 12 20s6.88 0 8.59-.47a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="#1a5c2a"/></svg>
        </a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 EcoPlan. All rights reserved.</span>
    <span>Built for Davao del Norte Communities</span>
  </div>
</footer>

<script>
let currentEventId = null;

function openJoinModal(id, title, barangay, date, slots) {
  const loggedIn = <?= isLoggedIn() ? 'true' : 'false' ?>;
  if (!loggedIn) {
    window.location.href = 'Login.php';
    return;
  }
  currentEventId = id;
  document.getElementById('modal-event-title').textContent = title;
  document.getElementById('modal-event-date').textContent  = '📅 ' + date;
  document.getElementById('modal-event-loc').textContent   = '📍 ' + barangay;
  document.getElementById('modal-event-slots').textContent = '👥 ' + slots + ' slots remaining';
  document.getElementById('joinModal').classList.add('show');
}

function closeModal() {
  document.getElementById('joinModal').classList.remove('show');
  currentEventId = null;
}

function confirmJoin() {
  if (!currentEventId) return;
  const btn = document.querySelector('.btn-confirm');
  btn.textContent = 'Joining...';
  btn.disabled = true;

  fetch('join_event.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: 'event_id=' + currentEventId
  })
  .then(r => r.json())
  .then(data => {
    closeModal();
    if (data.success) {
      showToast('✓ ' + data.message, 'success');
      setTimeout(() => location.reload(), 1500);
    } else {
      showToast('✗ ' + data.message, 'error');
    }
  })
  .catch(() => showToast('Something went wrong. Please try again.', 'error'))
  .finally(() => { btn.textContent = 'Yes, Join Activity!'; btn.disabled = false; });
}

function showToast(msg, type) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = 'toast toast-' + type + ' show';
  setTimeout(() => t.classList.remove('show'), 3000);
}

// Close modal on overlay click
document.getElementById('joinModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});
</script>
</body>
</html>