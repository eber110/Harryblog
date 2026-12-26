<?php

use Base\Module\ViewOptimizerModule;

/**
 * Titular protagonista de Primera Plana con grabado estático sepia y columnas de periódico.
 */
$lead = $lead ?? [];
$leadUrl = langUrl("/articulo/" . (string)($lead["slug"] ?? ""));
$catUrl = langUrl("/seccion/" . (string)($lead["category_slug"] ?? "programacion"));
$pubDate = !empty($lead["published_at"]) ? date("d/m/Y", strtotime((string)$lead["published_at"])) : date("d/m/Y");
?>
<article class="np-lead-story pb32 text-protected">
  <div class="flex flex-row wrap center-between gap12 mb16">
    <div class="flex flex-row wrap center-start gap10">
      <span class="np-kicker-badge text-size-sm bold500"><?= e(__("blog.home.lead_badge")) ?></span>
      <a href="<?= eUrl($catUrl) ?>" class="np-section-pill text-size-sm flex flex-row center-center gap6">
        <?= svg((string)($lead["category_icon"] ?? "Custom/newspaper"), "x16 color2") ?>
        <span><?= e((string)($lead["category_name"] ?? "")) ?></span>
      </a>
    </div>
    <span class="text-size-sm text-muted tabular-nums"><?= e((string)($lead["edition_number"] ?? "ED. N° 104")) ?> · <?= e($pubDate) ?></span>
  </div>

  <h1 class="np-lead-headline mb14">
    <a href="<?= eUrl($leadUrl) ?>" class="np-headline-link">
      <?= e((string)($lead["title"] ?? "")) ?>
    </a>
  </h1>

  <p class="np-lead-subtitle text-size-lg mb24">
    <?= e((string)($lead["subtitle"] ?? "")) ?>
  </p>

  <figure class="np-plate mb24">
    <a href="<?= eUrl($leadUrl) ?>" class="block overflow-hidden">
      <?= ViewOptimizerModule::eagerImage(
        (string)($lead["cover_image"] ?? "/App/Public/Img/portada-programacion.webp"),
        (string)($lead["title"] ?? __("blog.brand.name")),
        [
          "class" => "w100 cover sepia60 np-plate-img",
          "sizes" => "(max-width: 576px) 100vw, 66vw",
        ]
      ) ?>
    </a>
    <?php if (!empty($lead["cover_caption"])): ?>
      <figcaption class="np-plate-caption text-size-sm text-muted pt10">
        <?= e((string)$lead["cover_caption"]) ?>
      </figcaption>
    <?php endif; ?>
  </figure>

  <div class="np-lead-columns mb24">
    <p class="np-dropcap text-size-base line-h15">
      <?= e((string)($lead["excerpt"] ?? "")) ?>
    </p>
  </div>

  <div class="np-story-meta flex flex-row flex-column-sml center-between gap16 pt16 pb16">
    <div class="np-meta-group flex flex-row wrap center-start gap16 text-size-sm text-muted tabular-nums">
      <span class="np-meta-item bold500"><?= e(__("blog.article.byline", ["author" => (string)($lead["author_name"] ?: AUTHOR_NAME)])) ?></span>
      <span class="np-meta-item flex flex-row center-start gap6"><?= svg("clock", "x16") ?><span><?= e(__("blog.article.reading_time", ["minutes" => (int)($lead["reading_minutes"] ?? 5)])) ?></span></span>
      <span class="np-meta-item flex flex-row center-start gap6"><?= svg("eye", "x16") ?><span><?= e(__("blog.article.views_label", ["count" => number_format((int)($lead["views_count"] ?? 0), 0, ",", ".")])) ?></span></span>
      <span class="np-meta-item flex flex-row center-start gap6"><?= svg("share-node", "x16") ?><span><?= e(__("blog.article.shares_label", ["count" => number_format((int)($lead["shares_count"] ?? 0), 0, ",", ".")])) ?></span></span>
    </div>

    <a href="<?= eUrl($leadUrl) ?>" class="np-btn-primary flex flex-row center-center gap8 text-size-sm">
      <span><?= e(__("blog.home.read_full_article")) ?></span>
      <?= svg("arrow-r-l", "x16") ?>
    </a>
  </div>
</article>
