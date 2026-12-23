<?php
require_once __DIR__ . '/config/database.php';
$news = $pdo->query("SELECT id,title,excerpt,image,created_at FROM posts WHERE status='published' ORDER BY created_at DESC LIMIT 3")->fetchAll();
$announcements = $pdo->query("SELECT title,body,created_at FROM announcements ORDER BY created_at DESC LIMIT 3")->fetchAll();
$pageTitle = 'SMK EXCELLENT 1 TANGERANG | Website Resmi';
require __DIR__ . '/includes/header.php';
?>
<header class="topbar">
  <div class="container nav-wrap">
    <a class="brand" href="index.php"><img src="assets/images/logo.webp" alt="Logo sekolah"><span><b>SMK EXCELLENT 1</b><small>TANGERANG</small></span></a>
    <button class="menu-toggle" aria-label="Buka menu" aria-expanded="false">☰</button>
    <nav class="nav-menu">
      <a href="index.php">Beranda</a><a href="#profil">Profil</a><a href="#akademik">Akademik</a>
      <a href="#berita">Berita</a><a href="#pengumuman">Pengumuman</a><a href="#kontak">Kontak</a>
    </nav>
  </div>
</header>
<main>
<section class="hero">
  <div class="hero-shade"></div>
  <div class="container hero-content">
    <span class="eyebrow">SELAMAT DATANG DI WEBSITE RESMI</span>
    <h1>SMK EXCELLENT 1 <span>TANGERANG</span></h1>
    <p>Mengenal sekolah, kegiatan, informasi akademik, dan berbagai kabar terbaru dari SMK EXCELLENT 1 TANGERANG.</p>
    <a class="btn" href="#profil">Jelajahi Sekolah</a>
  </div>
</section>
<section class="section container" id="profil">
  <div class="section-heading"><span class="eyebrow blue">PROFIL SEKOLAH</span><h2>Selamat Datang di Excellent School</h2></div>
  <p class="lead">Website resmi SMK EXCELLENT 1 TANGERANG menjadi pusat informasi sekolah bagi siswa, orang tua, alumni, dan masyarakat.</p>
</section>
<section class="stats-band"><div class="container stats-grid">
  <div><strong>SMK</strong><span>Pendidikan Kejuruan</span></div>
  <div><strong>EXSA</strong><span>Excellent School</span></div>
  <div><strong>TANGERANG</strong><span>Lokasi Sekolah</span></div>
</div></section>
<section class="section container" id="akademik">
  <div class="section-heading"><span class="eyebrow blue">INFORMASI SEKOLAH</span><h2>Jelajahi Sekolah Kami</h2></div>
  <div class="feature-grid">
    <article class="feature-card"><div class="feature-icon">⌂</div><h3>Profil Sekolah</h3><p>Informasi dan identitas SMK EXCELLENT 1 TANGERANG.</p></article>
    <article class="feature-card"><div class="feature-icon">▤</div><h3>Akademik</h3><p>Informasi pembelajaran dan kegiatan akademik sekolah.</p></article>
    <article class="feature-card"><div class="feature-icon">☆</div><h3>Kesiswaan</h3><p>Aktivitas, organisasi, dan pengembangan potensi siswa.</p></article>
  </div>
</section>
<section class="section soft" id="berita"><div class="container">
  <div class="section-heading"><span class="eyebrow blue">KABAR TERBARU</span><h2>Berita Sekolah</h2></div>
  <div class="news-grid">
  <?php if ($news): foreach ($news as $item): ?>
    <article class="news-card">
      <?php if (!empty($item['image'])): ?><img src="uploads/<?= h($item['image']) ?>" alt=""><?php else: ?><div class="news-placeholder">EXSA</div><?php endif; ?>
      <div class="news-body"><small><?= date('d M Y', strtotime($item['created_at'])) ?></small><h3><?= h($item['title']) ?></h3><p><?= h($item['excerpt']) ?></p></div>
    </article>
  <?php endforeach; else: ?><p class="empty-state">Berita sekolah akan ditampilkan di sini setelah diterbitkan oleh admin.</p><?php endif; ?>
  </div>
</div></section>
<section class="section container" id="pengumuman">
  <div class="section-heading"><span class="eyebrow blue">INFORMASI PENTING</span><h2>Pengumuman</h2></div>
  <div class="announcement-list">
  <?php if ($announcements): foreach ($announcements as $a): ?>
    <article><span class="announcement-dot"></span><div><h3><?= h($a['title']) ?></h3><p><?= nl2br(h($a['body'])) ?></p><small><?= date('d M Y', strtotime($a['created_at'])) ?></small></div></article>
  <?php endforeach; else: ?><p class="empty-state">Belum ada pengumuman terbaru.</p><?php endif; ?>
  </div>
</section>
<section class="contact-cta" id="kontak"><div class="container"><h2>Terhubung dengan SMK EXCELLENT 1 TANGERANG</h2><p>Informasi kontak sekolah dapat ditambahkan melalui pengaturan website.</p></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
