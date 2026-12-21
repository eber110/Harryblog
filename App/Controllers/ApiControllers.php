<?php

namespace App\Controllers;

use App\Models\ArticleModels;
use App\Services\SocialShareService;
use Base\Control\Control;
use Base\Module\AnalyticsModule;
use Base\Module\BotDetectorModule;
use Base\Module\GeoIpModule;
use Base\Module\VisitModule;

/**
 * Controlador de endpoints API REST JSON del periódico (/api/v1/*).
 */
class ApiControllers extends Control
{
  /**
   * Lista artículos publicados en formato JSON para búsqueda instantánea y clientes externos.
   *
   * @return void
   */
  public function articles(): void
  {
    $q = trim((string)$this->query("q", ""));
    $section = trim((string)$this->query("seccion", ""));
    $page = max(1, (int)$this->query("page", 1));
    $perPage = max(1, min(20, (int)$this->query("per_page", 10)));

    $paginated = ArticleModels::searchPaginated($q, $section, $page, $perPage, true);
    $items = [];

    foreach ($paginated["data"] as $art) {
      $items[] = [
        "id"              => (int)$art["id"],
        "title"           => (string)$art["title"],
        "slug"            => (string)$art["slug"],
        "subtitle"        => (string)$art["subtitle"],
        "excerpt"         => (string)$art["excerpt"],
        "category"        => (string)($art["category_name"] ?? ""),
        "category_slug"   => (string)($art["category_slug"] ?? ""),
        "edition_number"  => (string)$art["edition_number"],
        "reading_minutes" => (int)$art["reading_minutes"],
        "views_count"     => (int)$art["views_count"],
        "shares_count"    => (int)$art["shares_count"],
        "published_at"    => (string)$art["published_at"],
        "url"             => langUrl("/articulo/" . $art["slug"]),
      ];
    }

    $this->ok([
      "items"        => $items,
      "total"        => (int)$paginated["total"],
      "current_page" => (int)$paginated["current_page"],
      "last_page"    => (int)$paginated["last_page"],
    ]);
  }

  /**
   * Registra un evento de compartición social de un artículo (POST protegido por CSRF).
   *
   * @param string $slug Slug del artículo compartido.
   * @return void
   */
  public function trackShare(string $slug): void
  {
    $article = ArticleModels::findBySlug($slug, false);
    if ($article === null) {
      $this->fail(__("blog.article.not_found_title"), 404);
      return;
    }

    $payload = $this->jsonInput();
    $rawNetwork = is_array($payload) && isset($payload["network"])
      ? $payload["network"]
      : $this->input("network", "copy");
    $network = strtolower(trim((string)$rawNetwork));
    $allowed = array_merge(SocialShareService::allowedNetworkKeys(), ["copy"]);

    if (!in_array($network, $allowed, true)) {
      $this->fail("Red no admitida para compartir enlaces.", 422);
      return;
    }

    $newCount = ArticleModels::incrementShares((int)$article["id"]);

    if (!BotDetectorModule::isBot()) {
      $ip = VisitModule::getClientIp() ?? "";
      AnalyticsModule::logEvent("articulo_compartido", (string)$article["id"], [
        "country_code" => GeoIpModule::getCountryCode($ip) ?? "",
        "metadata"     => json_encode([
          "network" => $network,
          "slug"    => (string)$article["slug"],
        ], JSON_UNESCAPED_UNICODE),
      ]);
    }

    $this->ok([
      "slug"         => (string)$article["slug"],
      "network"      => $network,
      "shares_count" => $newCount,
    ]);
  }
}
