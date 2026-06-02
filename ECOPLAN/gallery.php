<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';

// Fetch approved photos with event details
$sql = "
    SELECT p.id, p.file_path, p.caption, p.uploaded_at,
           e.title AS event_title, ec.name AS category_name,
           ec.color_hex, b.barangay_name, u.full_name AS uploaded_by
    FROM photos p
    JOIN events e           ON p.event_id    = e.id
    JOIN event_categories ec ON e.category_id = ec.id
    JOIN barangays b         ON e.barangay_id = b.id
    JOIN users u             ON p.uploaded_by = u.id
    WHERE p.is_approved = 1
    ORDER BY p.uploaded_at DESC
";
$result = $conn->query($sql);
$photos = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Filter by category
$filter     = $_GET['type'] ?? 'all';
$categories = getAllCategories($conn);
if ($filter !== 'all') {
    $photos = array_filter($photos, fn($p) => strtolower(str_replace(' ','-',$p['category_name'])) === $filter);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Gallery — EcoPlan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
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

/* HERO */
.page-hero{background:linear-gradient(135deg,#2c6e3f 0%,#1e4d2b 100%);padding:90px 0 48px;position:relative;overflow:hidden;}
.page-hero::before{content:'';position:absolute;inset:0;background:url('https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=1400&q=60') center/cover;opacity:.15;}
.hero-tag{font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:#8ed4a0;}
.hero-title{font-family:'Playfair Display',serif;font-size:clamp(26px,4vw,42px);font-weight:700;color:#fff;}
.hero-sub{font-size:14px;color:rgba(255,255,255,.7);max-width:480px;}
/* FILTERS */
.filters-wrap{background:#fff;border-bottom:1px solid rgba(0,0,0,.07);padding:14px 0;position:sticky;top:56px;z-index:90;}
.filter-tab{padding:7px 16px;border-radius:20px;font-size:13px;font-weight:500;border:1.5px solid rgba(0,0,0,.09);background:#fff;color:#666;cursor:pointer;text-decoration:none;transition:all .2s;display:inline-block;}
.filter-tab:hover,.filter-tab.active{background:#eaf3de;border-color:#2d7a3a;color:#1e4d2b;}
/* GRID */
.photo-grid{columns:3;gap:16px;column-fill:balance;}
.photo-item{break-inside:avoid;margin-bottom:16px;border-radius:14px;overflow:hidden;position:relative;cursor:pointer;background:#eaf3de;}
.photo-item img{width:100%;display:block;transition:transform .3s;}
.photo-item:hover img{transform:scale(1.03);}
.photo-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.7) 0%,transparent 60%);opacity:0;transition:opacity .3s;display:flex;flex-direction:column;justify-content:flex-end;padding:16px;}
.photo-item:hover .photo-overlay{opacity:1;}
.photo-event{font-size:13px;font-weight:600;color:#fff;margin-bottom:4px;}
.photo-meta{font-size:11px;color:rgba(255,255,255,.8);}
.photo-cat{display:inline-block;font-size:10px;font-weight:700;text-transform:uppercase;padding:2px 8px;border-radius:20px;margin-bottom:6px;}
/* LIGHTBOX */
.lightbox{display:none;position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:999;align-items:center;justify-content:center;}
.lightbox.show{display:flex;}
.lightbox-inner{position:relative;max-width:800px;width:90%;max-height:90vh;}
.lightbox-img{width:100%;max-height:70vh;object-fit:contain;border-radius:12px;}
.lightbox-info{background:rgba(255,255,255,.08);backdrop-filter:blur(10px);border-radius:12px;padding:16px;margin-top:12px;}
.lightbox-title{font-size:15px;font-weight:600;color:#fff;margin-bottom:4px;}
.lightbox-meta{font-size:12px;color:rgba(255,255,255,.6);}
.lightbox-close{position:absolute;top:-40px;right:0;background:none;border:none;color:#fff;font-size:24px;cursor:pointer;opacity:.7;}
.lightbox-close:hover{opacity:1;}
/* EMPTY */
.empty-state{text-align:center;padding:60px 20px;}
.empty-icon{width:64px;height:64px;background:#eaf3de;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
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

@media(max-width:768px){.photo-grid{columns:2;}.page-hero{padding:80px 0 32px;}}
@media(max-width:480px){.photo-grid{columns:1;}}
</style>
</head>
<body>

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
<section class="page-hero">
  <div class="container position-relative" style="z-index:1;">
    <p class="hero-tag mb-2">📸 Photo Documentation</p>
    <h1 class="hero-title mb-3">EcoPlan Gallery</h1>
    <p class="hero-sub mb-0">Photos from climate action activities across Davao del Norte — proof of our community's commitment.</p>
  </div>
</section>

<!-- FILTERS -->
<div class="filters-wrap">
  <div class="container">
    <div class="d-flex gap-2 flex-wrap">
      <a href="Gallery.php" class="filter-tab <?= $filter==='all'?'active':'' ?>">All Photos</a>
      <?php foreach($categories as $cat): ?>
      <a href="Gallery.php?type=<?= strtolower(str_replace(' ','-',$cat['name'])) ?>"
         class="filter-tab <?= $filter===strtolower(str_replace(' ','-',$cat['name']))?'active':'' ?>">
        <?= htmlspecialchars($cat['name']) ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- GALLERY -->
<div class="container py-5">
  <p class="text-muted mb-4" style="font-size:14px;">
    <strong><?= count($photos) ?></strong> photo<?= count($photos)!==1?'s':'' ?> from climate activities in Davao del Norte
  </p>

  <?php if(empty($photos)): ?>
  <div class="empty-state">
    <div class="empty-icon">
      <svg width="28" height="28" fill="none" stroke="#2d7a3a" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
    </div>
    <h5 class="mb-2">No photos yet</h5>
    <p class="text-muted" style="font-size:13px;">Photos from completed activities will appear here once approved.</p>
  </div>
  <?php else: ?>
  <div class="photo-grid">
    <?php foreach($photos as $p): ?>
    <div class="photo-item" onclick="openLightbox('<?= htmlspecialchars($p['file_path']) ?>','<?= addslashes($p['event_title']) ?>','<?= addslashes($p['barangay_name']) ?>','<?= addslashes($p['uploaded_by']) ?>','<?= addslashes($p['caption'] ?? '') ?>')">
      <img src="<?= htmlspecialchars($p['file_path']) ?>" alt="<?= htmlspecialchars($p['event_title']) ?>" loading="lazy"/>
      <div class="photo-overlay">
        <div class="photo-event"><?= htmlspecialchars($p['event_title']) ?></div>
        <div class="photo-meta">📍 <?= htmlspecialchars($p['barangay_name']) ?> · by <?= htmlspecialchars($p['uploaded_by']) ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
  <div class="lightbox-inner">
    <button class="lightbox-close" onclick="closeLightbox()">✕</button>
    <img class="lightbox-img" id="lb-img" src="" alt=""/>
    <div class="lightbox-info">
      <div class="lightbox-title" id="lb-title"></div>
      <div class="lightbox-meta" id="lb-meta"></div>
      <div class="lightbox-meta" id="lb-caption" style="margin-top:4px;font-style:italic;"></div>
    </div>
  </div>
</div>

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


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openLightbox(src, title, loc, uploader, caption) {
  document.getElementById('lb-img').src       = src;
  document.getElementById('lb-title').textContent = title;
  document.getElementById('lb-meta').textContent  = '📍 ' + loc + ' · Uploaded by ' + uploader;
  document.getElementById('lb-caption').textContent = caption || '';
  document.getElementById('lightbox').classList.add('show');
  document.body.style.overflow = 'hidden';
}
function closeLightbox(e) {
  if (e && e.target !== document.getElementById('lightbox') && !e.target.classList.contains('lightbox-close')) return;
  document.getElementById('lightbox').classList.remove('show');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox({target:document.getElementById('lightbox')}); });
</script>
</body>
</html>