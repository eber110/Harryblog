<?php
/**
 * Plantilla de correo para Cartas al Director (estilos inline compatibles con clientes de correo).
 */
?>
<!DOCTYPE html>
<html lang="es">
<body style="margin:0;padding:24px;background-color:#F4ECD8;color:#1C1915;font-family:Georgia,'Times New Roman',serif;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;margin:0 auto;background-color:#FAF6EA;border:2px solid #1C1915;padding:28px;">
    <tr>
      <td style="border-bottom:3px double #1C1915;padding-bottom:14px;text-align:center;">
        <div style="font-size:26px;font-weight:700;color:#1C1915;"><?= e(__("blog.brand.name")) ?></div>
        <div style="font-size:13px;color:#5A5144;margin-top:4px;"><?= e(__("blog.contact.eyebrow")) ?></div>
      </td>
    </tr>
    <tr>
      <td style="padding-top:20px;font-size:15px;line-height:1.6;">
        <p style="margin:0 0 12px 0;"><strong>Remitente:</strong> <?= e((string)($name ?? "")) ?> (<?= e((string)($email ?? "")) ?>)</p>
        <p style="margin:0 0 12px 0;"><strong>Asunto:</strong> <?= e((string)($subject ?? "")) ?></p>
        <p style="margin:0 0 16px 0;"><strong>Fecha:</strong> <?= e((string)($sentAt ?? "")) ?></p>
        <div style="background-color:#F4ECD8;border-left:3px solid #7C1D1D;padding:14px 16px;white-space:pre-line;">
          <?= e((string)($message ?? "")) ?>
        </div>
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
