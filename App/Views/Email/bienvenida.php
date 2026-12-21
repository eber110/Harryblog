<?php
/**
 * Plantilla de correo de bienvenida para nuevos suscriptores al boletín.
 */
?>
<!DOCTYPE html>
<html lang="es">
<body style="margin:0;padding:24px;background-color:#F4ECD8;color:#1C1915;font-family:Georgia,'Times New Roman',serif;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;margin:0 auto;background-color:#FAF6EA;border:2px solid #1C1915;padding:28px;">
    <tr>
      <td style="border-bottom:3px double #1C1915;padding-bottom:14px;text-align:center;">
        <div style="font-size:26px;font-weight:700;color:#1C1915;"><?= e(__("blog.brand.name")) ?></div>
        <div style="font-size:13px;color:#5A5144;margin-top:4px;"><?= e(__("blog.brand.tagline")) ?></div>
      </td>
    </tr>
    <tr>
      <td style="padding-top:20px;font-size:15px;line-height:1.6;">
        <p style="margin:0 0 12px 0;">Hola <?= e((string)($name ?? "")) ?>,</p>
        <p style="margin:0 0 14px 0;">Tu suscripción a la edición digital de <strong><?= e(__("blog.brand.name")) ?></strong>, dirigida por <?= e(AUTHOR_NAME) ?>, quedó confirmada.</p>
        <p style="margin:0 0 18px 0;">Recibirás nuestros nuevos despachos sobre programación, desarrollo de videojuegos y nuevas tecnologías de software.</p>
        <p style="margin:0;">
          <a href="<?= eUrl((string)($siteUrl ?? "http://harry")) ?>" style="display:inline-block;background-color:#1C1915;color:#FAF6EA;text-decoration:none;padding:10px 18px;font-size:14px;">Leer Primera Plana</a>
        </p>
      </td>
    </tr>
    <tr>
      <td style="padding-top:20px;border-top:1px solid #C8B894;font-size:12px;color:#5A5144;">
        <?= e(__("blog.mail.footer_note")) ?>
      </td>
    </tr>
  </table>
</body>
</html>
