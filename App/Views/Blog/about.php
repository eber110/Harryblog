<?php
/**
 * Página Sobre el Editor — Eber Sánchez Cornejo y colofón técnico de El Profeta del Código.
 */
$editor = $editor ?? [];
?>
<div class="np-front-layout gap36 text-protected">
  <article class="np-article-main">
    <span class="text-size-sm bold500 color2"><?= e(__("blog.about.eyebrow")) ?></span>
    <h1 class="np-page-h1 mt8 mb16"><?= e(__("blog.about.heading")) ?></h1>
    <p class="np-lead-subtitle text-size-lg mb28"><?= e(__("blog.about.lead")) ?></p>

    <div class="post-content np-article-body mb32">
      <p class="np-dropcap"><?= e(__("blog.about.bio_p1")) ?></p>
      <p><?= e(__("blog.about.bio_p2")) ?></p>

      <h2><?= e(__("blog.about.stack_title")) ?></h2>
      <ul>
        <li><?= e(__("blog.about.stack_items.mvc")) ?></li>
        <li><?= e(__("blog.about.stack_items.assets")) ?></li>
        <li><?= e(__("blog.about.stack_items.share")) ?></li>
        <li><?= e(__("blog.about.stack_items.mail")) ?></li>
      </ul>
    </div>

    <section class="np-side-box p28 br4" aria-labelledby="profiles-heading">
      <h2 id="profiles-heading" class="np-panel-h2 mb18"><?= e(__("blog.about.profiles_title")) ?></h2>
      <div class="flex flex-row wrap gap12">
        <a href="<?= eUrl((string)($editor["website"] ?? AUTHOR_WEBSITE)) ?>" target="_blank" rel="noopener noreferrer" class="np-share-pill flex flex-row center-center gap8 text-size-sm">
          <?= svg("globe", "x16") ?><span>ebersanchez.cl</span>
        </a>
        <a href="<?= eUrl((string)($editor["github"] ?? SOCIAL_GITHUB)) ?>" target="_blank" rel="noopener noreferrer" class="np-share-pill flex flex-row center-center gap8 text-size-sm">
          <?= svg("github", "x16") ?><span>GitHub</span>
        </a>
        <a href="<?= eUrl((string)($editor["twitter"] ?? SOCIAL_TWITTER)) ?>" target="_blank" rel="noopener noreferrer" class="np-share-pill flex flex-row center-center gap8 text-size-sm">
          <?= svg("x", "x16") ?><span>X (@eberestudio)</span>
        </a>
        <a href="<?= eUrl((string)($editor["linkedin"] ?? SOCIAL_LINKEDIN)) ?>" target="_blank" rel="noopener noreferrer" class="np-share-pill flex flex-row center-center gap8 text-size-sm">
          <?= svg("linkedin", "x16") ?><span>LinkedIn</span>
        </a>
        <a href="<?= eUrl(langUrl("/contacto")) ?>" class="np-btn-primary flex flex-row center-center gap8 text-size-sm">
          <?= svg("email", "x16") ?><span><?= e(__("blog.about.cta_contact")) ?></span>
        </a>
      </div>
    </section>
  </article>

  <aside class="np-front-sidebar" aria-label="<?= e(__("blog.sidebar.most_read")) ?>">
    <?php _component("Blog.SidebarEdicion", ["limit" => 4, "showNewsletter" => true]); ?>
  </aside>
</div>
