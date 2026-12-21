<?php

namespace App\Models;

use Base\Builder\Builder;
use Base\Module\TextModule;

/**
 * Modelo editorial de artículos y despachos del periódico.
 */
class ArticleModels extends Builder
{
  /**
   * Lista blanca de etiquetas HTML semánticas permitidas en el cuerpo editorial.
   */
  public const ALLOWED_RICH_TAGS = "<p><br><h2><h3><h4><strong><em><b><i><ul><ol><li><blockquote><pre><code><a><hr>";

  protected $table = "articles";

  /** @var array<int, string> */
  protected array $fillable = [
    "category_id",
    "author_id",
    "title",
    "slug",
    "subtitle",
    "excerpt",
    "content",
    "cover_image",
    "cover_caption",
    "tags",
    "edition_number",
    "reading_minutes",
    "is_featured",
    "is_breaking",
    "status",
    "published_at",
    "created_at",
    "updated_at",
  ];

  /**
   * Consulta base con JOIN de sección y autor.
   *
   * @return self
   */
  private static function withRelations(): self
  {
    $model = new self();
    return $model
      ->select(
        "articles.*",
        "categories.name AS category_name",
        "categories.slug AS category_slug",
        "categories.icon AS category_icon",
        "categories.edition_code AS category_code",
        "users.name AS author_name"
      )
      ->leftJoin("categories", "articles.category_id", "=", "categories.id")
      ->leftJoin("users", "articles.author_id", "=", "users.id");
  }

  /**
   * Obtiene el artículo principal de primera plana (destacado más reciente).
   *
   * @return array<string, mixed>|null
   */
  public static function getFeaturedLead(): ?array
  {
    $lead = self::withRelations()
      ->where("articles.status", "=", "published")
      ->where("articles.is_featured", "=", 1)
      ->orderBy("articles.published_at", "DESC")
      ->firstRow();

    if ($lead !== null) {
      return $lead;
    }

    return self::withRelations()
      ->where("articles.status", "=", "published")
      ->orderBy("articles.published_at", "DESC")
      ->firstRow();
  }

  /**
   * Lista artículos publicados excluyendo opcionalmente un ID (ej. el titular de portada).
   *
   * @param int $limit Cantidad máxima.
   * @param int|null $excludeId ID a excluir.
   * @return array<int, array<string, mixed>>
   */
  public static function getPublishedRecent(int $limit = 10, ?int $excludeId = null): array
  {
    $query = self::withRelations()
      ->where("articles.status", "=", "published");

    if ($excludeId !== null && $excludeId > 0) {
      $query->where("articles.id", "!=", $excludeId);
    }

    $rows = $query
      ->orderBy("articles.published_at", "DESC")
      ->take($limit)
      ->get();

    return is_array($rows) ? $rows : [];
  }

  /**
   * Lista los artículos más leídos para la barra lateral del periódico.
   *
   * @param int $limit Cantidad máxima.
   * @return array<int, array<string, mixed>>
   */
  public static function getMostRead(int $limit = 5): array
  {
    $rows = self::withRelations()
      ->where("articles.status", "=", "published")
      ->orderBy("articles.views_count", "DESC")
      ->orderBy("articles.published_at", "DESC")
      ->take($limit)
      ->get();

    return is_array($rows) ? $rows : [];
  }

  /**
   * Lista despachos marcados como última hora para el teletipo de cabecera.
   *
   * @param int $limit Cantidad máxima.
   * @return array<int, array<string, mixed>>
   */
  public static function getBreakingDispatches(int $limit = 3): array
  {
    $rows = self::withRelations()
      ->where("articles.status", "=", "published")
      ->where("articles.is_breaking", "=", 1)
      ->orderBy("articles.published_at", "DESC")
      ->take($limit)
      ->get();

    if (is_array($rows) && count($rows) > 0) {
      return $rows;
    }

    return self::getPublishedRecent($limit);
  }

