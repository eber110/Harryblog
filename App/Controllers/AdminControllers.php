<?php

namespace App\Controllers;

use App\Models\ArticleModels;
use App\Models\CategoryModels;
use App\Models\ContactMessageModels;
use App\Models\SubscriberModels;
use App\Models\TagModels;
use Base\Control\Control;
use Base\Module\AuthModule;
use Base\Module\FileUploadModule;
use Base\Module\HttpPostModule;
use Base\Module\ImgProcessModule;
use Base\Module\MailServiceModule;
use Base\Module\SecurityModule;
use Base\Module\Session;
use Base\Module\ValidatorModule;

/**
 * Controlador de la Sala de Redacción (autenticación AuthModule, analítica,
 * correo de prueba y CRUD editorial de artículos, categorías y etiquetas).
 */
class AdminControllers extends Control
{
  protected ?string $layout = "layouts.main";

  /**
   * Grabados editoriales predefinidos disponibles en App/Public/Img/.
   *
   * @return array<int, array{value: string, label: string}>
   */
  private function presetCovers(): array
  {
    return [
      ["value" => "/App/Public/Img/portada-programacion.webp", "label" => "Grabado — Programación"],
      ["value" => "/App/Public/Img/portada-videojuegos.webp", "label" => "Grabado — Videojuegos"],
      ["value" => "/App/Public/Img/portada-tecnologias.webp", "label" => "Grabado — Nuevas Tecnologías"],
      ["value" => "/App/Public/Img/portada-arquitectura.webp", "label" => "Grabado — Arquitectura"],
    ];
  }

  /**
   * Catálogo seguro de iconos SVG disponibles para secciones editoriales.
   *
   * @return array<int, array{value: string, label: string}>
   */
  private function availableCategoryIcons(): array
  {
    return [
      ["value" => "Custom/feather-pointed", "label" => "Pluma de redacción"],
      ["value" => "Custom/gamepad", "label" => "Control de videojuegos"],
      ["value" => "Custom/microchip", "label" => "Microchip tecnológico"],
      ["value" => "Custom/scroll", "label" => "Pergamino de arquitectura"],
      ["value" => "Custom/newspaper", "label" => "Periódico clásico"],
      ["value" => "Custom/magnifying-glass", "label" => "Lupa de investigación"],
      ["value" => "Custom/rss", "label" => "Señal de boletín"],
    ];
  }

  /**
   * Convierte el valor de un checkboxSwitch (`1`/`0`, `true`/`false`, `on`) en entero 1 o 0.
   *
   * @param mixed $raw Valor crudo recibido por POST.
   * @return int
   */
  private function parseSwitchFlag(mixed $raw): int
  {
    if (is_bool($raw)) {
      return $raw ? 1 : 0;
    }
    $val = strtolower(trim((string)$raw));
    return in_array($val, ["1", "true", "on", "si", "yes"], true) ? 1 : 0;
  }

  /**
   * Formulario de acceso a la Sala de Redacción.
   *
   * @return mixed
   */
  public function loginForm()
  {
    if (AuthModule::check()) {
      $this->redirect(langUrl("/redaccion"));
      return null;
    }

    return view("Admin.login", [
      "categories" => CategoryModels::allOrdered(),
      "activeNav"  => "admin",
    ])
      ->layout($this->layout)
      ->seo([
        "title"  => __("blog.admin.login_title"),
        "robots" => "noindex, nofollow",
      ]);
  }

  /**
   * Autentica al editor mediante AuthModule::attempt() (Argon2id + rate limit + regeneración de sesión).
   *
   * @return void
   */
  public function authenticate(): void
  {
    $post = HttpPostModule::getPost();
    $email = strtolower(trim((string)($post["email"] ?? "")));
    $password = (string)($post["password"] ?? "");

    if ($email === "" || $password === "") {
      Session::flash("error", __("blog.admin.login_failed"));
      $this->redirect(langUrl("/redaccion/acceso"));
      return;
    }

    if (!AuthModule::attempt($email, $password, "users", "email", "password", 5, 300)) {
      Session::flashOld(["email" => $email]);
      Session::flash("error", AuthModule::getLastError() ?: __("blog.admin.login_failed"));
      $this->redirect(langUrl("/redaccion/acceso"));
      return;
    }

    $this->redirect(langUrl("/redaccion"));
  }

