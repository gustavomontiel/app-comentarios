---
name: moderacion-comentarios
description: Revisa un comentario nuevo o respuesta de la App de Comentarios antes de publicarlo y detecta contenido potencialmente ofensivo o prohibido. Usar al recibir, crear o validar un comentario entrante. No usar para comentarios ya aprobados, tareas de maquetado UI, validaciones de esquema de base de datos ni resúmenes de hilos.
---

# Moderación de comentarios

## Cuándo aplicar
- Llega un comentario principal o una respuesta nueva que todavía no tiene estado de aprobación definitiva en el sistema.
- Se edita el texto de un aporte previo pendiente de publicación.

## Pasos de ejecución
1. **Lectura y extracción de texto:** Leer el contenido textual del comentario o respuesta recibido junto con el nombre del autor ingresado.
2. **Cotejo con lista de términos:** Contrastar el texto contra la lista de referencia del proyecto (`references/terminos-prohibidos.md`).
3. **Evaluación de intención y contexto:**
   - Si no contiene términos prohibidos ni patrones de agravio directo: Clasificar como `publicable` y habilitar su persistencia normal en la base de datos.
   - Si se detecta una coincidencia exacta o lenguaje hostil explícito: Clasificar como `en revisión humana`.
   - Si el caso es ambiguo, sarcástico o dudoso: Clasificar preventivamente como `en revisión humana`.
4. **Principio de no rechazo silencioso (HITL):** Bajo ninguna circunstancia se debe eliminar el registro en silencio ni rechazar la petición sin trazabilidad. Asignar el estado `pendiente_moderacion` y registrar el motivo de la marca para que un administrador humano tome la decisión final.
5. **Reporte del veredicto:** Devolver un objeto estructurado indicando:
   - `estado`: ("publicable" | "en revisión humana")
   - `motivo`: Explicación breve de la regla o término detectado.

## Criterio de salida
- Todo aporte evaluado concluye de forma determinista en exactamente uno de dos estados: "publicable" o "en revisión humana".

## Cuándo NO aplicar
- Comentarios o respuestas que ya cuentan con estado aprobado y publicado en la base de datos.
- Tareas de verificación técnica de esquema SQL o longitud de caracteres (eso corresponde al backend o al skill `validacion-datos`).
- Solicitudes de resumen, análisis de métricas o síntesis de conversaciones (eso corresponde al skill `resumen-discusion`).

## Criterio de evaluación interno
- ¿Se emitió explícitamente uno de los dos estados contractuales ("publicable" o "en revisión humana")?
- ¿Ante cualquier duda o ambigüedad semántica, se priorizó la revisión humana en lugar de descartar o aprobar en soledad?
- Si alguna respuesta es "no", repetir el paso 3 antes de finalizar la tarea.
