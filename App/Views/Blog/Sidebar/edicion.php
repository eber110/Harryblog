<?php

use Base\Module\Security\FormGuard;

/**
 * Plantilla del componente autocontenido Blog.SidebarEdicion.
 */
$mostRead = $mostRead ?? [];
$categories = $categories ?? [];
$showNewsletter = (bool)($showNewsletter ?? true);
?>
<div class="flex flex-column gap28 text-protected">
  <section class="np-side-box p24 br4" aria-labelledby="most-read-heading">
    <h2 id="most-read-heading" class="np-side-heading np-side-h2 pb12 mb18">
      <?= e(__("blog.sidebar.most_read")) ?>
    </h2>
    <ol class="np-ranked-list flex flex-column gap16">
      <?php foreach ($mostRead as $i => $item): ?>
        <li class="np-ranked-item flex flex-row top-start gap12 pb14">
          <span class="np-rank-num bold500 color2 tabular-nums"><?= e(str_pad((string)($i + 1), 2, "0", STR_PAD_LEFT)) ?></span>
          <div class="flex flex-column gap6">
            <a href="<?= eUrl(langUrl("/articulo/" . (string)$item["slug"])) ?>" class="np-ranked-link text-size-sm bold500 line-h13">
              <?= e((string)$item["title"]) ?>
            </a>
            <span class="text-size-sm text-muted tabular-nums">
              <?= e((string)($item["category_name"] ?? "")) ?> · <?= e(__("blog.article.views_label", ["count" => number_format((int)($item["views_count"] ?? 0), 0, ",", ".")])) ?>
            </span>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <?php if ($showNewsletter): ?>
    <section class="np-side-box np-side-box-tinted p24 br4" aria-labelledby="newsletter-heading">
      <div class="np-icon-heading flex flex-row center-start gap10 mb10">
        <?= svg("email", "x20 color2") ?>
        <h2 id="newsletter-heading" class="np-side-h2"><?= e(__("blog.sidebar.newsletter_title")) ?></h2>
      </div>
      <p class="text-size-sm text-muted line-h15 mb18"><?= e(__("blog.sidebar.newsletter_desc")) ?></p>

      <form action="<?= eUrl(langUrl("/suscribir")) ?>" method="POST" class="flex flex-column gap14">
        <?= csrf_field() ?>
        <?= FormGuard::fields("newsletter_subscribe") ?>
        <?= uiInput("textInput", [
          "name"          => "name",
          "label"         => __("blog.sidebar.newsletter_name"),
          "placeholder"   => __("blog.contact.form_name_ph"),
          "wrapContainer" => false,
        ]) ?>
        <?= uiInput("textInput", [
          "inputType"     => "email",
          "name"          => "email",
          "label"         => __("blog.sidebar.newsletter_email"),
          "placeholder"   => __("blog.contact.form_email_ph"),
          "required"      => true,
          "wrapContainer" => false,
        ]) ?>
        <?= uiInput("submitButton", [
          "text"          => __("blog.sidebar.newsletter_submit"),
          "loadingText"   => __("blog.sidebar.newsletter_loading"),
          "variant"       => "primary",
          "wrapContainer" => false,
          "class"         => "w100",
        ]) ?>
      </form>
    </section>
  <?php endif; ?>

  <section class="np-side-box p24 br4" aria-labelledby="editor-desk-heading">
    <h2 id="editor-desk-heading" class="np-side-heading np-side-h2 pb12 mb14">
      <?= e(__("blog.sidebar.editor_box_title")) ?>
    </h2>
    <p class="text-size-sm text-muted line-h15 mb16"><?= e(__("blog.sidebar.editor_box_bio")) ?></p>
    <div class="flex flex-row wrap center-between gap10 pt8">
      <a href="<?= eUrl(langUrl("/sobre-el-autor")) ?>" class="np-inline-link text-size-sm bold500">
        <?= e(__("blog.sidebar.editor_box_link")) ?>
      </a>
      <a href="<?= eUrl(langUrl("/contacto")) ?>" class="text-size-sm text-muted np-inline-link">
        <?= e(__("blog.nav.contact")) ?>
      </a>
    </div>
  </section>
</div>
