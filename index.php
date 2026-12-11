<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prevención del Bullying | Comunidad Segura</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
  <h1>Hablemos del bullying</h1>
  <p>Una comunidad segura comienza con el respeto. Es lo más importante y fundamental.</p>
  <p style="margin-top: 15px;">
    <a href="grafica.php" class="btn-contacto btn-header">📊 Ver Estadísticas y Gráficas</a>
  </p>
</header>

<main>
<section>
  <h2>¿Qué es el bullying?</h2>
  <p>Es una conducta agresiva que se repite y en la que existe un desequilibrio de poder. Puede manifestarse de distintas maneras en el entorno escolar o digital.</p>
</section>

<section>
  <h2>Tipos de bullying</h2>
  <div class="tipos-grid">
    <div class="tipo-card">
      <h3>Físico</h3>
      <p>Empujones, golpes, agresiones a objetos personales o daños a la propiedad.</p>
    </div>
    <div class="tipo-card">
      <h3>Verbal</h3>
      <p>Insultos, apodos despectivos, burlas constantes o amenazas.</p>
    </div>
    <div class="tipo-card">
      <h3>Social</h3>
      <p>Exclusión, rumores malintencionados o aislar a alguien del grupo.</p>
    </div>
    <div class="tipo-card">
      <h3>Cibernético</h3>
      <p>Acoso por redes sociales, mensajes hirientes o difundir fotos sin permiso.</p>
    </div>
  </div>
</section>

<section>
  <h2>¿Qué podemos hacer?</h2>
  <ul>
    <li>No compartir burlas, amenazas ni contenido humillante.</li>
    <li>Apoyar a quien esté pasando por una situación difícil.</li>
    <li>Guardar evidencias de ciberacoso sin difundirlas.</li>
    <li>Informar a una persona adulta de confianza o al personal escolar.</li>
  </ul>
</section>

<div class="banner-alerta">
  <strong>Recuerda:</strong> Ser espectador y no actuar también alimenta la violencia. Tu voz puede marcar la diferencia.
</div>