  /**
   * Obtiene un artículo publicado por slug con relaciones completas.
   *
   * @param string $slug Slug único.
   * @param bool $includeDrafts Incluir borradores (solo para vista previa admin).
   * @return array<string, mixed>|null
   */
  public static function findBySlug(string $slug, bool $includeDrafts = false): ?array
  {
    $query = self::withRelations()->where("articles.slug", "=", trim($slug));
    if (!$includeDrafts) {
      $query->where("articles.status", "=", "published");
    }
    return $query->firstRow();
  }

  /**
   * Obtiene un artículo por ID para edición en redacción.
   *
   * @param int $id Identificador de artículo.
   * @return array<string, mixed>|null
   */
  public static function findById(int $id): ?array
  {
    return self::withRelations()->where("articles.id", "=", $id)->firstRow();
  }

  /**
   * Obtiene artículos relacionados de la misma sección.
   *
   * @param int $categoryId ID de sección.
   * @param int $excludeId ID del artículo actual.
   * @param int $limit Máximo de sugerencias.
   * @return array<int, array<string, mixed>>
   */
  public static function getRelated(int $categoryId, int $excludeId, int $limit = 3): array
  {
    $rows = self::withRelations()
      ->where("articles.status", "=", "published")
      ->where("articles.category_id", "=", $categoryId)
      ->where("articles.id", "!=", $excludeId)
      ->orderBy("articles.published_at", "DESC")
      ->take($limit)
      ->get();

    return is_array($rows) ? $rows : [];
  }

  /**
   * Búsqueda y archivo paginado con filtro opcional por sección y término.
   *
   * @param string $search Término de búsqueda.
   * @param string $categorySlug Slug de sección opcional.
   * @param int $page Página solicitada.
   * @param int $perPage Resultados por página.
   * @param bool $onlyPublished Filtrar solo publicados.
   * @return array<string, mixed>
   */
  public static function searchPaginated(
    string $search = "",
    string $categorySlug = "",
    int $page = 1,
    int $perPage = 6,
    bool $onlyPublished = true
  ): array {
    $query = self::withRelations();

    if ($onlyPublished) {
      $query->where("articles.status", "=", "published");
    }

    if ($categorySlug !== "") {
      $query->where("categories.slug", "=", $categorySlug);
    }

    $term = trim($search);
    if ($term !== "") {
      $pattern = "%" . $term . "%";
      $query->whereRaw(
        "(LOWER(articles.title) LIKE LOWER(?) OR LOWER(articles.subtitle) LIKE LOWER(?) OR LOWER(articles.excerpt) LIKE LOWER(?) OR LOWER(articles.tags) LIKE LOWER(?))",
        [$pattern, $pattern, $pattern, $pattern]
      );
    }

    $query->orderBy("articles.published_at", "DESC");

    return $query->paginate(max(1, min(30, $perPage)), max(1, $page));
  }

  /**
   * Incrementa el contador de vistas del artículo.
   *
   * @param int $articleId ID del artículo.
   * @return void
   */
  public static function incrementViews(int $articleId): void
  {
    $model = new self();
    $model->where("id", "=", $articleId)->increment("views_count", 1);
  }

  /**
   * Incrementa el contador de compartidos sociales del artículo.
   *
   * @param int $articleId ID del artículo.
   * @return int Nuevo total de compartidos.
   */
  public static function incrementShares(int $articleId): int
  {
    $model = new self();
    $model->where("id", "=", $articleId)->increment("shares_count", 1);
    $fresh = (new self())->where("id", "=", $articleId)->value("shares_count");
    return (int)$fresh;
  }

