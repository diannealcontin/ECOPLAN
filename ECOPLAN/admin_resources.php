<?php
session_start();
require_once 'connection.php';
$notif_count = 0;

// Do's topics
$dos = [
    "energy" => [
        "title" => "Energy Efficiency",
        "image" => "IMAGES/EnergyEfficiency.jpg",
        "desc"  => "Switch to LED bulbs, unplug unused devices, and use solar panels to save energy."
    ],
    "transport" => [
        "title" => "Sustainable Transport",
        "image" => "IMAGES/SustainableTransport.jpg",
        "desc"  => "Walk, bike, or use public transport to reduce carbon emissions."
    ],
    "management" => [
        "title" => "Waste Management",
        "image" => "IMAGES/WasteManagement.jpg",
        "desc"  => "Separate biodegradable and non-biodegradable waste to protect the environment."
    ],
    "nature" => [
        "title" => "Nature-Based Solutions",
        "image" => "IMAGES/Nature.png",
        "desc"  => "Actions to protect nature include planting urban trees and stopping deforestation."
    ],
    "disaster" => [
        "title" => "Disaster Preparedness",
        "image" => "IMAGES/Disaster.jpg",
        "desc"  => "Involving planning, supplies (water, food, medicine), securing homes, and knowing evacuation routes."
    ],
    "water" => [
        "title" => "Water Management",
        "image" => "IMAGES/water.jpeg",
        "desc"  => "Practice rainwater harvesting, fix leaks promptly, and use water-saving fixtures to conserve clean water."
    ],
    "community" => [
        "title" => "Community Action",
        "image" => "IMAGES/community.jpg",
        "desc"  => "Join local clean-up drives, participate in tree planting, and support disaster preparedness programs."
    ]
];

// Don'ts topics
$donts = [
    "plastic" => [
        "title" => "Do not rely on single-use plastics",
        "image" => "IMAGES/NoPlastic.jpg",
        "desc"  => "Don't use single-use plastics; they pollute oceans and harm wildlife."
    ],
    "lights" => [
        "title" => "Do not waste energy",
        "image" => "IMAGES/DontEnergy.jpg",
        "desc"  => "Don't leave lights on when not needed; it wastes energy."
    ],
    "burning" => [
        "title" => "Do not burn waste",
        "image" => "IMAGES/DontBurn.jpg",
        "desc"  => "Don't burn trash; it releases harmful toxins into the air."
    ],
    "hazardous" => [
        "title" => "Do not build in hazardous areas",
        "image" => "IMAGES/hazard.jpg",
        "desc"  => "Avoid constructing homes or facilities in flood-prone zones, near fault lines, or unsafe slopes."
    ],
    "health" => [
        "title" => "Do not ignore health warnings",
        "image" => "IMAGES/health.jpg",
        "desc"  => "Pay attention to advisories about air quality, water safety, and disease outbreaks."
    ]
];

