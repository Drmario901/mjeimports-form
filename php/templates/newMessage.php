<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nuevo mensaje de formulario</title>
</head>
<body style="font-family:sans-serif;background:#f3f4f6;padding:20px">

  <table style="max-width:600px;margin:0 auto;background:#fff;padding:20px;border-radius:8px">
    <tr>
      <td style="text-align:center">
        <img src="https://mjeimports.store/logo.png" alt="MJE Imports" style="max-width:150px;margin-bottom:20px">
        <h2 style="margin-bottom:0">Nueva solicitud recibida</h2>
      </td>
    </tr>

    <tr><td><strong>Nombre:</strong> <?= $nombre ?> <?= $apellido ?></td></tr>

    <tr><td style="padding-top:10px"><strong>Categorías seleccionadas:</strong></td></tr>
    <tr>
      <td>
        <ul>
          <?php foreach ($categorias as $cat): ?>
            <li>
              <?= htmlspecialchars($cat) ?>
              <?php if (!empty($marcasEspecificas[$cat])): ?>
                - <?= htmlspecialchars($marcasEspecificas[$cat]) ?>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </td>
    </tr>

    <tr><td><strong>Métodos de pago:</strong> <?= implode(', ', array_map('htmlspecialchars', $metodosPago)) ?></td></tr>

    <?php if ($comentarios): ?>
      <tr>
        <td style="padding-top:10px"><strong>Comentarios:</strong><br>
          <em><?= nl2br($comentarios) ?></em>
        </td>
      </tr>
    <?php endif; ?>

    <tr>
      <td style="padding-top:20px;text-align:center;font-size:12px;color:#888">
        © <?= date('Y') ?> MJE Imports. Todos los derechos reservados.
      </td>
    </tr>
  </table>

</body>
</html>
