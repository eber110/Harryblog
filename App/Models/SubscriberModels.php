<?php

namespace App\Models;

use Base\Builder\Builder;

/**
 * Modelo de suscriptores al boletín diario (Edición por Correo).
 */
class SubscriberModels extends Builder
{
  protected $table = "subscribers";

  /** @var array<int, string> */
  protected array $fillable = [
    "name",
    "email",
    "confirmed",
    "token",
    "created_at",
  ];

  /**
   * Registra un suscriptor de forma idempotente (evita duplicados por correo).
   *
   * @param string $email Correo electrónico validado.
   * @param string $name Nombre opcional.
   * @return array{created: bool, id: int}
   */
  public static function subscribe(string $email, string $name = ""): array
  {
    $normalized = strtolower(trim($email));
    $existing = (new self())->where("email", "=", $normalized)->firstRow();
    if ($existing !== null) {
      return ["created" => false, "id" => (int)$existing["id"]];
    }

    $model = new self();
    $id = $model->rawWrite()->fillable($model->fillable)->create([
      "name"       => trim($name),
      "email"      => $normalized,
      "confirmed"  => 1,
      "token"      => bin2hex(random_bytes(16)),
      "created_at" => date("Y-m-d H:i:s"),
    ]);

    return ["created" => true, "id" => (int)$id];
  }

  /**
   * Cuenta el total de suscriptores activos.
   *
   * @return int
   */
  public static function countAll(): int
  {
    return (new self())->countRows();
  }

  /**
   * Lista los suscriptores más recientes para el panel editorial.
   *
   * @param int $limit Límite de registros.
   * @return array<int, array<string, mixed>>
   */
  public static function recent(int $limit = 10): array
  {
    $rows = (new self())->orderBy("created_at", "DESC")->take($limit)->get();
    return is_array($rows) ? $rows : [];
  }
}
