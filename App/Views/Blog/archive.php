<?php
/**
 * Hemeroteca — buscador y archivo filtrable por palabra clave y sección.
 */
$paginated = $paginated ?? ["data" => [], "total" => 0, "from" => 0, "to" => 0];
$articles = $paginated["data"] ?? [];
$searchQuery = (string)($searchQuery ?? "");
$activeSection = (string)($activeSection ?? "");
$categories = $categories ?? [];

$sectionOptions = [
  ["value" => "", "label" => __("blog.archive.all_sections")],
];
foreach ($categories as $cat) {
  $sectionOptions[] = [
    "value" => (string)$cat["slug"],
    "label" => (string)$cat["name"],
  ];
}
?>
<section class="text-protected" aria-labelledby="archive-heading">
  <header class="np-section-banner pb24 mb28">
    <h1 id="archive-heading" class="np-page-h1 mb8"><?= e(__("blog.archive.heading")) ?></h1>
    <p class="text-size-base text-muted"><?= e(__("blog.archive.subtitle")) ?></p>
  </header>

  <form action="<?= eUrl(langUrl("/archivo")) ?>" method="GET" class="np-side-box p24 br4 mb28">
    <div class="np-archive-form gap18">
      <?= uiInput("textInput", [
        "inputType"     => "search",
        "name"          => "q",
        "label"         => __("blog.archive.search_label"),
        "placeholder"   => __("blog.archive.search_ph"),
        "value"         => $searchQuery,
        "wrapContainer" => false,
      ]) ?>

      <?= uiInput("dropdown", [
        "name"          => "seccion",
        "label"         => __("blog.home.sections_heading"),
        "value"         => $activeSection,
        "placeholder"   => __("blog.archive.all_sections"),
        "options"       => $sectionOptions,
        "searchable"    => false,
        "wrapContainer" => false,
      ]) ?>

      <div class="flex flex-row center-start gap10 np-archive-actions">
        <button type="submit" class="np-btn-primary flex flex-row center-center gap8 text-size-sm">
          <?= svg("Custom/magnifying-glass", "x16") ?>
          <span><?= e(__("blog.archive.search_btn")) ?></span>
        </button>
        <?php if ($searchQuery !== "" || $activeSection !== ""): ?>
          <a href="<?= eUrl(langUrl("/archivo")) ?>" class="np-btn-secondary text-size-sm">
            <?= e(__("blog.archive.clear_filters")) ?>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <?php if ((int)($paginated["total"] ?? 0) > 0): ?>
    <p class="text-size-sm text-muted mb20 tabular-nums">
      <?= e(__("blog.archive.results_summary", [
        "from"  => (int)($paginated["from"] ?? 1),
        "to"    => (int)($paginated["to"] ?? count($articles)),
        "total" => (int)($paginated["total"] ?? count($articles)),
      ])) ?>
    </p>
    <div class="np-articles-grid np-articles-grid-3 gap28">
      <?php _each("Blog.Partes.tarjetaArticulo", $articles, "article"); ?>
    </div>
    <?php _part("Blog.Partes.paginacion", [
      "paginated"  => $paginated,
      "baseUrl"    => langUrl("/archivo"),
      "queryExtra" => ["q" => $searchQuery, "seccion" => $activeSection],
    ]); ?>
  <?php else: ?>
    <div class="np-side-box p32 text-c">
      <p class="text-size-base text-muted"><?= e(__("blog.archive.no_results")) ?></p>
    </div>
  <?php endif; ?>
</section>
