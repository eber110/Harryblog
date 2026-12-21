<?php

namespace App\Middleware;

use App\Middleware\MiddlewareInterface\MiddlewareInterface;
use Base\Module\AuthModule;
use Base\Module\ResponseModule;
use Base\Module\Session;

/**
 * Middleware que protege la Sala de Redacción exigiendo sesión autenticada vía AuthModule.
 */
class AdminAuthMiddleware implements MiddlewareInterface
{
  /**
   * Verifica autenticación antes de despachar rutas administrativas.
   *
   * @param mixed $requestData Datos de la solicitud actual.
   * @param callable $next Siguiente eslabón de la cadena.
   * @return mixed
   */
  public function handle($requestData, callable $next)
  {
    if (!AuthModule::check()) {
      $accept = (string)($_SERVER["HTTP_ACCEPT"] ?? "");
      $isAjax = strtolower((string)($_SERVER["HTTP_X_REQUESTED_WITH"] ?? "")) === "xmlhttprequest";

      if ($isAjax || str_contains($accept, "application/json")) {
        ResponseModule::json([
          "success" => false,
          "message" => __("global.errors.401_desc"),
        ], 401);
        return null;
      }

      Session::flash("error", __("global.errors.401_desc"));
      ResponseModule::redirect(langUrl("/redaccion/acceso"));
      return null;
    }

    return $next($requestData);
  }
}
