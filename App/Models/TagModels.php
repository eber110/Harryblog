<?php

namespace App\Models;

use Base\Builder\Builder;

/**
 * Modelo de etiquetas editoriales gestionables desde la Sala de Redacción
 * y sincronizadas con los despachos publicados.
 */
class TagModels extends Builder
{
  protected $table = "tags";

  /** @var array<int, string> */
  protected array $fillable = [
    "name",
    "slug",
    "description",
    "created_at",
  ];

  /**
   * Genera un slug limpio ASCII a partir del nombre de la etiqueta.
   *
   * @param string $name Nombre legible de la etiqueta.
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
      "ü" => "u", "ñ" => "n", "++" => "-pp", "#" => "-sharp",
    ];
    $clean = strtr($clean, $map);
    $clean = (string)preg_replace('/[^a-z0-9]+/', '-', $clean);
    $clean = trim($clean, '-');

    return $clean !== "" ? $clean : "etiqueta-" . substr(md5($name . microtime(true)), 0, 6);
  }

  /**
   * Lista todas las etiquetas ordenadas alfabéticamente con su conteo real de usos en artículos.
   *
   * @return array<int, array<string, mixed>>
   */
  public static function allWithCounts(): array
  {
    $model = new self();
    $tags = $model->orderBy("name", "ASC")->get();
    if (!is_array($tags)) {
      return [];
    }

    $articleModel = new ArticleModels();
    $articleRows = $articleModel->select("id", "tags")->get();
    $usage = [];

    if (is_array($articleRows)) {
      foreach ($articleRows as $art) {
        $parts = self::parseCommaList((string)($art["tags"] ?? ""));
        foreach ($parts as $p) {
          $key = self::slugify($p);
          $usage[$key] = ($usage[$key] ?? 0) + 1;
        }
      }
    }

    foreach ($tags as &$tag) {
      $slug = (string)($tag["slug"] ?? "");
      $tag["usage_count"] = (int)($usage[$slug] ?? 0);
    }
    unset($tag);

    return $tags;
  }

  /**
   * Busca una etiqueta por ID.
   *
   * @param int $id Identificador de etiqueta.
   * @return array<string, mixed>|null
   */
  public static function findById(int $id): ?array
  {
    $model = new self();
    return $model->where("id", "=", $id)->firstRow();
  }

  /**
   * Busca una etiqueta por slug.
   *
   * @param string $slug Slug único.
   * @return array<string, mixed>|null
   */
  public static function findBySlug(string $slug): ?array
  {
    $model = new self();
    return $model->where("slug", "=", trim($slug))->firstRow();
  }

  /**
   * Crea una nueva etiqueta evitando duplicados por slug.
   *
   * @param array<string, mixed> $data Datos de la etiqueta.
   * @return int|false ID creado o false si ya existe.
   */
  public static function createTag(array $data): int|false
  {
    $name = trim((string)($data["name"] ?? ""));
    if ($name === "") {
      return false;
    }

    $slug = trim((string)($data["slug"] ?? ""));
    $slug = $slug !== "" ? self::slugify($slug) : self::slugify($name);

    if (self::findBySlug($slug) !== null) {
      return false;
    }

    $model = new self();
    $id = $model->fillable($model->fillable)->create([
      "name"        => $name,
      "slug"        => $slug,
      "description" => trim((string)($data["description"] ?? "")),
      "created_at"  => date("Y-m-d H:i:s"),
    ]);

    return is_numeric($id) ? (int)$id : false;
  }

  /**
   * Actualiza una etiqueta y propaga el renombrado en los artículos asociados.
   *
   * @param int $id ID de la etiqueta.
   * @param array<string, mixed> $data Nuevos datos.
   * @return bool
   */
  public static function updateTag(int $id, array $data): bool
  {
    $existing = self::findById($id);
    if ($existing === null) {
      return false;
    }

    $newName = trim((string)($data["name"] ?? $existing["name"]));
    if ($newName === "") {
      return false;
    }

    $newSlug = trim((string)($data["slug"] ?? ""));
    $newSlug = $newSlug !== "" ? self::slugify($newSlug) : self::slugify($newName);

    $conflict = self::findBySlug($newSlug);
    if ($conflict !== null && (int)$conflict["id"] !== $id) {
      return false;
    }

    $model = new self();
    $model->fillable($model->fillable)->update("id", $id, [
      "name"        => $newName,
      "slug"        => $newSlug,
      "description" => trim((string)($data["description"] ?? "")),
    ]);

    $oldName = (string)($existing["name"] ?? "");
    if ($oldName !== "" && $oldName !== $newName) {
      self::renameInArticles($oldName, $newName);
    }

    return true;
  }

  /**
   * Elimina una etiqueta del catálogo y la limpia de los artículos asociados.
   *
   * @param int $id ID de etiqueta.
   * @return bool
   */
  public static function deleteTag(int $id): bool
  {
    $existing = self::findById($id);
    if ($existing === null) {
      return false;
    }

    $oldName = (string)($existing["name"] ?? "");
    $model = new self();
    $model->delete("id", $id);

    if ($oldName !== "") {
      self::renameInArticles($oldName, null);
    }

    return true;
  }

  /**
   * Registra automáticamente en la tabla `tags` cualquier etiqueta nueva escrita al guardar un artículo.
   *
   * @param string $commaTags Lista separada por comas.
   * @return void
   */
  public static function parseCommaList(string $commaTags): array
  {
    $parts = array_map("trim", explode(",", $commaTags));
    return array_values(array_filter($parts, static fn(string $t): bool => $t !== ""));
  }

  /**
   * Registra automáticamente en la tabla `tags` cualquier etiqueta nueva escrita al guardar un artículo.
   *
   * @param string $commaTags Lista separada por comas.
   * @return void
   */
  public static function syncFromCommaList(string $commaTags): void
  {
    $tags = self::parseCommaList($commaTags);
    foreach ($tags as $tagName) {
      $slug = self::slugify($tagName);
      if (self::findBySlug($slug) === null) {
        self::createTag([
          "name"        => $tagName,
          "slug"        => $slug,
          "description" => "",
        ]);
      }
    }
  }

  /**
   * Renombra o elimina una etiqueta dentro del campo `articles.tags`.
   *
   * @param string $oldName Nombre anterior.
   * @param string|null $newName Nuevo nombre o null para eliminarla.
   * @return void
   */
  private static function renameInArticles(string $oldName, ?string $newName): void
  {
    $oldSlug = self::slugify($oldName);
    $articleModel = new ArticleModels();
    $rows = $articleModel->select("id", "tags")->get();
    if (!is_array($rows)) {
      return;
    }

    foreach ($rows as $row) {
      $parts = self::parseCommaList((string)($row["tags"] ?? ""));
      if (empty($parts)) {
        continue;
      }

      $changed = false;
      $updated = [];
      $seen = [];

      foreach ($parts as $part) {
        if (self::slugify($part) === $oldSlug) {
          $changed = true;
          if ($newName !== null && $newName !== "") {
            $nSlug = self::slugify($newName);
            if (!isset($seen[$nSlug])) {
              $updated[] = $newName;
              $seen[$nSlug] = true;
            }
          }
          continue;
        }
        $pSlug = self::slugify($part);
        if (!isset($seen[$pSlug])) {
          $updated[] = $part;
          $seen[$pSlug] = true;
        }
      }

      if ($changed) {
        $updater = new ArticleModels();
        $updater->fillable(["tags", "updated_at"])->update("id", (int)$row["id"], [
          "tags"       => implode(",", $updated),
          "updated_at" => date("Y-m-d H:i:s"),
        ]);
      }
    }
  }
}
