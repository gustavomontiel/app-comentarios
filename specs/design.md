# design.md — App de Comentarios

## 1. Arquitectura general
Sistema cliente-servidor simple. Una interfaz web consume una API REST encargada de aplicar las validaciones de negocio y persistir comentarios y respuestas en una base de datos relacional conformada por dos tablas vinculadas.

## 2. Decisiones técnicas (ADR)

### D-01 — Validación estricta de autor y texto en backend
- Contexto: El sistema debe garantizar la integridad de los datos impidiendo registros vacíos, sin autor o que superen los 500 caracteres (RN-001, RN-002, RN-003, RN-007). Si la validación se hiciera únicamente en la interfaz web, cualquier cliente directo a la API o script podría eludirla y persistir datos inválidos o anónimos.
- Decisión: Toda validación de formato, presencia obligatoria del autor y longitud de contenido (3 a 500 caracteres) se ejecuta estrictamente en el backend antes de interactuar con la base de datos.
- Alternativas consideradas: Validar únicamente en el frontend mediante atributos HTML (required, maxlength) y eventos de formulario.
- Justificación: Se descartó porque confiar la validación al cliente web es inseguro; clientes externos o llamadas HTTP directas pueden saltear los controles de UI y corromper la consistencia de los datos.
- Requisito relacionado: F-COM-001 · CA-2

### D-02 — Modelo de datos con dos entidades separadas para garantizar un solo nivel
- Contexto: La regla de negocio RN-006 exige de manera tajante que las conversaciones admitan un único nivel de profundidad de respuesta (no es posible responder a una respuesta). En una tabla única auto-referenciada, el motor de base de datos no puede impedir a nivel esquema que una respuesta apunte a otra respuesta, dependiendo exclusivamente de una validación por software pasible de fallar o ser omitida.
- Decisión: Se modelan dos tablas relacionales separadas: Comentarios (id, autor, contenido, fechaCreacion) y Respuestas (id, comentarioId, autor, contenido, fechaCreacion). La columna comentarioId es una clave foránea (FK) no nula que referencia obligatoriamente a Comentarios.id.
- Alternativas consideradas: Tabla única auto-referenciada con campo comentarioPadre nulo/no nulo, o estructuras de árbol (closure tables / nested sets).
- Justificación: Se descartó la tabla única porque delega la jerarquía a la lógica de código. Separar en dos tablas asegura por diseño estructural del motor SQL que una respuesta solo puede apuntar a un comentario principal, haciendo física y estructuralmente imposible anidar respuestas dentro de respuestas.
- Requisito relacionado: F-RES-001 · CA-4

### D-03 — Ordenamiento cronológico delegado a la consulta SQL
- Contexto: Los comentarios principales deben visualizarse de manera descendente (más recientes primero) y las respuestas anidadas de forma ascendente (más antiguas primero).
- Decisión: El ordenamiento se resuelve directamente en la consulta SQL a la base de datos (ORDER BY fechaCreacion DESC para comentarios y ORDER BY fechaCreacion ASC para respuestas).
- Alternativas consideradas: Recuperar los registros sin orden y ordenarlos en memoria dentro del navegador del cliente mediante JavaScript.
- Justificación: Se descartó el ordenamiento en el cliente para reducir el procesamiento innecesario en el navegador, asegurar consistencia ante paginaciones futuras y evitar transferencias de datos en orden incorrecto.
- Requisito relacionado: F-COM-002 · CA-1

### D-04 — Persistencia atómica de altas ("alta completa o nada")
- Contexto: Todo comentario o respuesta debe persistirse íntegramente con todos sus atributos requeridos (identificador, autor, texto, fecha y relación foránea válida en respuestas). Un fallo en mitad de la inserción no debe dejar registros huérfanos o parcialmente grabados.
- Decisión: Las operaciones de guardado se ejecutan de manera atómica bajo transacción en la base de datos. Si algún campo falla o se viola una restricción de clave foránea, se realiza rollback inmediato y se rechaza la petición con código de error HTTP explícito.
- Alternativas consideradas: Inserciones parciales o tolerar valores por defecto para campos no provistos.
- Justificación: Garantiza la consistencia referencial absoluta requerida por RN-003 y evita registros corruptos en el repositorio de datos.
- Requisito relacionado: RN-003

## 3. Estructura de módulos
- Módulo de comentarios — recibe y valida: Controlador y servicios de API que reciben el payload HTTP y aplican las validaciones de negocio de autor obligatorio y rangos de longitud de texto antes de derivar a la persistencia.
- Módulo de persistencia — guarda: Capa de base de datos relacional compuesta por las tablas independientes Comentarios y Respuestas que persiste de manera atómica y asegura la integridad referencial mediante claves foráneas.
- Módulo de consulta y orden — lista: Servicios de consulta SQL que recuperan y ordenan los comentarios (más nuevos primero) junto con sus respuestas anidadas (más viejas primero).

## 4. Fuera de alcance técnico
- Cachear el listado de comentarios — se descartó porque agrega complejidad innecesaria para invalidar la caché ante cada nueva publicación en esta versión inicial.
- Gestión de sesiones y seguridad JWT — se descartó porque el autor se registra como texto libre en el formulario y la spec no requiere autenticación de usuarios.

## 5. Dudas técnicas pendientes
- ¿Cómo manejamos la concurrencia o los envíos duplicados si un usuario presiona el botón "Enviar" múltiples veces por error antes de que la página se actualice? Supuesto operativo asumido: Para la versión v1, el frontend deshabilitará inmediatamente el botón de envío tras el primer clic (isSubmitting = true) mientras espera la respuesta HTTP del backend.

## 6. Historial de revisiones / Nota de correctivo
- Versión 1.0 (Correctivo según devolución docente):
  1. D-02 (Modelo de datos): Se abandonó la tabla única auto-referenciada y se adoptaron dos tablas separadas (Comentarios y Respuestas) con clave foránea estricta para garantizar a nivel de esquema de base de datos la imposibilidad de anidar más de un nivel de respuestas.
  2. D-01 y D-04 (Autor y atomicidad): Se incorporó el autor como validación obligatoria en D-01 y se agregó el ADR D-04 para establecer la persistencia atómica ("alta completa o nada").
  3. Dudas pendientes: Se añadió el supuesto operativo explícito (bloqueo de botón en cliente) para la duda del doble envío concurrente.
  4. Formato: Se normalizó el estándar de sintaxis Markdown (encabezados ## y ###, viñetas de guion - y etiqueta singular "Requisito relacionado:").
