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
  body { font-family: 'DM Sans', sans-serif; color: var(--text); background: var(--white); }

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

  /* HERO SECTION */
  .about-hero {
    padding: 120px 0 0;
    background: var(--white);
    overflow: hidden;
  }
  .hero-inner {
    max-width: 1100px; 
    margin: 0 auto;
    padding: 0 48px;
    display: grid; 
    grid-template-columns: 1fr 1fr; 
    gap: 60px; align-items: center;
  }

  .hero-left { padding-bottom: 60px; }

  .about-tag {
    display: inline-flex; 
    align-items: center; 
    gap: 6px;
    font-size: 11px; 
    font-weight: 600; 
    letter-spacing: 0.12em;
    text-transform: uppercase; 
    color: var(--green-mid);
    margin-bottom: 16px;
  }

  .about-tag svg { width: 14px; 
  height: 14px; }

  .hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(34px, 4vw, 52px); 
    font-weight: 700;
    color: var(--text); 
    line-height: 1.15; 
    margin-bottom: 20px;
  }

  .hero-title em { font-style: italic; 
    color: var(--green-mid); }

  .hero-divider { width: 48px; 
  height: 3px; 
  background: var(--green-mid); 
  border-radius: 2px; 
  margin-bottom: 20px; }

  .hero-desc { font-size: 15px; 
  color: var(--text-muted); 
  line-height: 1.8; 
  font-weight: 300; 
  max-width: 480px; }

  .hero-right { position: relative; 
  height: 420px; }

  .hero-img-main {
    width: 100%; 
    height: 100%; 
    object-fit: cover;
    border-radius: 24px 24px 0 0;
  }

  .hero-img-main img { width: 100%; 
  height: 100%; 
  object-fit: cover; 
  border-radius: 24px 24px 0 0; }

  /* WAVE */
  .wave-wrap { background: var(--white); 
  line-height: 0; }
  .wave-wrap svg { display: block; 
  width: 100%; }

  /* PURPOSE SECTION */
  .purpose-section {
    background: var(--green-soft); 
    padding: 64px 0;
  }
  .section-header { text-align: center;
   margin-bottom: 48px; }

  .section-tag {
    display: inline-flex; 
    align-items: center; 
    gap: 6px;
    font-size: 11px; 
    font-weight: 600; 
    letter-spacing: 0.12em;
    text-transform: uppercase; 
    color: var(--green-mid);
    margin-bottom: 12px;
  }

  .section-tag svg { width: 14px; 
  height: 14px; }

  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(26px, 3vw, 36px); 
    font-weight: 700; color: var(--text);
  }

  .purpose-grid {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;
    max-width: 1100px; margin: 0 auto; padding: 0 48px;
  }
  .purpose-card {
    background: var(--white); border-radius: 16px;
    border: 1px solid var(--border); padding: 28px 24px;
    transition: all 0.25s;
  }
  .purpose-card:hover { transform: translateY(-4px); 
  box-shadow: 0 12px 32px rgba(0,0,0,0.08); }

  .p-icon {
    width: 48px;
    height: 48px; 
    border-radius: 12px;
    background: var(--green-pale); 
    display: flex; 
    align-items: center; 
    justify-content: center;
    margin-bottom: 16px;
  }

  .p-title { font-size: 16px; 
   font-weight: 600; 
   color: var(--text); 
   margin-bottom: 10px; }

  .p-desc { font-size: 13px; 
   color: var(--text-muted); 
   line-height: 1.7; }

  .values-list { list-style: none; 
   margin-top: 10px; 
   display: flex; 
   flex-direction: column; 
   gap: 7px; }

  .values-list li { display: flex; 
   align-items: center; 
   gap: 8px; 
   font-size: 13px; 
   color: var(--text-muted); }

  .val-dot { width: 7px; 
   height: 7px; 
   border-radius: 50%; 
   background: var(--green-light); 
   flex-shrink: 0; }

  /* STORY SECTION */
  .story-section { padding: 72px 0;
   background: var(--white); }

  .story-inner {
    max-width: 1100px;
     margin: 0 auto; 
     padding: 0 48px;
    display: grid; 
    grid-template-columns: 1fr 1fr; 
    gap: 56px; 
    align-items: center;
  }

  .story-img {
    border-radius: 20px; 
    overflow: hidden;
    height: 360px; 
    position: relative;
  }

  .story-img img { width: 100%;
   height: 100%; 
   object-fit: cover; }

  .story-img-overlay {
    position: absolute; 
    inset: 0;
    background: linear-gradient(to top, rgba(30,77,43,0.4) 0%, transparent 60%);
    border-radius: 20px;
  }

  .story-right { }
  .story-tag {
    font-size: 11px; 
    font-weight: 600; 
    letter-spacing: 0.12em;
    text-transform: uppercase; 
    color: var(--green-mid); 
    margin-bottom: 14px; 
    display: block;
  }

  .story-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(26px, 2.8vw, 34px); 
    font-weight: 700;
    color: var(--text); 
    line-height: 1.2; 
    margin-bottom: 16px;
  }

  .story-divider { 
   width: 40px; 
  height: 3px; 
  background: var(--green-mid); 
  border-radius: 2px; 
  margin-bottom: 20px; }

  .story-text {
   font-size: 14px; 
  color: var(--text-muted); 
  line-height: 1.85; 
  font-weight: 300; 
  margin-bottom: 14px; }

  .story-highlight { 
    font-size: 14px; color: var(--green-dark); font-weight: 600; }

  /* QUOTE SECTION */
  .quote-section {
    background: linear-gradient(135deg, #2c6e3f 0%, #1e4d2b 100%);
    padding: 64px 48px; 
    text-align: center; 
    position: relative; 
    overflow: hidden;
  }

  .quote-section::before {
    content: '\201C';
    position: absolute; 
    top: -20px; 
    left: 50%; 
    transform: translateX(-50%);
    font-family: 'Playfair Display', serif; 
    font-size: 160px; 
    color: rgba(255,255,255,0.06);
    line-height: 1; 
    pointer-events: none;
  }

  .quote-inner {
   position: relative; 
   z-index: 1;
    max-width: 640px; 
    margin: 0 auto; }

  .quote-mark {
    width: 44px; 
    height: 44px; 
    background: rgba(255,255,255,0.1);
    border-radius: 50%; 
    display: flex; 
    align-items: center; 
    justify-content: center;
    margin: 0 auto 24px;
  }

  .quote-text {
    font-family: 'Playfair Display', serif;
    font-size: clamp(22px, 3vw, 32px); 
    font-style: italic;
    color: var(--white); 
    line-height: 1.4; 
    margin-bottom: 20px;
  }

  .quote-leaf {
    display: flex; 
    justify-content: center; 
    gap: 6px; 
    align-items: center;
  }

  .quote-leaf svg { 
  width: 18px; 
  height: 18px; 
  opacity: 0.6; }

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
    <a href="Resources.php">Resources</a>
    <a href="AboutUs.php" class="active">AboutUs</a>
  </div>
  <div class="nav-btns">
    <!--<a href="#" class="btn-login">Login</a>-->
    <a href="Login.php" class="btn-register">Login</a>
  </div>
</nav>

<!-- HERO -->
<section class="about-hero">
  <div class="hero-inner">
    <div class="hero-left">
      <div class="about-tag">
        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 19.72A1 1 0 004.69 21 9.58 9.58 0 008 20c4-2 6-6 9-8s5-2 5-2-3 2-5 8c0 0 3-4 4-9 0 0-3 0-4-3z"/></svg>
        About EcoPlan
      </div>
      <h1 class="hero-title">Together for a<br><em>Greener Tomorrow</em></h1>
      <div class="hero-divider"></div>
      <p class="hero-desc">EcoPlan is a climate action organizer that helps communities, organizations, and individuals take part in environmental activities. We believe that small actions, when done together, create a big impact on our planet.</p>
    </div>
    <div class="hero-right">
      <div class="hero-img-main">
        <img src="IMAGES/aboutus.jpg" alt="Hands holding a plant"/>
      </div>
    </div>
  </div>
</section>

<!-- PURPOSE SECTION -->
<section class="purpose-section">
  <div class="section-header">
    <div class="section-tag">
      <svg fill="currentColor" viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 19.72A1 1 0 004.69 21 9.58 9.58 0 008 20c4-2 6-6 9-8s5-2 5-2-3 2-5 8c0 0 3-4 4-9 0 0-3 0-4-3z"/></svg>
      Our Purpose
    </div>
    <h2 class="section-title">What Drives Us</h2>
  </div>
  <div class="purpose-grid">
    <!-- Mission -->
    <div class="purpose-card">
      <div class="p-icon">
        <svg width="22" height="22" fill="none" stroke="#2d7a3a" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
      </div>
      <div class="p-title">Our Mission</div>
      <p class="p-desc">To empower communities to take action against climate change through organized activities, education, and collaboration across the Davao del Norte.</p>
    </div>
    <!-- Vision -->
    <div class="purpose-card">
      <div class="p-icon">
        <svg width="22" height="22" fill="none" stroke="#2d7a3a" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      </div>
      <div class="p-title">Our Vision</div>
      <p class="p-desc">A sustainable future where people and nature thrive together in a cleaner, greener, and healthier environment — starting right here in Davao.</p>
    </div>
    <!-- Values -->
    <div class="purpose-card">
      <div class="p-icon">
        <svg width="22" height="22" fill="none" stroke="#2d7a3a" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
      </div>
      <div class="p-title">Our Values</div>
      <ul class="values-list">
        <li><span class="val-dot"></span>Environmental Stewardship</li>
        <li><span class="val-dot"></span>Community Collaboration</li>
        <li><span class="val-dot"></span>Integrity and Transparency</li>
        <li><span class="val-dot"></span>Inclusivity and Respect</li>
      </ul>
    </div>
  </div>
</section>

<!-- STORY SECTION -->
<section class="story-section">
  <div class="story-inner">
    <div class="story-img">
      <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=800&q=80" alt="EcoPlan community"/>
      <div class="story-img-overlay"></div>
    </div>
    <div class="story-right">
      <span class="story-tag">Our Story</span>
      <h2 class="story-title">How EcoPlan Came to Be</h2>
      <div class="story-divider"></div>
      <p class="story-text">EcoPlan was created out of a shared passion for nature and a desire to make a difference. What started as a small group of passionate individuals has grown into a community-driven platform that connects people to meaningful environmental actions.</p>
      <p class="story-text">From tree planting drives in barangays to coastal clean-ups and disaster preparedness drills, EcoPlan brings together schools, local government units, and communities across the Davao Region to act as one.</p>
      <p class="story-highlight">Be part of the change. Be part of EcoPlan.</p>
    </div>
  </div>
</section>

<!-- QUOTE SECTION -->
<section class="quote-section">
    <p class="quote-text">The Earth does not belong to us; we belong to the Earth.</p>
    <div class="quote-leaf">
      <svg fill="rgba(255,255,255,0.5)" viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 19.72A1 1 0 004.69 21 9.58 9.58 0 008 20c4-2 6-6 9-8s5-2 5-2-3 2-5 8c0 0 3-4 4-9 0 0-3 0-4-3z"/></svg>
      <svg fill="rgba(255,255,255,0.3)" viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 19.72A1 1 0 004.69 21 9.58 9.58 0 008 20c4-2 6-6 9-8s5-2 5-2-3 2-5 8c0 0 3-4 4-9 0 0-3 0-4-3z"/></svg>
      <svg fill="rgba(255,255,255,0.5)" viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 19.72A1 1 0 004.69 21 9.58 9.58 0 008 20c4-2 6-6 9-8s5-2 5-2-3 2-5 8c0 0 3-4 4-9 0 0-3 0-4-3z"/></svg>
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