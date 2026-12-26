<?php
/** @var mixed $editCategory */

use Base\Module\Session;

/**
 * Gestión editorial de categorías / secciones del periódico (Sala de Redacción).
 */
$categories = $categories ?? [];
$editCategory = $editCategory ?? null;
$isEdit = is_array($editCategory);
$availableIcons = $availableIcons ?? [];
$formErrors = $formErrors ?? [];

$actionUrl = $isEdit
  ? langUrl("/redaccion/categorias/" . (int)$editCategory["id"])
  : langUrl("/redaccion/categorias");

$val = static function (string $key, mixed $default = "") use ($editCategory): mixed {
  $old = Session::old($key, null);
  if ($old !== null) {
    return $old;
  }
  return is_array($editCategory) && array_key_exists($key, $editCategory) ? $editCategory[$key] : $default;
};
?>
<section class="text-protected" aria-labelledby="newsroom-heading">
  <?php _part("Admin.Partes.barraRedaccion", [
    "activeAdmin" => "categories",
    "heading"     => __("blog.admin.cat_title"),
    "subtitle"    => __("blog.admin.cat_subtitle"),
  ]); ?>

  <div class="np-admin-split gap28">
    <div class="np-side-box p24 br4">
      <div class="flex flex-row center-between gap12 pb14 mb20 np-border-bottom">
        <h2 class="np-panel-h2">
          <?= e($isEdit ? __("blog.admin.cat_edit") : __("blog.admin.cat_new")) ?>
        </h2>
        <?php if ($isEdit): ?>
          <a href="<?= eUrl(langUrl("/redaccion/categorias")) ?>" class="np-inline-link text-size-sm">
            <?= e(__("blog.admin.cat_cancel_edit")) ?>
          </a>
        <?php endif; ?>
      </div>

      <form action="<?= eUrl($actionUrl) ?>" method="POST" class="flex flex-column gap18">
        <?= csrf_field() ?>

        <?= uiInput("textInput", [
          "name"          => "name",
          "label"         => __("blog.admin.cat_name"),
          "placeholder"   => __("blog.admin.cat_name_ph"),
          "value"         => (string)$val("name", ""),
          "required"      => true,
          "wrapContainer" => false,
        ]) ?>

        <?= uiInput("textInput", [
          "name"          => "slug",
          "label"         => __("blog.admin.cat_slug"),
          "placeholder"   => __("blog.admin.cat_slug_ph"),
          "value"         => (string)$val("slug", ""),
          "wrapContainer" => false,
        ]) ?>

        <div class="np-form-row-2 gap16">
          <?= uiInput("textInput", [
            "name"          => "edition_code",
            "label"         => __("blog.admin.cat_edition_code"),
            "placeholder"   => __("blog.admin.cat_edition_ph"),
            "value"         => (string)$val("edition_code", "SEC. V"),
            "wrapContainer" => false,
          ]) ?>

          <?= uiInput("textInput", [
            "inputType"     => "number",
            "name"          => "sort_order",
            "label"         => __("blog.admin.cat_sort_order"),
            "value"         => (string)$val("sort_order", count($categories) + 1),
            "min"           => 1,
            "max"           => 99,
            "wrapContainer" => false,
          ]) ?>
        </div>

        <?= uiInput("dropdown", [
          "name"          => "icon",
          "label"         => __("blog.admin.cat_icon"),
          "value"         => (string)$val("icon", "Custom/newspaper"),
          "options"       => $availableIcons,
          "searchable"    => false,
          "wrapContainer" => false,
        ]) ?>

        <?= uiInput("textareaInput", [
          "name"          => "description",
          "label"         => __("blog.admin.cat_description"),
          "placeholder"   => __("blog.admin.cat_description_ph"),
          "value"         => (string)$val("description", ""),
          "rows"          => 3,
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

        <div class="pt6">
          <?= uiInput("submitButton", [
            "text"          => $isEdit ? __("blog.admin.cat_update_btn") : __("blog.admin.cat_save_btn"),
            "loadingText"   => __("blog.admin.form.saving"),
            "variant"       => "primary",
            "wrapContainer" => false,
          ]) ?>
        </div>
      </form>
    </div>

    <div class="np-side-box p24 br4 np-table-scroll">
      <?php if (!empty($categories)): ?>
        <table class="np-table w100">
          <thead>
            <tr>
              <th class="text-l"><?= e(__("blog.admin.table_section")) ?></th>
              <th class="text-l"><?= e(__("blog.admin.cat_edition_code")) ?></th>
              <th class="text-r"><?= e(__("blog.admin.tag_usage")) ?></th>
              <th class="text-r"><?= e(__("blog.admin.table_actions")) ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($categories as $cat): ?>
              <tr>
                <td>
                  <div class="flex flex-row center-start gap10">
                    <?= svg((string)($cat["icon"] ?? "Custom/newspaper"), "x18 color2") ?>
                    <div>
                      <a href="<?= eUrl(langUrl("/seccion/" . (string)$cat["slug"])) ?>" class="np-headline-link bold500 text-size-base">
                        <?= e((string)$cat["name"]) ?>
                      </a>
                      <div class="text-size-sm text-muted">/seccion/<?= e((string)$cat["slug"]) ?></div>
                    </div>
                  </div>
                </td>
                <td class="text-size-sm tabular-nums"><?= e((string)($cat["edition_code"] ?? "")) ?></td>
                <td class="text-r text-size-sm tabular-nums"><?= e((string)(int)($cat["total_articles_count"] ?? $cat["articles_count"] ?? 0)) ?></td>
                <td class="text-r">
                  <div class="flex flex-row center-end gap8">
                    <a href="<?= eUrl(langUrl("/redaccion/categorias/" . (int)$cat["id"] . "/editar")) ?>" class="np-util-btn flex flex-row center-center gap6 text-size-sm" aria-label="<?= e(__("global.edit")) ?>">
                      <?= svg("edit", "x16") ?>
                      <span><?= e(__("global.edit")) ?></span>
                    </a>
                    <form action="<?= eUrl(langUrl("/redaccion/categorias/" . (int)$cat["id"] . "/eliminar")) ?>" method="POST" class="inline" data-confirm="<?= e(__("blog.admin.cat_delete_confirm")) ?>">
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
      <?php else: ?>
        <p class="text-size-base text-muted"><?= e(__("blog.admin.cat_empty")) ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>
