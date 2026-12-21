<?php

namespace App\Models;

use Base\Builder\Builder;

/**
 * Modelo de Cartas al Director (mensajes recibidos por el formulario de contacto).
 */
class ContactMessageModels extends Builder
{
  protected $table = "contact_messages";

  /** @var array<int, string> */
  protected array $fillable = [
    "name",
    "email",
    "subject",
    "message",
    "mail_sent",
    "created_at",
  ];

  /**
   * Registra un mensaje de contacto respetando fillable().
   *
   * @param array<string, mixed> $data Datos validados del mensaje.
   * @return int|string|bool
   */
  public static function createMessage(array $data): int|string|bool
  {
    $data["created_at"] = date("Y-m-d H:i:s");

    $model = new self();
    return $model->rawWrite()->fillable($model->fillable)->create($data);
  }

  /**
   * Lista los últimos mensajes recibidos en la redacción.
   *
   * @param int $limit Límite de registros.
   * @return array<int, array<string, mixed>>
   */
  public static function recent(int $limit = 10): array
  {
    $rows = (new self())->orderBy("created_at", "DESC")->take($limit)->get();
    return is_array($rows) ? $rows : [];
  }

  /**
   * Cuenta el total de mensajes recibidos.
   *
   * @return int
   */
  public static function countAll(): int
  {
    return (new self())->countRows();
  }
}
