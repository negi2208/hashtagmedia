<?php
if (!defined('APP_ROOT')) require __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$page = ['title' => 'Page not found | ' . config('site_name'), 'description' => 'The page you were looking for could not be found.', 'body_class' => 'hub', 'styles' => ['css/hub.css']];
require __DIR__ . '/includes/header.php';
?>
<section class="notfound">
  <div class="container">
    <div class="big grad-text">404</div>
    <h1 style="font-size:clamp(1.6rem,3vw,2.4rem)">This page took a wrong turn</h1>
    <p class="lead" style="margin:0 auto 28px;max-width:520px">The page you’re looking for doesn’t exist or has moved. Try one of these instead.</p>
    <div class="btn-row" style="justify-content:center">
      <a class="btn btn-primary" href="<?= e(page_url()) ?>">Go to homepage</a>
      <a class="btn btn-ghost" href="<?= e(page_url('services')) ?>">Browse services</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
