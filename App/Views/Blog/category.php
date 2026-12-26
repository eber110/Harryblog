<?php
/**
 * Vista de sección editorial (Programación, Videojuegos, Nuevas Tecnologías, Arquitectura).
 */
$category = $category ?? [];
$paginated = $paginated ?? ["data" => []];
$articles = $paginated["data"] ?? [];
?>
<div class="np-front-layout gap36 text-protected">
  <div class="np-front-main">
    <header class="np-section-banner pb24 mb28">
      <div class="np-icon-heading flex flex-row center-start gap10 mb10">
        <?= svg((string)($category["icon"] ?? "Custom/newspaper"), "x20 color2") ?>
        <span class="text-size-sm bold500 color2 tabular-nums">
          <?= e(__("blog.category.badge")) ?> · <?= e((string)($category["edition_code"] ?? "")) ?>
        </span>
      </div>
      <h1 class="np-page-h1 mb10"><?= e((string)($category["name"] ?? "")) ?></h1>
      <p class="text-size-base text-muted line-h15"><?= e((string)($category["description"] ?? "")) ?></p>
    </header>

    <?php if (!empty($articles)): ?>
      <div class="np-articles-grid gap28">
        <?php _each("Blog.Partes.tarjetaArticulo", $articles, "article"); ?>
      </div>
      <?php _part("Blog.Partes.paginacion", [
        "paginated" => $paginated,
        "baseUrl"   => langUrl("/seccion/" . (string)($category["slug"] ?? "")),
      ]); ?>
    <?php else: ?>
      <div class="np-side-box p28 text-c">
        <p class="text-size-base text-muted"><?= e(__("blog.category.empty")) ?></p>
      </div>
    <?php endif; ?>
  </div>

  <aside class="np-front-sidebar" aria-label="<?= e(__("blog.sidebar.most_read")) ?>">
    <?php _component("Blog.SidebarEdicion", ["limit" => 5, "showNewsletter" => true]); ?>
  </aside>
</div>
