<?php

use App\Controllers\AdminControllers;
use App\Controllers\ApiControllers;
use App\Controllers\BlogControllers;
use App\Controllers\InteractionControllers;
use App\Middleware\AdminAuthMiddleware;
use App\Middleware\LocaleMiddleware;
use Base\Middleware\RateLimitMiddleware;
use Core\Route;

/**
 * Definición centralizada de rutas del periódico El Profeta del Código.
 * Sin Closures para habilitar compilación y caché O(1) en producción.
 */

// Rutas públicas del periódico (con detección de idioma y token CSRF en formularios públicos)
Route::middleware([LocaleMiddleware::class])->group(function (): void {
  Route::get("/", [BlogControllers::class, "index"])->name("home")->public(csrf: true);
  Route::get("/seccion/:slug", [BlogControllers::class, "category"])->name("category.show")->public(csrf: true);
  Route::get("/articulo/:slug", [BlogControllers::class, "show"])->name("article.show")->public(csrf: true);
  Route::post("/articulo/:slug/comentar", [BlogControllers::class, "storeComment"])->name("article.comment");
  Route::get("/archivo", [BlogControllers::class, "archive"])->name("archive.index")->public(csrf: true);
  Route::get("/sobre-el-autor", [BlogControllers::class, "about"])->name("about.show")->public(csrf: true);
  Route::get("/contacto", [InteractionControllers::class, "contact"])->name("contact.show")->public(csrf: true);
  Route::post("/contacto", [InteractionControllers::class, "sendContact"])->name("contact.send");
  Route::post("/suscribir", [InteractionControllers::class, "subscribe"])->name("newsletter.subscribe");
  Route::get("/rss.xml", [BlogControllers::class, "rss"])->name("feed.rss")->public(maxAge: 300);

  // Acceso a la Sala de Redacción
  Route::get("/redaccion/acceso", [AdminControllers::class, "loginForm"])->name("admin.login");
  Route::post("/redaccion/acceso", [AdminControllers::class, "authenticate"])->name("admin.authenticate");
  Route::post("/redaccion/salir", [AdminControllers::class, "logout"])->name("admin.logout");
});

// Sala de Redacción protegida por AuthModule (AdminAuthMiddleware)
Route::prefix("/redaccion")
  ->middleware([LocaleMiddleware::class, AdminAuthMiddleware::class])
  ->group(function (): void {
    Route::get("/", [AdminControllers::class, "dashboard"])->name("admin.dashboard");
    Route::post("/correo-prueba", [AdminControllers::class, "sendTestMail"])->name("admin.mail.test");
    Route::get("/articulos", [AdminControllers::class, "articlesIndex"])->name("admin.articles.index");
    Route::get("/articulos/nuevo", [AdminControllers::class, "createArticle"])->name("admin.articles.create");
    Route::post("/articulos", [AdminControllers::class, "storeArticle"])->name("admin.articles.store");
    Route::get("/articulos/:id/editar", [AdminControllers::class, "editArticle"])->name("admin.articles.edit");
    Route::post("/articulos/:id", [AdminControllers::class, "updateArticle"])->name("admin.articles.update");
    Route::post("/articulos/:id/eliminar", [AdminControllers::class, "destroyArticle"])->name("admin.articles.destroy");

    // Gestión de categorías / secciones editoriales
    Route::get("/categorias", [AdminControllers::class, "categoriesIndex"])->name("admin.categories.index");
    Route::post("/categorias", [AdminControllers::class, "storeCategory"])->name("admin.categories.store");
    Route::get("/categorias/:id/editar", [AdminControllers::class, "editCategory"])->name("admin.categories.edit");
    Route::post("/categorias/:id", [AdminControllers::class, "updateCategory"])->name("admin.categories.update");
    Route::post("/categorias/:id/eliminar", [AdminControllers::class, "destroyCategory"])->name("admin.categories.destroy");

    // Gestión de etiquetas editoriales
    Route::get("/etiquetas", [AdminControllers::class, "tagsIndex"])->name("admin.tags.index");
    Route::post("/etiquetas", [AdminControllers::class, "storeTag"])->name("admin.tags.store");
    Route::get("/etiquetas/:id/editar", [AdminControllers::class, "editTag"])->name("admin.tags.edit");
    Route::post("/etiquetas/:id", [AdminControllers::class, "updateTag"])->name("admin.tags.update");
    Route::post("/etiquetas/:id/eliminar", [AdminControllers::class, "destroyTag"])->name("admin.tags.destroy");
  });

// API REST JSON v1 (búsqueda instantánea y registro de compartidos sociales)
Route::prefix("/api/v1")
  ->middleware([LocaleMiddleware::class, RateLimitMiddleware::class])
  ->group(function (): void {
    Route::get("/articulos", [ApiControllers::class, "articles"])->name("api.articles.index");
    Route::post("/articulos/:slug/compartir", [ApiControllers::class, "trackShare"])->name("api.article.share");
  });
