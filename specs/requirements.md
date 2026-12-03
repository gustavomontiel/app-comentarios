### requirements.md — App de Comentarios
*  Nombre del proyecto: App de Comentarios
*  Versión del documento: 0.4-draft
*  Estado: En construcción
*  Semana: 3 — SDD I (Spec First)

--------------------------------------------------------------------------------

#### 1. Contexto y objetivos
Aplicación web simple para publicar y listar comentarios y respuestas. Cualquier persona que ingrese puede leer las conversaciones y publicar un nuevo comentario o responder a uno existente sin necesidad de registro ni inicio de sesión. La identidad de cada autor se define exclusivamente por el nombre escrito en el formulario al momento del envío. El objetivo es ofrecer un canal de intercambio público, ordenado y ágil, reduciendo a cero la fricción de entrada.

--------------------------------------------------------------------------------

#### 2. Glosario
*  Comentario: aporte inicial publicado de forma independiente por un lector en el hilo principal.
*  Respuesta: aporte publicado por un lector y asociado directamente a un comentario padre existente.
*  Autor: persona que escribe un comentario o respuesta; se identifica únicamente por el nombre de texto ingresado en el formulario.
*  Comentario padre: comentario principal al cual queda vinculada una respuesta.
*  Profundidad de respuesta: cantidad de niveles de ramificación permitidos en una conversación.

--------------------------------------------------------------------------------

#### 3. Entidades del dominio
##### Comentario
*  id: identificador único del comentario.
*  autor: nombre visible ingresado por la persona que escribió el comentario.
*  contenido: texto del comentario.
*  fechaCreacion: fecha y hora en que se registró el comentario en el sistema.
##### Respuesta
*  id: identificador único de la respuesta.
*  comentarioPadre: identificador del comentario principal al que responde.
*  autor: nombre visible ingresado por la persona que escribió la respuesta.
*  contenido: texto de la respuesta.
*  fechaCreacion: fecha y hora en que se registró la respuesta en el sistema.

--------------------------------------------------------------------------------

#### 4. Reglas de negocio (RN-xxx)
*  RN-001 (longitud): El contenido de un comentario o respuesta debe tener un mínimo de 3 caracteres y un máximo de 500 caracteres.
*  RN-002 (validez de texto): No se permiten comentarios ni respuestas con contenido vacío o compuesto exclusivamente por espacios en blanco.
*  RN-003 (registro obligatorio): Todo comentario y toda respuesta deben almacenar de forma obligatoria el nombre del autor y la fecha de creación.
*  RN-004 (orden de comentarios): Los comentarios principales se visualizan ordenados cronológicamente por fecha de creación en forma descendente (del más reciente al más antiguo).
*  RN-005 (orden de respuestas): Las respuestas anidadas se visualizan ordenadas cronológicamente por fecha de creación en forma ascendente (del más antiguo al más reciente).
*  RN-006 (profundidad máxima): Las conversaciones admiten un único nivel de profundidad de respuesta; no es posible responder a una respuesta existente, únicamente al comentario padre.
*  RN-007 (autoría declarativa): El autor es una cadena de texto explícita completada por el usuario en el formulario; no puede estar vacía ni inferirse del dispositivo, red o navegador.
*  RN-008 (cardinalidad): Un comentario puede tener cero o muchas respuestas; una respuesta pertenece única y obligatoriamente a un solo comentario padre.

--------------------------------------------------------------------------------

