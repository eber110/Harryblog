<?php

use Base\Module\Session;

/**
 * Pantalla de acceso a la Sala de Redacción (AuthModule).
 */
?>
<section class="np-login-wrap pt32 pb32 text-protected" aria-labelledby="login-heading">
  <div class="np-side-box p32 br4">
    <div class="text-c pb20 mb24 np-border-bottom">
      <div class="flex flex-row center-center mb10"><?= svg("lock", "x28 color2") ?></div>
      <h1 id="login-heading" class="np-login-h1"><?= e(__("blog.admin.login_title")) ?></h1>
      <p class="text-size-sm text-muted mt8"><?= e(__("blog.admin.login_subtitle")) ?></p>
    </div>

    <form action="<?= eUrl(langUrl("/redaccion/acceso")) ?>" method="POST" class="flex flex-column gap18">
      <?= csrf_field() ?>

      <?= uiInput("textInput", [
        "inputType"     => "email",
        "name"          => "email",
        "label"         => __("blog.admin.email_label"),
        "placeholder"   => AUTHOR_EMAIL,
        "value"         => (string)Session::old("email", AUTHOR_EMAIL),
        "required"      => true,
        "wrapContainer" => false,
      ]) ?>

      <?= uiInput("passwordInput", [
        "name"          => "password",
        "label"         => __("blog.admin.password_label"),
        "required"      => true,
        "wrapContainer" => false,
      ]) ?>

      <div class="pt8">
        <?= uiInput("submitButton", [
          "text"          => __("blog.admin.login_btn"),
          "loadingText"   => __("blog.admin.login_loading"),
          "variant"       => "primary",
          "class"         => "w100",
          "wrapContainer" => false,
        ]) ?>
      </div>
    </form>
  </div>
</section>
