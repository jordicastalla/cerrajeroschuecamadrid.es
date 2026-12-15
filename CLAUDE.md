# CLAUDE.md — Cerrajeros Chueca Madrid (cerrajeroschuecamadrid.es · Tema WordPress FSE · UltraSEO Local + WPO 100/100)

## 1. Identidad del Proyecto y Datos de Negocio

* **Dominio:** `https://cerrajeroschuecamadrid.es/`
* **Nombre comercial:** Cerrajeros Chueca Madrid
* **Teléfono principal (único, sin espacios en `tel:`):** `919 930 817` (`href="tel:+34919930817"`)
* **Ámbito geográfico y concepto editorial («Puertas abiertas en Chueca»):** Cobertura urgente 24h en todo el entorno de **Chueca** (barrio de Justicia, distrito Centro de Madrid · código postal **`28004`**), delimitado al norte por la **Calle de Fernando VI**, al sur por la **Gran Vía**, al este por la **Calle del Barquillo** y al oeste por las calles de **Hortaleza y Fuencarral**, articulado en torno a sus plazas e hitos reales: **Plaza de Chueca**, **Plaza de Pedro Zerolo**, **Plaza del Rey**, **Mercado de San Antón**, **Calle de Augusto Figueroa**, **Libertad**, **Gravina** y **San Marcos**.
* **Estrategia de concentración SEO:** Chueca es un ámbito histórico y cultural sin entidad administrativa propia; por ello **no se crean subpáginas de barrios colindantes** (ni de Justicia ni de Malasaña) para evitar canibalización y concentrar toda la autoridad en la Home y las 4 URLs de servicio con slug `-chueca`.
* **Política de precios:** **PROHIBIDO** mostrar precios, tarifas orientativas o "desde X€" en ninguna página ni en el Schema JSON-LD.
* **Consistencia NAP (Patrón Sincronizado FSE):** Crear un patrón sincronizado (`/patterns/nap-contacto.php`) con los datos exactos de negocio, teléfono `919 930 817`, disponibilidad 24h y cobertura en Chueca (`28004`, Madrid Centro) para reutilizarlo de forma idéntica en Contacto, Footer y bloques de urgencia.
* **Créditos y legales en el Footer:**
  * Enlaces legales vacíos/placeholder en el footer: `Aviso Legal` (`href="#"`), `Política de Privacidad` (`href="#"`), `Política de Cookies` (`href="#"`). Si se crean estas páginas en WordPress vacías o provisionales, deben llevar automáticamente `noindex, follow` y quedar excluidas del sitemap.
  * Firma obligatoria en el pie de página: `Desarrollado por <a href="https://www.diania.dev/" target="_blank" rel="noopener">Diània</a>`.

## 2. Arquitectura Web y Estrategia de Contenidos (8 Páginas + Plantillas de Blog)

Arquitectura limpia y sin *thin content*, combinando concisión técnica de cerrajería con conocimiento real de las fincas y comercios de Chueca:

* **Home (`/`):** Optimizada para **"Cerrajeros Chueca"**, **"Cerrajeros en Chueca Madrid 24 horas"** y **"Cerrajería Chueca"**, estructurada como un mapa editorial vivo por los **4 cuadrantes y calles reales de Chueca** (`28004`) y una **tabla diagnóstica de puertas del barrio**.
* **4 Páginas de Servicios (con slug `-chueca`):**
  1. `/apertura-puertas-chueca/` — Apertura de Puertas en Chueca 24h (apertura sin daños en puertas de madera maciza de fincas del siglo XIX en Hortaleza, Fuencarral, Gravina o Libertad, pisos de alquiler y portales protegidos).
  2. `/cambio-cerradura-chueca/` — Cambio de Cerraduras en Chueca (sustitución urgente de cerraduras embutidas y bombines europeos en viviendas de rotación de alquiler y apartamentos junto a Pedro Zerolo y Plaza de Chueca).
  3. `/cerrojos-antibumping-chueca/` — Instalación de Cerrojos Antibumping en Chueca (cerrojos suplementarios de alta seguridad FAC y Lince anti-bumping y anti-extracción que refuerzan puertas antiguas sin alterar la estética de la fachada o portal).
  4. `/cierres-metalicos-chueca/` — Reparación y Apertura de Cierres Metálicos en Chueca (persianas enrollables de comercios, galerías de arte, restaurantes y locales de ocio nocturno en Barquillo, Augusto Figueroa, Mercado de San Antón y Plaza del Rey).
