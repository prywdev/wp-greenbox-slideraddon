# Green Box Slider Addon

Addon para WordPress que agrega un **slider/carrusel de banners** al plugin [Green Box](https://greenbox.halfdata.com/) (by Halfdata, Inc.).

Green Box permite vender y administrar espacios publicitarios en un sitio WordPress, pero por defecto muestra **un solo banner por carga de página**. Este addon añade un shortcode que muestra **varios banners activos de una misma campaña** en un carrusel responsive con autoplay, usando [Swiper.js](https://swiperjs.com/).

> ⚠️ Este es un proyecto independiente. No está afiliado ni respaldado por Halfdata, Inc.

## Características

- Shortcode `[green_box_slider]` listo para usar en páginas, entradas o widgets.
- Muestra solo banners **activos, no eliminados y vigentes** (según su fecha de publicación y duración).
- Orden aleatorio en cada carga de página, para repartir la visibilidad entre anunciantes.
- Autoplay con intervalo configurable y loop infinito.
- Responsive: las imágenes se adaptan al ancho del contenedor.
- Soporta banners de tipo **imagen** y **HTML**.
- Varios sliders en la misma página, cada uno con su propia configuración.

## Requisitos

- WordPress 5.0 o superior.
- Plugin **Green Box** (probado con la versión 3.08) instalado y activo, con al menos una campaña con banners activos.
- PHP 7.0 o superior.

## Instalación

1. Descarga este repositorio (botón **Code → Download ZIP**) o clónalo:
   ```bash
   git clone https://github.com/prywdev/wp-greenbox-slideraddon.git green-box-slider-addon
   ```
2. Copia la carpeta `green-box-slider-addon` dentro de `wp-content/plugins/`.
3. En el panel de WordPress ve a **Plugins** y activa **Green Box Slider Addon**.

## Uso

Inserta el shortcode en cualquier página, entrada o widget de texto:

```text
[green_box_slider campaign_id="1"]
```

Ejemplo con todos los parámetros:

```text
[green_box_slider campaign_id="1" limit="5" delay="7000" width="728" height="90"]
```

### Parámetros

| Parámetro     | Obligatorio | Por defecto | Descripción                                         |
|---------------|:-----------:|:-----------:|-----------------------------------------------------|
| `campaign_id` | Sí          | —           | ID de la campaña de Green Box.                      |
| `limit`       | No          | `10`        | Cantidad máxima de banners a mostrar.               |
| `delay`       | No          | `10000`     | Tiempo entre banners, en milisegundos.              |
| `width`       | No          | sin límite  | Ancho máximo del slider (px).                       |
| `height`      | No          | sin límite  | Alto máximo de cada banner (px).                    |

El `campaign_id` lo encuentras en el panel de Green Box, en la lista de campañas.

## Personalización

- **Comportamiento del slider:** edita `slider-addon.js` para cambiar las opciones de Swiper (`slidesPerView`, `spaceBetween`, efectos de transición, etc.). Consulta la [documentación de Swiper](https://swiperjs.com/swiper-api).
- **Estilos:** las reglas CSS están en el método `render_slider()` de `green-box-slider-addon.php`, bajo la clase `.green-box-slider-addon`. También puedes sobrescribirlas desde el CSS de tu tema.

## Cómo funciona

El addon consulta directamente la tabla `{prefijo}lebox_banners` que crea Green Box, filtrando por campaña, estado `active`, banners no eliminados y vigentes. Luego genera el marcado de Swiper e inicializa el carrusel con jQuery. Swiper 11 se carga desde el CDN de jsDelivr.

## Estructura

```text
green-box-slider-addon/
├── green-box-slider-addon.php   # Plugin principal: shortcode y carga de assets
├── slider-addon.js              # Inicialización de Swiper
├── readme.txt                   # Notas de instalación
├── LICENSE                      # GNU GPL v2
└── README.md
```

## Contribuir

Los issues y pull requests son bienvenidos. Si encuentras un error o tienes una idea, abre un [issue](https://github.com/prywdev/wp-greenbox-slideraddon/issues).

## Licencia

Este proyecto se distribuye bajo la licencia **GNU General Public License v2.0 o posterior** (GPL-2.0-or-later), la misma que usa WordPress. Consulta el archivo [LICENSE](LICENSE) para más detalles.

Green Box es una marca y producto de Halfdata, Inc. Swiper es software de código abierto bajo licencia MIT.