  /**
   * Cierra la sesión editorial (siempre vía POST con CSRF).
   *
   * @return void
   */
  public function logout(): void
  {
    AuthModule::logout();
    Session::flash("success", __("blog.admin.logout_ok"));
    $this->redirect(langUrl("/"));
  }

  /**
   * Panel principal de la Sala de Redacción con métricas, gráficos _chart(), cartas y prueba de correo.
   *
   * @return mixed
   */
  public function dashboard()
  {
    $driver = strtolower((string)($_ENV["MAIL_DRIVER"] ?? "log"));

    return view("Admin.dashboard", [
      "categories"  => CategoryModels::allOrdered(),
      "activeNav"   => "admin",
      "user"        => AuthModule::user(),
      "messages"    => ContactMessageModels::recent(6),
      "subscribers" => SubscriberModels::recent(6),
      "mailDriver"  => $driver,
      "testEmail"   => AUTHOR_EMAIL,
    ])
      ->layout($this->layout)
      ->seo([
        "title"  => __("blog.admin.seo_title"),
        "robots" => "noindex, nofollow",
      ]);
  }

  /**
   * Envía un correo de verificación a contacto@ebersanchez.cl usando MailServiceModule::sendView().
   *
   * @return void
   */
  public function sendTestMail(): void
  {
    $driver = strtolower((string)($_ENV["MAIL_DRIVER"] ?? "log"));
    $mailer = new MailServiceModule();

    $ok = $mailer->sendView(
      to: AUTHOR_EMAIL,
      subject: __("blog.mail.test_subject"),
      viewPath: "Email.prueba",
      data: [
        "recipient" => AUTHOR_EMAIL,
        "driver"    => $driver,
        "sentAt"    => date("d/m/Y H:i:s"),
        "siteUrl"   => defined("DOMAIN") ? (string)DOMAIN : "http://harry",
      ],
      options: [
        "replyTo" => AUTHOR_EMAIL,
      ]
    );

    if ($ok) {
      Session::flash("success", __("blog.admin.mail_test_ok", [
        "email"  => AUTHOR_EMAIL,
        "driver" => $driver,
      ]));
    } else {
      Session::flash("error", __("blog.admin.mail_test_fail", [
        "error" => $mailer->getLastError() ?: "Error desconocido",
      ]));
    }

    $this->redirect(langUrl("/redaccion"));
  }

  /**
   * Listado editorial completo de artículos (publicados y borradores).
   *
   * @return mixed
   */
  public function articlesIndex()
  {
    $page = max(1, (int)$this->query("page", 1));
    $q = trim((string)$this->query("q", ""));
    $paginated = ArticleModels::searchPaginated($q, "", $page, 12, false);

    return view("Admin.articles", [
      "categories"  => CategoryModels::allOrdered(),
      "activeNav"   => "admin",
      "paginated"   => $paginated,
      "searchQuery" => $q,
    ])
      ->layout($this->layout)
      ->seo([
        "title"  => __("blog.admin.articles_manage"),
        "robots" => "noindex, nofollow",
      ]);
  }

  /**
   * Formulario de redacción de un nuevo artículo.
   *
   * @return mixed
   */
  public function createArticle()
  {
    return view("Admin.articleForm", [
      "categories"   => CategoryModels::allOrdered(),
      "allTags"      => TagModels::allWithCounts(),
      "activeNav"    => "admin",
      "article"      => null,
      "presetCovers" => $this->presetCovers(),
      "formErrors"   => Session::getFlash("article_errors") ?? [],
    ])
      ->layout($this->layout)
      ->seo([
        "title"  => __("blog.admin.article_new"),
        "robots" => "noindex, nofollow",
      ]);
  }