* **3 Páginas Corporativas y Editorial:**
  5. `/quienes-somos/` — Equipo local de maestros cerrajeros en Chueca y Centro, oficio artesanal y atención directa sin intermediarios.
  6. `/blog/` — Archivo del blog editorial sobre seguridad residencial y comercial en el centro de Madrid (`home.html` / `archive.html` + `single.html` limpios en FSE), precargado con 3 artículos hiperlocales del barrio:
     * *Fincas del siglo XIX en Chueca y Justicia: cómo reforzar puertas antiguas sin dañar la madera.*
     * *Alquiler y cambio de piso en el 28004: por qué sustituir la cerradura el primer día.*
     * *Persianas y cierres de comercio en Barquillo y Augusto Figueroa: mantenimiento ante bloqueos nocturnos.*
  7. `/contacto/` — Asistencia urgente 24h en todo Chueca (`28004`, Madrid).

## 3. Identidad Visual: Estética Galería de Arte / Cómic Madrileño + «El Oso Cerrajero»

Estética editorial inspirada en las **galerías de arte de Fernando VI y Barquillo** y el **cómic contemporáneo madrileño** (estilo línea clara con tintas orgánicas sobre papel cálido), evitando por completo colores neón estridentes o tópicos comerciales.

* **Mascota de Marca («El Oso Maestro Cerrajero»):** Un oso simpático y con carácter artesanal (guiño doble al oso histórico de Madrid y a la cultura acogedora y *bear* de Chueca), ilustrado con chaleco o mandil de trabajo en azul petróleo (`#1F4E5F`), herramientas de cerrajería y llaves de latón.
* **Logotipo SVG Exclusivo (`width="40" height="40"`):** Emblema vectorial limpio que combina la silueta minimalista de la **cabeza del oso cerrajero / ojo de cerradura** junto a un **llavero de latón con 5 anillas esmaltadas en la paleta editorial apagada** (Coral, Ocre, Verde Salvia, Azul Petróleo y Ciruela): un guiño elegante, culto y 100 % cerrajero al espíritu abierto de Chueca.

### Paleta Cromática Editorial (`theme.json` y CSS Custom Properties)

* `--wp--preset--color--petrol` (`#1F4E5F`): Azul petróleo profundo (color primario estructural, barra de navegación, encabezados principales y footer).
* `--wp--preset--color--coral` (`#D95D48`): Coral cálido editorial (botones CTA principales de llamada urgente `919 930 817` con alto contraste y anilla 1 del logo).
* `--wp--preset--color--ochre` (`#D99B26`): Ocre latón antiguo (llaves, detalles metálicos, etiqueta superior y anilla 2 del logo).
* `--wp--preset--color--sage` (`#5E8C6A`): Verde salvia (insignias de disponibilidad 24h / sin daños y anilla 3 del logo).
* `--wp--preset--color--plum` (`#6B4C6E`): Ciruela / berenjena suave (acentos editoriales, etiquetas de tramo y anilla 5 del logo).
* `--wp--preset--color--gallery-paper` (`#FAF8F5`): Papel de galería crema muy suave (fondo general de página, luminoso y descansado).
* `--wp--preset--color--surface` (`#FFFFFF`): Blanco puro (tarjetas de servicios, paneles de diálogo y tabla diagnóstica).
* `--wp--preset--color--charcoal` (`#1A1D20`): Carbón tinta (tipografía principal y filetes estructurales nítidos de `1.5px`).

### Tipografías (100% Locales en `/assets/fonts/*.woff2`)

Se evitan deliberadamente las tipografías genéricas habituales de IA (`Inter`, `Poppins`, `Roboto`, `Space Grotesk`) en favor de una pareja con sensibilidad editorial y artística:

* **Titulares y Teléfono:** `Fraunces` o `Newsreader` (Variable / SemiBold `600`, Bold `700`) — Serifa editorial con personalidad de galería de arte y novela gráfica madrileña.
* **Cuerpo de texto y UI:** `Plus Jakarta Sans` o `Atkinson Hyperlegible` (Regular `400`, Medium `500`, Bold `700`) — Limpia, geométrica y con máxima legibilidad de cifras telefónicas en móvil.
* **PROHIBIDO** cargar Google Fonts externos. Precargar las fuentes críticas en `<head>`.

## 4. Arquitectura WordPress FSE, `H1` Cartela de Galería, Cuadrantes de Chueca y WPO 100/100

