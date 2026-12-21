<?php

declare(strict_types=1);

require_once dirname(__DIR__) . "/bootstrap.php";

use App\Models\ArticleModels;
use App\Models\CategoryModels;
use App\Models\TagModels;
use App\Services\SocialShareService;
use Base\Builder\Builder;
use Base\Module\AnalyticsModule;
use Base\Module\MailServiceModule;
use Base\Module\SecurityModule;

$runner = new ModularSuiteRunner("Unit/BlogEditorial");

$runner->test("SocialShareService incluye solo redes con enlace compartible y excluye TikTok e Instagram", static function (ModularSuiteRunner $r): void {
  $links = SocialShareService::buildArticleLinks(
    "http://harry/articulo/php-84-regreso-arquitecturas-ligeras-sin-dependencias",
    "PHP 8.4 y arquitecturas ligeras"
  );

  $keys = array_column($links, "key");
  $r->assert(count($links) === 10, "Deben generarse 10 redes directas habilitadas");
  $r->assert(in_array("x", $keys, true), "Debe incluir X");
  $r->assert(in_array("linkedin", $keys, true), "Debe incluir LinkedIn");
  $r->assert(in_array("whatsapp", $keys, true), "Debe incluir WhatsApp");
  $r->assert(in_array("telegram", $keys, true), "Debe incluir Telegram");
  $r->assert(in_array("reddit", $keys, true), "Debe incluir Reddit");
  $r->assert(in_array("hackernews", $keys, true), "Debe incluir Hacker News");
  $r->assert(!in_array("tiktok", $keys, true), "TikTok NO debe incluirse");
  $r->assert(!in_array("instagram", $keys, true), "Instagram NO debe incluirse");
  $r->assert(!in_array("snapchat", $keys, true), "Snapchat NO debe incluirse");
});

$runner->test("SecurityModule::sanitizeRichHtml preserva HTML editorial y elimina scripts XSS", static function (ModularSuiteRunner $r): void {
  $raw = '<h2>Subtítulo</h2><p>Texto <strong>seguro</strong></p><pre><code>echo 1;</code></pre><script>alert(1)</script><p onclick="evil()">Hola</p>';
  $clean = SecurityModule::sanitizeRichHtml($raw, ArticleModels::ALLOWED_RICH_TAGS);

  $r->assert(str_contains($clean, "<h2>Subtítulo</h2>"), "Debe conservar <h2>");
  $r->assert(str_contains($clean, "<pre><code>echo 1;</code></pre>"), "Debe conservar bloques de código");
  $r->assert(!str_contains($clean, "<script"), "Debe eliminar <script>");
  $r->assert(!str_contains($clean, "onclick"), "Debe eliminar manejadores inline on*");
});

$runner->test("ArticleModels::estimateReadingMinutes estima minutos mínimos y proporcionales", static function (ModularSuiteRunner $r): void {
  $r->assertSame(1, ArticleModels::estimateReadingMinutes("<p>Texto breve.</p>"));
  $longHtml = "<p>" . str_repeat("codigo ", 450) . "</p>";
  $r->assertSame(3, ArticleModels::estimateReadingMinutes($longHtml));
});

$runner->test("Builder::fillable() bloquea mass-assignment en SQLite en memoria", static function (ModularSuiteRunner $r): void {
  $pdo = new PDO("sqlite::memory:");
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->exec("CREATE TABLE test_articulos (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, views_count INTEGER DEFAULT 0)");

  $id = (new Builder("test_articulos", $pdo))
    ->fillable(["title"])
    ->create([
      "title"       => "Despacho verificado",
      "views_count" => 9999,
    ]);

  $row = (new Builder("test_articulos", $pdo))->where("id", "=", $id)->firstRow();
  $r->assert(is_array($row), "El registro debe existir");
  $r->assertSame("Despacho verificado", $row["title"]);
  $r->assertSame(0, (int)$row["views_count"], "views_count fuera de fillable debe ignorarse");
});