  /**
   * Crea un artículo asegurando slug único, fillable() y cálculo de lectura.
   *
   * @param array<string, mixed> $data Datos validados del artículo.
   * @return int|string|bool
   */
  public static function createArticle(array $data): int|string|bool
  {
    $now = date("Y-m-d H:i:s");
    $baseSlug = TextModule::toSlug((string)($data["slug"] ?? $data["title"] ?? "articulo"));
    if ($baseSlug === "") {
      $baseSlug = "articulo-" . time();
    }
    $data["slug"] = self::ensureUniqueSlug($baseSlug);
    $data["reading_minutes"] = self::estimateReadingMinutes((string)($data["content"] ?? ""));
    $data["published_at"] = $data["published_at"] ?? $now;
    $data["created_at"] = $now;
    $data["updated_at"] = $now;

    $model = new self();
    return $model->rawWrite()->fillable($model->fillable)->create($data);
  }

  /**
   * Actualiza un artículo existente respetando fillable().
   *
   * @param int $id ID del artículo.
   * @param array<string, mixed> $data Datos validados.
   * @return int
   */
  public static function updateArticle(int $id, array $data): int
  {
    if (isset($data["title"]) && empty($data["slug"])) {
      $data["slug"] = self::ensureUniqueSlug(TextModule::toSlug((string)$data["title"]), $id);
    } elseif (!empty($data["slug"])) {
      $data["slug"] = self::ensureUniqueSlug(TextModule::toSlug((string)$data["slug"]), $id);
    }

    if (isset($data["content"])) {
      $data["reading_minutes"] = self::estimateReadingMinutes((string)$data["content"]);
    }

    $data["updated_at"] = date("Y-m-d H:i:s");

    $model = new self();
    return $model->rawWrite()->fillable($model->fillable)->update("id", $id, $data);
  }

  /**
   * Elimina un artículo y sus comentarios asociados.
   *
   * @param int $id ID del artículo.
   * @return int
   */
  public static function deleteArticle(int $id): int
  {
    (new CommentModels())->where("article_id", "=", $id)->deleteWhere();
    return (new self())->delete("id", $id);
  }

  /**
   * Resumen estadístico de artículos para el panel de redacción y gráficos _chart().
   *
   * @return array<string, mixed>
   */
  public static function getEditorialStats(): array
  {
    $total = (new self())->countRows();
    $published = (new self())->where("status", "=", "published")->countRows();
    $drafts = (new self())->where("status", "=", "draft")->countRows();

    $rows = self::withRelations()->get();
    $rows = is_array($rows) ? $rows : [];

    $totalViews = 0;
    $totalShares = 0;
    $byCategory = [];

    foreach ($rows as $row) {
      $views = (int)($row["views_count"] ?? 0);
      $shares = (int)($row["shares_count"] ?? 0);
      $totalViews += $views;
      $totalShares += $shares;

      $catName = (string)($row["category_name"] ?? "General");
      if (!isset($byCategory[$catName])) {
        $byCategory[$catName] = ["label" => $catName, "value" => 0, "articles" => 0];
      }
      $byCategory[$catName]["value"] += $views;
      $byCategory[$catName]["articles"]++;
    }

    return [
      "total"        => $total,
      "published"    => $published,
      "drafts"       => $drafts,
      "total_views"  => $totalViews,
      "total_shares" => $totalShares,
      "by_category"  => array_values($byCategory),
    ];
  }

  /**
   * Garantiza unicidad del slug añadiendo sufijo numérico si ya existe.
   */
  private static function ensureUniqueSlug(string $slug, ?int $ignoreId = null): string
  {
    $candidate = $slug;
    $suffix = 2;

    while (true) {
      $query = (new self())->where("slug", "=", $candidate);
      if ($ignoreId !== null) {
        $query->where("id", "!=", $ignoreId);
      }
      if (!$query->exists()) {
        return $candidate;
      }
      $candidate = $slug . "-" . $suffix;
      $suffix++;
    }
  }

  /**
   * Estima minutos de lectura a razón de 210 palabras por minuto.
   */
  public static function estimateReadingMinutes(string $html): int
  {
    $plain = trim(strip_tags($html));
    $words = $plain === "" ? 0 : str_word_count($plain);
    return max(1, (int)ceil($words / 210));
  }
}
