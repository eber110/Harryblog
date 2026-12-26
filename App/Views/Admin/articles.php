<?php
/**
 * Listado de gestión editorial de artículos (Sala de Redacción).
 */
$paginated = $paginated ?? ["data" => []];
$articles = $paginated["data"] ?? [];
?>
<section class="text-protected" aria-labelledby="newsroom-heading">
  <?php _part("Admin.Partes.barraRedaccion", [
    "activeAdmin" => "articles",
    "heading"     => __("blog.admin.articles_manage"),
  ]); ?>

  <div class="np-side-box p20 br4 np-table-scroll">
    <table class="np-table w100">
      <thead>
        <tr>
          <th class="text-l"><?= e(__("blog.admin.table_title")) ?></th>
          <th class="text-l"><?= e(__("blog.admin.table_section")) ?></th>
          <th class="text-l"><?= e(__("blog.admin.table_status")) ?></th>
          <th class="text-r"><?= e(__("blog.admin.table_metrics")) ?></th>
          <th class="text-r"><?= e(__("blog.admin.table_actions")) ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($articles as $art): ?>
          <tr>
            <td>
              <a href="<?= eUrl(langUrl("/articulo/" . (string)$art["slug"])) ?>" class="np-headline-link bold500 text-size-base">
                <?= e((string)$art["title"]) ?>
              </a>
              <div class="text-size-sm text-muted tabular-nums mt4"><?= e((string)$art["edition_number"]) ?></div>
            </td>
            <td class="text-size-sm"><?= e((string)($art["category_name"] ?? "")) ?></td>
            <td>
              <span class="np-status-pill text-size-sm <?= (string)$art["status"] === "published" ? "is-published" : "is-draft" ?>">
                <?= e((string)$art["status"] === "published" ? __("blog.admin.status_published") : __("blog.admin.status_draft")) ?>
              </span>
            </td>
            <td class="text-r text-size-sm tabular-nums">
              <?= e(number_format((int)$art["views_count"], 0, ",", ".")) ?> / <?= e(number_format((int)$art["shares_count"], 0, ",", ".")) ?>
            </td>
            <td class="text-r">
              <div class="flex flex-row center-end gap8">
                <a href="<?= eUrl(langUrl("/redaccion/articulos/" . (int)$art["id"] . "/editar")) ?>" class="np-util-btn flex flex-row center-center gap6 text-size-sm" aria-label="<?= e(__("global.edit")) ?>">
                  <?= svg("edit", "x16") ?>
                  <span><?= e(__("global.edit")) ?></span>
                </a>
                <form action="<?= eUrl(langUrl("/redaccion/articulos/" . (int)$art["id"] . "/eliminar")) ?>" method="POST" class="inline" data-confirm="<?= e(__("blog.admin.delete_confirm")) ?>">
                  <?= csrf_field() ?>
                  <button type="submit" class="np-util-btn np-btn-danger flex flex-row center-center gap6 text-size-sm" aria-label="<?= e(__("global.delete")) ?>">
                    <?= svg("trash", "x16") ?>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php _part("Blog.Partes.paginacion", [
    "paginated" => $paginated,
    "baseUrl"   => langUrl("/redaccion/articulos"),
  ]); ?>
</section>