  /**
   * Persiste un nuevo artículo sanitizando HTML enriquecido y procesando portada opcional.
   *
   * @return void
   */
  public function storeArticle(): void
  {
    $post = HttpPostModule::getPost();
    $validation = ValidatorModule::validate($post, [
      "title"          => "required|string|min_length:5|max_length:200",
      "subtitle"       => "required|string|min_length:5|max_length:280",
      "category_id"    => "required|numeric",
      "excerpt"        => "required|string|min_length:10|max_length:600",
      "content"        => "required|string|min_length:20",
      "status"         => "required|in:published,draft",
      "edition_number" => "string|max_length:30",
      "tags"           => "string|max_length:255",
      "cover_caption"  => "string|max_length:220",
    ]);

    if (!$validation["valid"]) {
      Session::flashOld($post);
      Session::flash("article_errors", $validation["errors"]);
      Session::flash("error", __("blog.admin.article_invalid"));
      $this->redirect(langUrl("/redaccion/articulos/nuevo"));
      return;
    }

    $clean = $validation["validated"];
    $coverImage = $this->resolveCoverImage(
      (string)($post["cover_preset"] ?? "/App/Public/Img/portada-programacion.webp")
    );

    $user = AuthModule::user();
    $authorId = (int)($user["id"] ?? 1);
    $cleanTags = trim((string)($clean["tags"] ?? ""));

    ArticleModels::createArticle([
      "category_id"    => (int)$clean["category_id"],
      "author_id"      => $authorId,
      "title"          => trim((string)$clean["title"]),
      "subtitle"       => trim((string)$clean["subtitle"]),
      "excerpt"        => trim((string)$clean["excerpt"]),
      "content"        => SecurityModule::sanitizeRichHtml((string)$clean["content"], ArticleModels::ALLOWED_RICH_TAGS),
      "cover_image"    => $coverImage,
      "cover_caption"  => trim((string)($clean["cover_caption"] ?? "")),
      "tags"           => $cleanTags,
      "edition_number" => trim((string)($clean["edition_number"] ?? "ED. N° 105")),
      "is_featured"    => $this->parseSwitchFlag($post["is_featured"] ?? "0"),
      "is_breaking"    => $this->parseSwitchFlag($post["is_breaking"] ?? "0"),
      "status"         => (string)$clean["status"],
    ]);

    TagModels::syncFromCommaList($cleanTags);

    Session::flash("success", __("blog.admin.article_saved"));
    $this->redirect(langUrl("/redaccion/articulos"));
  }

  /**
   * Formulario de edición de un artículo existente.
   *
   * @param string $id ID del artículo.
   * @return mixed
   */
  public function editArticle(string $id)
  {
    $article = ArticleModels::findById((int)$id);
    if ($article === null) {
      $this->abort(404);
      return null;
    }

    return view("Admin.articleForm", [
      "categories"   => CategoryModels::allOrdered(),
      "allTags"      => TagModels::allWithCounts(),
      "activeNav"    => "admin",
      "article"      => $article,
      "presetCovers" => $this->presetCovers(),
      "formErrors"   => Session::getFlash("article_errors") ?? [],
    ])
      ->layout($this->layout)
      ->seo([
        "title"  => __("blog.admin.article_edit"),
        "robots" => "noindex, nofollow",
      ]);
  }

  /**
   * Actualiza un artículo existente.
   *
   * @param string $id ID del artículo.
   * @return void
   */
  public function updateArticle(string $id): void
  {
    $articleId = (int)$id;
    $existing = ArticleModels::findById($articleId);
    if ($existing === null) {
      $this->abort(404);
      return;
    }

    $post = HttpPostModule::getPost();
    $validation = ValidatorModule::validate($post, [
      "title"          => "required|string|min_length:5|max_length:200",
      "subtitle"       => "required|string|min_length:5|max_length:280",
      "category_id"    => "required|numeric",
      "excerpt"        => "required|string|min_length:10|max_length:600",
      "content"        => "required|string|min_length:20",
      "status"         => "required|in:published,draft",
      "edition_number" => "string|max_length:30",
      "tags"           => "string|max_length:255",
      "cover_caption"  => "string|max_length:220",
    ]);

    if (!$validation["valid"]) {
      Session::flashOld($post);
      Session::flash("article_errors", $validation["errors"]);
      Session::flash("error", __("blog.admin.article_invalid"));
      $this->redirect(langUrl("/redaccion/articulos/" . $articleId . "/editar"));
      return;
    }

    $clean = $validation["validated"];
    $fallbackCover = (string)($post["cover_preset"] ?? $existing["cover_image"]);
    $coverImage = $this->resolveCoverImage($fallbackCover);
    $cleanTags = trim((string)($clean["tags"] ?? ""));

    ArticleModels::updateArticle($articleId, [
      "category_id"    => (int)$clean["category_id"],
      "title"          => trim((string)$clean["title"]),
      "subtitle"       => trim((string)$clean["subtitle"]),
      "excerpt"        => trim((string)$clean["excerpt"]),
      "content"        => SecurityModule::sanitizeRichHtml((string)$clean["content"], ArticleModels::ALLOWED_RICH_TAGS),
      "cover_image"    => $coverImage,
      "cover_caption"  => trim((string)($clean["cover_caption"] ?? "")),
      "tags"           => $cleanTags,
      "edition_number" => trim((string)($clean["edition_number"] ?? $existing["edition_number"])),
      "is_featured"    => $this->parseSwitchFlag($post["is_featured"] ?? "0"),
      "is_breaking"    => $this->parseSwitchFlag($post["is_breaking"] ?? "0"),
      "status"         => (string)$clean["status"],
    ]);

    TagModels::syncFromCommaList($cleanTags);

    Session::flash("success", __("blog.admin.article_updated"));
    $this->redirect(langUrl("/redaccion/articulos"));
  }

