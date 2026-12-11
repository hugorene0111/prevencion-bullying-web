<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// 1. Validar token CSRF
$tokenEnviado = $_POST['csrf_token'] ?? '';
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $tokenEnviado)) {
    echo "<script>
            alert('Sesión inválida o expirada. Recarga la página e intenta de nuevo.');
            window.location.href = 'index.php';
          </script>";
    exit;
}

// 2. Control de frecuencia (evitar envíos masivos / spam cada 15 segundos)
$ahora = time();
if (isset($_SESSION['ultimo_envio_cuestionario']) && ($ahora - $_SESSION['ultimo_envio_cuestionario']) < 15) {
    echo "<script>
            alert('Por favor espera unos segundos antes de enviar otro cuestionario.');
            window.history.back();
          </script>";
    exit;
}

// 3. Listas blancas de opciones permitidas para p1 - p19
$opcionesValidas = [
    'p1'  => ['Sí', 'No'],
    'p2'  => ['Sí', 'No'],
    'p3'  => ['Sí', 'No', 'No estoy seguro/a'],
    'p5'  => ['Nunca', 'Rara vez', 'A veces', 'Frecuentemente'],
    'p6'  => ['SI', 'Depende de la situación', 'No'],
    'p7'  => ['Si', 'Tal vez', 'No'],
    'p8'  => ['Sí', 'depende de la persona', 'No'],
    'p9'  => ['Si', 'No', 'Prefiero no respoder'],
    'p10' => ['Si', 'Mas o menos', 'No'],
    'p11' => ['Mamá', 'Papá', 'Maestro/a', 'Director/a', 'Amigos', 'Nadie'],
    'p12' => ['Sí', 'No sé', 'No'],
    'p13' => ['Sí', 'No sê', 'No'],
    'p14' => ['Sí', 'Tal vez', 'No'],
    'p15' => ['Sí', 'No', 'Prefiero no responder'],
    'p16' => ['Sí', 'No'],
    'p17' => ['Sí', 'Tal vez', 'No'],
    'p18' => ['Sí', 'No'],
    'p19' => ['Sí', 'No'],
];

$respuestas = [];
foreach ($opcionesValidas as $campo => $permitidos) {
    $valor = $_POST[$campo] ?? null;
    if ($valor === null || !in_array($valor, $permitidos, true)) {
        echo "<script>
                alert('Se detectó una opción no válida en el formulario.');
                window.history.back();
              </script>";
        exit;
    }
    $respuestas[$campo] = $valor;
}

// Validar p4 (checkboxes opcionales)
$p4Permitidos = ['Fisico', 'Verbal', 'Psicologico', 'Ciberbullying'];
$p4Filtrado = [];
if (isset($_POST['p4'])) {
    if (!is_array($_POST['p4'])) {
        echo "<script>alert('Formato inválido.'); window.history.back();</script>";
        exit;
    }
    foreach ($_POST['p4'] as $item) {
        if (!in_array($item, $p4Permitidos, true)) {
            echo "<script>alert('Opción no permitida en la pregunta 4.'); window.history.back();</script>";
            exit;
        }
        $p4Filtrado[] = $item;
    }
}
$p4 = !empty($p4Filtrado) ? implode(', ', array_unique($p4Filtrado)) : null;

// 4. Validar longitud de pregunta 20 (texto abierto)
$p20 = isset($_POST['p20']) ? trim($_POST['p20']) : '';
if (mb_strlen($p20, 'UTF-8') > 500) {
    echo "<script>
            alert('Tu propuesta en la pregunta 20 no puede exceder los 500 caracteres.');
            window.history.back();
          </script>";
    exit;
}
$p20 = ($p20 === '') ? null : $p20;

try {
    $sql = "INSERT INTO respuestas_cuestionario 
            (p1, p2, p3, p4, p5, p6, p7, p8, p9, p10, p11, p12, p13, p14, p15, p16, p17, p18, p19, p20) 
            VALUES 
            (:p1, :p2, :p3, :p4, :p5, :p6, :p7, :p8, :p9, :p10, :p11, :p12, :p13, :p14, :p15, :p16, :p17, :p18, :p19, :p20)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':p1'  => $respuestas['p1'],  ':p2'  => $respuestas['p2'],  ':p3'  => $respuestas['p3'],
        ':p4'  => $p4,                ':p5'  => $respuestas['p5'],  ':p6'  => $respuestas['p6'],
        ':p7'  => $respuestas['p7'],  ':p8'  => $respuestas['p8'],  ':p9'  => $respuestas['p9'],
        ':p10' => $respuestas['p10'], ':p11' => $respuestas['p11'], ':p12' => $respuestas['p12'],
        ':p13' => $respuestas['p13'], ':p14' => $respuestas['p14'], ':p15' => $respuestas['p15'],
        ':p16' => $respuestas['p16'], ':p17' => $respuestas['p17'], ':p18' => $respuestas['p18'],
        ':p19' => $respuestas['p19'], ':p20' => $p20
    ]);

    // Registrar hora de envío y regenerar token CSRF
    $_SESSION['ultimo_envio_cuestionario'] = time();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    echo "<script>
            alert('¡Tus respuestas se han guardado correctamente!');
            window.location.href = 'grafica.php';
          </script>";
    exit;

} catch (PDOException $e) {
    error_log("Error al guardar cuestionario: " . $e->getMessage());
    echo "<script>
            alert('Hubo un error al guardar la información.');
            window.history.back();
          </script>";
    exit;
}
?>