* **Regla Crítica DOM / UltraSEO (`H1` Cartela Editorial Superior inmediato tras `<body>` y editable en WP Admin):**
  * En el código HTML generado (DOM), el único `<h1>` de cada página **DEBE aparecer lo más arriba posible inmediatamente después de la apertura de `<body>`**, antes de cualquier menú, logotipo o enlace de navegación.
  * **Diseño visual tipo «Cartela de Exposición / Fachada de Chueca»:** Estilizar este `<h1>` como una banda editorial limpia en la parte superior del viewport: fondo Blanco Puro (`#FFFFFF`), filete inferior de `1.5px solid #1A1D20`, acento lateral con los 5 trazos finos de la paleta (*Coral, Ocre, Verde Salvia, Azul Petróleo y Ciruela*) y tipografía `Fraunces` Bold (`#1F4E5F`), garantizando máxima prioridad semántica en el DOM sin romper la armonía visual.
  * **Editable desde Administración:** Registrar en `functions.php` un metabox nativo en el editor de Páginas (`Encabezado H1 (Banda Superior)`, meta key `_ccm_custom_h1`, expuesto en REST API `show_in_rest => true`) + bloque dinámico/shortcode `[ccm_page_h1]`. Si `_ccm_custom_h1` tiene contenido, imprime ese texto en el `<h1>`; si está vacío, usa el título de la página (`get_the_title()`).
  * Justo debajo del `<h1>` en el DOM se renderiza la **barra de navegación estructural** en Azul Petróleo (`#1F4E5F`) con el isotipo SVG del Oso Cerrajero y el llavero de 5 anillas en `<span>`/`<a>` (nunca `<h1>`), enlaces directos (*Inicio, Servicios ▾, Quiénes Somos, Blog, Contacto*) y botón de llamada Coral `919 930 817`.

* **Estructura Distintiva de la Home («Puertas Abiertas en Chueca · 28004»):**
  1. **Banda Superior `<h1>` + Barra de Navegación Azul Petróleo.**
  2. **Hero Editorial Split 55/45:** Izquierda con etiqueta de barrio (`Chueca · Justicia · Madrid 28004`), titular de apoyo (`<h2>`), párrafo cercano y profesional, botón de llamada urgente Coral `919 930 817` y tira de garantías (`Llegada ~15 min en Centro · Aperturas sin daños · Fincas antiguas y comercios`); derecha con la ilustración principal del **Oso Maestro Cerrajero** (`hero-oso-cerrajero-chueca.webp`).
  3. **Grid Editorial de los 4 Servicios en Chueca:** Tarjetas con fondo `#FFFFFF`, filete `1.5px solid #1A1D20`, acento superior en cada uno de los colores de la paleta (*Coral, Ocre, Verde Salvia, Ciruela*) e ilustración propia enlazando a `/apertura-puertas-chueca/`, `/cambio-cerradura-chueca/`, `/cerrojos-antibumping-chueca/` y `/cierres-metalicos-chueca/`.
  4. **Mapa Esquemático SVG del Perímetro de Chueca (`< 4 KB inline`, prohibido `<iframe>` de Google Maps) + 4 Ejes Reales del Barrio:**
     * Dibuja con trazo limpio el cuadrante delimitado por **Fernando VI (Norte), Gran Vía (Sur), Barquillo (Este) y Hortaleza/Fuencarral (Oeste)** marcando **Plaza de Chueca, Plaza de Pedro Zerolo, Plaza del Rey y Mercado de San Antón**.
     * **4 Fichas de Cobertura Local (100 % rastreables en el DOM):**
       * *Eje Central (Plaza de Chueca, Pedro Zerolo y San Marcos):* Apartamentos reformados, áticos y pisos de alquiler con alta rotación; apertura urgente 24h y sustitución inmediata de cerraduras.
       * *Eje Castizo y Fincas Clásicas (Hortaleza, Fuencarral, Gravina y Libertad):* Portales protegidos y puertas de madera maciza del siglo XIX; apertura limpia sin astillar y cerrojos suplementarios antibumping.
       * *Eje Comercial y Galerías (Calle del Barquillo, Fernando VI y Augusto Figueroa):* Galerías de arte, zapaterías, tiendas independientes y oficinas; cerraduras de perfil estrecho y persianas metálicas.
       * *Eje Gastronómico y Nocturno (Mercado de San Antón, Plaza del Rey e Infantas):* Restaurantes, cafés y locales con cierre tardío; reparación urgente de cierres enrollables y candados de suelo.
  5. **Tabla Diagnóstica de Puertas y Cierres en Chueca (`Tipo de acceso | Calle o entorno habitual | Avería frecuente | Solución recomendada`)** + **Acordeón FAQ Nativo (`<details>`)** con Schema `FAQPage`.

