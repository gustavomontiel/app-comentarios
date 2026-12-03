# AGENTS.md — App de Comentarios

## 1. Propósito del proyecto
App de Comentarios: sistema web cliente-servidor simple para publicar y listar comentarios y respuestas anidadas a un solo nivel sin autenticación de usuarios.
Stack oficial: PHP 8 nativo con PDO, MySQL en Laragon y Vanilla JS.

## 2. Contexto obligatorio y fuentes de verdad
Antes de proponer o ejecutar cualquier cambio, leé y respetá estrictamente los documentos de especificación:
- `specs/001-publicar-comentarios/requirements.md` (define el QUÉ: historias de usuario, reglas de negocio RN-001 a RN-008, entidades y criterios Given/When/Then).
- `specs/001-publicar-comentarios/design.md` (define el CÓMO: arquitectura modular, decisiones técnicas ADR D-01 a D-04 y modelo de datos relacional).

## 3. Reglas de validación y negocio
- Toda validación de negocio se implementa en el backend; nunca confíes en validaciones del frontend como única barrera. (origen: RN-001, D-01)
- Rechazá todo comentario o respuesta que esté vacío o compuesto únicamente por espacios en blanco antes de persistir. (origen: RN-002, D-01)
- El autor es obligatorio (VARCHAR 100), texto libre no autenticado; no implementes logins, sesiones, perfiles ni deducción de identidades. (origen: RN-003, RN-007)
- El contenido debe contener entre 3 y 500 caracteres, evaluados como caracteres Unicode en base y clusters de grafemas en backend. (origen: RN-001, D-01)

## 4. Convenciones de código y persistencia
- Usá exactamente los nombres canónicos de campo definidos en las entidades del dominio de `requirements.md` (`id`, `autor`, `contenido`, `fechaCreacion`, `comentarioId`) sin inventar sinónimos ni abreviaturas. (origen: RN-003, D-02)
- El modelo de datos debe utilizar obligatoriamente dos tablas relacionales separadas: `comentarios` y `respuestas` con clave foránea estricta (`comentarioId` REFERENCES `comentarios.id`), haciendo físicamente imposible por motor anidar más de un nivel de respuestas. (origen: RN-006, D-02)
- Utilizá consultas parametrizadas con sentencias preparadas de PDO (`PDO::ATTR_EMULATE_PREPARES => false`) en todo acceso a la base de datos para prevenir inyecciones SQL. (origen: D-01)
- El ordenamiento cronológico se delega a la consulta SQL con desempate determinista por ID: `ORDER BY fechaCreacion DESC, id DESC` para comentarios y `ORDER BY fechaCreacion ASC, id ASC` para respuestas. (origen: RN-004, RN-005, D-03)
- Mantené desacoplados de forma estricta los módulos de la aplicación: recepción/validación en API (`api/`), persistencia atómica en BD (`config/`, `sql/`) y frontend de presentación (`public/`). (origen: Sección 3 - design.md, D-04)

## 5. Regla de alcance acotado (subdirectorio public/)
- En el subdirectorio `public/`: La responsabilidad se acota exclusivamente a la captura del formulario en el cliente y al renderizado del árbol en el DOM; toda validación de negocio y persistencia queda delegada obligatoriamente a los endpoints de `api/`, sin procesar ni almacenar estado en el cliente. (origen: D-01, Sección 3 - design.md)

## 6. Lo que el agente NO debe hacer (límites de alcance)
- No agregues funcionalidades fuera de alcance como autenticación de usuarios, login, contraseñas, roles, sesiones, cookies ni tokens JWT.
- No implementes edición ni borrado de comentarios o respuestas.
- No agregues panel de moderación, reportes, likes, reacciones ni contadores de votos.
- No construyas paginación compleja, filtros dinámicos ni soporte multiidioma.
- No utilices una tabla única autorreferenciada ni estructuras de árbol complejas (closure tables o nested sets).
- No inventes endpoints, rutas o archivos que no estén respaldados por un requisito formal en `requirements.md` o una decisión en `design.md`.

## 7. Prácticas de testing y verificación
- Escribí obligatoriamente tests automatizados en PHP (`tests/`) para cada feature antes de dar una tarea por terminada. Los tests deben cubrir todos los Criterios de Aceptación (camino feliz, límites y validaciones).
- Nunca modifiques un archivo de test para forzar que la suite pase; todo ajuste debe realizarse sobre el código de producción.

## 8. Protocolo de memoria persistente (Engram)
- Proyecto en memoria: `app-comentarios`.
- Al iniciar una sesión, buscá memorias relacionadas (`mem_search`) antes de proponer cambios arquitectónicos.
- Al tomar una decisión de diseño, guardá tipo `decision` con qué, por qué y dónde.
- Al resolver un bug, guardá tipo `bugfix` con causa raíz y cómo se detectó.
- Al encontrar un camino fallido, guardá tipo `dead_end` explicando qué se probó y por qué no funcionó.
- Al terminar una sesión, guardá un resumen de estado.
- Nunca guardes secretos, contraseñas ni datos personales.
- **Regla suprema:** Si una memoria contradice la especificación (`requirements.md` o `design.md`), la especificación siempre prevalece.