#### 5. Features (F-xxx-000)
##### F-COM-001: Crear comentario
Como lector, quiero publicar un comentario general para participar de la conversación comunitaria.
**Criterios de aceptación:**
*  CA-1: Dado que el formulario de comentarios está visible y el campo de autor tiene texto válido y el contenido tiene entre 3 y 500 caracteres, cuando el usuario presiona "Publicar comentario", entonces el comentario se guarda y se muestra en la parte superior del listado con su nombre de autor y fecha.
*  CA-2: Dado que el usuario ingresa un contenido con más de 500 caracteres, cuando presiona "Publicar comentario", entonces el sistema no guarda el comentario y muestra en pantalla el mensaje "El comentario no puede superar los 500 caracteres".
*  CA-3: Dado que el campo de contenido está vacío o contiene solo espacios en blanco, cuando el usuario presiona "Publicar comentario", entonces el sistema no guarda el registro y muestra en pantalla el mensaje "El comentario no puede estar vacío".
*  CA-4: Dado que el usuario completa el campo de contenido con texto válido pero deja el campo de autor vacío o con solo espacios, cuando presiona "Publicar comentario", entonces el sistema no guarda el comentario y muestra en pantalla el mensaje "El nombre de autor es obligatorio".
##### F-COM-002: Listar comentarios
Como lector, quiero revisar los comentarios existentes y sus respuestas para informarme del debate.
**Criterios de aceptación:**
*  CA-1: Dado que existen comentarios guardados, cuando el lector carga la página, entonces se listan todos los comentarios principales ordenados del más nuevo al más viejo.
*  CA-2: Dado que un comentario padre posee respuestas registradas, cuando el lector visualiza el comentario en la lista, entonces las respuestas se muestran expandidas y visibles por defecto directamente debajo de dicho comentario padre, ordenadas de la más antigua a la más nueva.
*  CA-3: Dado que el sistema no contiene ningún comentario registrado, cuando el lector ingresa a la página, entonces el área de listado no muestra registros y exhibe el mensaje "Aún no hay comentarios. ¡Sé el primero en comentar!".
##### F-RES-001: Responder a un comentario
Como lector, quiero responder directamente a un comentario puntual para debatir o aportar información sobre lo expresado.
**Criterios de aceptación:**
*  CA-1: Dado que existe un comentario padre visible y el lector completa el formulario de respuesta vinculado con un autor válido y un contenido de entre 3 y 500 caracteres, cuando presiona "Enviar respuesta", entonces la respuesta se guarda y se visualiza debajo del comentario padre correspondiente manteniendo el orden cronológico ascendente.
*  CA-2: Dado que el lector intenta enviar una respuesta con contenido mayor a 500 caracteres, cuando presiona "Enviar respuesta", entonces el sistema no guarda la respuesta y muestra en pantalla el mensaje "La respuesta no puede superar los 500 caracteres".
*  CA-3: Dado que el lector deja el campo de respuesta vacío o con solo espacios, cuando presiona "Enviar respuesta", entonces el sistema no persiste los datos y muestra en pantalla el mensaje "La respuesta no puede estar vacía".
*  CA-4: Dado que el lector visualiza una respuesta ya publicada dentro del listado, cuando observa sus opciones de interacción, entonces no se muestra ningún botón ni control de "Responder" para dicha respuesta, garantizando que solo los comentarios principales admiten respuestas.

--------------------------------------------------------------------------------

#### 6. Alcance del proyecto
##### DENTRO del alcance (v1)
*  Publicación de comentarios principales sin autenticación.
*  Publicación de respuestas anidadas a comentarios principales (exactamente 1 nivel de profundidad).
*  Visualización de hilos con orden descendente para comentarios y ascendente para sus respuestas.
*  Validación de campos obligatorios, vacíos y longitudes de texto con mensajes de error explícitos en pantalla.
##### FUERA del alcance (v1)
*  Autenticación de usuarios, login, contraseñas y perfiles.
*  Edición y borrado de comentarios o respuestas propias.
*  Panel de moderación, reportes y rol de moderador.
*  Reacciones, likes, valoraciones y contadores de votos.
*  Formato enriquecido (rich text, Markdown dinámico en cliente, adjuntos o imágenes).
*  Paginación avanzada, filtros de búsqueda y ordenamiento personalizado por el usuario.
*  Notificaciones por correo electrónico y soporte multiidioma.