  /**
   * Elimina un artículo vía POST con CSRF.
   *
   * @param string $id ID del artículo.
   * @return void
   */
  public function destroyArticle(string $id): void
  {
    $article = ArticleModels::findById((int)$id);
    if ($article !== null) {
      ArticleModels::deleteArticle((int)$id);
      Session::flash("success", __("blog.admin.article_deleted"));
    }

    $this->redirect(langUrl("/redaccion/articulos"));
  }

  /**
   * Gestión de secciones y categorías editoriales.
   *
   * @return mixed
   */
  public function categoriesIndex()
  {
    return view("Admin.categories", [
      "categories"     => CategoryModels::allOrdered(),
      "activeNav"      => "admin",
      "editCategory"   => null,
      "availableIcons" => $this->availableCategoryIcons(),
      "formErrors"     => Session::getFlash("category_errors") ?? [],
    ])
      ->layout($this->layout)
      ->seo([
        "title"  => __("blog.admin.cat_title"),
        "robots" => "noindex, nofollow",
      ]);
  }

  /**
   * Muestra el formulario de edición para una categoría existente.
   *
   * @param string $id ID de la categoría.
   * @return mixed
   */
  public function editCategory(string $id)
  {
    $category = CategoryModels::findById((int)$id);
    if ($category === null) {
      $this->abort(404);
      return null;
    }

    return view("Admin.categories", [
      "categories"     => CategoryModels::allOrdered(),
      "activeNav"      => "admin",
      "editCategory"   => $category,
      "availableIcons" => $this->availableCategoryIcons(),
      "formErrors"     => Session::getFlash("category_errors") ?? [],
    ])
      ->layout($this->layout)
      ->seo([
        "title"  => __("blog.admin.cat_edit"),
        "robots" => "noindex, nofollow",
      ]);
  }

  /**
   * Crea una nueva sección editorial desde la Sala de Redacción.
   *
   * @return void
   */
  public function storeCategory(): void
  {
    $post = HttpPostModule::getPost();
    $validation = ValidatorModule::validate($post, [
      "name"         => "required|string|min_length:2|max_length:80",
      "slug"         => "string|max_length:80",
      "description"  => "string|max_length:400",
      "icon"         => "string|max_length:60",
      "edition_code" => "string|max_length:20",
      "sort_order"   => "numeric",
    ]);

    if (!$validation["valid"]) {
      Session::flashOld($post);
      Session::flash("category_errors", $validation["errors"]);
      Session::flash("error", __("blog.admin.cat_invalid"));
      $this->redirect(langUrl("/redaccion/categorias"));
      return;
    }

    $clean = $validation["validated"];
    $allowedIcons = array_column($this->availableCategoryIcons(), "value");
    $icon = in_array((string)($clean["icon"] ?? ""), $allowedIcons, true)
      ? (string)$clean["icon"]
      : "Custom/newspaper";

    $created = CategoryModels::createCategory([
      "name"         => $clean["name"],
      "slug"         => $clean["slug"] ?? "",
      "description"  => $clean["description"] ?? "",
      "icon"         => $icon,
      "edition_code" => trim((string)($clean["edition_code"] ?? "")) ?: "SEC. V",
      "sort_order"   => (int)($clean["sort_order"] ?? 10),
    ]);

    if ($created === false) {
      Session::flashOld($post);
      Session::flash("error", __("blog.admin.cat_duplicate"));
    } else {
      Session::flash("success", __("blog.admin.cat_saved"));
    }

    $this->redirect(langUrl("/redaccion/categorias"));
  }

