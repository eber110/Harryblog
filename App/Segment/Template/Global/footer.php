<?php

$categories = $categories ?? [];
?>
<footer class="np-footer w100 mt48 text-protected">
  <div class="container pt40 pb40">
    <div class="np-double-rule mb28" aria-hidden="true"></div>

    <div class="np-footer-grid gap32 pb28">
      <div class="np-footer-col">
        <a href="<?= eUrl(langUrl("/")) ?>" class="np-footer-brand fontMasthead"><?= e(__("blog.brand.name")) ?></a>
        <p class="text-size-sm text-muted mt14 line-h15"><?= e(__("blog.brand.motto")) ?></p>
        <p class="text-size-sm text-muted mt14">
          <?= e(AUTHOR_NAME) ?> · <a href="mailto:<?= e(AUTHOR_EMAIL) ?>" class="np-inline-link"><?= e(AUTHOR_EMAIL) ?></a>
        </p>
      </div>

      <div class="np-footer-col">
        <h2 class="np-footer-heading text-size-lg bold500 mb14"><?= e(__("blog.home.sections_heading")) ?></h2>
        <nav aria-label="<?= e(__("blog.nav.footer_label")) ?>">
          <ul class="np-footer-links flex flex-column gap10 text-size-sm">
            <?php foreach ($categories as $cat): ?>
              <li>
                <a href="<?= eUrl(langUrl("/seccion/" . (string)$cat["slug"])) ?>" class="np-footer-link">
                  <?= e((string)$cat["name"]) ?>
                </a>
              </li>
            <?php endforeach; ?>
            <li><a href="<?= eUrl(langUrl("/archivo")) ?>" class="np-footer-link"><?= e(__("blog.nav.archive")) ?></a></li>
            <li><a href="<?= eUrl("/rss.xml") ?>" class="np-footer-link flex flex-row center-start gap8"><?= svg("Custom/rss", "x16 color2") ?><span><?= e(__("blog.nav.rss")) ?></span></a></li>
          </ul>
        </nav>
      </div>

      <div class="np-footer-col">
        <h2 class="np-footer-heading text-size-lg bold500 mb14"><?= e(__("blog.about.profiles_title")) ?></h2>
        <ul class="np-footer-links flex flex-column gap10 text-size-sm">
          <li>
            <a href="<?= eUrl(AUTHOR_WEBSITE) ?>" target="_blank" rel="noopener noreferrer" class="np-footer-link flex flex-row center-start gap8">
              <?= svg("globe", "x16") ?><span>ebersanchez.cl</span>
            </a>
          </li>
          <li>
            <a href="<?= eUrl(SOCIAL_GITHUB) ?>" target="_blank" rel="noopener noreferrer" class="np-footer-link flex flex-row center-start gap8">
              <?= svg("github", "x16") ?><span>GitHub (@eber110)</span>
            </a>
          </li>
          <li>
            <a href="<?= eUrl(SOCIAL_TWITTER) ?>" target="_blank" rel="noopener noreferrer" class="np-footer-link flex flex-row center-start gap8">
              <?= svg("x", "x16") ?><span>X (@eberestudio)</span>
            </a>
          </li>
          <li>
            <a href="<?= eUrl(SOCIAL_LINKEDIN) ?>" target="_blank" rel="noopener noreferrer" class="np-footer-link flex flex-row center-start gap8">
              <?= svg("linkedin", "x16") ?><span>LinkedIn</span>
            </a>
          </li>
          <li>
            <a href="<?= eUrl(langUrl("/contacto")) ?>" class="np-footer-link flex flex-row center-start gap8">
              <?= svg("email", "x16") ?><span><?= e(__("blog.nav.contact")) ?></span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="np-single-rule mt20 mb20" aria-hidden="true"></div>

    <div class="flex flex-row flex-column-sml center-between gap14 text-size-sm text-muted">
      <span><?= e(__("blog.brand.copyright", ["year" => date("Y")])) ?></span>
      <span><?= e(__("blog.brand.powered_by")) ?></span>
    </div>
  </div>
</footer>
