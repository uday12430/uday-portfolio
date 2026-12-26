<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/bootstrap.php';
$projects = require __DIR__ . '/config/projects.php';
require __DIR__ . '/includes/header.php';
?>
<main>
<section class="hero container">
  <div class="row align-items-center g-5">
    <div class="col-lg-7">
      <div class="eyebrow"><span class="eyebrow-line"></span> WEB DEVELOPER · INDIA</div>
      <p class="hero-intro">Hello, I'm</p>
      <h1 class="hero-title">Uday Kumar<span class="gold-dot">.</span></h1>
      <h2 class="hero-subtitle">PHP &amp; Full-Stack Web Developer</h2>
      <p class="hero-description">I build responsive websites and practical web applications using PHP, MySQL and Bootstrap 5 — with a focus on clean interfaces and reliable functionality.</p>
      <div class="d-flex flex-wrap gap-3 mt-4">
        <a class="btn btn-gold" href="<?= e(url('projects.php')) ?>">Explore projects <i class="bi bi-arrow-up-right"></i></a>
        <a class="btn btn-outline-gold" href="<?= e(url('contact.php')) ?>">Let's connect</a>
      </div>
      <div class="hero-meta mt-5">
        <div><strong>PHP</strong><span>Backend</span></div>
        <div><strong>MySQL</strong><span>Database</span></div>
        <div><strong>Bootstrap 5</strong><span>Responsive UI</span></div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="hero-art profile-art">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="profile-photo-wrap">
          <img src="<?= e(url('assets/images/profile.webp')) ?>" alt="Uday Kumar - Web Developer" class="profile-photo">
        </div>
        <div class="hero-art-caption"><span class="gold-pulse"></span> Building useful digital experiences</div>
        <div class="floating-label label-top"><i class="bi bi-code-slash"></i> Clean code</div>
        <div class="floating-label label-bottom"><i class="bi bi-phone"></i> Mobile-first</div>
      </div>
    </div>
  </div>
</section>

<section class="section-block container">
  <div class="section-heading"><div class="eyebrow">01 / SELECTED WORK</div><h2>Projects with <em>purpose.</em></h2><p>A selection of development areas and project concepts. I'll keep adding verified live work here.</p></div>
  <div class="row g-4 mt-2">
    <?php foreach (array_slice($projects, 0, 3) as $project): ?>
    <div class="col-md-6 col-lg-4">
      <article class="project-card h-100">
        <div class="project-art"><i class="<?= e($project['icon']) ?>"></i><span>PROJECT <?= e($project['number']) ?></span></div>
        <div class="project-body"><div class="project-category"><?= e($project['category']) ?></div><h3><?= e($project['title']) ?></h3><p><?= e($project['description']) ?></p><a class="gold-link" href="<?= e(url('projects.php')) ?>">View project details <i class="bi bi-arrow-up-right"></i></a></div>
      </article>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="text-center mt-4"><a class="btn btn-outline-gold" href="<?= e(url('projects.php')) ?>">View all projects</a></div>
</section>

<section class="container section-block">
  <div class="cta-panel">
    <div><div class="eyebrow">HAVE AN IDEA?</div><h2>Let's build something <em>valuable.</em></h2><p class="mb-0">Open to meaningful collaborations, volunteer projects and web development opportunities.</p></div>
    <a class="btn btn-gold flex-shrink-0" href="<?= e(url('contact.php')) ?>">Contact me <i class="bi bi-arrow-up-right"></i></a>
  </div>
</section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>