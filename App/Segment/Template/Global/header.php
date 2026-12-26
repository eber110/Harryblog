<?php

use Base\Module\AuthModule;

$categories = $categories ?? [];
$activeNav = $activeNav ?? "";
$isLogged = AuthModule::check();

$monthsEs = [
  1 => "enero", 2 => "febrero", 3 => "marzo", 4 => "abril",
  5 => "mayo", 6 => "junio", 7 => "julio", 8 => "agosto",
  9 => "septiembre", 10 => "octubre", 11 => "noviembre", 12 => "diciembre",
];
$daysEs = [
  "Sunday" => "Domingo", "Monday" => "Lunes", "Tuesday" => "Martes",
  "Wednesday" => "Miércoles", "Thursday" => "Jueves", "Friday" => "Viernes", "Saturday" => "Sábado",
];
$editionDate = ($daysEs[date("l")] ?? date("l")) . ", " . date("j") . " de " . ($monthsEs[(int)date("n")] ?? date("F")) . " de " . date("Y");
?>
<header class="np-header w100 text-protected">
  <div class="np-utility-bar">
    <div class="container flex flex-row center-between wrap gap12 pt12 pb12">
      <div class="np-utility-meta flex flex-row center-start gap10 text-size-sm">
        <span class="np-meta-item flex flex-row center-start gap8">
          <?= svg("Custom/newspaper", "x16 color2") ?>
          <span><?= e(__("blog.brand.edition_banner")) ?></span>
        </span>
        <span class="np-dot-sep no-phone" aria-hidden="true">·</span>
        <time class="no-phone tabular-nums" datetime="<?= e(date("Y-m-d")) ?>"><?= e($editionDate) ?></time>
      </div>

      <div class="np-utility-actions flex flex-row center-end gap10">
        <a href="<?= eUrl(langUrl("/archivo")) ?>" class="np-util-btn flex flex-row center-center gap8 text-size-sm" aria-label="<?= e(__("blog.nav.search_trigger")) ?>">
          <?= svg("Custom/magnifying-glass", "x16") ?>
          <span class="no-phone"><?= e(__("blog.nav.search_trigger")) ?></span>
        </a>

        <button type="button" class="dark-mode-toggle np-util-btn flex flex-row center-center" aria-label="<?= e(__("blog.nav.theme_toggle")) ?>">
          <span class="np-icon-sun"><?= svg("sun", "x18") ?></span>
          <span class="np-icon-moon"><?= svg("moon", "x18") ?></span>
        </button>

        <a href="<?= eUrl(langUrl($isLogged ? "/redaccion" : "/redaccion/acceso")) ?>" class="np-util-btn flex flex-row center-center gap8 text-size-sm" aria-label="<?= e(__("blog.nav.newsroom")) ?>" data-no-transition>
          <?= svg($isLogged ? "file-pen" : "lock", "x16") ?>
          <span class="no-phone"><?= e(__("blog.nav.newsroom")) ?></span>
        </a>
      </div>
    </div>
  </div>

  <div class="container np-masthead-wrap">
    <div class="np-masthead-grid">
      <div class="np-masthead-side np-masthead-left no-phone">
        <div class="np-seal-box p14">
          <div class="text-size-sm bold500 tabular-nums"><?= e(__("blog.brand.volume_prefix")) ?><?= e(date("Y")) ?></div>
          <div class="text-size-sm text-muted mt4"><?= e(__("blog.brand.price_tag")) ?></div>
        </div>
      </div>

      <div class="np-masthead-center text-c">
        <a href="<?= eUrl(langUrl("/")) ?>" class="np-masthead-link">
          <span class="np-masthead-title fontMasthead"><?= e(__("blog.brand.name")) ?></span>
        </a>
        <p class="np-masthead-tagline text-size-base mt14"><?= e(__("blog.brand.tagline")) ?></p>
      </div>

      <div class="np-masthead-side np-masthead-right no-phone">
        <div class="np-seal-box p14 text-r">
          <div class="text-size-sm bold500"><?= e(AUTHOR_SHORT) ?></div>
          <div class="text-size-sm text-muted mt4"><?= e(BLOG_EDITION_CITY) ?></div>
        </div>
      </div>
    </div>

    <div class="np-double-rule" aria-hidden="true"></div>

    <div class="np-nav-bar flex flex-row center-between pt14 pb14">
      <button
        type="button"
        id="np-mobile-menu-btn"
        class="np-mobile-toggle modal-btn animated flex flex-row center-center gap10 text-size-sm w100"
        aria-label="<?= e(__("blog.nav.open_menu")) ?>"
      >
        <?= svg("bars", "x20 color2") ?>
        <span><?= e(__("blog.home.sections_heading")) ?></span>
      </button>

      <div class="hidden">
        <div class="np-sections-sheet p24 br4">
          <div class="np-sheet-head flex flex-row center-between gap12 pb14">
            <div>
              <div class="fontMasthead np-sheet-brand"><?= e(__("blog.brand.name")) ?></div>
              <h2 class="text-size-sm text-muted mt4"><?= e(__("blog.home.sections_heading")) ?></h2>
            </div>
            <button
              type="button"
              class="modal-close-button np-sheet-close flex flex-row center-center"
              aria-label="<?= e(__("blog.nav.close_menu")) ?>"
            >
              <?= svg("xmark", "x18") ?>
            </button>
          </div>

          <div class="np-double-rule mb16" aria-hidden="true"></div>

          <nav aria-label="<?= e(__("blog.nav.main_label")) ?>">
            <ul class="np-sheet-nav-list flex flex-column gap8">
              <li class="np-sheet-nav-item" data-stagger="1">
                <a href="<?= eUrl(langUrl("/")) ?>" class="np-sheet-nav-link flex flex-row center-between gap12 <?= $activeNav === "home" ? "is-active" : "" ?>" <?= $activeNav === "home" ? 'aria-current="page"' : "" ?>>
                  <span class="flex flex-row center-start gap10">
                    <?= svg("Custom/newspaper", "x18 color2") ?>
                    <span><?= e(__("blog.nav.front_page")) ?></span>
                  </span>
                  <?= svg("arrow-r-l", "x14") ?>
                </a>
              </li>
              <?php $staggerIdx = 2; ?>
              <?php foreach ($categories as $cat): ?>
                <?php $slug = (string)($cat["slug"] ?? ""); ?>
                <li class="np-sheet-nav-item" data-stagger="<?= e((string)$staggerIdx++) ?>">
                  <a href="<?= eUrl(langUrl("/seccion/" . $slug)) ?>" class="np-sheet-nav-link flex flex-row center-between gap12 <?= $activeNav === $slug ? "is-active" : "" ?>" <?= $activeNav === $slug ? 'aria-current="page"' : "" ?>>
                    <span class="flex flex-row center-start gap10">
                      <?= svg((string)($cat["icon"] ?? "Custom/newspaper"), "x18 color2") ?>
                      <span><?= e((string)($cat["name"] ?? "")) ?></span>
                    </span>
                    <span class="text-size-sm text-muted tabular-nums"><?= e((string)($cat["edition_code"] ?? "")) ?></span>
                  </a>
                </li>
              <?php endforeach; ?>
              <li class="np-sheet-nav-item" data-stagger="<?= e((string)$staggerIdx++) ?>">
                <a href="<?= eUrl(langUrl("/archivo")) ?>" class="np-sheet-nav-link flex flex-row center-between gap12 <?= $activeNav === "archive" ? "is-active" : "" ?>" <?= $activeNav === "archive" ? 'aria-current="page"' : "" ?>>
                  <span class="flex flex-row center-start gap10">
                    <?= svg("Custom/magnifying-glass", "x18 color2") ?>
                    <span><?= e(__("blog.nav.archive")) ?></span>
                  </span>
                  <?= svg("arrow-r-l", "x14") ?>
                </a>
              </li>
              <li class="np-sheet-nav-item" data-stagger="<?= e((string)$staggerIdx++) ?>">
                <a href="<?= eUrl(langUrl("/sobre-el-autor")) ?>" class="np-sheet-nav-link flex flex-row center-between gap12 <?= $activeNav === "about" ? "is-active" : "" ?>" <?= $activeNav === "about" ? 'aria-current="page"' : "" ?>>
                  <span class="flex flex-row center-start gap10">
                    <?= svg("Custom/feather-pointed", "x18 color2") ?>
                    <span><?= e(__("blog.nav.about")) ?></span>
                  </span>
                  <?= svg("arrow-r-l", "x14") ?>
                </a>
              </li>
              <li class="np-sheet-nav-item" data-stagger="<?= e((string)$staggerIdx++) ?>">
                <a href="<?= eUrl(langUrl("/contacto")) ?>" class="np-sheet-nav-link flex flex-row center-between gap12 <?= $activeNav === "contact" ? "is-active" : "" ?>" <?= $activeNav === "contact" ? 'aria-current="page"' : "" ?>>
                  <span class="flex flex-row center-start gap10">
                    <?= svg("email", "x18 color2") ?>
                    <span><?= e(__("blog.nav.contact")) ?></span>
                  </span>
                  <?= svg("arrow-r-l", "x14") ?>
                </a>
              </li>
            </ul>
          </nav>

          <div class="np-single-rule mt16 mb16" aria-hidden="true"></div>
          <div class="np-sheet-footer flex flex-row wrap center-between gap10 text-size-sm text-muted">
            <span><?= e(AUTHOR_SHORT) ?> · <?= e(BLOG_EDITION_CITY) ?></span>
            <a href="<?= eUrl(langUrl($isLogged ? "/redaccion" : "/redaccion/acceso")) ?>" class="np-inline-link np-sheet-footer-link bold500">
              <?= e(__("blog.nav.newsroom")) ?>
            </a>
          </div>
        </div>
      </div>

      <nav id="np-primary-nav" class="np-primary-nav w100" aria-label="<?= e(__("blog.nav.main_label")) ?>">
        <ul class="np-nav-list flex flex-row center-center wrap gap6">
          <li>
            <a href="<?= eUrl(langUrl("/")) ?>" class="np-nav-link <?= $activeNav === "home" ? "is-active" : "" ?>" <?= $activeNav === "home" ? 'aria-current="page"' : "" ?>>
              <?= e(__("blog.nav.front_page")) ?>
            </a>
          </li>
          <?php foreach ($categories as $cat): ?>
            <?php $slug = (string)($cat["slug"] ?? ""); ?>
            <li>
              <a href="<?= eUrl(langUrl("/seccion/" . $slug)) ?>" class="np-nav-link <?= $activeNav === $slug ? "is-active" : "" ?>" <?= $activeNav === $slug ? 'aria-current="page"' : "" ?>>
                <?= e((string)($cat["name"] ?? "")) ?>
              </a>
            </li>
          <?php endforeach; ?>
          <li>
            <a href="<?= eUrl(langUrl("/archivo")) ?>" class="np-nav-link <?= $activeNav === "archive" ? "is-active" : "" ?>" <?= $activeNav === "archive" ? 'aria-current="page"' : "" ?>>
              <?= e(__("blog.nav.archive")) ?>
            </a>
          </li>
          <li>
            <a href="<?= eUrl(langUrl("/sobre-el-autor")) ?>" class="np-nav-link <?= $activeNav === "about" ? "is-active" : "" ?>" <?= $activeNav === "about" ? 'aria-current="page"' : "" ?>>
              <?= e(__("blog.nav.about")) ?>
            </a>
          </li>
          <li>
            <a href="<?= eUrl(langUrl("/contacto")) ?>" class="np-nav-link <?= $activeNav === "contact" ? "is-active" : "" ?>" <?= $activeNav === "contact" ? 'aria-current="page"' : "" ?>>
              <?= e(__("blog.nav.contact")) ?>
            </a>
          </li>
        </ul>
      </nav>
    </div>

    <div class="np-single-rule" aria-hidden="true"></div>
  </div>
</header>