  /**
   * Actualiza una sección editorial existente.
   *
   * @param string $id ID de la categoría.
   * @return void
   */
  public function updateCategory(string $id): void
  {
    $catId = (int)$id;
    if (CategoryModels::findById($catId) === null) {
      $this->abort(404);
      return;
    }

    $post = HttpPostModule::getPost();
    $validation = ValidatorModule::validate($post, [
      "name"         => "required|string|min_length:2|max_length:80",
      "slug"         => "string|max_length:80",
      "description"  => "string|max_length:400",
      "icon"         => "string|max_length:60",
      "edition_code" => "string|max_length:20",
      "sort_order"   => "numeric",
    ]);

    if (!$validation["valid"]) {
      Session::flashOld($post);
      Session::flash("category_errors", $validation["errors"]);
      Session::flash("error", __("blog.admin.cat_invalid"));
      $this->redirect(langUrl("/redaccion/categorias/" . $catId . "/editar"));
      return;
    }

    $clean = $validation["validated"];
    $allowedIcons = array_column($this->availableCategoryIcons(), "value");
    $icon = in_array((string)($clean["icon"] ?? ""), $allowedIcons, true)
      ? (string)$clean["icon"]
      : "Custom/newspaper";

    $updated = CategoryModels::updateCategory($catId, [
      "name"         => $clean["name"],
      "slug"         => $clean["slug"] ?? "",
      "description"  => $clean["description"] ?? "",
      "icon"         => $icon,
      "edition_code" => trim((string)($clean["edition_code"] ?? "")) ?: "SEC. I",
      "sort_order"   => (int)($clean["sort_order"] ?? 1),
    ]);

    if (!$updated) {
      Session::flashOld($post);
      Session::flash("error", __("blog.admin.cat_duplicate"));
      $this->redirect(langUrl("/redaccion/categorias/" . $catId . "/editar"));
      return;
    }

    Session::flash("success", __("blog.admin.cat_updated"));
    $this->redirect(langUrl("/redaccion/categorias"));
  }

  /**
   * Elimina una sección editorial si no tiene artículos asignados.
   *
   * @param string $id ID de la categoría.
   * @return void
   */
  public function destroyCategory(string $id): void
  {
    $deleted = CategoryModels::deleteCategory((int)$id);
    if ($deleted) {
      Session::flash("success", __("blog.admin.cat_deleted"));
    } else {
      Session::flash("error", __("blog.admin.cat_in_use"));
    }

    $this->redirect(langUrl("/redaccion/categorias"));
  }

  /**
   * Gestión del catálogo centralizado de etiquetas.
   *
   * @return mixed
   */
  public function tagsIndex()
  {
    return view("Admin.tags", [
      "categories" => CategoryModels::allOrdered(),
      "tags"       => TagModels::allWithCounts(),
      "editTag"    => null,
      "activeNav"  => "admin",
      "formErrors" => Session::getFlash("tag_errors") ?? [],
    ])
      ->layout($this->layout)
      ->seo([
        "title"  => __("blog.admin.tag_title"),
        "robots" => "noindex, nofollow",
      ]);
  }

  /**
   * Muestra el formulario de edición para una etiqueta existente.
   *
   * @param string $id ID de la etiqueta.
   * @return mixed
   */
  public function editTag(string $id)
  {
    $tag = TagModels::findById((int)$id);
    if ($tag === null) {
      $this->abort(404);
      return null;
    }

    return view("Admin.tags", [
      "categories" => CategoryModels::allOrdered(),
      "tags"       => TagModels::allWithCounts(),
      "editTag"    => $tag,
      "activeNav"  => "admin",
      "formErrors" => Session::getFlash("tag_errors") ?? [],
    ])
      ->layout($this->layout)
      ->seo([
        "title"  => __("blog.admin.tag_edit"),
        "robots" => "noindex, nofollow",
      ]);
  }

