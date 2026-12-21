<?php

return new class {
  /**
   * Crea la tabla editorial de etiquetas (tags) para gestión centralizada en Sala de Redacción.
   *
   * @param \PDO $pdo Conexión PDO activa.
   * @param string $driver Controlador de base de datos (mysql|pgsql|sqlite).
   * @return void
   */
  public function up(\PDO $pdo, string $driver): void
  {
    $idCol = match ($driver) {
      "mysql" => "INT UNSIGNED AUTO_INCREMENT PRIMARY KEY",
      "pgsql" => "SERIAL PRIMARY KEY",
      default => "INTEGER PRIMARY KEY AUTOINCREMENT",
    };

    $dtType = $driver === "pgsql" ? "TIMESTAMP" : "DATETIME";

    $pdo->exec("
      CREATE TABLE IF NOT EXISTS tags (
        id {$idCol},
        name VARCHAR(60) NOT NULL,
        slug VARCHAR(70) NOT NULL UNIQUE,
        description TEXT NULL,
        created_at {$dtType} NOT NULL
      )
    ");

    if ($driver === "sqlite" || $driver === "pgsql") {
      $pdo->exec("CREATE INDEX IF NOT EXISTS idx_tags_name ON tags (name)");
    }
  }

  /**
   * Revierte la tabla de etiquetas.
   *
   * @param \PDO $pdo Conexión PDO activa.
   * @param string $driver Controlador de base de datos (mysql|pgsql|sqlite).
   * @return void
   */
  public function down(\PDO $pdo, string $driver): void
  {
    $pdo->exec("DROP TABLE IF EXISTS tags");
  }
};
