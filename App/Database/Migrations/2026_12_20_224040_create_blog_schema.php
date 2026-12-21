<?php

return new class {
  /**
   * Crea las tablas principales del periódico digital de forma portable (SQLite, MySQL, PostgreSQL).
   *
   * @param \PDO $pdo Conexión PDO activa.
   * @param string $driver Controlador de base de datos (mysql|pgsql|sqlite).
   * @return void
   */
  public function up(\PDO $pdo, string $driver): void
  {
    $idCol = match ($driver) {
      'mysql' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY',
      'pgsql' => 'SERIAL PRIMARY KEY',
      default => 'INTEGER PRIMARY KEY AUTOINCREMENT',
    };

    $textType = $driver === 'mysql' ? 'LONGTEXT' : 'TEXT';
    $dtType = $driver === 'pgsql' ? 'TIMESTAMP' : 'DATETIME';

    $pdo->exec("
      CREATE TABLE IF NOT EXISTS users (
        id {$idCol},
        name VARCHAR(120) NOT NULL,
        email VARCHAR(160) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(30) NOT NULL DEFAULT 'editor',
        bio TEXT NULL,
        created_at {$dtType} NOT NULL,
        updated_at {$dtType} NOT NULL
      )
    ");

    $pdo->exec("
      CREATE TABLE IF NOT EXISTS categories (
        id {$idCol},
        name VARCHAR(80) NOT NULL,
        slug VARCHAR(80) NOT NULL UNIQUE,
        description TEXT NULL,
        icon VARCHAR(60) NOT NULL DEFAULT 'Custom/newspaper',
        edition_code VARCHAR(20) NOT NULL DEFAULT 'SEC-I',
        sort_order INT NOT NULL DEFAULT 0,
        created_at {$dtType} NOT NULL
      )
    ");

    $pdo->exec("
      CREATE TABLE IF NOT EXISTS articles (
        id {$idCol},
        category_id INT NOT NULL,
        author_id INT NOT NULL,
        title VARCHAR(200) NOT NULL,
        slug VARCHAR(220) NOT NULL UNIQUE,
        subtitle VARCHAR(280) NOT NULL DEFAULT '',
        excerpt TEXT NOT NULL,
        content {$textType} NOT NULL,
        cover_image VARCHAR(255) NOT NULL DEFAULT '/App/Public/Img/portada-programacion.webp',
        cover_caption VARCHAR(220) NOT NULL DEFAULT '',
        tags VARCHAR(255) NOT NULL DEFAULT '',
        edition_number VARCHAR(30) NOT NULL DEFAULT 'ED. N° 104',
        reading_minutes INT NOT NULL DEFAULT 5,
        is_featured INT NOT NULL DEFAULT 0,
        is_breaking INT NOT NULL DEFAULT 0,
        status VARCHAR(20) NOT NULL DEFAULT 'published',
        views_count INT NOT NULL DEFAULT 0,
        shares_count INT NOT NULL DEFAULT 0,
        published_at {$dtType} NOT NULL,
        created_at {$dtType} NOT NULL,
        updated_at {$dtType} NOT NULL
      )
    ");

    $pdo->exec("
      CREATE TABLE IF NOT EXISTS comments (
        id {$idCol},
        article_id INT NOT NULL,
        author_name VARCHAR(100) NOT NULL,
        author_email VARCHAR(160) NOT NULL,
        content TEXT NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'approved',
        created_at {$dtType} NOT NULL
      )
    ");

    $pdo->exec("
      CREATE TABLE IF NOT EXISTS subscribers (
        id {$idCol},
        name VARCHAR(100) NOT NULL DEFAULT '',
        email VARCHAR(160) NOT NULL UNIQUE,
        confirmed INT NOT NULL DEFAULT 1,
        token VARCHAR(80) NOT NULL DEFAULT '',
        created_at {$dtType} NOT NULL
      )
    ");

    $pdo->exec("
      CREATE TABLE IF NOT EXISTS contact_messages (
        id {$idCol},
        name VARCHAR(100) NOT NULL,
        email VARCHAR(160) NOT NULL,
        subject VARCHAR(180) NOT NULL,
        message TEXT NOT NULL,
        mail_sent INT NOT NULL DEFAULT 0,
        created_at {$dtType} NOT NULL
      )
    ");

    if ($driver === 'sqlite' || $driver === 'pgsql') {
      $pdo->exec("CREATE INDEX IF NOT EXISTS idx_articles_status_pub ON articles (status, published_at)");
      $pdo->exec("CREATE INDEX IF NOT EXISTS idx_articles_category ON articles (category_id)");
      $pdo->exec("CREATE INDEX IF NOT EXISTS idx_comments_article ON comments (article_id, status)");
    }
  }

  /**
   * Revierte todas las tablas creadas por la migración.
   *
   * @param \PDO $pdo Conexión PDO activa.
   * @param string $driver Controlador de base de datos (mysql|pgsql|sqlite).
   * @return void
   */
  public function down(\PDO $pdo, string $driver): void
  {
    $pdo->exec("DROP TABLE IF EXISTS contact_messages");
    $pdo->exec("DROP TABLE IF EXISTS subscribers");
    $pdo->exec("DROP TABLE IF EXISTS comments");
    $pdo->exec("DROP TABLE IF EXISTS articles");
    $pdo->exec("DROP TABLE IF EXISTS categories");
    $pdo->exec("DROP TABLE IF EXISTS users");
  }
};
