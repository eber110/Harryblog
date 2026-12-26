<?php
/**
 * Cinta de Última Hora con transición editorial tipo pergamino:
 * los despachos aparecen y desaparecen suavemente uno sobre otro sin saltos de layout.
 */
$breaking = array_values($breaking ?? []);
$total = count($breaking);
?>
<section
  class="np-breaking-bar p14 br4 flex flex-row center-between gap14 text-protected pt-slider pt-ink pt-origin-center"
  aria-label="<?= e(__("blog.breaking.label")) ?>"
  data-pt-autoplay="true"
  data-pt-interval="6600"
  data-pt-duration-in="1650"
  data-pt-duration-out="850"
  data-pt-overlap="520"
>
  <span class="np-breaking-tag flex flex-row center-center gap6 text-size-sm bold500">
    <?= svg("Custom/feather-pointed", "x16") ?>
    <span><?= e(__("blog.breaking.label")) ?></span>
  </span>

  <div class="np-breaking-stage pt-stage" aria-live="polite">
    <?php foreach ($breaking as $idx => $item): ?>
      <div class="np-breaking-slide pt-slide <?= $idx === 0 ? "is-active" : "" ?>" aria-hidden="<?= $idx === 0 ? "false" : "true" ?>">
        <a href="<?= eUrl(langUrl("/articulo/" . (string)$item["slug"])) ?>" class="np-breaking-link text-size-sm">
          <?= e((string)$item["title"]) ?>
        </a>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($total > 1): ?>
    <div class="np-breaking-controls flex flex-row center-end gap6" aria-label="<?= e(__("blog.breaking.controls_aria")) ?>">
      <span class="np-breaking-counter pt-counter text-size-sm text-muted tabular-nums">1 / <?= e((string)$total) ?></span>
      <button type="button" class="np-breaking-nav-btn pt-prev flex flex-row center-center" aria-label="<?= e(__("blog.breaking.prev_aria")) ?>">
        <?= svg("arrow-l-l", "x14") ?>
      </button>
      <button type="button" class="np-breaking-nav-btn pt-next flex flex-row center-center" aria-label="<?= e(__("blog.breaking.next_aria")) ?>">
        <?= svg("arrow-r-l", "x14") ?>
      </button>
    </div>
  <?php endif; ?>
</section>
