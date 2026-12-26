<?php
/** @var mixed $article */

use Base\Module\Session;

/**
 * Formulario editorial para redactar o editar un artículo (FormUiModule + dropdown + loadImgModern + switchInput).
 */
$article = $article ?? null;
$isEdit = is_array($article);
$categories = $categories ?? [];
$allTags = $allTags ?? [];
$presetCovers = $presetCovers ?? [];
$formErrors = $formErrors ?? [];

$actionUrl = $isEdit
  ? langUrl("/redaccion/articulos/" . (int)$article["id"])
  : langUrl("/redaccion/articulos");

$val = static function (string $key, mixed $default = "") use ($article): mixed {
  $old = Session::old($key, null);
  if ($old !== null) {
    return $old;
  }
  return is_array($article) && array_key_exists($key, $article) ? $article[$key] : $default;
};

$categoryOptions = [];
foreach ($categories as $cat) {
  $categoryOptions[] = [
    "value" => (string)$cat["id"],
    "label" => (string)$cat["name"],
  ];
}

$statusOptions = [
  ["value" => "published", "label" => __("blog.admin.status_published")],
  ["value" => "draft", "label" => __("blog.admin.status_draft")],
];

$defaultCategoryId = !empty($categoryOptions) ? (string)$categoryOptions[0]["value"] : "1";
?>
<section class="text-protected" aria-labelledby="newsroom-heading">
  <?php _part("Admin.Partes.barraRedaccion", [
    "activeAdmin"    => "articles",
    "heading"        => $isEdit ? __("blog.admin.article_edit") : __("blog.admin.article_new"),
    "showNewArticle" => false,
  ]); ?>

  <div class="mb18">
    <a href="<?= eUrl(langUrl("/redaccion/articulos")) ?>" class="np-inline-link text-size-sm flex flex-row center-start gap8">
      <?= svg("arrow-l-l", "x16") ?>
      <span><?= e(__("blog.admin.form.back_list")) ?></span>
    </a>
  </div>

  <div class="np-side-box p28 br4">
    <form action="<?= eUrl($actionUrl) ?>" method="POST" enctype="multipart/form-data" class="flex flex-column gap20">
      <?= csrf_field() ?>

      <?= uiInput("textInput", [
        "name"          => "title",
        "label"         => __("blog.admin.form.title"),
        "value"         => (string)$val("title", ""),
        "required"      => true,
        "wrapContainer" => false,
      ]) ?>

      <?= uiInput("textInput", [
        "name"          => "subtitle",
        "label"         => __("blog.admin.form.subtitle"),
        "value"         => (string)$val("subtitle", ""),
        "required"      => true,
        "wrapContainer" => false,
      ]) ?>

      <div class="np-form-row-3 gap18">
        <?= uiInput("dropdown", [
          "name"          => "category_id",
          "label"         => __("blog.admin.form.category"),
          "value"         => (string)$val("category_id", $defaultCategoryId),
          "options"       => $categoryOptions,
          "searchable"    => false,
          "required"      => true,
          "wrapContainer" => false,
        ]) ?>

        <?= uiInput("textInput", [
          "name"          => "edition_number",
          "label"         => __("blog.admin.form.edition_number"),
          "value"         => (string)$val("edition_number", "ED. N° 105"),
          "wrapContainer" => false,
        ]) ?>

        <?= uiInput("dropdown", [
          "name"          => "status",
          "label"         => __("blog.admin.form.status"),
          "value"         => (string)$val("status", "published"),
          "options"       => $statusOptions,
          "searchable"    => false,
          "required"      => true,
          "wrapContainer" => false,
        ]) ?>
      </div>

      <?= uiInput("textareaInput", [
        "name"          => "excerpt",
        "label"         => __("blog.admin.form.excerpt"),
        "value"         => (string)$val("excerpt", ""),
        "rows"          => 3,
        "required"      => true,
        "wrapContainer" => false,
      ]) ?>

      <?= uiInput("textareaInput", [
        "name"          => "content",
        "label"         => __("blog.admin.form.content"),
        "value"         => (string)$val("content", ""),
        "rows"          => 12,
        "required"      => true,
        "wrapContainer" => false,
      ]) ?>

      <?php _part("Admin.Partes.camposMedios", [
        "presetCovers" => $presetCovers,
        "allTags"      => $allTags,
        "tagsValue"    => (string)$val("tags", ""),
        "captionValue" => (string)$val("cover_caption", ""),
        "coverValue"   => (string)$val("cover_image", "/App/Public/Img/portada-programacion.webp"),
        "isFeatured"   => in_array((string)$val("is_featured", "0"), ["1", "true", "on"], true),
        "isBreaking"   => in_array((string)$val("is_breaking", "0"), ["1", "true", "on"], true),
      ]); ?>

      <?php if (!empty($formErrors) && is_array($formErrors)): ?>
        <ul class="np-field-errors text-size-sm" role="alert">
          <?php foreach ($formErrors as $errList): ?>
            <?php foreach ((array)$errList as $errMsg): ?>
              <li><?= e((string)$errMsg) ?></li>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <div class="pt10">
        <?= uiInput("submitButton", [
          "text"          => __("blog.admin.form.save_btn"),
          "loadingText"   => __("blog.admin.form.saving"),
          "variant"       => "primary",
          "wrapContainer" => false,
        ]) ?>
      </div>
    </form>
  </div>
</section>
