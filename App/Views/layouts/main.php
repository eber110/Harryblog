<?php

/** @var mixed $content */

use Base\Module\Session;

$flashSuccess = Session::getFlash("success");
$flashError = Session::getFlash("error");
$flashWarning = Session::getFlash("warning");
?>
<a href="#main-content" class="np-skip-link"><?= e(__("blog.nav.skip_to_content")) ?></a>

<?php _template("Global.header", [
  "categories" => $categories ?? [],
  "activeNav"  => $activeNav ?? "",
]); ?>

<main
  id="main-content"
  class="container np-main pt36 pb56 page-transition pt-ink pt-origin-center pt-mobile-lite"
  data-pt-duration-in="1650"
  data-pt-duration-out="1100"
  data-pt-overlay="true"
  data-pt-exclude="/redaccion,/es/redaccion,/en/redaccion,/admin"
>
  <?php if (!empty($flashSuccess)): ?>
    <div class="np-alert np-alert-success mb28 p18 br4" role="status">
      <?= svg("check", "x20") ?>
      <span><?= e((string)$flashSuccess) ?></span>
    </div>
  <?php endif; ?>

  <?php if (!empty($flashError)): ?>
    <div class="np-alert np-alert-danger mb28 p18 br4" role="alert">
      <?= svg("triangle-exclamation-fill", "x20") ?>
      <span><?= e((string)$flashError) ?></span>
    </div>
  <?php endif; ?>

  <?php if (!empty($flashWarning)): ?>
    <div class="np-alert np-alert-warning mb28 p18 br4" role="status">
      <?= svg("info", "x20") ?>
      <span><?= e((string)$flashWarning) ?></span>
    </div>
  <?php endif; ?>

  <?= $content ?>
</main>

<?php _template("Global.footer", [
  "categories" => $categories ?? [],
]); ?>
