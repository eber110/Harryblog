<?php
/**
 * Paginación reutilizable para secciones y hemeroteca.
 */
$paginated = $paginated ?? [];
$current = (int)($paginated["current_page"] ?? 1);
$last = (int)($paginated["last_page"] ?? 1);
$baseUrl = (string)($baseUrl ?? langUrl("/archivo"));
$queryExtra = (array)($queryExtra ?? []);

if ($last <= 1) {
  return;
}

$buildPageUrl = static function (int $p) use ($baseUrl, $queryExtra): string {
  $params = array_merge($queryExtra, ["page" => $p]);
  $params = array_filter($params, static fn($v) => $v !== "" && $v !== null);
  return $baseUrl . "?" . http_build_query($params);
};
?>
<nav class="np-pagination flex flex-row center-between gap12 mt32 pt20 text-protected" aria-label="<?= e(__("blog.archive.pagination_aria")) ?>">
  <?php if ($current > 1): ?>
    <a href="<?= eUrl($buildPageUrl($current - 1)) ?>" class="np-btn-secondary flex flex-row center-center gap8 text-size-sm">
      <?= svg("arrow-l-l", "x16") ?>
      <span><?= e(__("blog.archive.page_prev")) ?></span>
    </a>
  <?php else: ?>
    <span></span>
  <?php endif; ?>

  <span class="text-size-sm text-muted tabular-nums">
    <?= e(__("blog.archive.page_indicator", ["current" => $current, "last" => $last])) ?>
  </span>

  <?php if ($current < $last): ?>
    <a href="<?= eUrl($buildPageUrl($current + 1)) ?>" class="np-btn-secondary flex flex-row center-center gap8 text-size-sm">
      <span><?= e(__("blog.archive.page_next")) ?></span>
      <?= svg("arrow-r-l", "x16") ?>
    </a>
  <?php else: ?>
    <span></span>
  <?php endif; ?>
</nav>
