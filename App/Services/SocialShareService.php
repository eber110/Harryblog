<?php

namespace App\Services;

use Base\Module\ShareButtonModule;

/**
 * Servicio centralizado de compartición social de artículos.
 *
 * Incluye exclusivamente redes que permiten compartir enlaces directos de noticias
 * y excluye plataformas cerradas sin enlace compartible (como TikTok o Instagram).
 */
class SocialShareService
{
  /**
   * IDs de ShareButtonModule permitidos para publicaciones del periódico:
   * 1=X, 3=LinkedIn, 6=WhatsApp, 8=Telegram, 4=Reddit, 19=HackerNews,
   * 2=Facebook, 11=Threads, 12=Bluesky, 10=Email.
   *
   * @var array<int, int>
   */
  public const ALLOWED_NETWORK_IDS = [1, 3, 6, 8, 4, 19, 2, 11, 12, 10];

  /**
   * Mapa de iconos SVG nativos de App/Rsc/Ico/ por red social.
   *
   * @var array<string, string>
   */
  private const ICON_MAP = [
    "x"          => "x",
    "linkedin"   => "linkedin",
    "whatsapp"   => "whatsapp",
    "telegram"   => "telegram",
    "reddit"     => "reddit",
    "hackernews" => "hackernews",
    "facebook"   => "facebook",
    "threads"    => "threads",
    "bluesky"    => "bluesky",
    "email"      => "email",
  ];

  /**
   * Construye los botones de compartir para un artículo usando ShareButtonModule.
   *
   * @param string $url URL absoluta del artículo.
   * @param string $title Titular del artículo.
   * @return array<int, array{key: string, label: string, icon: string, url: string, external: bool}>
   */
  public static function buildArticleLinks(string $url, string $title): array
  {
    $rawLinks = ShareButtonModule::share($url, $title, self::ALLOWED_NETWORK_IDS);
    $items = [];

    foreach ($rawLinks as $networkKey => $shareUrl) {
      if (!isset(self::ICON_MAP[$networkKey])) {
        continue;
      }

      $label = __("blog.share.networks." . $networkKey);
      $items[] = [
        "key"      => $networkKey,
        "label"    => $label,
        "icon"     => self::ICON_MAP[$networkKey],
        "url"      => $shareUrl,
        "external" => $networkKey !== "email",
      ];
    }

    return $items;
  }

  /**
   * Devuelve la lista de nombres de redes admitidas (útil en tests y auditoría).
   *
   * @return array<int, string>
   */
  public static function allowedNetworkKeys(): array
  {
    return array_keys(self::ICON_MAP);
  }
}
