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
<title>About Us — EcoPlan</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
  :root {
    --green-dark: #1e4d2b;
    --green-mid: #2d7a3a;
    --green-light: #4caf6a;
    --green-pale: #eaf3de;
    --green-soft: #f4f9ef;
    --text: #1a1a1a;
    --text-muted: #555;
    --white: #ffffff;
    --border: rgba(0,0,0,0.08);
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'DM Sans', sans-serif; color: var(--text); background: var(--green-soft); }

  /* NAV */
  nav {
    position: fixed; 
    top: 0; 
    left: 0; 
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
  .logo { display: flex;
   align-items: center;
   gap: 8px;
   text-decoration: none; }

  .logo img { width: 36px;
   height: 36px; 
   object-fit: contain; }
   
  .logo-text { font-family: 'Playfair Display', serif;
   font-size: 20px; 
   color: var(--green-dark); 
   font-weight: 700; }

  .nav-links { display: flex;
   align-items: center;
   gap: 32px; }

  .nav-links a { text-decoration: none;
   font-size: 14px;
   font-weight: 500; 
   color: var(--text); 
   position: relative; 
   padding-bottom: 4px; }

  .nav-links a.active::after { content: ''; 
  position: absolute; 
  bottom: 0; 
  left: 0; 
  right: 0; 
  height: 2px; 
  background: var(--green-mid); 
  border-radius: 2px; }

  .nav-links a:hover { color: var(--green-mid); }

  .nav-btns { display: flex; 
  gap: 10px; }

  .btn-login { padding: 8px 20px;
   border-radius: 8px; 
   font-size: 14px; 
   font-weight: 500; 
   border: 1.5px solid var(--green-mid); 
   color: var(--green-mid); 
   background: transparent; 
   cursor: pointer; 
   text-decoration: none; 
   transition: all 0.2s; }

  .btn-login:hover { background: 
  var(--green-pale); }

  .btn-register { padding: 8px 20px; 
  border-radius: 8px; 
  font-size: 14px; 
  font-weight: 500; 
  border: none; 
  color: var(--white); 
  background: #1a6fa8; 
  cursor: pointer; 
  text-decoration: none; 
  transition: all 0.2s; }

  .btn-register:hover { background: #135080; }

/* ── MAIN ── */
    .main {
      margin-left: 90px;
      margin-right: 90px;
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
      background: #ffffff;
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
      border: 1px solid white;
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



  /* FOOTER */
  footer { background: #111d14; padding: 48px 48px 28px; }
  .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr; gap: 40px; max-width: 1100px; margin: 0 auto 36px; }
  .footer-logo { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--white); margin-bottom: 10px; }
  .footer-desc { font-size: 13px; color: rgba(255,255,255,0.5); line-height: 1.7; }
  .footer-col h4 { font-size: 13px; font-weight: 600; color: var(--white); margin-bottom: 14px; letter-spacing: 0.04em; }
  .footer-col p, .footer-col a { font-size: 13px; color: rgba(255,255,255,0.5); display: block; margin-bottom: 8px; text-decoration: none; transition: color 0.2s; }
  .footer-col a:hover { color: #7ed47e; }
  .social-row { display: flex; gap: 10px; margin-top: 8px; }
  .social-btn { width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; text-decoration: none; }
  .social-btn:hover { background: var(--green-mid); border-color: var(--green-mid); }
  .footer-bottom { max-width: 1100px; margin: 0 auto; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: space-between; font-size: 12px; color: rgba(255,255,255,0.3); }

  /* ANIMATIONS */
  @keyframes fadeUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
  .hero-left { animation: fadeUp 0.6s ease both; }
  .hero-right { animation: fadeUp 0.6s 0.15s ease both; }
  .purpose-card:nth-child(1) { animation: fadeUp 0.5s 0.1s ease both; }
  .purpose-card:nth-child(2) { animation: fadeUp 0.5s 0.2s ease both; }
  .purpose-card:nth-child(3) { animation: fadeUp 0.5s 0.3s ease both; }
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

<!-- NAV -->
<nav>
  <a class="logo" href="Home.php">
    <img src="IMAGES/Home.png" alt="EcoPlan Logo" style="width:40px; height:40px; object-fit:contain;"/>
    <span class="logo-text">EcoPlan</span>
  </a>
  <div class="nav-links">
    <a href="Home.php" >Home</a>
    <a href="activities.php">Activities</a>
    <a href="#" class="active">Resources</a>
    <a href="AboutUs.php" >AboutUs</a>
  </div>
  <div class="nav-btns">
    <!--<a href="#" class="btn-login">Login</a>-->
    <a href="Login.php" class="btn-register">Login</a>
  </div>
</nav>
<br><br><br><br>
<!-- MAIN -->
<main class="main">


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
        <a href="#" class="social-btn"><svg width="14" height="14" fill="#fff" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
        <a href="#" class="social-btn"><svg width="14" height="14" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53A4.48 4.48 0 0 0 22.43.36a9 9 0 0 1-2.88 1.1A4.52 4.52 0 0 0 11.07 8a12.82 12.82 0 0 1-9.3-4.71 4.52 4.52 0 0 0 1.4 6.03A4.48 4.48 0 0 1 1 8.87v.06a4.51 4.51 0 0 0 3.62 4.42 4.54 4.54 0 0 1-2.04.08 4.52 4.52 0 0 0 4.22 3.13A9.05 9.05 0 0 1 1 19.54a12.77 12.77 0 0 0 6.92 2"/></svg></a>
        <a href="#" class="social-btn"><svg width="14" height="14" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg></a>
        <a href="#" class="social-btn"><svg width="14" height="14" fill="#fff" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 0 0 1.46 6.42 29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.95 1.95C5.12 20 12 20 12 20s6.88 0 8.59-.47a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="#111d14"/></svg></a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 202 EcoPlan. All rights reserved.</span>
    <span>Built for Davao del Norte Communities</span>
  </div>
</footer>

</body>
</html>