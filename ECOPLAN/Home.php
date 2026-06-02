<?php
require_once 'connection.php';
$events = [];
$sql = "SELECT id, title, description, event_date, event_time, barangay_id, purok, full_address, 
               max_volunteers, current_volunteers, image_path, status 
        FROM events 
        WHERE status='upcoming'
        ORDER BY event_date ASC 
        LIMIT 3";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>EcoPlan</title>

<style>
  :root {
    --green-dark: #1a5c2a;
    --green-mid: #2d7a3a;
    --green-light: #4caf6a;
    --green-pale: #eaf3de;
    --blue: #1a6fa8;
    --blue-dark: #135080;
    --text: #1a1a1a;
    --text-muted: #555;
    --white: #ffffff;
    --bg: #f5f7f2;
    --shadow: 0 4px 24px rgba(0,0,0,0.10);
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'DM Sans', sans-serif; color: var(--text); background: var(--white); }

  /* NAV */
  nav {
    position: fixed; 
    top: 0; left: 0; 
    right: 0; 
    z-index: 100;
    display: flex; 
    align-items: center; 
    justify-content: space-between;
    padding: 0 48px; 
    height: 64px;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(8px);
    border-bottom: 0.5px solid rgba(0,0,0,0.08);
  }
  .logo { 
    display: flex; 
    align-items: center; 
    gap: 8px; 
    text-decoration: none; }

  .logo-icon { 
    width: 32px; 
    height: 32px; }

  .logo-text { 
    font-family: 'Playfair Display', serif; 
    font-size: 20px; color: var(--green-dark); 
    font-weight: 700; }

  .nav-links { display: flex; 
  align-items: center; 
  gap: 32px; }

  .nav-links a {
    text-decoration: none; 
    font-size: 14px; 
    font-weight: 500; 
    color: var(--text);
    position: relative; 
    padding-bottom: 4px;}

  .nav-links a.active::after {
    content: ''; 
    position: absolute; 
    bottom: 0; 
    left: 0; 
    right: 0;
    height: 2px; 
    background: var(--green-mid); 
    border-radius: 2px;}

  .nav-links a:hover { color: var(--green-mid); }

  .nav-btns { display: flex; 
  gap: 10px; 
  align-items: center; }

  .btn-login {
    padding: 8px 20px; 
    border-radius: 8px; 
    font-size: 14px; 
    font-weight: 500;
    border: 1.5px solid var(--green-mid); 
    color: var(--green-mid);
    background: transparent; 
    cursor: pointer; 
    transition: all 0.2s;
    text-decoration: none;}

  .btn-login:hover { background: var(--green-pale); }

  .btn-register {
    padding: 8px 20px; 
    border-radius: 8px; 
    font-size: 14px; 
    font-weight: 500;
    border: none; 
    color: var(--white);
    background: var(--blue); 
    cursor: pointer; 
    transition: all 0.2s;
    text-decoration: none;}

  .btn-register:hover { background: var(--blue-dark); }

  /* HERO */
  .hero {
    position: relative; 
    min-height: 100vh;
    display: flex; 
    align-items: center;
    background: linear-gradient(135deg, #0a2e12 0%, #1a5c2a 50%, #2d7a3a 100%);
    overflow: hidden; 
    padding-top: 64px;}

  .hero-bg {
    position: absolute; 
    inset: 0;
    background-image: url('https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=1600&q=80');
    background-size: cover;
    background-position: center;
    opacity: 0.35;}

  .hero-overlay {
    position: absolute; 
    inset: 0;
    background: linear-gradient(to right, rgba(10,46,18,0.85) 40%, rgba(10,46,18,0.3) 100%);
  }

  .hero-content {
    position: relative; 
    z-index: 2;
    max-width: 1100px; 
    margin: 0 auto; 
    padding: 80px 48px;
  }

  .hero-badge {
    display: inline-flex; 
    align-items: center; 
    gap: 6px;
    background: rgba(255,255,255,0.12); 
    border: 1px solid rgba(255,255,255,0.2);
    color: #a8e6b8; 
    font-size: 12px; 
    font-weight: 500; 
    letter-spacing: 0.08em;
    padding: 6px 14px; 
    border-radius: 20px; 
    margin-bottom: 24px;
    backdrop-filter: blur(4px);}

  .hero-badge span { 
    width: 6px; 
    height: 6px; 
    background: #7ed47e; 
    border-radius: 50%; 
    animation: pulse 2s infinite; }

  @keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:0.4;} }

  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(36px, 5vw, 58px);
    font-weight: 700; 
    color: var(--white);
    line-height: 1.15; 
    margin-bottom: 20px;
    max-width: 600px;
  }

  .hero h1 em { 
    font-style: normal; 
    color: #7ed47e; }

  .hero p {
    font-size: 17px; 
    color: rgba(255,255,255,0.78);
    max-width: 480px; 
    line-height: 1.7; 
    margin-bottom: 36px;
    font-weight: 300;
  }

  .hero-btns { 
    display: flex; 
    gap: 14px; 
    flex-wrap: wrap; }

  .btn-hero-primary {
    padding: 14px 28px; 
    border-radius: 10px; 
    font-size: 15px; 
    font-weight: 600;
    background: var(--green-mid); 
    color: var(--white); 
    border: none; 
    cursor: pointer;
    transition: all 0.2s; 
    text-decoration: none; 
    display: inline-block;}

  .btn-hero-primary:hover { 
    background: var(--green-light); t
    ransform: translateY(-1px); }

  .btn-hero-secondary {
    padding: 14px 28px; 
    border-radius: 10px; 
    font-size: 15px; 
    font-weight: 600;
    background: rgba(255,255,255,0.12); 
    color: var(--white);
    border: 1.5px solid rgba(255,255,255,0.35); 
    cursor: pointer;
    transition: all 0.2s; 
    text-decoration: none; 
    display: inline-block;
    backdrop-filter: blur(4px);
  }

  .btn-hero-secondary:hover { 
    background: rgba(255,255,255,0.2); 
    transform: translateY(-1px); }

  .hero-stats {
    display: flex; 
    gap: 40px; 
    margin-top: 56px;
    padding-top: 32px; 
    border-top: 1px solid rgba(255,255,255,0.15);
  }

  .stat-item { text-align: left; }

  .stat-num { 
    font-family: 'Playfair Display', serif; 
    font-size: 28px; 
    font-weight: 700; 
    color: #7ed47e; }
    
  .stat-label { 
    font-size: 12px; 
    color: rgba(255,255,255,0.55); 
    margin-top: 2px; 
    letter-spacing: 0.04em; }

  /* WAVE */
  .wave-divider { 
    display: block; 
    width: 100%; 
    height: 60px; }

  /* FEATURES */
  .features {
    padding: 64px 48px 56px;
    max-width: 1100px; 
    margin: 0 auto;
  }

  .features-grid {
    display: grid; 
    grid-template-columns: repeat(4, 1fr); 
    gap: 20px;
  }

  .feat-card {
    background: var(--white); 
    border-radius: 14px;
    border: 1px solid rgba(0,0,0,0.07);
    padding: 24px 20px;
    transition: all 0.25s; 
    cursor: default;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
  }

  .feat-card:hover { 
    transform: translateY(-4px); 
    box-shadow: 0 8px 28px rgba(0,0,0,0.10); }

  .feat-icon {
    width: 44px; 
    height: 44px;
    border-radius: 10px;
    display: flex; 
    align-items: center; 
    justify-content: center;
    margin-bottom: 14px;
  }
  
  .fi-green { background: #eaf3de; }
  .fi-blue { background: #e6f1fb; }
  .fi-teal { background: #e1f5ee; }
  .fi-amber { background: #faeeda; }
  .feat-title { font-size: 14px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
  .feat-desc { font-size: 13px; color: var(--text-muted); line-height: 1.6; }

  /* EVENTS */
  .events-section {
    background: var(--bg); 
    padding: 64px 48px;
  }

  .section-header {
    text-align: center; 
    margin-bottom: 40px;
  }

  .section-tag {
    display: inline-block; 
    font-size: 11px; 
    font-weight: 600; 
    letter-spacing: 0.1em;
    text-transform: uppercase; 
    color: var(--green-mid);
    background: var(--green-pale); 
    padding: 4px 14px; 
    border-radius: 20px;
    margin-bottom: 12px;
  }

  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(26px, 3vw, 36px); 
    font-weight: 700;
    color: var(--text);
  }

  .events-grid {
    display: grid; 
    grid-template-columns: repeat(3, 1fr); 
    gap: 24px;
    max-width: 1100px; 
    margin: 0 auto;
  }

  .event-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,.1);
  overflow: hidden;
  margin-bottom: 20px;
  display: flex;
  flex-direction: column;
}

.event-img img {
  width: 100%;
  height: 180px;
  object-fit: cover;
}

.event-body {
  padding: 16px;
}

.event-title {
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 8px;
  color: #2e5d3a;
}

.event-meta {
  font-size: 14px;
  color: #555;
  margin-bottom: 12px;
}

.event-volunteers {
  font-size: 13px;
  color: #333;
  margin-bottom: 12px;
}

.join-btn {
  background: #4a8c5c;
  color: #fff;
  border: none;
  padding: 10px 16px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: background .3s;
}

.join-btn:hover {
  background: #3a6f49;
}

  .et-tree { background: #eaf3de; color: #3b6d11; }

  .et-clean { background: #e6f1fb; color: #185fa5; }

  .et-drill { background: #faeeda; color: #854f0b; }

  .event-title { 
    font-size: 17px; 
    font-weight: 600; 
    color: var(--text); 
    margin-bottom: 12px; }

  .event-meta { 
    display: flex; 
    flex-direction: column; 
    gap: 5px; 
    margin-bottom: 16px; }

  .event-meta-row {
    display: flex; 
    align-items: center; 
    gap: 7px;
    font-size: 13px; 
    color: var(--text-muted);
  }

  .meta-icon { 
    width: 14px; 
    height: 14px; 
    flex-shrink: 0; }

  .btn-join {
    width: 100%; 
    padding: 10px; 
    border-radius: 8px; 
    font-size: 14px; 
    font-weight: 600;
    background: var(--green-mid); 
    color: var(--white); 
    border: none; cursor: pointer;
    transition: all 0.2s;
  }

  .btn-join:hover { background: var(--green-dark); }

  /* MOUNTAIN DIVIDER */
  .mountain-section {
    position: relative; 
    height: 120px; 
    overflow: hidden;
    background: var(--bg);
  }

  .mountain-section svg { 
    position: absolute; 
    bottom: 0; 
    width: 100%; }

  /* ABOUT / CTA */
  .cta-section {
    background: linear-gradient(135deg, var(--green-dark) 0%, #0d3d1a 100%);
    padding: 72px 48px; 
    text-align: center; 
    position: relative; 
    overflow: hidden;
  }

  .cta-section::before {
    content: ''; 
    position: absolute; 
    inset: 0;
    background-image: radial-gradient(circle at 20% 50%, rgba(78,200,100,0.08) 0%, transparent 60%),
                      radial-gradient(circle at 80% 50%, rgba(26,111,168,0.08) 0%, transparent 60%);
  }

  .cta-inner { 
    position: relative;
    z-index: 1; 
    max-width: 600px; 
    margin: 0 auto; }

  .cta-section h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(28px, 3.5vw, 40px); 
    font-weight: 700; 
    color: var(--white);
    margin-bottom: 16px;
  }

  .cta-section p { 
    font-size: 16px; 
    color: rgba(255,255,255,0.7); 
    margin-bottom: 32px; 
    line-height: 1.7; }

  .cta-btns { 
    display: flex; 
    gap: 14px; 
    justify-content: center; 
    flex-wrap: wrap; }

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

  /* ANIMATIONS */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .hero-badge { animation: fadeUp 0.5s ease both; }
  .hero h1 { animation: fadeUp 0.6s 0.1s ease both; }
  .hero p { animation: fadeUp 0.6s 0.2s ease both; }
  .hero-btns { animation: fadeUp 0.6s 0.3s ease both; }
  .hero-stats { animation: fadeUp 0.6s 0.4s ease both; }
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a class="logo" href="#">
    <img src="IMAGES/Home.png" alt="EcoPlan Logo" style="width:40px; height:40px; object-fit:contain;"/>
    <span class="logo-text">EcoPlan</span>
  </a>
  <div class="nav-links">
    <a href="#" class="active">Home</a>
    <a href="activities.php">Activities</a>
    <a href="Resources.php">Resources</a>
    <a href="AboutUs.php">AboutUs</a>
  </div>
  <div class="nav-btns">
    <!--<a href="#" class="btn-login">Login</a>-->
    <a href="Login.php" class="btn-register">Login</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <!--<div class="hero-badge"><span></span>SDG 13 · Climate Action · Davao del Norte</div>-->
    <h1>Organizing Climate Action<br>for a <em>Greener Davao </em> del Norte</h1>
    <p>Join and track climate initiatives across barangays, and communities in the Davao del Norte — together, we build a more resilient future.</p>
    <div class="hero-btns">
      <a href="activities.php" class="btn-hero-primary">Join Activities</a>
      <a href="Login.php" class="btn-hero-secondary">Login</a>
    </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section style="background: var(--white); padding-top: 0;">
  <div class="features">
    <div class="features-grid">
      <a href="activities.php" style="text-decoration:none; color:inherit;">
      <div class="feat-card">
        <div class="feat-icon fi-green">
          <svg width="22" height="22" fill="none" stroke="#3b6d11" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        </div>
        <div class="feat-title">Activity Scheduling</div>
        <div class="feat-desc">Plan tree plantings, clean-ups, and drills with your community.</div>
      </div>
</a>
      <a href="gallery.php" style="text-decoration:none; color:inherit;">
      <div class="feat-card">
        <div class="feat-icon fi-teal">
          <svg width="22" height="22" fill="none" stroke="#0f6e56" stroke-width="2" viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
        </div>
        <div class="feat-title">Photo Gallery</div>
        <div class="feat-desc">Share photos of your activities for documentation.</div>
      </div>
</a>
      <a href="Resources.php" style="text-decoration:none; color:inherit;">
      <div class="feat-card">
        <div class="feat-icon fi-amber">
          <svg width="22" height="22" fill="none" stroke="#854f0b" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <div class="feat-title">Educational Resources</div>
        <div class="feat-desc">Learn about climate action and disaster preparedness.</div>
      </div>
</a>
      <a href="AboutUs.php" style="text-decoration:none; color:inherit;">
      <div class="feat-card">
  <div class="feat-icon fi-blue">
    <svg width="22" height="22" fill="none" stroke="#185fa5" stroke-width="2" viewBox="0 0 24 24">
      <path d="M12 2C8 2 4 6 4 10c0 6 8 12 8 12s8-6 8-12c0-4-4-8-8-8z"/>
    </svg>
  </div>
  <div class="feat-title">About EcoPlan</div>
  <div class="feat-desc">Know more about us and our purpose</div>
</div>
</a>
    </div>
  </div>
</section>

<!-- UPCOMING EVENTS -->
<section class="events-section" id="activities">
  <div class="section-header">
   <div class="section-tag">Ang mo join naay libre Jollibie</div>
    <h2 class="section-title">Upcoming Events</h2>
  </div>
  <div class="events-grid">
    <?php foreach ($events as $ev): ?>
      <div class="event-card">
        <div class="event-img">
          <?php if (!empty($ev['image_path'])): ?>
            <img src="<?= htmlspecialchars($ev['image_path']) ?>" alt="<?= htmlspecialchars($ev['title']) ?>" />
          <?php else: ?>
            <div class="event-img-placeholder">No Image</div>
          <?php endif; ?>
        </div>
        <div class="event-body">
          <h3 class="event-title"><?= htmlspecialchars($ev['title']) ?></h3>
          <p class="event-desc"><?= htmlspecialchars($ev['description']) ?></p>
          <p class="event-meta">
            📅 <?= htmlspecialchars($ev['event_date']) ?> <?= htmlspecialchars($ev['event_time']) ?><br>
            <?= htmlspecialchars($ev['full_address']) ?>
          </p>
          <p class="event-volunteers">
            Volunteers: <?= htmlspecialchars($ev['current_volunteers']) ?>/<?= htmlspecialchars($ev['max_volunteers']) ?>
          </p>
          <a href="Login.php" class="join-btn">Login to Join</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- MOUNTAIN DIVIDER -->
<div class="mountain-section">
  <svg viewBox="0 0 1440 120" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M0 120L120 60L240 90L360 30L480 70L600 20L720 60L840 10L960 50L1080 25L1200 55L1320 30L1440 60V120H0Z" fill="#c8dfc8" opacity="0.5"/>
    <path d="M0 120L180 80L360 100L540 50L720 80L900 40L1080 70L1260 45L1440 80V120H0Z" fill="#a8cfa8" opacity="0.6"/>
    <path d="M0 120L240 90L480 110L720 70L960 100L1200 65L1440 90V120H0Z" fill="#1a5c2a" opacity="0.15"/>
  </svg>
</div>

<!-- CTA -->
<section class="cta-section">
  <div class="cta-inner">
    <h2>Ready to Make a Difference?</h2>
    <p>Join thousands of volunteers across the Davao del Norte taking action for climate resilience and a greener future for our communities.</p>
    <div class="cta-btns">
      <a href="AboutUs.php" class="btn-hero-secondary">About Us</a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div>
      <div class="footer-logo">EcoPlan</div>
      <p class="footer-desc">Promoting climate action and disaster preparedness across communities in the Davao del Norte, Philippines.</p>
    </div>
    <div class="footer-col">
      <h4>Contact Us</h4>
      <p>Email: Ecoplan@gmail.com</p>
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

</body>
</html>