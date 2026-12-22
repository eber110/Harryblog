<?php
/**
 * Cinta de Última Hora con transición editorial tipo pergamino:
 * los despachos aparecen y desaparecen suavemente uno sobre otro sin saltos de layout.
 */
$breaking = array_values($breaking ?? []);
$total = count($breaking);
?>
<section
  class="np-breaking-bar p14 br4 flex flex-row flex-column-sml center-between gap14 text-protected"
  aria-label="<?= e(__("blog.breaking.label")) ?>"
  data-breaking-rotator
  data-breaking-interval="4800"
>
  <span class="np-breaking-tag flex flex-row center-center gap6 x18 bold600">
    <?= svg("Custom/feather-pointed", "x16") ?>
    <span><?= e(__("blog.breaking.label")) ?></span>
  </span>

  <div class="np-breaking-stage" aria-live="polite">
    <?php foreach ($breaking as $idx => $item): ?>
      <div class="np-breaking-slide <?= $idx === 0 ? "is-active" : "" ?>" data-breaking-slide aria-hidden="<?= $idx === 0 ? "false" : "true" ?>">
        <a href="<?= eUrl(langUrl("/articulo/" . (string)$item["slug"])) ?>" class="np-breaking-link x18">
          <?= e((string)$item["title"]) ?>
        </a>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($total > 1): ?>
    <div class="np-breaking-controls flex flex-row center-end gap6" aria-label="Controles de última hora">
      <span class="np-breaking-counter x18 text-muted tabular-nums" data-breaking-counter>1 / <?= e((string)$total) ?></span>
      <button type="button" class="np-breaking-nav-btn flex flex-row center-center" data-breaking-prev aria-label="Noticia anterior">
        <?= svg("arrow-l-l", "x14") ?>
      </button>
      <button type="button" class="np-breaking-nav-btn flex flex-row center-center" data-breaking-next aria-label="Siguiente noticia">
        <?= svg("arrow-r-l", "x14") ?>
      </button>
    </div>
  <?php endif; ?>
</section>
