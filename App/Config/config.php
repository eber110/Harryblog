<?php

/**
 * Configuración de la aplicación.
 * Este archivo carga las variables de entorno y la configuración del framework.
 */

use Dotenv\Dotenv;

// Ruta base del proyecto
$basePath = dirname(__DIR__, 2);

// Cargar configuración compilada + Vault cifrado si no existe .env, o .env en desarrollo/legacy
if (
    class_exists(\Base\Module\Security\ConfigVault::class)
    && \Base\Module\Security\ConfigVault::hasLocalVault($basePath)
) {
    \Base\Module\Security\ConfigVault::bootLocal($basePath);
    if (file_exists($basePath . '/.env')) {
        $dotenv = Dotenv::createImmutable($basePath);
        $dotenv->safeLoad();
    }
} elseif (
    !file_exists($basePath . '/.env')
    && class_exists(\Base\Module\Security\ConfigVault::class)
    && \Base\Module\Security\ConfigVault::hasCompiledProduction($basePath)
) {
    \Base\Module\Security\ConfigVault::boot($basePath);
} elseif (file_exists($basePath . '/.env')) {
    $dotenv = Dotenv::createImmutable($basePath);
    $dotenv->load();
}
// Si no existe en la raíz, intentar desde el framework
elseif (file_exists($basePath . '/vendor/eber/framework/.env')) {
    $dotenv = Dotenv::createImmutable($basePath . '/vendor/eber/framework');
    $dotenv->load();
}

// Cargar configuración del framework
if (file_exists($basePath . '/vendor/eber/framework/config.php')) {
    require_once $basePath . '/vendor/eber/framework/config.php';
} elseif (file_exists($basePath . '/config.php')) {
    require_once $basePath . '/config.php';
}

// ==================== IDENTIDAD DEL EDITOR Y BLOG ====================
if (!defined('AUTHOR_NAME')) define('AUTHOR_NAME', $_ENV['AUTHOR_NAME'] ?? 'Eber Sánchez Cornejo');
if (!defined('AUTHOR_SHORT')) define('AUTHOR_SHORT', $_ENV['AUTHOR_SHORT'] ?? 'Eber Sánchez');
if (!defined('AUTHOR_EMAIL')) define('AUTHOR_EMAIL', $_ENV['CONTACT_TO_EMAIL'] ?? 'contacto@ebersanchez.cl');
if (!defined('AUTHOR_WEBSITE')) define('AUTHOR_WEBSITE', $_ENV['AUTHOR_WEBSITE'] ?? 'https://www.ebersanchez.cl');
if (!defined('SOCIAL_GITHUB')) define('SOCIAL_GITHUB', $_ENV['SOCIAL_GITHUB'] ?? 'https://github.com/eber110');
if (!defined('SOCIAL_TWITTER')) define('SOCIAL_TWITTER', $_ENV['SOCIAL_TWITTER'] ?? 'https://x.com/eberestudio');
if (!defined('SOCIAL_LINKEDIN')) define('SOCIAL_LINKEDIN', $_ENV['SOCIAL_LINKEDIN'] ?? 'https://www.linkedin.com/in/eber-s%C3%A1nchez-cornejo-08b1456a/');
if (!defined('BLOG_EDITION_CITY')) define('BLOG_EDITION_CITY', 'Santiago, Chile');
