<?php

namespace App\Controllers;

use App\Models\ArticleModels;
use App\Models\CategoryModels;
use App\Models\CommentModels;
use App\Services\SocialShareService;
use Base\Control\Control;
use Base\Module\AnalyticsModule;
use Base\Module\BotDetectorModule;
use Base\Module\GeoIpModule;
use Base\Module\HttpPostModule;
use Base\Module\ResponseModule;
use Base\Module\Security\FormGuard;
use Base\Module\Session;
use Base\Module\ValidatorModule;
use Base\Module\VisitModule;

/**
 * Controlador principal del periódico digital El Profeta del Código.
 * Orquesta Primera Plana, secciones, lectura de artículos, comentarios, hemeroteca, autor y RSS.
 */
class BlogControllers extends Control
{
  protected ?string $layout = "layouts.main";

  /**
   * Construye la URL absoluta actual del sitio para metadatos OpenGraph y compartición social.
   *
   * @param string $path Ruta relativa (ej. /articulo/mi-slug).
   * @return string
   */
  private function absoluteUrl(string $path): string
  {
    $base = defined("DOMAIN") && DOMAIN !== "" ? rtrim((string)DOMAIN, "/") : "http://harry";
    return $base . "/" . ltrim($path, "/");
  }

  /**
   * Portada principal (Primera Plana) al estilo periódico clásico.
   *
   * @return mixed
   */
  public function index()
  {
    $lead = ArticleModels::getFeaturedLead();
    $excludeId = $lead ? (int)$lead["id"] : null;
    $recent = ArticleModels::getPublishedRecent(7, $excludeId);
    $breaking = ArticleModels::getBreakingDispatches(3);
    $categories = CategoryModels::allOrdered();

    $siteUrl = $this->absoluteUrl(langUrl("/"));

    return view("Blog.home", [
      "lead"       => $lead,
      "recent"     => $recent,
      "breaking"   => $breaking,
      "categories" => $categories,
      "activeNav"  => "home",
    ])
      ->layout($this->layout)
      ->seo([
        "title"       => __("blog.home.seo_title"),
        "description" => __("blog.home.seo_description"),
        "image"       => $lead["cover_image"] ?? "/App/Public/Img/portada-programacion.webp",
        "type"        => "website",
        "canonical"   => $siteUrl,
        "schema"      => [
          "@context"    => "https://schema.org",
          "@type"       => "Blog",
          "name"        => __("blog.brand.name"),
          "description" => __("blog.home.seo_description"),
          "url"         => $siteUrl,
          "author"      => [
            "@type" => "Person",
            "name"  => AUTHOR_NAME,
            "url"   => AUTHOR_WEBSITE,
          ],
        ],
      ]);
  }

  /**
   * Archivo editorial filtrado por sección (Programación, Videojuegos, Nuevas Tecnologías, Arquitectura).
   *
   * @param string $slug Slug de la sección.
   * @return mixed
   */
  public function category(string $slug)
  {
    $category = CategoryModels::findBySlug($slug);
    if ($category === null) {
      $this->abort(404, __("blog.article.not_found_desc"));
      return null;
    }

    $page = max(1, (int)$this->query("page", 1));
    $paginated = ArticleModels::searchPaginated("", (string)$category["slug"], $page, 6, true);
    $categories = CategoryModels::allOrdered();

    return view("Blog.category", [
      "category"   => $category,
      "paginated"  => $paginated,
      "categories" => $categories,
      "activeNav"  => (string)$category["slug"],
    ])
      ->layout($this->layout)
      ->seo([
        "title"       => __("blog.category.seo_title", ["name" => $category["name"]]),
        "description" => (string)($category["description"] ?: __("blog.category.seo_description", ["name" => $category["name"]])),
        "canonical"   => $this->absoluteUrl(langUrl("/seccion/" . $category["slug"])),
      ]);
  }

