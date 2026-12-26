<?php
$pageTitle = 'Contact';
require_once __DIR__ . '/includes/bootstrap.php';
$success = $error = $name = $email = $subject = $message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        $error = 'Your session expired. Refresh the page and try again.';
    } elseif ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
        $error = 'Please complete all fields and enter a valid email address.';
    } else {
        try {
            $pdo = require __DIR__ . '/config/database.php';
            $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $subject, $message]);
            $success = 'Thank you! Your message has been received.';
            $name = $email = $subject = $message = '';
        } catch (Throwable $exception) {
            error_log($exception->getMessage());
            $error = 'The message could not be saved. Please check the database setup.';
        }
    }
}
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
require __DIR__ . '/includes/header.php';
?>
<main class="container inner-page">
  <div class="page-heading"><div class="eyebrow">04 / CONTACT</div><h1>Have an idea?<br><em>Let's talk.</em></h1><p>Tell me about your website, application or volunteer project.</p></div>
  <div class="row g-4 mt-3">
    <div class="col-lg-5"><section class="info-panel h-100"><h2>Get in touch</h2><p>For collaborations, volunteer opportunities and web development discussions.</p><div class="contact-line"><i class="bi bi-github"></i><div><small>GitHub</small><a href="https://github.com/uday12430" target="_blank" rel="noopener">github.com/uday12430</a></div></div><div class="contact-line"><i class="bi bi-linkedin"></i><div><small>LinkedIn</small><a href="https://www.linkedin.com/" target="_blank" rel="noopener">Add your LinkedIn profile URL</a></div></div><p class="form-note mt-4">Update the LinkedIn link and add a public contact email when ready.</p></section></div>
    <div class="col-lg-7"><section class="info-panel">
      <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <form method="post" action="<?= e(url('contact.php')) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label" for="name">Your name</label><input class="form-control" id="name" name="name" maxlength="100" required value="<?= e($name) ?>"></div>
          <div class="col-md-6"><label class="form-label" for="email">Email address</label><input class="form-control" type="email" id="email" name="email" maxlength="190" required value="<?= e($email) ?>"></div>
          <div class="col-12"><label class="form-label" for="subject">Subject</label><input class="form-control" id="subject" name="subject" maxlength="180" required value="<?= e($subject) ?>"></div>
          <div class="col-12"><label class="form-label" for="message">Message</label><textarea class="form-control" id="message" name="message" rows="5" maxlength="5000" required><?= e($message) ?></textarea></div>
          <div class="col-12"><button class="btn btn-gold" type="submit">Send message <i class="bi bi-arrow-up-right"></i></button></div>
        </div>
      </form>
    </section></div>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>