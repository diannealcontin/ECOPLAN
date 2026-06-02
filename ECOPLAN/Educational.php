<?php
session_start();
require_once 'connection.php';
$notif_count = 0;

date_default_timezone_set('Asia/Manila');
$displayDate = date("l, F j, Y");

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
    :root{--forest:#1a3a2a;--moss:#2d5a3d;--leaf:#4a8c5c;--sage:#7ab893;--mist:#b8d9c4;--cream:#f5f0e8;--sand:#e8dfc8;--earth:#8b6e4e;--sky:#5b9bbf;--sun:#e8a838;--alert:#d94f3d;--text:#1a2e22;--subtle:#5a7a65;--fs-xs:13px;--fs-sm:14px;--fs-base:15px;--fs-md:18px;--fs-lg:22px;--fs-xl:28px;--fs-hero:32px;}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;font-size:var(--fs-base);background:var(--cream);color:var(--text);min-height:100vh;display:flex;}

main {
  margin-left: 240px;
  padding: 24px;
}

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

.logout-link {
  color: var(--mist);
  text-decoration: none;
  font-size: 11px;
  transition: all .2s;
}
.logout-link:hover {
  color: #fff;
  text-decoration: underline;
}


    
    /* ── MAIN ── */
    .main {
      margin-left: 260px;
      flex: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* ── TOPBAR ── */
    .topbar {
      background: rgba(245,240,232,0.92);
      backdrop-filter: blur(10px);
      padding: 18px 36px;
      display: flex; align-items: center; gap: 16px;
      border-bottom: 1px solid var(--sand);
      position: sticky; top: 0; z-index: 50;
    }

    .topbar-title {
      font-family: 'Playfair Display', serif;
      font-size: var(--fs-lg);
      color: var(--forest);
    }

    .topbar-sub { font-size: var(--fs-sm); color: var(--subtle); margin-top: 2px; }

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

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo-area">
    <div class="logo-icon">
      <img src="IMAGES/Home.png" alt="EcoPlan"/>
    </div>
    <div class="logo-text">EcoPlan</div>
  </div>
  <nav class="nav">
  <a class="nav-item" href="user_dashboard.php">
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

  <a class="nav-item active" href="Educational.php">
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
    <?php if($notif_count > 0): ?>
    <div class="notif-badge"><?= $notif_count ?></div>
    <?php endif; ?>
  </div>
</aside>

<!-- MAIN -->
<main class="main">

  <!-- Topbar -->
  <header class="topbar">
    <div>
      <div class="topbar-title">Education</div>
      <div class="topbar-sub"><?php echo $displayDate; ?> · Davao del Norte</div>
    </div>
  </header><hr><br>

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