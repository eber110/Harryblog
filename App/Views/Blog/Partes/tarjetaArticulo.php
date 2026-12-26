<?php

use Base\Module\ViewOptimizerModule;

/**
 * Tarjeta editorial reutilizable para la portada, secciones y hemeroteca.
 */
$article = $article ?? [];
$url = langUrl("/articulo/" . (string)($article["slug"] ?? ""));
$catUrl = langUrl("/seccion/" . (string)($article["category_slug"] ?? ""));
$pubDate = !empty($article["published_at"]) ? date("d/m/Y", strtotime((string)$article["published_at"])) : "";
?>
<article class="np-card flex flex-column text-protected">
  <a href="<?= eUrl($url) ?>" class="np-card-media block overflow-hidden">
    <?= ViewOptimizerModule::lazyImage(
      (string)($article["cover_image"] ?? "/App/Public/Img/portada-programacion.webp"),
      (string)($article["title"] ?? ""),
      [
        "class" => "w100 cover ar-rect sepia60 np-card-img",
        "sizes" => "(max-width: 576px) 100vw, 33vw",
      ]
    ) ?>
  </a>

  <div class="np-article-body-wrap flex flex-column gap12 pt16">
    <div class="np-card-meta-row flex flex-row wrap center-between gap8 text-size-sm">
      <a href="<?= eUrl($catUrl) ?>" class="np-card-cat flex flex-row center-start gap6 bold500">
        <?= svg((string)($article["category_icon"] ?? "Custom/newspaper"), "x16 color2") ?>
        <span><?= e((string)($article["category_name"] ?? "")) ?></span>
      </a>
      <time class="np-card-date text-muted tabular-nums" datetime="<?= e((string)($article["published_at"] ?? "")) ?>"><?= e($pubDate) ?></time>
    </div>

    <h3 class="np-card-title">
      <a href="<?= eUrl($url) ?>" class="np-headline-link">
        <?= e((string)($article["title"] ?? "")) ?>
      </a>
    </h3>

    <p class="text-size-base text-muted line-h15 line-clamp-3">
      <?= e((string)($article["excerpt"] ?? "")) ?>
    </p>

    <div class="np-article-foot flex flex-row wrap center-between gap8 pt12 mt-auto text-size-sm text-muted tabular-nums">
      <span class="np-meta-item"><?= e(__("blog.article.reading_time", ["minutes" => (int)($article["reading_minutes"] ?? 5)])) ?></span>
      <span class="flex flex-row center-end gap12">
        <span class="np-meta-item flex flex-row center-center gap4"><?= svg("eye", "x16") ?><span><?= e(number_format((int)($article["views_count"] ?? 0), 0, ",", ".")) ?></span></span>
        <span class="np-meta-item flex flex-row center-center gap4"><?= svg("share-node", "x16") ?><span><?= e(number_format((int)($article["shares_count"] ?? 0), 0, ",", ".")) ?></span></span>
      </span>
    </div>
  </div>
</article>
