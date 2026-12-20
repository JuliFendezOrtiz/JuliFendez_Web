# JuliFendez — Web personal

Versión estática de la web personal entregada en el ZIP de referencia.

## Puesta en marcha

- GitHub Pages puede servir directamente este repositorio desde `index.html`.
- En un alojamiento PHP, `index.php` redirige a la portada estática.
- La portada incluye las secciones Sobre mí, Qué hago, Ideas, Newsletter, Proyectos y Contacto.

## Recursos visuales

Para mantener la fidelidad al diseño del ZIP sin publicar datos privados incluidos en el paquete, la página reutiliza la hoja de estilos y las imágenes públicas que actualmente sirve [julifendez.es](https://julifendez.es/). Por tanto, esos recursos deben migrarse a este repositorio antes de retirar el alojamiento actual o cambiar el dominio.

## Seguridad y alcance

No se han subido los ficheros de analítica ni sus registros históricos, hashes de contraseña, secretos, sesiones o datos de visitas. Tampoco se ha incluido el fichero PHP que estaba dentro de `assets/images/`.

Las páginas secundarias (curso, guía, artículos y privacidad) siguen enlazando a la web actual. Para que el repositorio sea completamente autónomo, habrá que portar también esas rutas y sus recursos estáticos.

## Fuente

La versión de referencia fue proporcionada como `julifendez.zip`. La estructura visual y los textos de la portada se han trasladado a HTML estático para poder previsualizarla sin un servidor PHP.
