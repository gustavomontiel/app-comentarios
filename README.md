# App de Comentarios · Arquitectura de Orquestación e Ingeniería IA

Proyecto desarrollado en el marco del trayecto formativo Arquitectos de Orquestación e Ingeniería IA (2026).

Este repositorio demuestra la evolución metodológica desde la improvisación del vibe coding hacia la ingeniería de software guiada por especificaciones (Spec-Driven Development - SDD), el gobierno de agentes autónomos mediante contratos innegociables (AGENTS.md), la modularidad con un registro de habilidades (Skills Registry), la memoria persistente (Engram) y el blindaje de la rama principal a través de un pipeline automatizado de calidad y seguridad.

---

## Decisiones de Arquitectura (ADR)

El diseño del sistema está anclado en specs/001-publicar-comentarios/design.md bajo cuatro decisiones fundamentales:

- D-01 · Validación estricta en Backend: Toda validación de formato, presencia obligatoria de autor y longitud de contenido (entre 3 y 500 caracteres) se ejecuta en el backend antes de la persistencia. Nunca se delega la integridad al cliente web.
- D-02 · Modelo físico de dos tablas para forzar 1 nivel de anidamiento: Se estructuran dos tablas relacionales independientes (comentarios y respuestas) vinculadas por clave foránea. Esto impide a nivel de esquema de base de datos que una respuesta apunte a otra respuesta (garantizando RN-006 por motor SQL y no por software).
- D-03 · Ordenamiento cronológico determinista: El ordenamiento se resuelve en la consulta SQL con desempate por clave primaria: ORDER BY fechaCreacion DESC, id DESC para comentarios principales (RN-004) y ORDER BY fechaCreacion ASC, id ASC para respuestas anidadas (RN-005).
- D-04 · Persistencia atómica de altas: Inserción bajo transacciones PDO garantizando consistencia absoluta referencial.

---

## Estructura del Repositorio

- .github/workflows/ci.yml: Pipeline automatizado con 4 gates de calidad y seguridad
- .skills/moderacion-comentarios/SKILL.md: Habilidad modular especializada (Progressive Disclosure)
- api/comentarios.php: Endpoint REST para comentarios (PDO parametrizado)
- api/respuestas.php: Endpoint REST para respuestas anidadas (D-02)
- config/database.php: Conexión PDO estricta
- public/css/estilos.css: Hoja de estilos desacoplada
- public/js/app.js: Lógica cliente: consumo de API y renderizado DOM
- public/index.php: Interfaz web de usuario
- specs/001-publicar-comentarios/requirements.md: Contrato funcional (Historias de usuario, reglas RN-001 a RN-008)
- specs/001-publicar-comentarios/design.md: Contrato técnico (ADRs D-01 a D-04, estructura de módulos)
- sql/schema.sql: Script DDL de base de datos (tablas comentarios y respuestas)
- tests/f-com-001.test.php: Tests de validación de comentarios y límites
- tests/f-com-002.test.php: Tests de ordenamiento cronológico de comentarios
- tests/f-res-001.test.php: Tests de respuestas anidadas (criterios EARS CA-1 a CA-4)
- AGENTS.md: Reglas universales para el agente y protocolo Engram
- mcp_servers.json: Registro de servidores Model Context Protocol (MySQL y Memoria)

---

## Puesta en marcha local (Entorno Laragon)

### 1. Base de datos
1. Iniciar los servicios de Laragon (Start All).
2. Abrir el gestor SQL de Laragon.
3. Ejecutar el script sql/schema.sql para crear la base de datos app_comentarios y sus tablas relacionales.

### 2. Ejecución de la aplicación
Ubicar el repositorio dentro de la carpeta www de Laragon:
`C:\laragon\www\app-comentarios`

Acceder desde el navegador web a:
`http://localhost/app-comentarios/public/`

### 3. Batería de Tests Automatizados
Desde la terminal de Laragon, ejecutar la suite de aceptación técnica:
```bash
php tests/f-com-001.test.php
php tests/f-com-002.test.php
php tests/f-res-001.test.php
```

---

## Pipeline de Calidad e Integridad (CI/CD)

Cada commit y Pull Request hacia la rama main es auditado automáticamente mediante GitHub Actions con 4 Quality Gates:

1. Gate 1 · Calidad y SDD: Verifica la sintaxis PHP, inicializa un servicio MySQL efímero y corre la suite completa de pruebas EARS.
2. Gate 2 · SAST (CodeQL): Análisis estático de vulnerabilidades de inyección SQL, XSS y manipulación insegura de datos.
3. Gate 3 · Detección de Secretos: Escaneo con Gitleaks en todo el historial para impedir la exposición de claves y contraseñas.
4. Gate 4 · Dependency Review: Previene dependencias no verificadas en Pull Requests.
