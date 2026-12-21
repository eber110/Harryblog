<?php

declare(strict_types=1);

require_once dirname(__DIR__) . "/bootstrap.php";

use Base\Testing\TestCase;

$runner = new ModularSuiteRunner("Feature/BlogHttp");

$runner->test("GET / renderiza Primera Plana con identidad del editor y titular", static function (ModularSuiteRunner $r): void {
  $tc = new TestCase();
  $tc->setUp();
  try {
    $res = $tc->get("/");
    $res->assertStatus(200);
    $res->assertContains("El Profeta del Código");
    $res->assertContains("Eber Sánchez Cornejo");
    $res->assertContains("PHP 8.4");
    $r->assert(!str_contains($res->getBody(), "/lang/en"), "El selector de idioma inglés debe estar desactivado");
  } finally {
    $tc->tearDown();
  }
});

$runner->test("Rutas de gestión de categorías y etiquetas en Redacción exigen autenticación", static function (ModularSuiteRunner $r): void {
  $tc = new TestCase();
  $tc->setUp();
  try {
    $tc->withHeader("Accept", "application/json")->get("/redaccion/categorias")->assertStatus(401);
    $tc->withHeader("Accept", "application/json")->get("/redaccion/etiquetas")->assertStatus(401);
  } finally {
    $tc->tearDown();
  }
});

$runner->test("GET /articulo/:slug muestra HTML semántico, JSON-LD y botones sociales sin TikTok", static function (ModularSuiteRunner $r): void {
  $tc = new TestCase();
  $tc->setUp();
  try {
    $res = $tc->get("/articulo/php-84-regreso-arquitecturas-ligeras-sin-dependencias");
    $res->assertStatus(200);
    $res->assertContains("NewsArticle");
    $res->assertContains("<h2>Tres principios del software");
    $res->assertContains("data-share-panel");
    $res->assertContains('data-share-network="linkedin"');
    $res->assertContains('data-share-network="hackernews"');
    $r->assert(!str_contains($res->getBody(), 'data-share-network="tiktok"'), "No debe existir botón de compartir en TikTok");
    $r->assert(!str_contains($res->getBody(), 'data-share-network="instagram"'), "No debe existir botón de compartir en Instagram");
  } finally {
    $tc->tearDown();
  }
});

$runner->test("Secciones, hemeroteca, sobre el editor, contacto, RSS y API JSON responden 200", static function (ModularSuiteRunner $r): void {
  $tc = new TestCase();
  $tc->setUp();
  try {
    $tc->get("/seccion/videojuegos")->assertStatus(200)->assertContains("Videojuegos");
    $tc->get("/archivo?q=SQLite")->assertStatus(200)->assertContains("SQLite");
    $tc->get("/sobre-el-autor")->assertStatus(200)->assertContains("Eber Sánchez Cornejo");
    $tc->get("/contacto")->assertStatus(200)->assertContains("contacto@ebersanchez.cl");
    $tc->get("/rss.xml")->assertStatus(200)->assertContains("<rss version=\"2.0\"");
    $tc->get("/api/v1/articulos")->assertStatus(200)->assertJsonPath("success", true);
  } finally {
    $tc->tearDown();
  }
});

$runner->test("GET /articulo/:slug inexistente devuelve 404", static function (ModularSuiteRunner $r): void {
  $tc = new TestCase();
  $tc->setUp();
  try {
    $tc->get("/articulo/despacho-que-no-existe-999")->assertStatus(404);
  } finally {
    $tc->tearDown();
  }
});

$runner->test("GET /redaccion protege el panel editorial ante invitados (302 o 401 JSON)", static function (ModularSuiteRunner $r): void {
  $tc = new TestCase();
  $tc->setUp();
  try {
    $tc->withHeader("Accept", "application/json")
      ->get("/redaccion")
      ->assertStatus(401);
  } finally {
    $tc->tearDown();
  }
});

$runner->test("POST /api/v1/articulos/:slug/compartir exige CSRF (403), rechaza tiktok (422) y acepta linkedin (200)", static function (ModularSuiteRunner $r): void {
  $tc = new TestCase();
  $tc->setUp();
  try {
    // Sin CSRF -> 403
    $tc->withHeader("Content-Type", "application/json")
      ->post("/api/v1/articulos/php-84-regreso-arquitecturas-ligeras-sin-dependencias/compartir", ["network" => "linkedin"])
      ->assertStatus(403);

    // Con CSRF pero red no permitida (tiktok) -> 422
    $tc->withCsrf()
      ->withHeader("Content-Type", "application/json")
      ->post("/api/v1/articulos/php-84-regreso-arquitecturas-ligeras-sin-dependencias/compartir", ["network" => "tiktok"])
      ->assertStatus(422);

    // Con CSRF y red válida (linkedin) -> 200
    $tc->withCsrf()
      ->withHeader("Content-Type", "application/json")
      ->post("/api/v1/articulos/php-84-regreso-arquitecturas-ligeras-sin-dependencias/compartir", ["network" => "linkedin"])
      ->assertStatus(200)
      ->assertJsonPath("success", true);
  } finally {
    $tc->tearDown();
  }
});

exit($runner->finish() ? 0 : 1);
