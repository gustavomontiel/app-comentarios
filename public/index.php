<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App de Comentarios</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="app-header">
        <div class="container">
            <h1>App de Comentarios</h1>
            <p class="subtitulo">Arquitectura desacoplada en PHP 8 con PDO y MySQL</p>
        </div>
    </header>

    <main class="container">
        <!-- Formulario principal para nuevo comentario (F-COM-001) -->
        <section class="nuevo-comentario-card">
            <h2>Dejar un comentario</h2>
            <form id="form-comentario">
                <div class="campo">
                    <label for="autor">Tu nombre / Autor:</label>
                    <input type="text" id="autor" name="autor" placeholder="Ej: Gustavo Montiel" required maxlength="100">
                </div>
                <div class="campo">
                    <label for="contenido">Comentario (entre 3 y 500 caracteres):</label>
                    <textarea id="contenido" name="contenido" rows="4" placeholder="Escribí tu aporte aquí..." required minlength="3" maxlength="500"></textarea>
                    <small id="contador-caracteres">0 / 500 caracteres</small>
                </div>
                <button type="submit" id="btn-enviar" class="btn btn-primary">Publicar comentario</button>
                <div id="mensaje-estado" class="mensaje-alerta"></div>
            </form>
        </section>

        <!-- Listado de comentarios y respuestas anidadas (F-COM-002, F-RES-001) -->
        <section class="listado-seccion">
            <h2>Conversación</h2>
            <div id="contenedor-comentarios" class="lista-comentarios">
                <p class="cargando">Cargando comentarios...</p>
            </div>
        </section>
    </main>

    <footer class="app-footer">
        <div class="container">
            <p>App de Comentarios · Desarrollo guiado por especificaciones (SDD)</p>
        </div>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>
