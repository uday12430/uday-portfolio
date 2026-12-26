<?php
$pageTitle = 'Projects';
require_once __DIR__ . '/includes/bootstrap.php';
$projects = require __DIR__ . '/config/projects.php';
require __DIR__ . '/includes/header.php';
?>
<main class="container inner-page">
  <div class="page-heading"><div class="eyebrow">03 / PORTFOLIO</div><h1>Selected <em>projects.</em></h1><p>These are starter project descriptions. Replace them with accurate information and approved screenshots before sharing publicly.</p></div>
  <div class="row g-4 mt-3">
    <?php foreach ($projects as $project): ?>
    <div class="col-md-6"><article class="project-card h-100"><div class="project-art project-art-large"><i class="<?= e($project['icon']) ?>"></i><span>PROJECT <?= e($project['number']) ?></span></div><div class="project-body"><div class="project-category"><?= e($project['category']) ?></div><h2><?= e($project['title']) ?></h2><p><?= e($project['description']) ?></p><div class="d-flex flex-wrap gap-2 mb-3"><?php foreach ($project['stack'] as $tag): ?><span class="tech-tag"><?= e($tag) ?></span><?php endforeach; ?></div><small class="project-status"><?= e($project['status']) ?></small><?php if ($project['link'] !== ''): ?><div class="mt-3"><a class="gold-link" href="<?= e($project['link']) ?>" target="_blank" rel="noopener">Open project <i class="bi bi-arrow-up-right"></i></a></div><?php endif; ?></div></article></div>
    <?php endforeach; ?>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>