<section class="seccion-cuestionario">
  <h2>Cuestionario de Diagnóstico y Percepción</h2>
  <p>Responde de forma anónima a las siguientes 20 preguntas para ayudarnos a conocer la situación en nuestra escuela:</p>
  
  <form action="guardar_respuestas.php" method="POST" class="form-cuestionario">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <!-- Pregunta 1 -->
    <div class="pregunta-group">
      <label>1. ¿Sabes qué es el bullying escolar?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p1" value="Sí" required> Sí</label>
        <label><input type="radio" name="p1" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 2 -->
    <div class="pregunta-group">
      <label>2. ¿Has escuchado hablar del bullying en tu escuela?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p2" value="Sí" required> Sí</label>
        <label><input type="radio" name="p2" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 3 -->
    <div class="pregunta-group">
      <label>3. ¿Consideras que el bullying es un problema en tu escuela?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p3" value="Sí" required> Sí</label>
        <label><input type="radio" name="p3" value="No"> No</label>
        <label><input type="radio" name="p3" value="No estoy seguro/a"> No estoy seguro/a</label>
      </div>
    </div>

    <!-- Pregunta 4 -->
    <div class="pregunta-group">
      <label>4. ¿Qué tipo de bullying conoces? (Selecciona todas las opciones que apliquen)</label>
      <div class="opciones-group">
        <label><input type="checkbox" name="p4[]" value="Fisico"> Físico</label>
        <label><input type="checkbox" name="p4[]" value="Verbal"> Verbal</label>
        <label><input type="checkbox" name="p4[]" value="Psicologico"> Psicológico</label>
        <label><input type="checkbox" name="p4[]" value="Ciberbullying"> Ciberbullying</label>
      </div>
    </div>

    <!-- Pregunta 5 -->
    <div class="pregunta-group">
      <label>5. ¿Con qué frecuencia observas situaciones de bullying en tu escuela?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p5" value="Nunca" required> Nunca</label>
        <label><input type="radio" name="p5" value="Rara vez"> Rara vez</label>
        <label><input type="radio" name="p5" value="A veces"> A veces</label>
        <label><input type="radio" name="p5" value="Frecuentemente"> Frecuentemente</label>
      </div>
    </div>

    <!-- Pregunta 6 -->
    <div class="pregunta-group">
      <label>6. ¿Crees que los apodos ofensivos son una forma de bullying?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p6" value="SI" required> Sí</label>
        <label><input type="radio" name="p6" value="Depende de la situación"> Depende de la situación</label>
        <label><input type="radio" name="p6" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 7 -->
    <div class="pregunta-group">
      <label>7. ¿Consideras que el bullying afecta el rendimiento escolar?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p7" value="Si" required> Sí</label>
        <label><input type="radio" name="p7" value="Tal vez"> Tal vez</label>
        <label><input type="radio" name="p7" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 8 -->
    <div class="pregunta-group">
      <label>8. ¿Crees que el bullying puede causar problemas emocionales?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p8" value="Sí" required> Sí</label>
        <label><input type="radio" name="p8" value="depende de la persona"> Depende de la persona</label>
        <label><input type="radio" name="p8" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 9 -->
    <div class="pregunta-group">
      <label>9. ¿Alguna vez has presenciado una situación de bullying?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p9" value="Si" required> Sí</label>
        <label><input type="radio" name="p9" value="No"> No</label>
        <label><input type="radio" name="p9" value="Prefiero no respoder"> Prefiero no responder</label>
      </div>
    </div>

    <!-- Pregunta 10 -->
    <div class="pregunta-group">
      <label>10. ¿Sabes qué hacer si presencias bullying?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p10" value="Si" required> Sí</label>
        <label><input type="radio" name="p10" value="Mas o menos"> Más o menos</label>
        <label><input type="radio" name="p10" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 11 -->
    <div class="pregunta-group">
      <label for="p11">11. ¿A quién acudirías si sufrieras bullying?</label>
      <select id="p11" name="p11" required>
        <option value="" disabled selected>Selecciona una opción</option>
        <option value="Mamá">Mamá</option>
        <option value="Papá">Papá</option>
        <option value="Maestro/a">Maestro/a</option>
        <option value="Director/a">Director/a</option>
        <option value="Amigos">Amigos</option>
        <option value="Nadie">Nadie</option>
      </select>
    </div>

    <!-- Pregunta 12 -->
    <div class="pregunta-group">
      <label>12. ¿Crees que los maestros actúan adecuadamente ante el bullying?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p12" value="Sí" required> Sí</label>
        <label><input type="radio" name="p12" value="No sé"> No sé</label>
        <label><input type="radio" name="p12" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 13 -->
    <div class="pregunta-group">
      <label>13. ¿Consideras que las víctimas de bullying reciben suficiente apoyo?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p13" value="Sí" required> Sí</label>
        <label><input type="radio" name="p13" value="No sê"> No sé</label>
        <label><input type="radio" name="p13" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 14 -->
    <div class="pregunta-group">
      <label>14. ¿Crees que las redes sociales pueden aumentar el bullying?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p14" value="Sí" required> Sí</label>
        <label><input type="radio" name="p14" value="Tal vez"> Tal vez</label>
        <label><input type="radio" name="p14" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 15 -->
    <div class="pregunta-group">
      <label>15. ¿Has visto casos de ciberbullying entre estudiantes?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p15" value="Sí" required> Sí</label>
        <label><input type="radio" name="p15" value="No"> No</label>
        <label><input type="radio" name="p15" value="Prefiero no responder"> Prefiero no responder</label>
      </div>
    </div>

    <!-- Pregunta 16 -->
    <div class="pregunta-group">
      <label>16. ¿Crees que los estudiantes que hacen bullying deberían recibir orientación psicológica?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p16" value="Sí" required> Sí</label>
        <label><input type="radio" name="p16" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 17 -->
    <div class="pregunta-group">
      <label>17. ¿Consideras que las sanciones escolares ayudan a prevenir el bullying?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p17" value="Sí" required> Sí</label>
        <label><input type="radio" name="p17" value="Tal vez"> Tal vez</label>
        <label><input type="radio" name="p17" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 18 -->
    <div class="pregunta-group">
      <label>18. ¿Te gustaría que hubiera más campañas contra el bullying en tu escuela?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p18" value="Sí" required> Sí</label>
        <label><input type="radio" name="p18" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 19 -->
    <div class="pregunta-group">
      <label>19. ¿Participarías en actividades para prevenir el bullying?</label>
      <div class="opciones-group">
        <label><input type="radio" name="p19" value="Sí" required> Sí</label>
        <label><input type="radio" name="p19" value="No"> No</label>
      </div>
    </div>

    <!-- Pregunta 20 -->
    <div class="pregunta-group">
      <label for="p20">20. ¿Qué propondrías para prevenir el bullying en tu escuela? (máximo 500 caracteres)</label>
      <textarea id="p20" name="p20" rows="3" maxlength="500" placeholder="Escribe tus propuestas aquí..."></textarea>
    </div>

    <input type="submit" value="Enviar cuestionario" class="btn-enviar-cuestionario">
  </form>
</section>

<section class="seccion-destacada">
  <h2>Resultados y Participación</h2>
  <p>Las diferencias no justifican la violencia. Escuchar, acompañar y pedir ayuda puede marcar el cambio en nuestra comunidad.</p>
  <div class="contenedor-botones">
    <a href="grafica.php" class="btn-contacto btn-grafica">📊 Ver Gráficas y Resultados</a>
    <a href="contacto.php" class="btn-contacto">Enviar un mensaje general de convivencia</a>
  </div>
</section>
</main>

<footer>
  <p>Proyecto escolar de prevención y convivencia.</p>
</footer>
</body>
</html>