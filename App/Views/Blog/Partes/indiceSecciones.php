<?php
/**
 * Banda inferior con las secciones editoriales del periódico.
 */
$categories = $categories ?? [];
?>
<section class="np-sections-band mt48 pt32 text-protected" aria-labelledby="sections-index-heading">
  <div class="np-double-rule mb24" aria-hidden="true"></div>

  <div class="flex flex-row flex-column-sml center-between gap12 mb24">
    <div>
      <h2 id="sections-index-heading" class="np-section-h2"><?= e(__("blog.home.sections_heading")) ?></h2>
      <p class="text-size-sm text-muted mt6"><?= e(__("blog.home.sections_sub")) ?></p>
    </div>
  </div>

  <div class="np-sections-grid gap20">
    <?php foreach ($categories as $cat): ?>
      <a href="<?= eUrl(langUrl("/seccion/" . (string)$cat["slug"])) ?>" class="np-section-card p24 br4 flex flex-column gap12">
        <div class="flex flex-row center-between gap8">
          <span class="text-size-sm bold500 color2 tabular-nums"><?= e((string)($cat["edition_code"] ?? "")) ?></span>
          <?= svg((string)($cat["icon"] ?? "Custom/newspaper"), "x20 color2") ?>
        </div>
        <h3 class="np-card-title"><?= e((string)$cat["name"]) ?></h3>
        <p class="text-size-sm text-muted line-h15"><?= e((string)($cat["description"] ?? "")) ?></p>
        <span class="text-size-sm bold500 mt-auto pt10 tabular-nums">
          <?= e(__n("blog.home.articles_in_sec", (int)($cat["articles_count"] ?? 0))) ?>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
