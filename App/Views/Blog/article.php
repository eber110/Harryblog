<?php

use Base\Module\SecurityModule;
use Base\Module\ViewOptimizerModule;

/**
 * Orquestador de lectura de artículo completo con .post-content, compartir social y comentarios.
 */
$article = $article ?? [];
$articleUrl = (string)($articleUrl ?? "");
$shareLinks = $shareLinks ?? [];
$comments = $comments ?? [];
$related = $related ?? [];
$tags = $tags ?? [];
$pubDate = !empty($article["published_at"]) ? date("d/m/Y", strtotime((string)$article["published_at"])) : "";
$catUrl = langUrl("/seccion/" . (string)($article["category_slug"] ?? "programacion"));
?>
<div class="np-front-layout gap36 text-protected">
  <article class="np-article-main">
    <div class="flex flex-row wrap center-between gap12 mb18 text-size-sm">
      <div class="flex flex-row wrap center-start gap10">
        <a href="<?= eUrl(langUrl("/")) ?>" class="np-inline-link flex flex-row center-center gap6">
          <?= svg("arrow-l-l", "x16") ?>
          <span><?= e(__("blog.article.back_to_front")) ?></span>
        </a>
        <span aria-hidden="true">/</span>
        <a href="<?= eUrl($catUrl) ?>" class="np-section-pill text-size-sm flex flex-row center-center gap6">
          <?= svg((string)($article["category_icon"] ?? "Custom/newspaper"), "x16 color2") ?>
          <span><?= e((string)($article["category_name"] ?? "")) ?></span>
        </a>
      </div>
      <span class="text-muted tabular-nums"><?= e((string)($article["edition_number"] ?? "")) ?> · <?= e($pubDate) ?></span>
    </div>

    <h1 class="np-article-title mb14"><?= e((string)($article["title"] ?? "")) ?></h1>

    <?php if (!empty($article["subtitle"])): ?>
      <p class="np-lead-subtitle text-size-lg mb22"><?= e((string)$article["subtitle"]) ?></p>
    <?php endif; ?>

    <div class="np-article-meta flex flex-row wrap center-between gap14 pt16 pb16 mb24 text-size-sm text-muted tabular-nums">
      <div class="np-meta-group flex flex-row wrap center-start gap16">
        <span class="np-meta-item bold500"><?= e(__("blog.article.byline", ["author" => (string)($article["author_name"] ?: AUTHOR_NAME)])) ?></span>
        <span class="np-meta-item flex flex-row center-start gap6"><?= svg("clock", "x16") ?><span><?= e(__("blog.article.reading_time", ["minutes" => (int)($article["reading_minutes"] ?? 5)])) ?></span></span>
        <span class="np-meta-item flex flex-row center-start gap6"><?= svg("eye", "x16") ?><span><?= e(__("blog.article.views_label", ["count" => number_format((int)($article["views_count"] ?? 0), 0, ",", ".")])) ?></span></span>
      </div>
      <button type="button" class="np-util-btn flex flex-row center-center gap8 text-size-sm" data-print-article>
        <?= svg("Custom/newspaper", "x16") ?>
        <span><?= e(__("blog.article.print_edition")) ?></span>
      </button>
    </div>

    <figure class="np-plate mb28">
      <?= ViewOptimizerModule::eagerImage(
        (string)($article["cover_image"] ?? "/App/Public/Img/portada-programacion.webp"),
        (string)($article["title"] ?? ""),
        [
          "class" => "w100 cover sepia60 np-plate-img",
          "sizes" => "(max-width: 576px) 100vw, 66vw",
        ]
      ) ?>
      <?php if (!empty($article["cover_caption"])): ?>
        <figcaption class="np-plate-caption text-size-sm text-muted pt10">
          <?= e((string)$article["cover_caption"]) ?>
        </figcaption>
      <?php endif; ?>
    </figure>

    <div class="post-content np-article-body">
      <?= SecurityModule::sanitizeRichHtml((string)($article["content"] ?? ""), \App\Models\ArticleModels::ALLOWED_RICH_TAGS) ?>
    </div>

    <?php if (!empty($tags)): ?>
      <div class="np-tags-bar flex flex-row wrap center-start gap10 mt32 pt20 pb12" aria-label="<?= e(__("blog.article.tags_label")) ?>">
        <span class="text-size-sm bold500 text-muted"><?= e(__("blog.article.tags_label")) ?>:</span>
        <?php foreach ($tags as $tag): ?>
          <a href="<?= eUrl(langUrl("/archivo") . "?q=" . rawurlencode($tag)) ?>" class="np-tag-chip text-size-sm">
            #<?= e($tag) ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php _part("Blog.Partes.compartirSocial", [
      "shareLinks"  => $shareLinks,
      "articleUrl"  => $articleUrl,
      "articleSlug" => (string)($article["slug"] ?? ""),
      "sharesCount" => (int)($article["shares_count"] ?? 0),
    ]); ?>

    <?php _if(!empty($related), "Blog.Partes.relacionados", "part", ["related" => $related]); ?>

    <?php _part("Blog.Partes.comentarios", [
      "article"    => $article,
      "comments"   => $comments,
      "formErrors" => $formErrors ?? [],
    ]); ?>
  </article>

  <aside class="np-front-sidebar" aria-label="<?= e(__("blog.sidebar.most_read")) ?>">
    <?php _component("Blog.SidebarEdicion", ["limit" => 5, "showNewsletter" => true]); ?>
  </aside>
</div>
