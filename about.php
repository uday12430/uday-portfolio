<?php
$pageTitle = 'About';
require_once __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/header.php';
?>
<main class="container inner-page">
  <div class="page-heading"><div class="eyebrow">02 / ABOUT ME</div><h1>Curious mind.<br><em>Practical builder.</em></h1><p>I enjoy creating useful digital experiences and learning through real projects.</p></div>
  <div class="row g-4 mt-3">
    <div class="col-lg-7"><section class="info-panel h-100"><h2>A little about me</h2><p>I'm Uday Kumar, a web developer focused on PHP, MySQL and Bootstrap 5. I work on responsive websites and database-driven applications, and I'm interested in collaborating with organizations that need practical web solutions.</p><p>This portfolio is a work in progress. I'll add verified project details, screenshots and live links as projects are ready to share.</p></section></div>
    <div class="col-lg-5"><section class="info-panel h-100"><h2>What I value</h2><ul class="value-list"><li><i class="bi bi-check-circle"></i> Clear, maintainable code</li><li><i class="bi bi-check-circle"></i> Mobile-first interfaces</li><li><i class="bi bi-check-circle"></i> Useful, reliable features</li><li><i class="bi bi-check-circle"></i> Continuous learning</li></ul></section></div>
  </div>
  <div class="page-heading mt-5"><div class="eyebrow">MY TOOLKIT</div><h2>Technologies I <em>use.</em></h2></div>
  <div class="row g-3 mt-2">
    <?php foreach (['PHP'=>'Backend development','MySQL'=>'Relational databases','Bootstrap 5'=>'Responsive interfaces','HTML5 & CSS3'=>'Web structure and styling','JavaScript'=>'Frontend interactions','Git & GitHub'=>'Version control'] as $skill=>$description): ?>
    <div class="col-sm-6 col-lg-4"><div class="skill-item"><i class="bi bi-code-square"></i><div><strong><?= e($skill) ?></strong><small><?= e($description) ?></small></div></div></div>
    <?php endforeach; ?>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>