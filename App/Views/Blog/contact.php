<?php

use Base\Module\Security\FormGuard;
use Base\Module\Session;

/**
 * Cartas al Director — Formulario seguro con FormUiModule, CSRF, FormGuard y MailServiceModule.
 */
$formErrors = $formErrors ?? [];
$editorEmail = (string)($editorEmail ?? AUTHOR_EMAIL);
$editorCity = (string)($editorCity ?? BLOG_EDITION_CITY);
?>
<div class="np-front-layout gap36 text-protected">
  <section class="np-article-main" aria-labelledby="contact-heading">
    <span class="text-size-sm bold500 color2"><?= e(__("blog.contact.eyebrow")) ?></span>
    <h1 id="contact-heading" class="np-page-h1 mt8 mb12"><?= e(__("blog.contact.heading")) ?></h1>
    <p class="text-size-base text-muted line-h15 mb28"><?= e(__("blog.contact.subtitle")) ?></p>

    <div class="np-side-box p28 br4">
      <form action="<?= eUrl(langUrl("/contacto")) ?>" method="POST" class="flex flex-column gap20">
        <?= csrf_field() ?>
        <?= FormGuard::fields("contact_letter") ?>

        <div class="np-form-row-2 gap18">
          <?= uiInput("textInput", [
            "name"          => "name",
            "label"         => __("blog.contact.form_name"),
            "placeholder"   => __("blog.contact.form_name_ph"),
            "value"         => (string)Session::old("name", ""),
            "required"      => true,
            "wrapContainer" => false,
          ]) ?>

          <?= uiInput("textInput", [
            "inputType"     => "email",
            "name"          => "email",
            "label"         => __("blog.contact.form_email"),
            "placeholder"   => __("blog.contact.form_email_ph"),
            "value"         => (string)Session::old("email", ""),
            "required"      => true,
            "wrapContainer" => false,
          ]) ?>
        </div>

        <?= uiInput("textInput", [
          "name"          => "subject",
          "label"         => __("blog.contact.form_subject"),
          "placeholder"   => __("blog.contact.form_subject_ph"),
          "value"         => (string)Session::old("subject", ""),
          "required"      => true,
          "wrapContainer" => false,
        ]) ?>

        <?= uiInput("textLimiter", [
          "name"          => "message",
          "label"         => __("blog.contact.form_message"),
          "placeholder"   => __("blog.contact.form_message_ph"),
          "value"         => (string)Session::old("message", ""),
          "limit"         => 3000,
          "rows"          => 6,
          "required"      => true,
          "wrapContainer" => false,
        ]) ?>

        <?php if (!empty($formErrors) && is_array($formErrors)): ?>
          <ul class="np-field-errors text-size-sm" role="alert">
            <?php foreach ($formErrors as $errList): ?>
              <?php foreach ((array)$errList as $errMsg): ?>
                <li><?= e((string)$errMsg) ?></li>
              <?php endforeach; ?>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <div>
          <?= uiInput("submitButton", [
            "text"          => __("blog.contact.form_submit"),
            "loadingText"   => __("blog.contact.form_loading"),
            "variant"       => "primary",
            "wrapContainer" => false,
          ]) ?>
        </div>
      </form>
    </div>
  </section>

  <aside class="np-front-sidebar" aria-label="<?= e(__("blog.contact.eyebrow")) ?>">
    <div class="np-side-box np-side-box-tinted p24 br4 flex flex-column gap18">
      <h2 class="np-side-heading np-side-h2 pb12"><?= e(AUTHOR_NAME) ?></h2>

      <div>
        <div class="text-size-sm bold500 text-muted"><?= e(__("blog.contact.direct_mail_label")) ?></div>
        <a href="mailto:<?= e($editorEmail) ?>" class="np-inline-link text-size-base bold500"><?= e($editorEmail) ?></a>
      </div>

      <div>
        <div class="text-size-sm bold500 text-muted"><?= e(__("blog.contact.city_label")) ?></div>
        <div class="text-size-base"><?= e($editorCity) ?></div>
      </div>

      <div>
        <div class="text-size-sm bold500 text-muted"><?= e(__("blog.contact.response_label")) ?></div>
        <div class="text-size-base"><?= e($editorCity !== "" ? __("blog.contact.response_value") : "") ?></div>
      </div>
    </div>
  </aside>
</div>
