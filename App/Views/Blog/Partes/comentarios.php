<?php

use Base\Module\Security\FormGuard;
use Base\Module\Session;

/**
 * Debate de lectores y formulario seguro de comentarios (FormUiModule + CSRF + FormGuard).
 */
$article = $article ?? [];
$comments = $comments ?? [];
$formErrors = $formErrors ?? [];
?>
<section id="debate-lectores" class="np-comments-section mt40 pt28 text-protected" aria-labelledby="comments-heading">
  <div class="np-double-rule mb24" aria-hidden="true"></div>

  <div class="flex flex-row wrap center-between gap12 mb24">
    <h2 id="comments-heading" class="np-icon-heading np-comments-h2 flex flex-row center-start gap10">
      <?= svg("comment", "x20 color2") ?>
      <span><?= e(__("blog.comments.heading")) ?></span>
    </h2>
    <span class="text-size-sm text-muted tabular-nums"><?= e(__n("blog.comments.count", count($comments))) ?></span>
  </div>

  <?php if (!empty($comments)): ?>
    <div class="flex flex-column gap18 mb32">
      <?php foreach ($comments as $c): ?>
        <article class="np-comment-card p20 br4">
          <div class="flex flex-row center-between gap10 mb10 text-size-sm">
            <strong class="bold500"><?= e((string)$c["author_name"]) ?></strong>
            <time class="text-muted tabular-nums" datetime="<?= e((string)$c["created_at"]) ?>">
              <?= e(date("d/m/Y H:i", strtotime((string)$c["created_at"]))) ?>
            </time>
          </div>
          <p class="text-size-base line-h15 np-preline"><?= e((string)$c["content"]) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="text-size-base text-muted mb28"><?= e(__("blog.comments.empty")) ?></p>
  <?php endif; ?>

  <div class="np-side-box p28 br4">
    <h3 class="np-card-title mb18"><?= e(__("blog.comments.form_title")) ?></h3>

    <form action="<?= eUrl(langUrl("/articulo/" . (string)($article["slug"] ?? "") . "/comentar")) ?>" method="POST" class="flex flex-column gap18">
      <?= csrf_field() ?>
      <?= FormGuard::fields("article_comment") ?>

      <div class="np-form-row-2 gap18">
        <?= uiInput("textInput", [
          "name"          => "author_name",
          "label"         => __("blog.comments.name_label"),
          "placeholder"   => __("blog.comments.name_ph"),
          "value"         => (string)Session::old("author_name", ""),
          "required"      => true,
          "wrapContainer" => false,
        ]) ?>
        <?= uiInput("textInput", [
          "inputType"     => "email",
          "name"          => "author_email",
          "label"         => __("blog.comments.email_label"),
          "placeholder"   => __("blog.comments.email_ph"),
          "value"         => (string)Session::old("author_email", ""),
          "required"      => true,
          "wrapContainer" => false,
        ]) ?>
      </div>

      <?= uiInput("textLimiter", [
        "name"          => "content",
        "label"         => __("blog.comments.content_label"),
        "placeholder"   => __("blog.comments.content_ph"),
        "value"         => (string)Session::old("content", ""),
        "limit"         => 1200,
        "rows"          => 4,
        "required"      => true,
        "wrapContainer" => false,
      ]) ?>

      <?php if (!empty($formErrors) && is_array($formErrors)): ?>
        <ul class="np-field-errors text-size-sm" role="alert">
          <?php foreach ($formErrors as $errList): ?>
            <?php foreach ((array)$errList as $errMsg): ?>
              <li><?= e((string)$errMsg) ?></li>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <div>
        <?= uiInput("submitButton", [
          "text"          => __("blog.comments.submit"),
          "loadingText"   => __("blog.comments.loading"),
          "variant"       => "primary",
          "wrapContainer" => false,
        ]) ?>
      </div>
    </form>
  </div>
</section>
