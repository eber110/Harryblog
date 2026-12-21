<?php
/**
 * Plantilla de correo de verificación desde la Sala de Redacción hacia contacto@ebersanchez.cl.
 */
?>
<!DOCTYPE html>
<html lang="es">
<body style="margin:0;padding:24px;background-color:#F4ECD8;color:#1C1915;font-family:Georgia,'Times New Roman',serif;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;margin:0 auto;background-color:#FAF6EA;border:2px solid #1C1915;padding:28px;">
    <tr>
      <td style="border-bottom:3px double #1C1915;padding-bottom:14px;text-align:center;">
        <div style="font-size:26px;font-weight:700;color:#1C1915;"><?= e(__("blog.brand.name")) ?></div>
        <div style="font-size:13px;color:#7C1D1D;margin-top:4px;"><?= e(__("blog.admin.mail_test_title")) ?></div>
      </td>
    </tr>
    <tr>
      <td style="padding-top:20px;font-size:15px;line-height:1.6;">
        <p style="margin:0 0 12px 0;"><?= e(__("blog.mail.test_intro")) ?></p>
        <p style="margin:0 0 8px 0;"><strong>Cuenta de pruebas:</strong> <?= e((string)($recipient ?? AUTHOR_EMAIL)) ?></p>
        <p style="margin:0 0 8px 0;"><strong>Driver activo:</strong> <?= e((string)($driver ?? "log")) ?></p>
        <p style="margin:0 0 8px 0;"><strong>Fecha de despacho:</strong> <?= e((string)($sentAt ?? "")) ?></p>
        <p style="margin:0;"><strong>Sitio:</strong> <?= e((string)($siteUrl ?? "http://harry")) ?></p>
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
