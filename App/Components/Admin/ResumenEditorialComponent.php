<?php

namespace App\Components\Admin;

use App\Models\ArticleModels;
use App\Models\CommentModels;
use App\Models\ContactMessageModels;
use App\Models\SubscriberModels;
use Base\Module\AnalyticsModule;

/**
 * Componente autocontenido del Panel Editorial que consolida estadísticas
 * de artículos, suscriptores, cartas y telemetría local (AnalyticsModule)
 * listas para graficar con GraphicsModule (_chart()).
 */
class ResumenEditorialComponent
{
  /**
   * Carga métricas agregadas para la Sala de Redacción.
   *
   * @param string $view Plantilla del componente en App/Views/.
   * @param string $viewType Tipo de vista.
   * @param array<string, mixed> $params Parámetros opcionales.
   * @return array<string, mixed>
   */
  public static function data(
    string $view = "Admin.Partes.resumen",
    string $viewType = "part",
    array $params = []
  ): array {
    $stats = ArticleModels::getEditorialStats();
    $shareEvents = AnalyticsModule::getEventSummary("articulo_compartido");

    $barsByCategory = [];
    foreach ($stats["by_category"] as $item) {
      $barsByCategory[] = [
        "label" => (string)$item["label"],
        "value" => (int)$item["value"],
      ];
    }

    if (empty($barsByCategory)) {
      $barsByCategory = [["label" => "General", "value" => 0]];
    }

    return [
      "stats"          => $stats,
      "commentsCount"  => CommentModels::countApproved(),
      "subsCount"      => SubscriberModels::countAll(),
      "messagesCount"  => ContactMessageModels::countAll(),
      "barsByCategory" => $barsByCategory,
      "shareEvents"    => $shareEvents,
    ];
  }
}
