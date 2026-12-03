document.addEventListener('DOMContentLoaded', () => {
    const formComentario = document.getElementById('form-comentario');
    const inputAutor = document.getElementById('autor');
    const textareaContenido = document.getElementById('contenido');
    const btnEnviar = document.getElementById('btn-enviar');
    const mensajeEstado = document.getElementById('mensaje-estado');
    const contador = document.getElementById('contador-caracteres');
    const contenedor = document.getElementById('contenedor-comentarios');

    // Contador de caracteres en vivo
    textareaContenido.addEventListener('input', () => {
        contador.textContent = `${textareaContenido.value.length} / 500 caracteres`;
    });

    // Cargar comentarios al inicio
    cargarComentarios();

    // Envío del comentario principal (F-COM-001)
    formComentario.addEventListener('submit', async (e) => {
        e.preventDefault();
        limpiarMensaje();

        const autor = inputAutor.value.trim();
        const contenido = textareaContenido.value.trim();

        // Bloqueo de botón para prevenir doble submit (design.md / D-04)
        btnEnviar.disabled = true;

        try {
            const resp = await fetch('../api/comentarios.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ autor, contenido })
            });
            const data = await resp.json();

            if (!resp.ok) {
                mostrarMensaje(data.error || 'Error al publicar', 'error');
            } else {
                formComentario.reset();
                contador.textContent = '0 / 500 caracteres';
                mostrarMensaje('Comentario publicado con éxito.', 'exito');
                await cargarComentarios();
            }
        } catch (err) {
            mostrarMensaje('Error de red al conectar con la API.', 'error');
        } finally {
            btnEnviar.disabled = false;
        }
    });

    // Cargar listado desde la API
    async function cargarComentarios() {
        try {
            const resp = await fetch('../api/comentarios.php');
            if (!resp.ok) throw new Error('Error al consultar comentarios');
            const comentarios = await resp.json();
            renderizarComentarios(comentarios);
        } catch (err) {
            contenedor.innerHTML = '<p class="mensaje-alerta error">No se pudieron cargar los comentarios.</p>';
        }
    }

    // Renderizar árbol de comentarios y respuestas (RN-004, RN-005, RN-006)
    function renderizarComentarios(comentarios) {
        if (!comentarios || comentarios.length === 0) {
            contenedor.innerHTML = '<p class="vacio">No hay comentarios publicados aún. ¡Sé el primero en aportar!</p>';
            return;
        }

        contenedor.innerHTML = '';
        comentarios.forEach(c => {
            const card = document.createElement('article');
            card.className = 'comentario-card';
            card.id = `comentario-${c.id}`;

            const header = document.createElement('div');
            header.className = 'comentario-header';
            header.innerHTML = `
                <span class="comentario-autor">${escaparHTML(c.autor)}</span>
                <span class="comentario-fecha">${formatearFecha(c.fechaCreacion)}</span>
            `;

            const cuerpo = document.createElement('div');
            cuerpo.className = 'comentario-cuerpo';
            cuerpo.textContent = c.contenido;

            // Botón para desplegar formulario de respuesta (RN-006: solo en comentario padre)
            const btnResponder = document.createElement('button');
            btnResponder.className = 'btn btn-secondary';
            btnResponder.textContent = 'Responder';
            btnResponder.addEventListener('click', () => toggleFormRespuesta(c.id, card));

            // Contenedor de respuestas anidadas
            const contenedorRespuestas = document.createElement('div');
            contenedorRespuestas.className = 'respuestas-anidadas';

            if (c.respuestas && c.respuestas.length > 0) {
                c.respuestas.forEach(r => {
                    const rCard = document.createElement('div');
                    rCard.className = 'respuesta-card';
                    rCard.innerHTML = `
                        <div class="comentario-header">
                            <span class="comentario-autor">${escaparHTML(r.autor)}</span>
                            <span class="comentario-fecha">${formatearFecha(r.fechaCreacion)}</span>
                        </div>
                        <div class="comentario-cuerpo">${escaparHTML(r.contenido)}</div>
                    `;
                    // NOTA: No se añade botón responder a una respuesta (RN-006 / 1 solo nivel)
                    contenedorRespuestas.appendChild(rCard);
                });
            }

            card.appendChild(header);
            card.appendChild(cuerpo);
            card.appendChild(btnResponder);
            card.appendChild(contenedorRespuestas);
            contenedor.appendChild(card);
        });
    }

    function toggleFormRespuesta(comentarioId, cardElement) {
        let formExistente = cardElement.querySelector('.form-respuesta');
        if (formExistente) {
            formExistente.remove();
            return;
        }

        const form = document.createElement('form');
        form.className = 'form-respuesta';
        form.innerHTML = `
            <div class="campo">
                <input type="text" placeholder="Tu nombre" required maxlength="100" class="resp-autor">
            </div>
            <div class="campo">
                <textarea rows="2" placeholder="Escribí tu respuesta..." required minlength="3" maxlength="500" class="resp-contenido"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Enviar respuesta</button>
            <button type="button" class="btn btn-secondary btn-sm btn-cancelar">Cancelar</button>
            <div class="mensaje-alerta-resp"></div>
        `;

        form.querySelector('.btn-cancelar').addEventListener('click', () => form.remove());

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const autor = form.querySelector('.resp-autor').value.trim();
            const contenido = form.querySelector('.resp-contenido').value.trim();
            const msgBox = form.querySelector('.mensaje-alerta-resp');
            const submitBtn = form.querySelector('button[type="submit"]');

            submitBtn.disabled = true;
            try {
                const resp = await fetch('../api/respuestas.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ comentarioId, autor, contenido })
                });
                const data = await resp.json();
                if (!resp.ok) {
                    msgBox.className = 'mensaje-alerta error';
                    msgBox.textContent = data.error || 'Error al responder';
                    submitBtn.disabled = false;
                } else {
                    form.remove();
                    await cargarComentarios();
                }
            } catch (err) {
                msgBox.className = 'mensaje-alerta error';
                msgBox.textContent = 'Error de conexión';
                submitBtn.disabled = false;
            }
        });

        cardElement.appendChild(form);
    }

    function mostrarMensaje(texto, tipo) {
        mensajeEstado.textContent = texto;
        mensajeEstado.className = `mensaje-alerta ${tipo}`;
    }

    function limpiarMensaje() {
        mensajeEstado.textContent = '';
        mensajeEstado.className = 'mensaje-alerta';
    }

    function escaparHTML(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function formatearFecha(fechaStr) {
        if (!fechaStr) return '';
        const d = new Date(fechaStr.replace(' ', 'T'));
        return isNaN(d.getTime()) ? fechaStr : d.toLocaleString('es-AR', { dateStyle: 'short', timeStyle: 'short' });
    }
});