  /**
   * Vista completa de un despacho / artículo con botones de compartir social y debate de lectores.
   *
   * @param string $slug Slug único del artículo.
   * @return mixed
   */
  public function show(string $slug)
  {
    $article = ArticleModels::findBySlug($slug, false);
    if ($article === null) {
      $this->abort(404, __("blog.article.not_found_desc"));
      return null;
    }

    // Telemetría de lectura filtrando bots y deduplicando por ventana de 6 horas
    if (!BotDetectorModule::isBot()) {
      $ip = VisitModule::getClientIp() ?? "";
      $entityId = "articulo:" . (string)$article["slug"];
      if (!AnalyticsModule::hasRecentProfileView($entityId, $ip, 21600)) {
        AnalyticsModule::logProfileView($entityId, [
          "ip_address"   => $ip,
          "country_code" => GeoIpModule::getCountryCode($ip) ?? "",
          "country_name" => GeoIpModule::getCountryName($ip) ?? "",
          "city_name"    => GeoIpModule::getCityName($ip) ?? "",
          "referrer"     => BotDetectorModule::cleanReferrer((string)($_SERVER["HTTP_REFERER"] ?? "")),
        ]);
        ArticleModels::incrementViews((int)$article["id"]);
        $article["views_count"] = (int)$article["views_count"] + 1;
      }
    }

    $articlePath = langUrl("/articulo/" . $article["slug"]);
    $articleUrl = $this->absoluteUrl($articlePath);
    $shareText = (string)$article["title"] . " — " . __("blog.brand.name");
    $shareLinks = SocialShareService::buildArticleLinks($articleUrl, $shareText);

    $comments = CommentModels::forArticle((int)$article["id"]);
    $related = ArticleModels::getRelated((int)$article["category_id"], (int)$article["id"], 3);
    $categories = CategoryModels::allOrdered();

    $tags = array_values(array_filter(array_map("trim", explode(",", (string)($article["tags"] ?? "")))));
    $coverAbs = $this->absoluteUrl((string)$article["cover_image"]);

    return view("Blog.article", [
      "article"    => $article,
      "articleUrl" => $articleUrl,
      "shareLinks" => $shareLinks,
      "comments"   => $comments,
      "related"    => $related,
      "tags"       => $tags,
      "categories" => $categories,
      "activeNav"  => (string)($article["category_slug"] ?? ""),
      "formErrors" => Session::getFlash("comment_errors") ?? [],
    ])
      ->layout($this->layout)
      ->seo([
        "title"       => (string)$article["title"],
        "description" => (string)$article["excerpt"],
        "keywords"    => (string)$article["tags"],
        "author"      => (string)($article["author_name"] ?: AUTHOR_NAME),
        "image"       => $coverAbs,
        "type"        => "article",
        "canonical"   => $articleUrl,
        "schema"      => [
          "@context"         => "https://schema.org",
          "@type"            => "NewsArticle",
          "headline"         => (string)$article["title"],
          "description"      => (string)$article["excerpt"],
          "image"            => [$coverAbs],
          "datePublished"    => date("c", strtotime((string)$article["published_at"])),
          "dateModified"     => date("c", strtotime((string)$article["updated_at"])),
          "articleSection"   => (string)($article["category_name"] ?? ""),
          "mainEntityOfPage" => [
            "@type" => "WebPage",
            "@id"   => $articleUrl,
          ],
          "author"           => [
            "@type" => "Person",
            "name"  => (string)($article["author_name"] ?: AUTHOR_NAME),
            "url"   => AUTHOR_WEBSITE,
          ],
          "publisher"        => [
            "@type" => "Organization",
            "name"  => __("blog.brand.name"),
          ],
        ],
      ]);
  }

  /**
   * Publica un comentario verificado en un artículo (POST + CSRF + FormGuard).
   *
   * @param string $slug Slug del artículo.
   * @return void
   */
  public function storeComment(string $slug): void
  {
    $article = ArticleModels::findBySlug($slug, false);
    if ($article === null) {
      $this->abort(404);
      return;
    }

    $post = HttpPostModule::getPost();
    $redirectUrl = langUrl("/articulo/" . $article["slug"]) . "#debate-lectores";

    $guard = FormGuard::verify("article_comment", $post, [
      "min_seconds" => 0,
      "check_mx"    => false,
    ]);

    if (!$guard["ok"]) {
      Session::flashOld($post);
      Session::flash("error", __("blog.contact.guard_blocked"));
      $this->redirect($redirectUrl);
      return;
    }

    $validation = ValidatorModule::validate($post, [
      "author_name"  => "required|string|min_length:2|max_length:80",
      "author_email" => "required|email|max_length:160",
      "content"      => "required|string|min_length:5|max_length:1200",
    ]);

    if (!$validation["valid"]) {
      Session::flashOld($post);
      Session::flash("comment_errors", $validation["errors"]);
      Session::flash("error", __("blog.comments.invalid"));
      $this->redirect($redirectUrl);
      return;
    }

    $clean = $validation["validated"];
    CommentModels::createComment([
      "article_id"   => (int)$article["id"],
      "author_name"  => trim((string)$clean["author_name"]),
      "author_email" => strtolower(trim((string)$clean["author_email"])),
      "content"      => trim((string)$clean["content"]),
      "status"       => "approved",
    ]);

    Session::flash("success", __("blog.comments.success"));
    $this->redirect($redirectUrl);
  }