  /**
   * Crea una nueva etiqueta en el catálogo editorial.
   *
   * @return void
   */
  public function storeTag(): void
  {
    $post = HttpPostModule::getPost();
    $validation = ValidatorModule::validate($post, [
      "name"        => "required|string|min_length:2|max_length:60",
      "slug"        => "string|max_length:70",
      "description" => "string|max_length:240",
    ]);

    if (!$validation["valid"]) {
      Session::flashOld($post);
      Session::flash("tag_errors", $validation["errors"]);
      Session::flash("error", __("blog.admin.tag_invalid"));
      $this->redirect(langUrl("/redaccion/etiquetas"));
      return;
    }

    $clean = $validation["validated"];
    $created = TagModels::createTag([
      "name"        => $clean["name"],
      "slug"        => $clean["slug"] ?? "",
      "description" => $clean["description"] ?? "",
    ]);

    if ($created === false) {
      Session::flashOld($post);
      Session::flash("error", __("blog.admin.tag_duplicate"));
    } else {
      Session::flash("success", __("blog.admin.tag_saved"));
    }

    $this->redirect(langUrl("/redaccion/etiquetas"));
  }

  /**
   * Actualiza una etiqueta y propaga su nuevo nombre en los artículos asociados.
   *
   * @param string $id ID de la etiqueta.
   * @return void
   */
  public function updateTag(string $id): void
  {
    $tagId = (int)$id;
    if (TagModels::findById($tagId) === null) {
      $this->abort(404);
      return;
    }

    $post = HttpPostModule::getPost();
    $validation = ValidatorModule::validate($post, [
      "name"        => "required|string|min_length:2|max_length:60",
      "slug"        => "string|max_length:70",
      "description" => "string|max_length:240",
    ]);

    if (!$validation["valid"]) {
      Session::flashOld($post);
      Session::flash("tag_errors", $validation["errors"]);
      Session::flash("error", __("blog.admin.tag_invalid"));
      $this->redirect(langUrl("/redaccion/etiquetas/" . $tagId . "/editar"));
      return;
    }

    $clean = $validation["validated"];
    $updated = TagModels::updateTag($tagId, [
      "name"        => $clean["name"],
      "slug"        => $clean["slug"] ?? "",
      "description" => $clean["description"] ?? "",
    ]);

    if (!$updated) {
      Session::flashOld($post);
      Session::flash("error", __("blog.admin.tag_duplicate"));
      $this->redirect(langUrl("/redaccion/etiquetas/" . $tagId . "/editar"));
      return;
    }

    Session::flash("success", __("blog.admin.tag_updated"));
    $this->redirect(langUrl("/redaccion/etiquetas"));
  }

  /**
   * Elimina una etiqueta del catálogo y la quita de los artículos.
   *
   * @param string $id ID de la etiqueta.
   * @return void
   */
  public function destroyTag(string $id): void
  {
    if (TagModels::deleteTag((int)$id)) {
      Session::flash("success", __("blog.admin.tag_deleted"));
    }

    $this->redirect(langUrl("/redaccion/etiquetas"));
  }

  /**
   * Procesa una imagen subida con FileUploadModule y la convierte a WebP con ImgProcessModule.
   *
   * @param string $fallback Ruta de portada predefinida si no se subió archivo nuevo.
   * @return string Ruta relativa web segura.
   */
  private function resolveCoverImage(string $fallback): string
  {
    $allowedPresets = array_column($this->presetCovers(), "value");
    $safeFallback = in_array($fallback, $allowedPresets, true) || str_starts_with($fallback, "/App/Public/Uploads/articulos/")
      ? $fallback
      : "/App/Public/Img/portada-programacion.webp";

    if (empty($_FILES["cover_file"]["name"]) || (int)($_FILES["cover_file"]["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
      return $safeFallback;
    }

    $upload = FileUploadModule::upload(
      $_FILES["cover_file"],
      "App/Public/Uploads/articulos/",
      ["image/jpeg", "image/png", "image/webp", "image/avif"],
      5 * 1024 * 1024
    );

    if (isset($upload["error"]) || empty($upload["path"])) {
      return $safeFallback;
    }

    $fullPath = (string)$upload["path"];
    $filename = (string)$upload["filename"];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if ($ext !== "webp" && class_exists(ImgProcessModule::class)) {
      $webpName = pathinfo($filename, PATHINFO_FILENAME) . ".webp";
      $webpPath = dirname($fullPath) . "/" . $webpName;
      if (ImgProcessModule::convertImage($fullPath, $webpPath, "webp", 82)) {
        @unlink($fullPath);
        return "/App/Public/Uploads/articulos/" . $webpName;
      }
    }

    return "/App/Public/Uploads/articulos/" . $filename;
  }
}
