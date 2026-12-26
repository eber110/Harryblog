<?php
/**
 * Barra editorial compacta y equilibrada de compartición social (ShareButtonModule).
 * Incluye únicamente redes compatibles con enlace directo de noticias (sin TikTok ni Instagram).
 */
$shareLinks = $shareLinks ?? [];
$articleUrl = (string)($articleUrl ?? "");
$articleSlug = (string)($articleSlug ?? "");
$sharesCount = (int)($sharesCount ?? 0);
?>
<section
  class="np-share-strip pt18 pb18 mt28 mb28 text-protected"
  aria-labelledby="share-dispatch-heading"
  data-share-panel
  data-share-slug="<?= e($articleSlug) ?>"
  data-share-endpoint="<?= eUrl(langUrl("/api/v1/articulos/" . $articleSlug . "/compartir")) ?>"
>
  <div class="flex flex-row flex-column-sml center-between gap10 mb14">
    <h2 id="share-dispatch-heading" class="np-icon-heading text-size-sm bold500 flex flex-row center-start gap8">
      <?= svg("share-node", "x16 color2") ?>
      <span><?= e(__("blog.share.heading")) ?></span>
    </h2>
    <span class="np-share-counter text-size-sm text-muted tabular-nums" data-share-counter>
      <?= e(__("blog.article.shares_label", ["count" => number_format($sharesCount, 0, ",", ".")])) ?>
    </span>
  </div>

  <div class="np-share-row flex flex-row wrap center-start gap8">
    <?php foreach ($shareLinks as $item): ?>
      <a
        href="<?= eUrl((string)$item["url"]) ?>"
        <?php if (!empty($item["external"])): ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
        class="np-share-pill flex flex-row center-center gap6 text-size-sm focus-ring2"
        data-share-network="<?= e((string)$item["key"]) ?>"
        aria-label="<?= e(__("blog.share.share_on", ["network" => (string)$item["label"]])) ?>"
      >
        <?= svg((string)$item["icon"], "x15") ?>
        <span><?= e((string)$item["label"]) ?></span>
      </a>
    <?php endforeach; ?>

    <button
      type="button"
      class="np-share-pill np-share-copy flex flex-row center-center gap6 text-size-sm focus-ring2"
      data-copy-url="<?= eUrl($articleUrl) ?>"
      data-copied-text="<?= e(__("blog.share.link_copied")) ?>"
    >
      <?= svg("Custom/copy", "x15") ?>
      <span><?= e(__("blog.share.copy_link")) ?></span>
    </button>
  </div>
</section>
