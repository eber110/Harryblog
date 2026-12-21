<?php

namespace App\Components\Blog;

use App\Models\ArticleModels;
use App\Models\CategoryModels;

/**
 * Componente autocontenido para la barra lateral del periódico
 * (Los Más Leídos, Índice de Secciones y Caja del Editor).
 */
class SidebarEdicionComponent
{
  /**
   * Obtiene los datos propios del sidebar sin acoplar controladores.
   *
   * @param string $view Plantilla de vista en App/Views/.
   * @param string $viewType Tipo de vista (part|form|menu|template).
   * @param array<string, mixed> $params Parámetros opcionales de invocación.
   * @return array<string, mixed>
   */
  public static function data(
    string $view = "Blog.Sidebar.edicion",
    string $viewType = "part",
    array $params = []
  ): array {
    $limit = max(1, min(10, (int)($params["limit"] ?? 5)));

    return [
      "mostRead"       => ArticleModels::getMostRead($limit),
      "categories"     => CategoryModels::allOrdered(),
      "showNewsletter" => (bool)($params["showNewsletter"] ?? true),
    ];
  }
}
