<?php
/**
 * Cabecera y barra de navegación compartida de la Sala de Redacción.
 * Mantiene jerarquía clara, espaciado equilibrado y acceso directo a todas las áreas de gestión.
 */
$activeAdmin = (string)($activeAdmin ?? "dashboard");
$heading = (string)($heading ?? __("blog.admin.dashboard_title"));
$subtitle = (string)($subtitle ?? "");
$kicker = (string)($kicker ?? "");
$showNewArticle = (bool)($showNewArticle ?? true);
?>
<header class="np-admin-header pb24 mb28 text-protected">
  <div class="flex flex-row flex-column-sml center-between gap20 pb20">
    <div class="np-admin-title-block">
      <?php if ($kicker !== ""): ?>
        <div class="text-size-sm bold500 color2 mb6"><?= e($kicker) ?></div>
      <?php endif; ?>
      <h1 id="newsroom-heading" class="np-admin-h1"><?= e($heading) ?></h1>
      <?php if ($subtitle !== ""): ?>
        <p class="text-size-base text-muted mt8 line-h15"><?= e($subtitle) ?></p>
      <?php endif; ?>
    </div>

    <div class="flex flex-row wrap center-end gap12 np-admin-head-actions">
      <?php if ($showNewArticle): ?>
        <a href="<?= eUrl(langUrl("/redaccion/articulos/nuevo")) ?>" class="np-btn-primary flex flex-row center-center gap8 text-size-sm">
          <?= svg("add", "x16") ?>
          <span><?= e(__("blog.admin.article_new")) ?></span>
        </a>
      <?php endif; ?>
      <form action="<?= eUrl(langUrl("/redaccion/salir")) ?>" method="POST" class="inline">
        <?= csrf_field() ?>
        <button type="submit" class="np-btn-secondary flex flex-row center-center gap8 text-size-sm">
          <?= svg("out", "x16") ?>
          <span><?= e(__("blog.admin.logout_btn")) ?></span>
        </button>
      </form>
    </div>
  </div>

  <nav class="np-admin-nav flex flex-row wrap center-start gap10 pt16" aria-label="<?= e(__("blog.admin.nav_aria")) ?>">
    <a href="<?= eUrl(langUrl("/redaccion")) ?>" class="np-admin-tab flex flex-row center-center gap8 text-size-sm <?= $activeAdmin === "dashboard" ? "is-active" : "" ?>" <?= $activeAdmin === "dashboard" ? 'aria-current="page"' : "" ?>>
      <?= svg("chart-column-solid", "x16") ?>
      <span><?= e(__("blog.admin.nav_summary")) ?></span>
    </a>
    <a href="<?= eUrl(langUrl("/redaccion/articulos")) ?>" class="np-admin-tab flex flex-row center-center gap8 text-size-sm <?= $activeAdmin === "articles" ? "is-active" : "" ?>" <?= $activeAdmin === "articles" ? 'aria-current="page"' : "" ?>>
      <?= svg("list", "x16") ?>
      <span><?= e(__("blog.admin.articles_manage")) ?></span>
    </a>
    <a href="<?= eUrl(langUrl("/redaccion/categorias")) ?>" class="np-admin-tab flex flex-row center-center gap8 text-size-sm <?= $activeAdmin === "categories" ? "is-active" : "" ?>" <?= $activeAdmin === "categories" ? 'aria-current="page"' : "" ?>>
      <?= svg("Custom/newspaper", "x16") ?>
      <span><?= e(__("blog.admin.categories_manage")) ?></span>
    </a>
    <a href="<?= eUrl(langUrl("/redaccion/etiquetas")) ?>" class="np-admin-tab flex flex-row center-center gap8 text-size-sm <?= $activeAdmin === "tags" ? "is-active" : "" ?>" <?= $activeAdmin === "tags" ? 'aria-current="page"' : "" ?>>
      <?= svg("Custom/feather-pointed", "x16") ?>
      <span><?= e(__("blog.admin.tags_manage")) ?></span>
    </a>
  </nav>
</header>