  /**
   * Hemeroteca con búsqueda libre y filtro por sección paginado.
   *
   * @return mixed
   */
  public function archive()
  {
    $q = trim((string)$this->query("q", ""));
    $section = trim((string)$this->query("seccion", ""));
    $page = max(1, (int)$this->query("page", 1));

    $paginated = ArticleModels::searchPaginated($q, $section, $page, 6, true);
    $categories = CategoryModels::allOrdered();

    return view("Blog.archive", [
      "paginated"      => $paginated,
      "searchQuery"    => $q,
      "activeSection"  => $section,
      "categories"     => $categories,
      "activeNav"      => "archive",
    ])
      ->layout($this->layout)
      ->seo([
        "title"       => __("blog.archive.seo_title"),
        "description" => __("blog.archive.seo_description"),
        "canonical"   => $this->absoluteUrl(langUrl("/archivo")),
      ]);
  }

  /**
   * Página institucional Sobre el Editor (Eber Sánchez Cornejo) y colofón técnico.
   *
   * @return mixed
   */
  public function about()
  {
    $categories = CategoryModels::allOrdered();

    return view("Blog.about", [
      "categories" => $categories,
      "activeNav"  => "about",
      "editor"     => [
        "name"     => AUTHOR_NAME,
        "short"    => AUTHOR_SHORT,
        "email"    => AUTHOR_EMAIL,
        "website"  => AUTHOR_WEBSITE,
        "city"     => BLOG_EDITION_CITY,
        "github"   => SOCIAL_GITHUB,
        "twitter"  => SOCIAL_TWITTER,
        "linkedin" => SOCIAL_LINKEDIN,
      ],
    ])
      ->layout($this->layout)
      ->seo([
        "title"       => __("blog.about.seo_title"),
        "description" => __("blog.about.seo_description"),
        "canonical"   => $this->absoluteUrl(langUrl("/sobre-el-autor")),
      ]);
  }

  /**
   * Feed RSS 2.0 válido con los últimos 20 despachos publicados.
   *
   * @return void
   */
  public function rss(): void
  {
    $articles = ArticleModels::getPublishedRecent(20);
    $siteUrl = $this->absoluteUrl("/");
    $feedUrl = $this->absoluteUrl("/rss.xml");

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
    $xml .= "  <channel>\n";
    $xml .= "    <title>" . htmlspecialchars(__("blog.brand.name"), ENT_XML1 | ENT_QUOTES, "UTF-8") . "</title>\n";
    $xml .= "    <link>" . htmlspecialchars($siteUrl, ENT_XML1 | ENT_QUOTES, "UTF-8") . "</link>\n";
    $xml .= "    <description>" . htmlspecialchars(__("blog.home.seo_description"), ENT_XML1 | ENT_QUOTES, "UTF-8") . "</description>\n";
    $xml .= "    <language>es-CL</language>\n";
    $xml .= '    <atom:link href="' . htmlspecialchars($feedUrl, ENT_XML1 | ENT_QUOTES, "UTF-8") . '" rel="self" type="application/rss+xml" />' . "\n";

    foreach ($articles as $art) {
      $link = $this->absoluteUrl("/articulo/" . $art["slug"]);
      $pubDate = date(DATE_RSS, strtotime((string)$art["published_at"]));
      $xml .= "    <item>\n";
      $xml .= "      <title>" . htmlspecialchars((string)$art["title"], ENT_XML1 | ENT_QUOTES, "UTF-8") . "</title>\n";
      $xml .= "      <link>" . htmlspecialchars($link, ENT_XML1 | ENT_QUOTES, "UTF-8") . "</link>\n";
      $xml .= "      <guid isPermaLink=\"true\">" . htmlspecialchars($link, ENT_XML1 | ENT_QUOTES, "UTF-8") . "</guid>\n";
      $xml .= "      <category>" . htmlspecialchars((string)($art["category_name"] ?? ""), ENT_XML1 | ENT_QUOTES, "UTF-8") . "</category>\n";
      $xml .= "      <pubDate>" . $pubDate . "</pubDate>\n";
      $xml .= "      <description>" . htmlspecialchars((string)$art["excerpt"], ENT_XML1 | ENT_QUOTES, "UTF-8") . "</description>\n";
      $xml .= "    </item>\n";
    }

    $xml .= "  </channel>\n";
    $xml .= "</rss>\n";

    ResponseModule::sendContent($xml, "application/rss+xml", 200);
  }
}
