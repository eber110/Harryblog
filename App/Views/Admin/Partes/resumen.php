<?php

use Base\Module\GraphicsModule;

/**
 * Plantilla del componente Admin.ResumenEditorial con KPIs y gráficos nativos OKLCH (_chart).
 */
$stats = $stats ?? [];
$barsByCategory = $barsByCategory ?? [];
$subsCount = (int)($subsCount ?? 0);
$messagesCount = (int)($messagesCount ?? 0);

GraphicsModule::configStyle([
  "color"          => "--back-color2",
  "colorLabel"     => "--text-secondary",
  "axisLabel"      => "--text-primary",
  "axisLabelSize"  => 15,
  "yLabelPosition" => "[default],[30, 70, start]",
  "transition"     => 400,
  "tooltip"        => true,
]);
?>
<div class="flex flex-column gap28 text-protected">
  <div class="np-kpi-grid gap18">
    <div class="np-side-box p20 br4">
      <div class="x18 text-muted"><?= e(__("blog.admin.kpi_articles")) ?></div>
      <div class="x32 bold600 mt8 tabular-nums"><?= e((string)(int)($stats["total"] ?? 0)) ?></div>
    </div>
    <div class="np-side-box p20 br4">
      <div class="x18 text-muted"><?= e(__("blog.admin.kpi_views")) ?></div>
      <div class="x32 bold600 mt8 tabular-nums"><?= e(number_format((int)($stats["total_views"] ?? 0), 0, ",", ".")) ?></div>
    </div>
    <div class="np-side-box p20 br4">
      <div class="x18 text-muted"><?= e(__("blog.admin.kpi_shares")) ?></div>
      <div class="x32 bold600 mt8 tabular-nums"><?= e(number_format((int)($stats["total_shares"] ?? 0), 0, ",", ".")) ?></div>
    </div>
    <div class="np-side-box p20 br4">
      <div class="x18 text-muted"><?= e(__("blog.admin.kpi_subscribers")) ?></div>
      <div class="x32 bold600 mt8 tabular-nums"><?= e((string)$subsCount) ?></div>
    </div>
    <div class="np-side-box p20 br4">
      <div class="x18 text-muted"><?= e(__("blog.admin.kpi_messages")) ?></div>
      <div class="x32 bold600 mt8 tabular-nums"><?= e((string)$messagesCount) ?></div>
    </div>
  </div>

  <div class="np-side-box p24 br4">
    <h2 class="np-side-heading np-icon-heading x22 bold600 pb12 mb20 flex flex-row center-start gap10">
      <?= svg("chart-column-solid", "x20 color2") ?>
      <span><?= e(__("blog.admin.chart_views_title")) ?></span>
    </h2>
    <div class="np-chart-wrap">
      <?php _chart("horizontalBars", [
        "bars"           => $barsByCategory,
        "color"          => "--back-color2",
        "axisLabelSize"  => 15,
        "yLabelPosition" => "[default],[30, 70, start]",
        "barHeight"      => 26,
        "rx"             => 4,
      ]); ?>
    </div>
  </div>
</div>
