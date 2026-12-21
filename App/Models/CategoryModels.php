<?php

namespace App\Models;

use Base\Builder\Builder;

/**
 * Modelo de secciones editoriales del periódico (Programación, Videojuegos, Nuevas Tecnologías, etc.).
 */
class CategoryModels extends Builder
{
  protected $table = "categories";

  /** @var array<int, string> */
  protected array $fillable = [
    "name",
    "slug",
    "description",
    "icon",
    "edition_code",
    "sort_order",
    "created_at",
  ];

  /**
   * Lista todas las secciones ordenadas por prioridad editorial con conteo de artículos publicados.
   *
   * @return array<int, array<string, mixed>>
   */
  public static function allOrdered(): array
  {
    $model = new self();
    $rows = $model->orderBy("sort_order", "ASC")->orderBy("id", "ASC")->get();
    if (!is_array($rows)) {
      return [];
    }

    foreach ($rows as &$cat) {
      $counter = new ArticleModels();
      $cat["articles_count"] = $counter
        ->where("category_id", "=", (int)$cat["id"])
        ->where("status", "=", "published")
        ->countRows();
      $allCounter = new ArticleModels();
      $cat["total_articles_count"] = $allCounter
        ->where("category_id", "=", (int)$cat["id"])
        ->countRows();
    }
    unset($cat);

    return $rows;
  }

  /**
   * Genera un slug limpio para una sección editorial.
   *
   * @param string $name Nombre de la sección.
   * @return string
   */
  public static function slugify(string $name): string
  {
    $clean = trim($name);
    if (function_exists("mb_strtolower")) {
      $clean = mb_strtolower($clean, "UTF-8");
    } else {
      $clean = strtolower($clean);
    }

    $map = [
      "á" => "a", "é" => "e", "í" => "i", "ó" => "o", "ú" => "u",
      "ü" => "u", "ñ" => "n",
    ];
    $clean = strtr($clean, $map);
    $clean = (string)preg_replace('/[^a-z0-9]+/', '-', $clean);
    $clean = trim($clean, '-');

    return $clean !== "" ? $clean : "seccion-" . substr(md5($name . microtime(true)), 0, 6);
  }

  /**
   * Busca una sección por su slug único.
   *
   * @param string $slug Slug de la sección.
   * @return array<string, mixed>|null
   */
  public static function findBySlug(string $slug): ?array
  {
    $model = new self();
    return $model->where("slug", "=", trim($slug))->firstRow();
  }

  /**
   * Busca una sección por ID.
   *
   * @param int $id Identificador de sección.
   * @return array<string, mixed>|null
   */
  public static function findById(int $id): ?array
  {
    $model = new self();
    return $model->where("id", "=", $id)->firstRow();
  }

  /**
   * Crea una nueva sección editorial asegurando slug único.
   *
   * @param array<string, mixed> $data Datos validados de la categoría.
   * @return int|false ID creado o false si el slug ya existe.
   */
  public static function createCategory(array $data): int|false
  {
    $name = trim((string)($data["name"] ?? ""));
    if ($name === "") {
      return false;
    }

    $slugInput = trim((string)($data["slug"] ?? ""));
    $slug = $slugInput !== "" ? self::slugify($slugInput) : self::slugify($name);
    if (self::findBySlug($slug) !== null) {
      return false;
    }

    $model = new self();
    $id = $model->fillable($model->fillable)->create([
      "name"         => $name,
      "slug"         => $slug,
      "description"  => trim((string)($data["description"] ?? "")),
      "icon"         => trim((string)($data["icon"] ?? "Custom/newspaper")),
      "edition_code" => trim((string)($data["edition_code"] ?? "SEC. V")),
      "sort_order"   => (int)($data["sort_order"] ?? 10),
      "created_at"   => date("Y-m-d H:i:s"),
    ]);

    return is_numeric($id) ? (int)$id : false;
  }

  /**
   * Actualiza una sección editorial existente.
   *
   * @param int $id ID de la categoría.
   * @param array<string, mixed> $data Campos validados.
   * @return bool
   */
  public static function updateCategory(int $id, array $data): bool
  {
    $existing = self::findById($id);
    if ($existing === null) {
      return false;
    }

    $name = trim((string)($data["name"] ?? $existing["name"]));
    if ($name === "") {
      return false;
    }

    $slugInput = trim((string)($data["slug"] ?? ""));
    $slug = $slugInput !== "" ? self::slugify($slugInput) : self::slugify($name);
    $conflict = self::findBySlug($slug);
    if ($conflict !== null && (int)$conflict["id"] !== $id) {
      return false;
    }

    $model = new self();
    $model->fillable($model->fillable)->update("id", $id, [
      "name"         => $name,
      "slug"         => $slug,
      "description"  => trim((string)($data["description"] ?? "")),
      "icon"         => trim((string)($data["icon"] ?? $existing["icon"])),
      "edition_code" => trim((string)($data["edition_code"] ?? $existing["edition_code"])),
      "sort_order"   => (int)($data["sort_order"] ?? $existing["sort_order"]),
    ]);

    return true;
  }

  /**
   * Elimina una sección únicamente si no tiene artículos asignados (protege integridad referencial).
   *
   * @param int $id ID de la categoría.
   * @return bool
   */
  public static function deleteCategory(int $id): bool
  {
    $counter = new ArticleModels();
    $total = $counter->where("category_id", "=", $id)->countRows();
    if ($total > 0) {
      return false;
    }

    $model = new self();
    $model->delete("id", $id);
    return true;
  }
}
