<?php

namespace App\Models;

use Base\Builder\Builder;

/**
 * Modelo de usuarios editoriales y autores del periódico.
 */
class UserModels extends Builder
{
  protected $table = "users";

  /** @var array<int, string> */
  protected array $fillable = [
    "name",
    "email",
    "password",
    "role",
    "bio",
    "created_at",
    "updated_at",
  ];

  /**
   * Obtiene un usuario por su correo electrónico.
   *
   * @param string $email Correo del usuario.
   * @return array<string, mixed>|null
   */
  public static function findByEmail(string $email): ?array
  {
    $model = new self();
    return $model->where("email", "=", strtolower(trim($email)))->firstRow();
  }

  /**
   * Obtiene un usuario por su identificador (sin exponer hash de contraseña).
   *
   * @param int $id Identificador de usuario.
   * @return array<string, mixed>|null
   */
  public static function findPublicById(int $id): ?array
  {
    $model = new self();
    return $model
      ->select("id", "name", "email", "role", "bio", "created_at")
      ->where("id", "=", $id)
      ->firstRow();
  }

  /**
   * Registra un nuevo usuario respetando fillable().
   *
   * @param array<string, mixed> $data Datos validados del usuario.
   * @return int|string|bool
   */
  public static function createUser(array $data): int|string|bool
  {
    $now = date("Y-m-d H:i:s");
    $data["created_at"] = $data["created_at"] ?? $now;
    $data["updated_at"] = $data["updated_at"] ?? $now;

    $model = new self();
    return $model->rawWrite()->fillable($model->fillable)->create($data);
  }
}
