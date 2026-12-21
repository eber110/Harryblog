<?php

namespace App\Controllers;

use App\Models\CategoryModels;
use App\Models\ContactMessageModels;
use App\Models\SubscriberModels;
use Base\Control\Control;
use Base\Module\HttpPostModule;
use Base\Module\MailServiceModule;
use Base\Module\Security\FormGuard;
use Base\Module\Session;
use Base\Module\ValidatorModule;

/**
 * Controlador de correspondencia (Cartas al Director) y suscripciones al boletín.
 * Integra FormUiModule, FormGuard anti-spam y MailServiceModule apuntando a contacto@ebersanchez.cl.
 */
class InteractionControllers extends Control
{
  protected ?string $layout = "layouts.main";

  /**
   * Muestra el formulario de Cartas al Director.
   *
   * @return mixed
   */
  public function contact()
  {
    $categories = CategoryModels::allOrdered();

    return view("Blog.contact", [
      "categories"  => $categories,
      "activeNav"   => "contact",
      "formErrors"  => Session::getFlash("contact_errors") ?? [],
      "editorEmail" => AUTHOR_EMAIL,
      "editorCity"  => BLOG_EDITION_CITY,
    ])
      ->layout($this->layout)
      ->seo([
        "title"       => __("blog.contact.seo_title"),
        "description" => __("blog.contact.seo_description"),
      ]);
  }

  /**
   * Procesa y envía una Carta al Director hacia contacto@ebersanchez.cl.
   *
   * @return void
   */
  public function sendContact(): void
  {
    $post = HttpPostModule::getPost();
    $contactUrl = langUrl("/contacto");

    $guard = FormGuard::verify("contact_letter", $post, [
      "min_seconds" => 0,
      "check_mx"    => false,
    ]);

    if (!$guard["ok"]) {
      Session::flashOld($post);
      Session::flash("error", __("blog.contact.guard_blocked"));
      $this->redirect($contactUrl);
      return;
    }

    $validation = ValidatorModule::validate($post, [
      "name"    => "required|string|min_length:2|max_length:80",
      "email"   => "required|email|max_length:160",
      "subject" => "required|string|min_length:3|max_length:140",
      "message" => "required|string|min_length:10|max_length:3000",
    ]);

    if (!$validation["valid"]) {
      Session::flashOld($post);
      Session::flash("contact_errors", $validation["errors"]);
      Session::flash("error", __("blog.contact.invalid"));
      $this->redirect($contactUrl);
      return;
    }

    $clean = $validation["validated"];
    $safeSubject = FormGuard::safeMailSubject(
      __("blog.brand.name"),
      (string)$clean["subject"],
      60
    );

    $mailer = new MailServiceModule();
    $mailSent = $mailer->sendView(
      to: AUTHOR_EMAIL,
      subject: $safeSubject,
      viewPath: "Email.contacto",
      data: [
        "name"    => trim((string)$clean["name"]),
        "email"   => strtolower(trim((string)$clean["email"])),
        "subject" => trim((string)$clean["subject"]),
        "message" => trim((string)$clean["message"]),
        "sentAt"  => date("d/m/Y H:i"),
      ],
      options: [
        "replyTo" => strtolower(trim((string)$clean["email"])),
      ]
    );

    ContactMessageModels::createMessage([
      "name"      => trim((string)$clean["name"]),
      "email"     => strtolower(trim((string)$clean["email"])),
      "subject"   => trim((string)$clean["subject"]),
      "message"   => trim((string)$clean["message"]),
      "mail_sent" => $mailSent ? 1 : 0,
    ]);

    $driver = strtolower((string)($_ENV["MAIL_DRIVER"] ?? "log"));
    $flashKey = $driver === "smtp" ? "blog.contact.sent_success" : "blog.contact.sent_logged";
    Session::flash("success", __($flashKey));
    $this->redirect($contactUrl);
  }

  /**
   * Registra un suscriptor al boletín y despacha correo de bienvenida vía MailServiceModule.
   *
   * @return void
   */
  public function subscribe(): void
  {
    $post = HttpPostModule::getPost();
    $backUrl = langUrl("/");

    $guard = FormGuard::verify("newsletter_subscribe", $post, [
      "min_seconds" => 0,
      "check_mx"    => false,
    ]);

    if (!$guard["ok"]) {
      Session::flash("error", __("blog.contact.guard_blocked"));
      $this->redirect($backUrl);
      return;
    }

    $validation = ValidatorModule::validate($post, [
      "email" => "required|email|max_length:160",
      "name"  => "string|max_length:80",
    ]);

    if (!$validation["valid"]) {
      Session::flash("error", __("blog.newsletter.invalid_email"));
      $this->redirect($backUrl);
      return;
    }

    $clean = $validation["validated"];
    $email = strtolower(trim((string)$clean["email"]));
    $name = trim((string)($clean["name"] ?? ""));

    $result = SubscriberModels::subscribe($email, $name);

    if ($result["created"]) {
      $mailer = new MailServiceModule();
      $mailer->sendView(
        to: $email,
        subject: __("blog.mail.welcome_subject"),
        viewPath: "Email.bienvenida",
        data: [
          "name"    => $name !== "" ? $name : $email,
          "siteUrl" => defined("DOMAIN") ? (string)DOMAIN : "http://harry",
        ],
        options: [
          "replyTo" => AUTHOR_EMAIL,
        ]
      );
      Session::flash("success", __("blog.newsletter.success_new"));
    } else {
      Session::flash("warning", __("blog.newsletter.success_exists"));
    }

    $this->redirect($backUrl);
  }
}
