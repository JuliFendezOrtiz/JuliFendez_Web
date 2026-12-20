# Migración autónoma de la web — estado

La tarea está registrada en [#1](https://github.com/JuliFendezOrtiz/JuliFendez_Web/issues/1).

## Trabajo preparado y validado localmente

- Portadas y páginas secundarias PHP recuperadas desde el ZIP.
- CSS e imágenes locales recuperadas (11 MB aprox. en assets).
- Quitado el panel privado de analítica, credenciales/hash, secretos, registros y scripts de seguimiento.
- Separada configuración pública de cualquier secreto.
- Sintaxis PHP validada y pruebas locales HTTP de portada, curso, CSS e imagen principal correctas.

## Bloqueo de publicación

La conexión GitHub disponible en esta sesión solo expone creación de blobs UTF-8/base64 y no permite enviar de forma fiable los binarios de imagen del ZIP (PNG/JPG/WEBP). Por ello no se ha subido aún el conjunto de imágenes ni se debe fusionar una migración incompleta.

La rama contiene este informe de estado. Cuando haya una vía de push Git/LFS o un uploader de binarios habilitado, subir la carpeta `assets/images/` junto con las páginas y completar la PR.
