<?php
/**
 * Parte reutilizable del formulario editorial: etiquetas con selector rápido,
 * grabado predefinido (dropdown), cargador visual moderno de portada (loadImgModern)
 * e interruptores switch (switchInput).
 */
$presetCovers = $presetCovers ?? [];
$allTags = $allTags ?? [];
$tagsValue = (string)($tagsValue ?? "");
$captionValue = (string)($captionValue ?? "");
$coverValue = (string)($coverValue ?? "/App/Public/Img/portada-programacion.webp");
$isFeatured = (bool)($isFeatured ?? false);
$isBreaking = (bool)($isBreaking ?? false);
?>
<div class="np-form-row-2 gap18 text-protected">
  <div class="flex flex-column gap10">
    <?= uiInput("tagsInput", [
      "name"          => "tags",
      "label"         => __("blog.admin.form.tags"),
      "placeholder"   => __("blog.admin.form.tags_ph"),
      "value"         => $tagsValue,
      "wrapContainer" => false,
    ]) ?>

    <?php if (!empty($allTags)): ?>
      <div class="np-quick-tags flex flex-row wrap center-start gap8" data-quick-tags-bar>
        <span class="text-size-sm text-muted w100"><?= e(__("blog.admin.tag_quick_add")) ?></span>
        <?php foreach (array_slice($allTags, 0, 12) as $tagItem): ?>
          <button type="button" class="np-quick-tag-btn text-size-sm" data-quick-tag="<?= e((string)$tagItem["name"]) ?>">
            + <?= e((string)$tagItem["name"]) ?>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <?= uiInput("textInput", [
    "name"          => "cover_caption",
    "label"         => __("blog.admin.form.cover_caption"),
    "value"         => $captionValue,
    "wrapContainer" => false,
  ]) ?>
</div>

<div class="np-form-row-2 gap18 text-protected">
  <?= uiInput("dropdown", [
    "name"          => "cover_preset",
    "label"         => __("blog.admin.form.cover_preset"),
    "value"         => $coverValue,
    "options"       => $presetCovers,
    "searchable"    => false,
    "wrapContainer" => false,
  ]) ?>

  <?= uiInput("loadImgModern", [
    "name"          => "cover_file",
    "label"         => __("blog.admin.form.cover_image"),
    "placeholder"   => __("blog.admin.form.cover_image_ph"),
    "accept"        => "image/jpeg,image/png,image/webp,image/avif",
    "multiple"      => false,
    "dropzone"      => true,
    "maxFiles"      => 1,
    "maxSizeMb"     => 5,
    "wrapContainer" => false,
  ]) ?>
</div>

<div class="np-switch-row flex flex-row flex-column-sml wrap gap24 pt12">
  <div class="np-switch-card p16 br4 flex flex-row center-between gap16">
    <?= uiInput("checkboxSwitch", [
      "name"          => "is_featured",
      "label"         => __("blog.admin.form.is_featured"),
      "checked"       => $isFeatured,
      "onValue"       => "1",
      "offValue"      => "0",
      "size"          => "md",
      "labelOn"       => __("blog.admin.form.switch_on"),
      "labelOff"      => __("blog.admin.form.switch_off"),
      "wrapContainer" => false,
    ]) ?>
  </div>
  <div class="np-switch-card p16 br4 flex flex-row center-between gap16">
    <?= uiInput("checkboxSwitch", [
      "name"          => "is_breaking",
      "label"         => __("blog.admin.form.is_breaking"),
      "checked"       => $isBreaking,
      "onValue"       => "1",
      "offValue"      => "0",
      "size"          => "md",
      "labelOn"       => __("blog.admin.form.switch_on"),
      "labelOff"      => __("blog.admin.form.switch_off"),
      "wrapContainer" => false,
    ]) ?>
  </div>
</div>