* **Jerarquía Estricta de Encabezados Semánticos (`H1` - `H3`):**
  * **PROHIBIDO** usar `<h3>` o `<h4>` para elementos decorativos, títulos de tarjetas genéricas, etiquetas de color o columnas del footer.
  * Para todo elemento visual no semántico usar `<span class="card-title">`, `<p class="eyebrow">` o `<div class="footer-heading">` estilizados por CSS.
  * Reservar `<h2>` y `<h3>` **exclusivamente** para encabezados con peso semántico y palabras clave reales del servicio o de Chueca.

* **Breadcrumbs Visuales (`[ccm_breadcrumbs]`):** Migas de pan HTML limpias en páginas interiores (`Inicio › Apertura de Puertas en Chueca`), sincronizadas con `BreadcrumbList` en JSON-LD.
* **Plantilla `/templates/404.html` de Urgencias:** Pantalla limpia con la ilustración del Oso Cerrajero, botón de llamada urgente al `919 930 817` en Coral y accesos directos a los 4 servicios.
* **Barra Fija Inferior Móvil (Sticky Bottom CTA):** En `< 768px`, barra fija inferior (`position: fixed; bottom: 0; z-index: 999`) en color Coral `#D95D48` con enlace directo `href="tel:+34919930817"` («Cerrajeros Chueca 24h · 919 930 817»).
* **WPO 100/100:** Tema FSE puro (`theme.json` v3), sin jQuery, sin Elementor, sin librerías JS externas. Un único `assets/css/main.css` minificado (< 8 KB) + Critical CSS inline en `<head>`. Imágenes `.webp` con `width` y `height` explícitos, `loading="eager" fetchpriority="high"` solo en el Hero de cada página y `loading="lazy" decoding="async"` en el resto.

## 5. Compatibilidad con Plugins SEO, Indexación, Open Graph y Schema JSON-LD

* **Compatibilidad nativa con Yoast SEO (Free/Premium), Rank Math y The SEO Framework:**
  * Detectar automáticamente si alguno está activo (`defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('THE_SEO_FRAMEWORK_PRESENT')`) y delegar `<title>`, `<meta name="description">`, `<link rel="canonical">`, Open Graph (`og:*`), Twitter Cards (`twitter:*`) y el Schema base para evitar duplicidades.
* **Higiene de Indexación y Sitemaps Nativos:**
  * Inyectar `<meta name="robots" content="noindex, follow">` en páginas legales vacías/provisionales (`aviso-legal`, `politica-de-privacidad`, `politica-de-cookies`) y en `is_search()`, excluyéndolas de `wp_sitemaps_posts_query_args`.
  * Desactivar proveedores innecesarios del sitemap nativo (`users`, taxonomías vacías) mediante `wp_sitemaps_add_provider`.
* **Fallback SEO + Social + Schema `@graph` nativo (cuando no hay plugin SEO activo):**
  * Metaboxes nativos en cada página para editar `Title SEO` y `Meta Description`.
  * Salida completa de `description`, `canonical`, Open Graph (`og:locale`, `og:type`, `og:title`, `og:description`, `og:url`, `og:site_name`, `article:modified_time`, `og:image`, dimensiones y tipo) y Twitter Cards (`summary_large_image`).
  * Grafo JSON-LD `@graph` unificado conectando mediante `@id`: `Locksmith` (`Cerrajeros Chueca Madrid`, `telephone: "+34919930817"`, horario `24/7`, `areaServed` con Chueca, Barrio de Justicia, Distrito Centro de Madrid y código postal `28004`, y `hasOfferCatalog` sin precios), `WebSite`, `WebPage`, `ImageObject`, `BreadcrumbList` y `FAQPage`.

### Tabla de Titles y Meta Descriptions Optimizados para CTR (Máx. 60 / 155 caracteres)

