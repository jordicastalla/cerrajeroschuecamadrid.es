# Cerrajeros Chueca Madrid · Tema WordPress FSE

Tema de bloques (Full Site Editing, `theme.json` v3) a medida para **cerrajeroschuecamadrid.es**. Las especificaciones completas están en [`CLAUDE.md`](CLAUDE.md).

## Instalación

1. Copia esta carpeta en `wp-content/themes/cerrajeros-chueca/` (o súbela en un ZIP, sin `.git`, `tools/` ni `assets/css/src/`).
2. Actívalo en **Apariencia → Temas**. Al activarlo se crea automáticamente, **solo si no existe** (se comprueba por slug):
   * las 8 páginas (Inicio, 4 servicios `-chueca`, Quiénes Somos, Blog y Contacto) con su H1, Title SEO y Meta Description;
   * los 3 artículos del blog en la categoría «Seguridad en Chueca»;
   * el patrón sincronizado **NAP Contacto** (`wp_block`), que referencian las páginas;
   * la portada estática (Inicio), la página de entradas (Blog) y los enlaces permanentes `/%postname%/` (solo si estaban en «Simple»).
3. Si hace falta, el importador se puede volver a lanzar en **Apariencia → Contenido Chueca**. No sobrescribe nada.

## Qué incluye

| Área | Implementación |
| :--- | :--- |
| H1 «Cartela» | Bloque dinámico `ccm/page-h1` (y shortcode `[ccm_page_h1]`) como **primer elemento** tras `<body>`. Texto del metabox «Encabezado H1 (Banda Superior)» (`_ccm_custom_h1`, en REST API); si está vacío, `get_the_title()`. |
| Navegación | Bloque `ccm/header-nav`: barra Azul Petróleo, isotipo SVG del oso con llavero de 5 anillas, «Servicios ▾» y botón Coral. Menú móvil con la **Popover API nativa: 0 KB de JavaScript**. |
| Migas de pan | Bloque `ccm/breadcrumbs` + shortcode `[ccm_breadcrumbs]`, sincronizadas con `BreadcrumbList`. |
| NAP | Patrón `/patterns/nap-contacto.php` (fuente única) usado en footer, Contacto y bloques de urgencia; en el contenido, como patrón sincronizado. |
| SEO | Detección de Yoast SEO / Rank Math / The SEO Framework. Sin plugin: title, description, canonical, Open Graph, Twitter Cards y metaboxes propios. Con plugin: se delega todo y el tema solo añade los nodos `Locksmith` y `FAQPage`. |
| Schema | `@graph`: `Locksmith` (24/7, `areaServed` Chueca/Justicia/Distrito Centro/28004, `hasOfferCatalog` **sin precios**), `WebSite`, `WebPage` (+`FAQPage`, `AboutPage`, `ContactPage`, `CollectionPage`), `ImageObject`, `BreadcrumbList`, `BlogPosting`. Las FAQ se generan solas a partir de los bloques **Detalles** del contenido. |
| Indexación | `noindex, follow` en `aviso-legal`, `politica-de-privacidad`, `politica-de-cookies` y búsquedas; fuera del sitemap. Sitemap sin usuarios, etiquetas ni formatos. |
| WPO | Sin jQuery ni JS en el frontend (solo el script inline de core para el enlace de salto). Fuentes locales Fraunces + Plus Jakarta Sans recortadas (29 KB + 17 KB) y precargadas. Critical CSS inline + `main.css` (6,9 KB) sin bloquear el renderizado. Estilos de bloque solo de los bloques usados, inline. Imágenes WebP con `width`/`height`, `srcset` 600/1200, `eager + fetchpriority=high` solo en el Hero y `lazy + async` en el resto. Mapa SVG inline de 2 KB. |

## Resultado de las pruebas (local)

Lighthouse 12 (móvil, throttling simulado) sobre WordPress 6.7-alpha + SQLite con el servidor de PHP y gzip, con las ilustraciones definitivas: accesibilidad, buenas prácticas y SEO **100** en todas las páginas; rendimiento **100** en los 4 servicios y el Blog, **99** en Contacto y Quiénes Somos y **98** en la Home (el servidor de pruebas tiene un TTFB de ~450 ms). En producción el resultado depende también del hosting: activa **gzip o Brotli** y **caché de navegador** larga para `/wp-content/themes/cerrajeros-chueca/assets/`, y usa una caché de página.

## Ilustraciones y logotipo

| Archivo | Ilustración | Uso |
| :--- | :--- | :--- |
| `hero-oso-cerrajero-chueca` (1200×1200) | Oso con chaleco, bombín y llavero en una calle de Chueca | Hero de la Home |
| `servicio-apertura-puertas` (1200×900) | Apertura de la puerta de una vivienda en el portal, con un vecino | Tarjeta + cabecera de Apertura |
| `servicio-cambio-cerradura` (1200×900) | Ajuste del bombín y el escudo de una puerta de finca | Tarjeta + cabecera de Cambio de cerraduras |
| `servicio-cerrojos-antibumping` (1200×900) | Primer plano de un cerrojo FAC en puerta de madera | Tarjeta + cabecera de Cerrojos |
| `servicio-cierres-metalicos` (1200×900) | Reparación del candado de la persiana de una galería | Tarjeta + cabecera de Cierres metálicos |
| `quienes-somos-chueca` (1200×900) | Taller con mandil verde y calibre | Cabecera de Quiénes Somos |
| `contacto-urgencias-chueca` (1200×900) | De noche, con la caja de herramientas coral | Cabecera de Contacto |
| `urgencias-coche-chueca` (1200×900) | Coche azul con luz de aviso por una calle de Chueca | Bloque de urgencias de la Home |
| `error-404-oso-puerta` (1200×900) | Rascándose la cabeza ante una puerta de madera | Página 404 |

Cada imagen tiene variantes `-600`, `-680` y `-800` para el `srcset` (WebP calidad 85). Para sustituir una:

```bash
python3 tools/optimizar-imagenes.py ruta/al/original.png servicio-apertura-puertas
```

**Logotipo:** llavero «CHUECA» con fondo transparente (`logo-llavero-chueca-112.webp` en la cabecera, `-192` en el pie, `-512.png` en el JSON-LD) y favicons `favicon-32.png` / `favicon-180.png` (se usan si no hay «Icono del sitio» en WordPress).

## Desarrollo del CSS

El CSS fuente está en `assets/css/src/`. Para regenerar los ficheros minificados:

```bash
npx esbuild assets/css/src/critical.css --minify --outfile=assets/css/critical.min.css
```

```bash
npx esbuild assets/css/src/main.css --minify --outfile=assets/css/main.css
```

## Pendiente de validar por el cliente

* Compromisos comerciales del texto: llegada «~15 min», disponibilidad 24h/365 y festivos, marcas FAC y Lince.
* Rótulo de la galería en `servicio-cierres-metalicos`: el texto del cartel («CPIN ROOAN») no significa nada; conviene retocarlo o regenerar la ilustración.
* Mapa: es un **esquema sin escala**; la posición de calles interiores y plazas es aproximada.
* Páginas legales: los enlaces del footer apuntan a `#` según la especificación.

Desarrollado por [Diània](https://www.diania.dev/).
