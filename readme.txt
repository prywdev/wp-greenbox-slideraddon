Green Box Slider Addon
======================

Este addon agrega un shortcode [green_box_slider campaign_id="ID"] para mostrar los banners de una campaña de Green Box en un slider/carrusel responsive usando Swiper.js.

Instalación:
1. Copia la carpeta green-box-slider-addon dentro de tu directorio de plugins de WordPress o dentro de la carpeta del plugin Green Box.
2. Activa el addon desde el panel de plugins de WordPress.

3. Usa el shortcode en cualquier página o entrada:
   [green_box_slider campaign_id="1" limit="5" delay="7000"]

Parámetros disponibles:
 - campaign_id: ID de la campaña (obligatorio)
 - limit: cantidad máxima de banners a mostrar (opcional, por defecto 10)
 - delay: tiempo de transición en milisegundos entre banners (opcional, por defecto 10000)
 - width: ancho máximo del slider en px (opcional, por defecto sin límite)
 - height: alto máximo de cada banner en px (opcional, por defecto sin límite)

Requisitos:
- El plugin Green Box debe estar activo y tener campañas con banners activos.

Personalización:
- Puedes modificar el archivo slider-addon.js para cambiar la configuración avanzada del slider (slidesPerView, espacio, etc).
- El slider es responsive y las imágenes se adaptan automáticamente al contenedor.