$runner->test("MailServiceModule en modo array despacha correo de prueba a contacto@ebersanchez.cl", static function (ModularSuiteRunner $r): void {
  MailServiceModule::clearSentMessages();
  $mailer = (new MailServiceModule("contacto@ebersanchez.cl", "El Profeta del Código"))
    ->setDriver("array");

  $ok = $mailer->sendView(
    to: "contacto@ebersanchez.cl",
    subject: "Prueba unitaria editorial",
    viewPath: "Email.prueba",
    data: [
      "recipient" => "contacto@ebersanchez.cl",
      "driver"    => "array",
      "sentAt"    => "20/12/2026 19:50:00",
      "siteUrl"   => "http://harry",
    ]
  );

  $sent = MailServiceModule::getSentMessages();
  $r->assert($ok, "sendView() debe retornar true en driver array");
  $r->assertSame(1, count($sent), "Debe haberse registrado 1 mensaje");
  $r->assertSame(["contacto@ebersanchez.cl"], $sent[0]["to"]);
  $r->assert(str_contains((string)$sent[0]["body"], "El Profeta del Código"), "El cuerpo debe contener el nombre del diario");
  MailServiceModule::clearSentMessages();
});

$runner->test("AnalyticsModule registra eventos de compartición sobre SQLite :memory:", static function (ModularSuiteRunner $r): void {
  $pdo = new PDO("sqlite::memory:");
  AnalyticsModule::setPdo($pdo);
  try {
    AnalyticsModule::logEvent("articulo_compartido", "1", [
      "country_code" => "CL",
      "metadata"     => json_encode(["network" => "linkedin"]),
    ]);
    $summary = AnalyticsModule::getEventSummary("articulo_compartido");
    $r->assert(is_array($summary), "getEventSummary debe devolver arreglo");
  } finally {
    AnalyticsModule::setPdo(null);
  }
});

$runner->test("TagModels y CategoryModels generan slugs limpios y gestionan CRUD seguro", static function (ModularSuiteRunner $r): void {
  $r->assertSame("inteligencia-artificial", CategoryModels::slugify("Inteligencia Artificial"));
  $r->assertSame("c-pp", TagModels::slugify("C++"));
  $r->assertSame("c-sharp", TagModels::slugify("C#"));

  $oldCat = CategoryModels::findBySlug("seccion-prueba-temporal-unit");
  if ($oldCat !== null) {
    CategoryModels::deleteCategory((int)$oldCat["id"]);
  }
  $oldTag = TagModels::findBySlug("etiqueta-unit-temp");
  if ($oldTag !== null) {
    TagModels::deleteTag((int)$oldTag["id"]);
  }
  $oldTag2 = TagModels::findBySlug("etiqueta-unit-renombrada");
  if ($oldTag2 !== null) {
    TagModels::deleteTag((int)$oldTag2["id"]);
  }

  $createdCatId = CategoryModels::createCategory([
    "name"         => "Sección Prueba Temporal",
    "slug"         => "seccion-prueba-temporal-unit",
    "description"  => "Descripción de prueba",
    "icon"         => "Custom/newspaper",
    "edition_code" => "SEC. T",
    "sort_order"   => 99,
  ]);
  $r->assert($createdCatId !== false && $createdCatId > 0, "Debe crear categoría temporal");
  $r->assert(CategoryModels::updateCategory((int)$createdCatId, [
    "name"         => "Sección Prueba Actualizada",
    "slug"         => "seccion-prueba-temporal-unit",
    "description"  => "Actualizada",
    "icon"         => "Custom/scroll",
    "edition_code" => "SEC. T2",
    "sort_order"   => 98,
  ]), "Debe actualizar categoría temporal");
  $r->assert(CategoryModels::deleteCategory((int)$createdCatId), "Debe eliminar categoría sin artículos");

  $createdTagId = TagModels::createTag([
    "name"        => "Etiqueta Unit Temp",
    "slug"        => "etiqueta-unit-temp",
    "description" => "Prueba temporal",
  ]);
  $r->assert($createdTagId !== false && $createdTagId > 0, "Debe crear etiqueta temporal");
  $r->assert(TagModels::updateTag((int)$createdTagId, [
    "name"        => "Etiqueta Unit Renombrada",
    "slug"        => "etiqueta-unit-renombrada",
    "description" => "Renombrada",
  ]), "Debe actualizar etiqueta temporal");
  $r->assert(TagModels::deleteTag((int)$createdTagId), "Debe eliminar etiqueta temporal");
});

exit($runner->finish() ? 0 : 1);