// Disaster Tips
$tips = [
    [
        "title" => "🌀 Typhoon Safety",
        "color" => "rgba(91,155,191,0.1)",
        "border"=> "var(--sky)",
        "items" => [
            ["icon" => "IMAGES/kit.png",      "text" => "<b>PREPARE</b> emergency kits (water, food, first aid, radio, flashlight, medicine)."],
            ["icon" => "IMAGES/alarm.png",     "text" => "<b>STAY INFORMED</b> on weather alerts and evacuation advisories."],
            ["icon" => "IMAGES/battery.png",   "text" => "<b>CHARGE</b> your mobile phones before the storm."],
            ["icon" => "IMAGES/secure.png",    "text" => "<b>SECURE</b> emergency hotline numbers and important documents."],
            ["icon" => "IMAGES/location.png",  "text" => "<b>LOCATE</b> evacuation areas near you and have alternatives."],
            ["icon" => "IMAGES/people.png",    "text" => "<b>KNOW</b> where your loved ones are and keep in contact."]
        ],
        "link" => "https://www.unicef.org/philippines/emergency-preparedness-tips-typhoons"
    ],
    [
        "title" => "🌊 Flood Preparedness",
        "color" => "rgba(74,140,92,0.1)",
        "border"=> "var(--leaf)",
        "items" => [
            ["icon" => "IMAGES/rain.png",   "text" => "Monitor potential flood signs in your area."],
            ["icon" => "IMAGES/boat.png",   "text" => "Practice and memorize evacuation routes."],
            ["icon" => "IMAGES/things.png", "text" => "Move valuables to higher ground or levels."],
            ["icon" => "IMAGES/kit.png",    "text" => "Gather and prepare emergency supplies."]
        ],
        "link" => "https://www.mass.gov/info-details/flood-safety-tips"
    ],
    [
        "title" => "🏔 Earthquake Response",
        "color" => "rgba(232,168,56,0.1)",
        "border"=> "var(--sun)",
        "items" => [
            ["icon" => "IMAGES/person.png", "text" => "Drop, cover, and hold on during shaking."],
            ["icon" => "IMAGES/window.png", "text" => "Stay away from windows and heavy objects."],
            ["icon" => "IMAGES/exit.png",   "text" => "Check safe exits only after shaking stops."],
            ["icon" => "IMAGES/kit.png",    "text" => "Use first aid kit if needed for injuries."]
        ],
        "link" => "https://share.google/emwDnCNDbFGlufn0S"
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Resources</title>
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

    
    /* ── MAIN ── */
    .main {
      margin-left: 260px;
      flex: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    
    /* ── CONTENT ── */
    .content { padding: 32px 36px; flex: 1; }

    /* ── SECTION HEADER ── */
    .section-header {
      display: flex; align-items: center; gap: 12px;
      margin-bottom: 24px;
    }
    .section-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: var(--fs-xl);
      color: var(--forest);
    }
    .section-divider {
      flex: 1;
      height: 1px;
      background: var(--sand);
    }

    /* ── DO'S & DON'TS GRID ── */
    .dos-donts-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      margin-bottom: 40px;
    }

    .topic-card {
      background: var(--white);
      border-radius: 18px;
      border: 1px solid var(--sand);
      overflow: hidden;
      animation: fadeUp 0.4s ease both;
    }

    .topic-card-header {
      padding: 20px 24px 16px;
      display: flex; align-items: center; gap: 12px;
      border-bottom: 1px solid var(--sand);
    }

    .topic-card-icon {
      width: 44px; height: 44px;
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 22px;
      flex-shrink: 0;
    }

    .icon-dos  { background: rgba(74,140,92,0.12); }
    .icon-donts{ background: rgba(217,79,61,0.1); }

    .topic-card-header h3 {
      font-family: 'Playfair Display', serif;
      font-size: var(--fs-md);
      color: var(--forest);
    }

    .topic-card-body { padding: 20px 24px 24px; }

    .styled-select {
      width: 100%;
      padding: 11px 14px;
      font-size: var(--fs-sm);
      font-family: 'DM Sans', sans-serif;
      border: 1.5px solid var(--sand);
      border-radius: 10px;
      background: var(--cream);
      color: var(--text);
      font-weight: 500;
      outline: none;
      cursor: pointer;
      transition: border-color 0.2s;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%235a7a65' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      padding-right: 36px;
    }
    .styled-select:focus { border-color: var(--leaf); }

    .info-box {
      margin-top: 18px;
      min-height: 110px;
      display: flex;
      align-items: flex-start;
      gap: 16px;
      padding: 16px;
      background: var(--cream);
      border-radius: 12px;
      border: 1px solid var(--sand);
    }

    .info-box img {
      width: 130px;
      height: 90px;
      border-radius: 10px;
      object-fit: cover;
      flex-shrink: 0;
    }

    .info-box .info-text { flex: 1; }
    .info-box .info-text h3 {
      font-family: 'Playfair Display', serif;
      font-size: var(--fs-sm);
      color: var(--forest);
      margin-bottom: 6px;
    }
    .info-box .info-text p {
      font-size: var(--fs-sm);
      color: var(--subtle);
      line-height: 1.6;
    }

    .placeholder-text {
      font-size: var(--fs-sm);
      color: var(--subtle);
      font-style: italic;
      margin: auto;
      padding: 10px;
    }

    /* ── DISASTER TIPS ── */
    .tips-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
      margin-bottom: 40px;
    }

    .tip-card {
      background: var(--white);
      border-radius: 18px;
      border: 1px solid var(--sand);
      overflow: hidden;
      animation: fadeUp 0.5s ease both;
    }

    .tip-card-header {
      padding: 18px 22px 14px;
      border-bottom: 1px solid var(--sand);
    }

    .tip-card-header h3 {
      font-family: 'Playfair Display', serif;
      font-size: var(--fs-md);
      color: var(--forest);
    }

    .tip-card-body { padding: 16px 22px 20px; }

    .tip-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 10px 0;
      border-bottom: 1px solid var(--sand);
      font-size: var(--fs-sm);
      color: var(--text);
      line-height: 1.55;
    }

    .tip-item:last-child { border-bottom: none; }

    .tip-item img {
      width: 26px; height: 26px;
      object-fit: contain;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .tip-card-footer {
      padding: 0 22px 18px;
      text-align: center;
    }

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

  

    /* ── ANIMATIONS ── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(16px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ── SCROLLBAR ── */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--mist); border-radius: 10px; }

    @media (max-width: 900px) {
      .dos-donts-grid { grid-template-columns: 1fr; }
      .tips-grid { grid-template-columns: 1fr; }
      .sidebar { display: none; }
      .main { margin-left: 0; }
      .content { padding: 20px; }
    }
  </style>

