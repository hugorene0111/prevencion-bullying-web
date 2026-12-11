<?php
session_start();
require_once "db.php";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$confirmacion = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tokenEnviado = $_POST['csrf_token'] ?? '';
    $ahora = time();

    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $tokenEnviado)) {
        $confirmacion = "Sesión inválida. Recarga la página e intenta nuevamente.";
    } elseif (isset($_SESSION['ultimo_envio_mensaje']) && ($ahora - $_SESSION['ultimo_envio_mensaje']) < 15) {
        $confirmacion = "Por favor espera unos segundos antes de enviar otro mensaje.";
    } else {
        $mensaje = trim($_POST["mensaje"] ?? "");
        if ($mensaje !== "" && mb_strlen($mensaje, "UTF-8") <= 500) {
            try {
                $sql = "INSERT INTO mensajes (mensaje) VALUES (:mensaje)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(["mensaje" => $mensaje]);

                $_SESSION['ultimo_envio_mensaje'] = time();
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $confirmacion = "Gracias. Tu mensaje de convivencia se guardó.";
            } catch (PDOException $e) {
                error_log("Error al guardar mensaje: " . $e->getMessage());
                $confirmacion = "No se pudo guardar el mensaje en este momento.";
            }
        } else {
            $confirmacion = "Escribe un mensaje de hasta 500 caracteres.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mensaje de convivencia</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<header><h1>Mensaje de convivencia</h1></header>
<main>
<section>
<p>Escribe una idea general para promover el respeto. No incluyas nombres ni información privada ni describas casos reales.</p>
<?php if ($confirmacion !== ""): ?>
<div class="banner-alerta"><?= htmlspecialchars($confirmacion, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
<label for="mensaje">Tu mensaje (máximo 500 caracteres):</label><br><br>
<textarea id="mensaje" name="mensaje" maxlength="500" rows="5" required></textarea><br><br>
<button type="submit">Guardar mensaje</button>
</form>
<p style="margin-top: 20px;"><a href="index.php">← Volver al inicio</a></p>
</section>
</main>
</body>
</html>