<?php
/** @var mixed $editTag */

use Base\Module\Session;

/**
 * Gestión del catálogo centralizado de etiquetas (Sala de Redacción).
 */
$tags = $tags ?? [];
$editTag = $editTag ?? null;
$isEdit = is_array($editTag);
$formErrors = $formErrors ?? [];

$actionUrl = $isEdit
  ? langUrl("/redaccion/etiquetas/" . (int)$editTag["id"])
  : langUrl("/redaccion/etiquetas");

$val = static function (string $key, mixed $default = "") use ($editTag): mixed {
  $old = Session::old($key, null);
  if ($old !== null) {
    return $old;
  }
  return is_array($editTag) && array_key_exists($key, $editTag) ? $editTag[$key] : $default;
};
?>
<section class="text-protected" aria-labelledby="newsroom-heading">
  <?php _part("Admin.Partes.barraRedaccion", [
    "activeAdmin" => "tags",
    "heading"     => __("blog.admin.tag_title"),
    "subtitle"    => __("blog.admin.tag_subtitle"),
  ]); ?>

  <div class="np-admin-split gap28">
    <div class="np-side-box p24 br4">
      <div class="flex flex-row center-between gap12 pb14 mb20 np-border-bottom">
        <h2 class="np-panel-h2">
          <?= e($isEdit ? __("blog.admin.tag_edit") : __("blog.admin.tag_new")) ?>
        </h2>
        <?php if ($isEdit): ?>
          <a href="<?= eUrl(langUrl("/redaccion/etiquetas")) ?>" class="np-inline-link text-size-sm">
            <?= e(__("blog.admin.cat_cancel_edit")) ?>
          </a>
        <?php endif; ?>
      </div>

      <form action="<?= eUrl($actionUrl) ?>" method="POST" class="flex flex-column gap18">
        <?= csrf_field() ?>

        <?= uiInput("textInput", [
          "name"          => "name",
          "label"         => __("blog.admin.tag_name"),
          "placeholder"   => __("blog.admin.tag_name_ph"),
          "value"         => (string)$val("name", ""),
          "required"      => true,
          "wrapContainer" => false,
        ]) ?>

        <?= uiInput("textInput", [
          "name"          => "slug",
          "label"         => __("blog.admin.tag_slug"),
          "placeholder"   => __("blog.admin.tag_slug_ph"),
          "value"         => (string)$val("slug", ""),
          "wrapContainer" => false,
        ]) ?>

        <?= uiInput("textareaInput", [
          "name"          => "description",
          "label"         => __("blog.admin.tag_description"),
          "placeholder"   => __("blog.admin.tag_description_ph"),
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
            "text"          => $isEdit ? __("blog.admin.tag_update_btn") : __("blog.admin.tag_save_btn"),
            "loadingText"   => __("blog.admin.form.saving"),
            "variant"       => "primary",
            "wrapContainer" => false,
          ]) ?>
        </div>
      </form>
    </div>

    <div class="np-side-box p24 br4 np-table-scroll">
      <?php if (!empty($tags)): ?>
        <table class="np-table w100">
          <thead>
            <tr>
              <th class="text-l"><?= e(__("blog.admin.tags_manage")) ?></th>
              <th class="text-r"><?= e(__("blog.admin.tag_usage")) ?></th>
              <th class="text-r"><?= e(__("blog.admin.table_actions")) ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($tags as $t): ?>
              <tr>
                <td>
                  <a href="<?= eUrl(langUrl("/archivo") . "?q=" . rawurlencode((string)$t["name"])) ?>" class="np-tag-chip text-size-sm bold500">
                    #<?= e((string)$t["name"]) ?>
                  </a>
                  <?php if (!empty($t["description"])): ?>
                    <div class="text-size-sm text-muted mt4"><?= e((string)$t["description"]) ?></div>
                  <?php endif; ?>
                </td>
                <td class="text-r text-size-sm tabular-nums"><?= e((string)(int)($t["usage_count"] ?? 0)) ?></td>
                <td class="text-r">
                  <div class="flex flex-row center-end gap8">
                    <a href="<?= eUrl(langUrl("/redaccion/etiquetas/" . (int)$t["id"] . "/editar")) ?>" class="np-util-btn flex flex-row center-center gap6 text-size-sm" aria-label="<?= e(__("global.edit")) ?>">
                      <?= svg("edit", "x16") ?>
                      <span><?= e(__("global.edit")) ?></span>
                    </a>
                    <form action="<?= eUrl(langUrl("/redaccion/etiquetas/" . (int)$t["id"] . "/eliminar")) ?>" method="POST" class="inline" data-confirm="<?= e(__("blog.admin.tag_delete_confirm")) ?>">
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
        <p class="text-size-base text-muted"><?= e(__("blog.admin.tag_empty")) ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>