| Ruta | Title SEO | Meta Description |
| :--- | :--- | :--- |
| `/` | `Cerrajeros Chueca Madrid 24h · Urgencias · 919 930 817` | `Cerrajeros en Chueca disponibles 24 horas. Llegamos en 15 minutos a cualquier calle del 28004 para aperturas sin daños: 919 930 817.` |
| `/apertura-puertas-chueca/` | `Apertura de Puertas en Chueca 24h · 919 930 817` | `¿Te has dejado las llaves dentro? Apertura urgente de puertas en Chueca sin dañar la madera ni la cerradura: 919 930 817.` |
| `/cambio-cerradura-chueca/` | `Cambio de Cerraduras en Chueca · 919 930 817` | `Sustitución de cerraduras y bombines en pisos de alquiler, portales antiguos y locales de Chueca (28004). Atención 24h: 919 930 817.` |
| `/cerrojos-antibumping-chueca/` | `Cerrojos Antibumping en Chueca · 919 930 817` | `Refuerza la puerta de tu vivienda en Chueca con cerrojos antibumping FAC y Lince de alta seguridad. Instalación limpia: 919 930 817.` |
| `/cierres-metalicos-chueca/` | `Cierres Metálicos en Chueca 24h · 919 930 817` | `Apertura y reparación de cierres metálicos y persianas de comercio en Barquillo, San Antón y Chueca. Urgencias 24h: 919 930 817.` |
| `/quienes-somos/` | `Quiénes Somos · Cerrajeros Chueca Madrid · 919 930 817` | `Conoce a nuestro equipo de maestros cerrajeros en Chueca y Centro. Trato cercano, oficio artesanal y respuesta rápida 24h: 919 930 817.` |
| `/blog/` | `Blog de Seguridad y Cerrajería · Chueca Madrid` | `Consejos prácticos sobre puertas antiguas de Justicia, cerrojos antibumping y seguridad comercial en Chueca (28004).` |
| `/contacto/` | `Contacto Cerrajeros Chueca 24 Horas · 919 930 817` | `Contacta con Cerrajeros Chueca Madrid las 24 horas, festivos incluidos. Llegada rápida en todo el barrio: 919 930 817.` |

## 6. Gestión e Identificación Visual de las Ilustraciones Editoriales (7 Archivos)

Estética de novela gráfica madrileña y galería de arte contemporáneo con trazo carbón limpio (`#1A1D20`), protagonizada por **El Oso Maestro Cerrajero** y la paleta apagada de marca (*Azul Petróleo `#1F4E5F`*, *Coral `#D95D48`*, *Ocre `#D99B26`*, *Verde Salvia `#5E8C6A`*, *Ciruela `#6B4C6E`*) sobre fondo papel crema `#FAF8F5`. Cuando se entreguen sin renombrar:

1. Inspeccionar visualmente cada imagen e identificarla según la guía inferior.
2. Convertirla a `.webp` optimizado (calidad 85, ancho máximo `1200px`), guardarla en `/assets/img/` con su **nombre exacto** y enlazarla en sus plantillas correspondientes con `alt` descriptivo natural y atributos `width`/`height` explícitos.

### Guía de Identificación Visual para Renombrar Cada Archivo

1. **`hero-oso-cerrajero-chueca.webp`** (Hero principal de la Home `/` y `404.html`):
   * *Qué se ve:* El Oso Maestro Cerrajero con chaleco de trabajo azul petróleo (`#1F4E5F`), herramientas en el cinturón y un llavero de latón con las 5 anillas esmaltadas en colores apagados, frente a una calle luminosa de Chueca con balcones de hierro forjado.
2. **`servicio-apertura-puertas.webp`** (Tarjeta Home + cabecera `/apertura-puertas-chueca/`):
   * *Qué se ve:* El Oso Cerrajero abriendo con precisión y sin daños una puerta clásica de madera maciza de finca madrileña mediante juego de ganzúas finas.
3. **`servicio-cambio-cerradura.webp`** (Tarjeta Home + cabecera `/cambio-cerradura-chueca/`):
   * *Qué se ve:* El Oso Cerrajero instalando un bombín europeo de latón ocre y escudo protector en una puerta de vivienda de Chueca con llaves nuevas en la mano.
4. **`servicio-cerrojos-antibumping.webp`** (Tarjeta Home + cabecera `/cerrojos-antibumping-chueca/`):
   * *Qué se ve:* Detalle en primer plano del Oso Cerrajero ajustando un cerrojo suplementario antibumping de acero y latón en el interior de una puerta residencial.
5. **`servicio-cierres-metalicos.webp`** (Tarjeta Home + cabecera `/cierres-metalicos-chueca/`):
   * *Qué se ve:* El Oso Cerrajero frente a una galería o tienda de barrio en Chueca con la persiana metálica recién reparada y subida mientras vecinos pasean por la acera.
6. **`quienes-somos-chueca.webp`** (Cabecera de `/quienes-somos/`):
   * *Qué se ve:* El Oso Cerrajero en su taller artesanal a pie de calle rodeado de llaves, calibres de latón y bocetos de cerraduras en estilo estudio de arte.
7. **`contacto-urgencias-chueca.webp`** (Cabecera de `/contacto/`):
   * *Qué se ve:* Retrato cercano del Oso Cerrajero atendiendo una llamada urgente al teléfono mientras sostiene su caja de herramientas coral (`#D95D48`).