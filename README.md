# 📘 Plataforma para prevenir el bullying.
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** Pagina web para informar el bullying en la escuela
* **Institución:** CBTis 49
* **Equipo de Desarrollo / Autores:**
  * Hugo Rene Altamirano Ramirez. Rol: Lider de proyecto, QA Engineer.
  * Gabriela Valentina Chavoya Servin. Rol: tester y UI designer
* **Grupo y Turno:** 5 semestre F
* **Profesor(a):** Dunia Luna Martinez
* **Enlace al Repositorio en GitHub:** https://github.com/hugorene0111/prevencion-bullying-web
* **Enlace al Sitio Web Publicado:** http://prevencion-bullying.ifree.page

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
Es una plataforma web bastante minimalista que se enfoca en una encuesta simple a cerca de la experiencia propia del usuario a cerca del bullying escolar, la pagina esta dirigida a los estudiantes, puedes ver la grafica de las respuestas pero no de las respuestas de las preguntas abiertas, también puedes agregar un mensaje de convivencia.

### 2.2 Problema que resuelve
* ofrece un lugar seguro para que las personas hablen a cerca del bullying y se hace en completo anonimato

### 2.3 Público Objetivo
1. estudiantes
2. maestros

## 💻 3. Requisitos del Sistema y Stack Tecnológico

| Capa / Herramienta | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :--- | :--- | :--- | :--- |
| **Frontend** | HTML5 + CSS3 | HTML5 / CSS3 | Estructura semántica, formularios validados y diseño responsivo |
| **Backend** | PHP (con extensión PDO) | PHP 8.1+ | Lógica de servidor, validación de entradas, CSRF y consultas preparadas |
| **Base de Datos** | MySQL / MariaDB | MySQL 8.0 / MariaDB 10.6 | Almacenamiento relacional de respuestas del cuestionario y mensajes |
| **Servidor Local** | XAMPP (Apache + MySQL) | XAMPP 8.2+ | Entorno de desarrollo y pruebas locales en macOS |
| **Hosting Remoto** | InfinityFree | Plan Free (`sql302.infinityfree.com`) | Servidor web en producción accesible mediante dominio público |
| **Gestión BD Remota** | phpMyAdmin | phpMyAdmin 5.x | Importación de esquema `.sql`, administración de tablas y auditoría de datos |
| **Transferencia FTP** | InfinityFree File Manager / FTPS | Web File Manager / Puerto 21 | Despliegue de archivos fuente hacia el directorio público `htdocs` |
| **Control de Versiones** | Git y GitHub | Git 2.40+ | Control de cambios, historial de commits y respaldo del código fuente |
| **Editor de Código** | Visual Studio Code | VS Code 1.90+ | Edición de código PHP, CSS, terminal integrada y gestión de Git |

---

## 📂 4. Estructura de Directorios del Proyecto

prevencion-bullying-web/
├── index.php                # Página principal informátiva y ahí esta el diccionario
├── guardar_respuestas.php   # Procesador seguro que guarda las respuestas en la base de datos
├── grafica.php              # Consulta y visualización de las graficas
├── contacto.php             # Formulario de contacto con información confidencial
├── db.php                   # Conexión segura a MySQL
├── estilos.css              # Hoja de estilos minimalista
├── config.php               # Credenciales de conexión a la base de datos
└── .gitignore               # cosas que no se subieron a GitHub

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   
   cd /Applications/XAMPP/xamppfiles/htdocs/
   git clone [https://github.com/hugorene0111/prevencion-bullying-web.git](https://github.com/hugorene0111/prevencion-bullying-web.git)
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `schema.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'cbtis_web';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/tu_proyecto/index.php`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sql302.infinityfree.com";
   $dbname   = "if0_43350069_bullying";
   $user     = "if0_43350069";
   $password = "CLAVE";
   ```
3. **Subir por FTP en FileZilla:**
   Abrir File Manager (o conectar por FTP a ftpupload.net, puerto 21).
Transferir los 7 archivos del proyecto (index.php, estilos.css, contacto.php, db.php, config.php, grafica.php, guardar_respuestas.php) directamente dentro de la carpeta pública /htdocs.
Confirmar que el archivo de inicio se llame estrictamente index.php en minúsculas.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `mensajes`
|    Campo  |       Tipo     |     Llave   |           Descripción            |
| :--- | :--- | :--- | :--- |
| `id`      | `INT`          | Primary Key | Autoincremental                  |
| `mensaje` | `VARCHAR(500)` | NOT NULL    | Texto ingresado por el usuario   |
| `fecha`   | `TIMESTAMP`    | DEFAULT     | Timestamp de registro automático |

### 7.2 Medidas de Seguridad
Consultas Preparadas PDO: Todas las consultas a MySQL en db.php, guardar_respuestas.php, contacto.php y grafica.php utilizan prepare() y execute() con ATTR_EMULATE_PREPARES => false, eliminando cualquier riesgo de inyección SQL.
Sanitización XSS: Aplicación de htmlspecialchars(..., ENT_QUOTES, 'UTF-8') al imprimir datos en HTML para bloquear la ejecución de código malicioso.
Validación Doble Capa y CSRF: Validación HTML5 en el navegador (required, tipos de entrada) combinada con verificación de token CSRF y listas blancas (in_array()) en PHP, además de aislar config.php mediante .gitignore.
---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas Funcionales:** Verificación de envíos correctos y bloqueo de campos vacíos.
* **Auditoría Lighthouse:** Puntuación de rendimiento \(\ge 85\), carga \(< 3\) segundos e imágenes optimizadas en WebP.

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add README.md
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones

Con este proyecto se logró llevar una aplicación web funcional desde el desarrollo local hasta un servidor en producción, asegurando que las respuestas y mensajes de los usuarios se guarden de forma segura en MySQL sin exponer credenciales ni permitir inyecciones SQL.