<script>
    function showInfo(value, type) {
      let data = (type === 'dos')
        ? <?php echo json_encode($dos); ?>
        : <?php echo json_encode($donts); ?>;
      let box = document.getElementById(type + "-box");
      if (value && data[value]) {
        box.innerHTML =
          "<img src='" + data[value].image + "' alt='" + data[value].title + "'>" +
          "<div class='info-text'><h3>" + data[value].title + "</h3>" +
          "<p>" + data[value].desc + "</p></div>";
      } else {
        box.innerHTML = "<p class='placeholder-text'>Select a topic to see details.</p>";
      }
    }
  </script>

  </head>
<body>
<div class="sidebar">
  <div class="sidebar-logo">
    <a href="Home.php" class="logo-link"><div class="logo-dot"></div>EcoPlan</a>
    <div class="logo-sub">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="nav-item">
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
    <a href="admin_resources.php" class="nav-item active">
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

<!-- MAIN -->
<div class="main">
    <div class="topbar">
    <div>
      <div class="page-title">Educational</div>
      <div class="page-sub">Learn more on how we can protect our mother earth</div>
    </div>
    </div>

  
  <!-- Content -->
  <div class="content">

    <!-- Do's & Don'ts -->
    <div class="section-header">
      <h2>Climate Do's & Don'ts</h2>
      <div class="section-divider"></div>
    </div>

    <div class="dos-donts-grid">

      <!-- Do's -->
      <div class="topic-card">
        <div class="topic-card-header">
          <div class="topic-card-icon icon-dos">✅</div>
          <h3>Do's</h3>
        </div>
        <div class="topic-card-body">
          <select class="styled-select" onchange="showInfo(this.value, 'dos')">
            <option value="">— Select a topic —</option>
            <?php foreach ($dos as $key => $item): ?>
              <option value="<?php echo $key; ?>"><?php echo $item['title']; ?></option>
            <?php endforeach; ?>
          </select>
          <div id="dos-box" class="info-box">
            <p class="placeholder-text">Select a topic to see details.</p>
          </div>
        </div>
      </div>

      <!-- Don'ts -->
      <div class="topic-card">
        <div class="topic-card-header">
          <div class="topic-card-icon icon-donts">🚫</div>
          <h3>Don'ts</h3>
        </div>
        <div class="topic-card-body">
          <select class="styled-select" onchange="showInfo(this.value, 'donts')">
            <option value="">— Select a topic —</option>
            <?php foreach ($donts as $key => $item): ?>
              <option value="<?php echo $key; ?>"><?php echo $item['title']; ?></option>
            <?php endforeach; ?>
          </select>
          <div id="donts-box" class="info-box">
            <p class="placeholder-text">Select a topic to see details.</p>
          </div>
        </div>
      </div>

    </div>

    <!-- Disaster Tips -->
    <div class="section-header">
      <h2>Disaster Preparedness Tips</h2>
      <div class="section-divider"></div>
    </div>

    <div class="tips-grid">
      <?php foreach ($tips as $i => $tip): ?>
      <div class="tip-card" style="animation-delay:<?= $i * 0.1 ?>s">
        <div class="tip-card-header" style="background:<?= $tip['color'] ?>;border-left:4px solid <?= $tip['border'] ?>;">
          <h3><?php echo $tip['title']; ?></h3>
        </div>
        <div class="tip-card-body">
          <?php foreach ($tip['items'] as $item): ?>
          <div class="tip-item">
            <img src="<?php echo $item['icon']; ?>" alt="icon"/>
            <span><?php echo $item['text']; ?></span>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="tip-card-footer">
          <a href="<?php echo $tip['link']; ?>" target="_blank" class="more-link">
            Learn more →
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</main>
</body>
</html>