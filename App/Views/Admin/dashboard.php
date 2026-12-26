<?php
/**
 * Panel principal de la Sala de Redacción (Admin Dashboard).
 */
$user = $user ?? [];
$messages = $messages ?? [];
$subscribers = $subscribers ?? [];
$mailDriver = (string)($mailDriver ?? "log");
$testEmail = (string)($testEmail ?? AUTHOR_EMAIL);
?>
<section class="text-protected" aria-labelledby="newsroom-heading">
  <?php _part("Admin.Partes.barraRedaccion", [
    "activeAdmin" => "dashboard",
    "kicker"      => (string)($user["name"] ?? AUTHOR_NAME) . " · " . (string)($user["email"] ?? AUTHOR_EMAIL),
    "heading"     => __("blog.admin.dashboard_title"),
    "subtitle"    => __("blog.admin.dashboard_sub"),
  ]); ?>

  <?php _component("Admin.ResumenEditorial"); ?>

  <div class="np-side-box np-side-box-tinted p24 br4 mt28 mb28 flex flex-row flex-column-sml center-between gap20">
    <div>
      <h2 class="np-icon-heading np-side-h2 flex flex-row center-start gap10">
        <?= svg("email", "x20 color2") ?>
        <span><?= e(__("blog.admin.mail_test_title")) ?></span>
      </h2>
      <p class="text-size-sm text-muted mt8">
        <?= e(__("blog.admin.mail_test_desc", ["email" => $testEmail, "driver" => strtoupper($mailDriver)])) ?>
      </p>
    </div>
    <form action="<?= eUrl(langUrl("/redaccion/correo-prueba")) ?>" method="POST">
      <?= csrf_field() ?>
      <button type="submit" class="np-btn-primary flex flex-row center-center gap8 text-size-sm">
        <?= svg("send-plane", "x16") ?>
        <span><?= e(__("blog.admin.mail_test_btn")) ?></span>
      </button>
    </form>
  </div>

  <div class="np-admin-2col gap28 mt28">
    <section class="np-side-box p24 br4" aria-labelledby="recent-messages-heading">
      <h2 id="recent-messages-heading" class="np-side-heading np-side-h2 pb12 mb18">
        <?= e(__("blog.admin.recent_messages")) ?>
      </h2>
      <?php if (!empty($messages)): ?>
        <ul class="flex flex-column gap16">
          <?php foreach ($messages as $m): ?>
            <li class="np-ranked-item pb14">
              <div class="flex flex-row center-between gap10 text-size-sm">
                <strong class="bold500"><?= e((string)$m["name"]) ?></strong>
                <span class="text-muted tabular-nums"><?= e(date("d/m/Y H:i", strtotime((string)$m["created_at"]))) ?></span>
              </div>
              <div class="text-size-base bold500 mt6"><?= e((string)$m["subject"]) ?></div>
              <p class="text-size-sm text-muted mt6 line-clamp-2"><?= e((string)$m["message"]) ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="text-size-sm text-muted"><?= e(__("blog.admin.empty_messages")) ?></p>
      <?php endif; ?>
    </section>

    <section class="np-side-box p24 br4" aria-labelledby="recent-subs-heading">
      <h2 id="recent-subs-heading" class="np-side-heading np-side-h2 pb12 mb18">
        <?= e(__("blog.admin.recent_subs")) ?>
      </h2>
      <?php if (!empty($subscribers)): ?>
        <ul class="flex flex-column gap14">
          <?php foreach ($subscribers as $s): ?>
            <li class="np-ranked-item flex flex-row center-between gap12 pb14 text-size-sm">
              <div>
                <div class="bold500 text-size-base"><?= e((string)($s["name"] ?: $s["email"])) ?></div>
                <div class="text-size-sm text-muted"><?= e((string)$s["email"]) ?></div>
              </div>
              <span class="text-size-sm text-muted tabular-nums"><?= e(date("d/m/Y", strtotime((string)$s["created_at"]))) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="text-size-sm text-muted"><?= e(__("blog.admin.empty_subs")) ?></p>
      <?php endif; ?>
    </section>
  </div>
</section>
