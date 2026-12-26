<?php
/**
 * Orquestador de Primera Plana — El Profeta del Código.
 */
?>

<?php _if(!empty($breaking), "Blog.Partes.cintaUltimaHora", "part", ["breaking" => $breaking ?? []]); ?>

<div class="np-front-layout mt32 gap36 text-protected">
  <div class="np-front-main">
    <?php if (!empty($lead)): ?>
      <?php _part("Blog.Partes.primeraPlana", ["lead" => $lead]); ?>
    <?php else: ?>
      <div class="np-box p28 text-c">
        <p class="text-size-base text-muted"><?= e(__("blog.home.empty_articles")) ?></p>
      </div>
    <?php endif; ?>

    <section class="mt40" aria-labelledby="latest-dispatches-title">
      <div class="np-section-head flex flex-row flex-column-sml center-between gap16 pb16 mb24">
        <div class="np-section-head-copy">
          <h2 id="latest-dispatches-title" class="np-section-h2"><?= e(__("blog.home.latest_heading")) ?></h2>
          <p class="text-size-sm text-muted mt6"><?= e(__("blog.home.latest_sub")) ?></p>
        </div>
        <a href="<?= eUrl(langUrl("/archivo")) ?>" class="np-btn-secondary flex flex-row center-center gap8 text-size-sm">
          <span><?= e(__("blog.home.view_all_archive")) ?></span>
          <?= svg("arrow-r-l", "x16") ?>
        </a>
      </div>

      <?php if (!empty($recent)): ?>
        <div class="np-articles-grid gap28">
          <?php _each("Blog.Partes.tarjetaArticulo", $recent, "article"); ?>
        </div>
      <?php else: ?>
        <p class="text-size-base text-muted"><?= e(__("blog.home.empty_articles")) ?></p>
      <?php endif; ?>
    </section>
  </div>

  <aside class="np-front-sidebar" aria-label="<?= e(__("blog.sidebar.most_read")) ?>">
    <?php _component("Blog.SidebarEdicion", ["limit" => 5, "showNewsletter" => true]); ?>
  </aside>
</div>

<?php _if(!empty($categories), "Blog.Partes.indiceSecciones", "part", ["categories" => $categories ?? []]); ?>
