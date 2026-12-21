<?php

namespace App\Models;

use Base\Builder\Builder;

/**
 * Modelo de comentarios de lectores en los artículos del periódico.
 */
class CommentModels extends Builder
{
  protected $table = "comments";

  /** @var array<int, string> */
  protected array $fillable = [
    "article_id",
    "author_name",
    "author_email",
    "content",
    "status",
    "created_at",
  ];

  /**
   * Lista comentarios aprobados de un artículo ordenados cronológicamente.
   *
   * @param int $articleId ID del artículo.
   * @return array<int, array<string, mixed>>
   */
  public static function forArticle(int $articleId): array
  {
    $rows = (new self())
      ->where("article_id", "=", $articleId)
      ->where("status", "=", "approved")
      ->orderBy("created_at", "DESC")
      ->get();

    return is_array($rows) ? $rows : [];
  }

  /**
   * Guarda un nuevo comentario respetando fillable().
   *
   * @param array<string, mixed> $data Datos validados del comentario.
   * @return int|string|bool
   */
  public static function createComment(array $data): int|string|bool
  {
    $data["status"] = $data["status"] ?? "approved";
    $data["created_at"] = date("Y-m-d H:i:s");

    $model = new self();
    return $model->rawWrite()->fillable($model->fillable)->create($data);
  }

  /**
   * Cuenta el total de comentarios aprobados del sitio.
   *
   * @return int
   */
  public static function countApproved(): int
  {
    return (new self())->where("status", "=", "approved")->countRows();
  }
}
