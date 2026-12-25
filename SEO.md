# SEO — heavymetalbrothers.com

Rama `seo`. Auditoría hecha el 2026-11-01 sobre producción (curl + navegador, sin tocar la BD). Dominio canónico: **https://www.heavymetalbrothers.com** (el dominio sin www y http ya redirigen con 301).

## 1. Auditoría (estado inicial)

| Área | Hallazgo | Impacto |
|---|---|---|
| Sitemap | `/sitemap.xml` era un fichero estático de **mayo**, con URLs **sin www** y con `/index.php/...` (todas redirigen) + `HMBSiteMap.xml` (JLSitemap, octubre) distinto. Ninguno enlazado desde robots.txt | Alto |
| robots.txt | Sin línea `Sitemap:`; no bloqueaba fichas modales, filtros ni acciones | Medio |
| Canonical | Ya existía (plugin `hmb_seo`), www y solo parámetros de contenido. OK | — |
| Redirecciones | http→https, sin-www→www, `/index.php/x`→`/x`, `/x/`→`/x`: todo 301 correcto | — |
| 404 | Páginas inexistentes devuelven 404 real (no hay soft-404) | — |
| Títulos | Únicos y con marca, pero las fichas de banda/músico mostraban el del listado ("Archivo de bandas"); concierto = solo el nombre de la banda; dobles espacios | Alto |
| Meta description | **Repetida**: ~25 de las 681 URL indexables compartían 5 textos genéricos; fichas de banda, músico, concierto y categorías sin descripción propia | Alto |
| H1 | Uno por página (el plugin ya normaliza) | — |
| Open Graph / Twitter | **Casi inexistentes**: solo `og:site_name` y `og:title`. El plugin `hmb_opengraph` no inyecta nada en producción (probablemente desactivado). Sin `og:image`, `og:url` ni `twitter:card` → mal aspecto al compartir. En artistas `og:url` apuntaba al listado sin id | Alto |
| JSON-LD | Solo Joomla (Organization/WebSite/WebPage/`Article` pobre: sin fechas, autor ni imagen) en algunas páginas; portada, bandas, músicos, conciertos sin nada; ficha de artista con `url` sin id y e-mail público | Alto |
| Imágenes | Todas con `alt` (el plugin lo deduce) y 63 `loading=lazy` en portada. Faltan `width/height` en 48 de 70 (riesgo de CLS), 0 WebP, 15 imágenes de portada son **hotlinks** (YouTube, Amazon, fbcdn, gstatic) que caducan | Medio |
| Rendimiento | CSS/JS propios **sin gzip y sin caché** (`Cache-Control` ausente) → recargas innecesarias. HTML sí va con gzip. 25 scripts + 15 hojas CSS en portada, HTML de 324 KB, 5 familias de Google Fonts bloqueando el render. **GTM + gtag duplicados** en la plantilla | Alto |
| Idioma | `<html lang="es-es">`; un solo idioma → sin hreflang | — |
| Enlaces rotos | En el sitemap actual: 0 de 681. Pendiente rastreo completo de enlaces salientes | — |
| Duplicados | Dos entradas de menú para la agenda (`/agenda?view=concerts` y `/agenda/agenda-de-conciertos?view=concerts`) con el mismo contenido | Medio |
| Fichas antiguas de artistas | Artículos de la categoría 19 (`/component/content/article/...-hmb-NN?catid=19`) y `.../noticias-de-nuestros-artistas/...-nN` devuelven **404** aunque estén "publicados" | Medio |

## 2. Cambios hechos (en la rama `seo`, desplegados)

Todo vive en `src/plugins/system/hmb_seo/hmb_seo.php` (v2.0.0). Desplegado solo ese plugin (copias previas en `tmp/hmb_backups/` del servidor).

- **Sitemap dinámico** en `/sitemap-hmb.xml` (y en `/sitemap.xml` cuando se retire el estático): portada, páginas de menú públicas, artículos publicados, bandas, músicos, artistas y conciertos vigentes. **678 URL, todas verificadas con 200, sin redirección y con canónica = la propia URL**. Excluye registro/login, búsquedas, noindex, entradas de menú duplicadas y artículos con 404.
- **robots.txt** (subido): `Sitemap:` + `Disallow` de modales, búsquedas, filtros y acciones. Copia previa en `tmp/hmb_backups/seo/`.
- **Títulos propios** en fichas de banda ("Anthrax – banda de Thrash Metal (Estados Unidos)"), músico y concierto ("Tankard en concierto en Zaragoza – 01/11/2026").
- **Meta descriptions únicas**: artículos (intro), categorías, conciertos, bandas, músicos y listados; 0 repetidas en el sitemap.
- **Open Graph + Twitter completos** (`og:url`=canónica, `og:type`, `og:locale`, `og:description`, `og:image`, `twitter:*`) con imagen del contenido o, si no, el logo. Se respeta lo que ya trae cada componente.
- **JSON-LD**: `WebSite`+`SearchAction` (buscador de Joomla) y `Organization` en todas las páginas; `BreadcrumbList` en todas menos portada; `Article`→`NewsArticle` con fechas, autor, sección, imagen y editor; `MusicEvent` (conciertos), `MusicGroup` (bandas, con miembros), `Person` (músicos, con nacimiento/defunción); ficha de artista con URL correcta y sin e-mail. Las frases (`Quotation`) ya las emite la rama `frases`. Verificado con validator.schema.org: **concierto = 0 errores / 0 avisos** (MusicEvent, BreadcrumbList, WebSite); el resto de tipos se comprobó que el JSON es válido y con los campos obligatorios, pero conviene repetir la prueba (ver §4).
- **Canónica única en fichas de banda/músico**: la misma ficha colgaba de varias rutas de menú (p. ej. `/noticias/obituario?view=musico&id=554` y `/portfolio/famosos?view=musico&id=554`, ambas con canónica propia = contenido duplicado). Ahora todas apuntan a la del archivo (`/portfolio/famosos`, `/portfolio/archivo-de-bandas`). Detectado gracias a Search Console.
- **Eventos sin avisos en Search Console**: todo `MusicEvent` lleva ahora `offers`, `description`, `endDate` e `image` (con respaldo: ficha/meta description/mismo día/logo cuando el concierto no los tiene en la BD). Precio solo si el campo de precios trae una cifra. Aviso recibido el 2026-11-03.
- `noindex, follow` en fichas modales, búsquedas, filtros, `task=` y cuentas.
- Hoja de Google Fonts cargada sin bloquear el primer pintado (`preload` + `onload`, con `<noscript>`).
- **Error corregido durante el trabajo**: un primer despliegue añadía enlaces `hreflang` que pisaban la canónica (Joomla indexa los `<link>` por href). Estuvo ~3 minutos en producción; ya revertido (no hay hreflang; al ser un sitio monolingüe no hace falta).

## 3. Pendientes (ordenados por impacto)

1. ~~Aplicar `.htaccess`~~ **Hecho (2026-11-01)**: gzip y caché de 30 días en CSS/JS/imágenes ([`htaccess-seo.conf`](htaccess-seo.conf)); copia previa en `tmp/hmb_backups/seo/.htaccess.bak`.
2. ~~Retirar el sitemap viejo~~ **Hecho**: `/sitemap.xml` y `/sitemap-hmb.xml` sirven ahora el sitemap dinámico (678 URL). Copia del viejo en `tmp/hmb_backups/seo/`. Opcional: desactivar la tarea de JLSitemap que genera `HMBSiteMap.xml`.
3. **Plantilla** (rama `template`, no la toqué para no pisarla): quitar uno de los dos códigos de analítica (GTM `GTM-NR9JTB73` y gtag `G-XXP1DXHHLN` están ambos), `width/height` en imágenes, `fetchpriority="high"` + sin lazy en la primera imagen del slider (LCP), reducir a 2–3 familias de fuentes (hay 5) y servirlas en local.
4. **Hotlinks** de imágenes de noticias (YouTube/Amazon/fbcdn/gstatic): descargarlas a `images/` al importar la noticia (cambio en `hmbnews`/BD → proponer antes de ejecutar). Las de fbcdn caducan y dejan la noticia sin imagen en Google.
5. **WebP**: convertir `images/` pesadas (galería 281 imágenes, obituarios 122) — necesita script y copia previa.
6. **Menús**: unificar `/agenda` y `/agenda/agenda-de-conciertos` (301 de uno a otro) y crear menú/redirección para la categoría 19 de fichas de artistas o despublicarlas; arreglar `&amp;amp;` guardado en el enlace de los menús "Noticias de artistas".
7. **Frases** (`/frases-miticas/NNN-slug`, ~56 URL): añadirlas al sitemap cuando la rama `frases` esté fusionada y se conozca su función de slug.
8. **Paginación**: `start` ya forma parte de la canónica; revisar si los listados de noticias paginan y añadir `rel=prev/next` es opcional (Google ya no lo usa).
9. Rastreo completo de enlaces salientes rotos (herramienta externa tipo Screaming Frog / Search Console cuando haya datos).
10. `og:image` por defecto: crear una imagen 1200×630 propia y ponerla en el parámetro `fallback_image` (ahora se usa el logo cuadrado).

## 4. Cómo comprobar

```bash
curl -s https://www.heavymetalbrothers.com/sitemap-hmb.xml | head
curl -s https://www.heavymetalbrothers.com/robots.txt | tail -3
```
- Datos estructurados: https://validator.schema.org (pestaña URL, una página por prueba) y https://search.google.com/test/rich-results (noticia, concierto).
- Compartir: https://developers.facebook.com/tools/debug/ y el validador de tarjetas de X.

## 5. Checklist Search Console / Bing / Analytics (lo hace el propietario)

**Google Search Console** (https://search.google.com/search-console)
1. Añadir propiedad → **Prefijo de URL** `https://www.heavymetalbrothers.com/` (o Dominio `heavymetalbrothers.com` con registro TXT en IONOS DNS: es mejor porque agrupa www/no-www/http).
2. Verificar: método *Etiqueta HTML* → copiar el `<meta name="google-site-verification" content="...">` y pegarlo en Sistema → Configuración global → Metadatos → *Contenido extra del head* (o pedírmelo y lo meto en el plugin); o *Fichero HTML* → subirlo a la raíz de HMBNEW. Si ya usas Analytics/GTM del mismo Google, vale la verificación automática por GTM (`GTM-NR9JTB73`).
3. Sitemaps → añadir `sitemap-hmb.xml` (y `sitemap.xml` tras retirar el viejo). Debe salir "Correcto" con ~678 URL.
4. Inspección de URL → probar portada, una noticia, una banda y un concierto → "Solicitar indexación".
5. Páginas → comprobar en 1–2 semanas las excluidas (noindex esperados: modales, búsquedas, cuentas).
6. Mejoras → *Migas de pan*, *Eventos*, *Artículos*: revisar errores. Experiencia → *Core Web Vitals* y *Móvil*.
7. Configuración → *Cambio de dirección* no hace falta (mismo dominio). Vincular con Analytics.

**Bing Webmaster Tools** (https://www.bing.com/webmasters): "Importar desde Google Search Console" (1 clic) y enviar el mismo sitemap.

**Google Analytics 4** (`G-XXP1DXHHLN`): comprobar en Tiempo real que llega tráfico; dejar **un solo** código (GTM *o* gtag) para no duplicar sesiones; marcar conversiones (registro, envío de contacto, partida de MetalQuiz).

**Otros**: Google Business Profile no aplica; dar de alta el perfil de Instagram/YouTube/Facebook y añadirlos a `sameAs` del `Organization` (ahora solo Instagram).

## 6. Crecimiento (estudio de Search Console, 21/8–20/11/2026)

Datos: 1.370 clics, 129.000 impresiones, CTR 1,1 %, posición media 8,3. Móvil 70 %; España 53 % de clics y Latinoamérica (México, Argentina, Chile, Colombia, Perú) ~40 %. `/metal-quiz` aporta ~21 % de los clics con CTR del 17-19 %.

Hecho el 2026-11-22 (plugin `hmb_seo`):
- `robots: max-image-preview:large, max-snippet:-1, max-video-preview:-1` en todas las páginas indexables (requisito de Google Discover y de vistas previas grandes).
- Títulos con intención de búsqueda en fichas: músico "Nombre (1948–2025): biografía y carrera en Banda", banda "Banda: banda de Género – miembros e historia" (más de 2.000 fichas; muchas tenían miles de impresiones y 0 clics).
- Retoques a mano (constante `OVERRIDES`) de `/metal-quiz`, Dee Dee Ramone, Vinnie Paul y Christopher Lee (las de más impresiones y menos CTR). Para añadir más, editar `OVERRIDES` en `hmb_seo.php`.

Segunda tanda (2026-11-22, tarde):
- Corregido un fallo mío: `clean()` dejaba el texto CSS de los bloques `<style>` en las meta descriptions (p. ej. "Películas que no te puedes perder" empezaba por `.hmb-articulo{font-family...`). Ahora se eliminan `<style>`, `<script>` y comentarios antes de extraer el texto.
- Más retoques de título en `OVERRIDES` (noticias con >1.000 impresiones y CTR <1 %): Alice Cooper en Murcia, Películas de heavy metal, Download 2026, Robbin Crosby, Drums Of War y Sepultura. Se acortaron a ~50 caracteres para que Google no los corte; solo con datos que ya salían en cada artículo.
- Comprobado: las 91 URL con ≥60 impresiones en Search Console devuelven 200 (no hay 404 con tráfico).
- Las 5 páginas `/metal-quiz/<tema>` aún no tienen datos en Search Console (indexación solicitada hace horas); medir en 1-2 semanas.

Pendiente / siguientes pasos:
1. Medir en 3-4 semanas el CTR de esas páginas y fichas (Rendimiento → Páginas).
2. ~~MetalQuiz: páginas de entrada por tema~~ **Hecho (2026-11-22)**: 5 páginas activas en `/metal-quiz/<slug>` (`test-de-metal-para-expertos`, `quiz-iron-maiden`, `metal-trivia`, `quiz-heavy-metal-clasico`, `quiz-thrash-metal`), servidas por `hmb_seo` (sin router) con contenido en `TemasHelper.php`; en el sitemap; JSON-LD WebPage+BreadcrumbList validado (0 errores/0 avisos) y indexación solicitada en Search Console. Medir en 3-4 semanas.
3. Discover: imágenes de noticias de ≥1.200 px propias (hoy muchas son hotlinks pequeños) → ver §3.4.
4. Noticias de giras y festivales con ciudad y fecha, incluyendo Latinoamérica.
5. ~~Search Console → Sitemaps~~ **Hecho (2026-11-22)**: quitados `https://heavymetalbrothers.com/HMBSiteMap.xml` y `https://heavymetalbrothers.com/sitemap.xml`; queda solo `https://www.heavymetalbrothers.com/sitemap.xml`. Desactivado el plugin **System - JLSitemap Cron** (el que regeneraba `HMBSiteMap.xml` en cada visita) y borrado el fichero regenerado (copia en `tmp/hmb_backups/seo/*.regen`). **2026-11-22: JLSitemap desinstalado por completo** (paquete `PKG_JLSITEMAP`: componente + 7 plugins; borradas las carpetas vacías `plugins/jlsitemap` y `layouts/plugins/system/jlsitemap_cron` y su caché de idioma; sin tareas programadas). Retirado también el acceso directo "Mapa del sitio" de `administrator/components/com_hmb/src/Helper/AreasHelper.php` (editado en el servidor, copia en `tmp/hmb_backups/seo/AreasHelper.php.bak`; **la rama que mantiene ese fichero debe borrar la línea `option=com_jlsitemap` de su copia** o volverá a aparecer al desplegar). El sitemap lo genera ahora solo el plugin `hmb_seo`.

## 7. Imágenes de noticias a local (2026-11-22)

Las noticias usaban 76 imágenes alojadas en otras webs (gstatic, Amazon, Facebook, Rolling Stone, etc.), que caducan y no sirven para Discover. Script de un solo uso (PHP 8.3 en el servidor, cURL + GD): descarga cada una, la valida (imagen real, ≥40 px), limita a 1.600 px de ancho y la guarda en `images/noticias/ext/<idArticulo>-<hash>.<ext>`; después repunta `images` (intro/fulltext) y las `<img>` de `introtext`/`fulltext`.

- Resultado: **67 de 75 URL descargadas (65 artículos actualizados)**; 67 ficheros, 13 MB. Copia previa de las filas originales en `tmp/hmb_backups/seo/content-images-20261122-143028.json` del servidor (campos `id`, `images`, `introtext`, `fulltext`) para revertir.
- Las 8 que fallaron en la primera pasada quedaron resueltas el mismo día (revisión del 22/11): **327, 330 y 331** ya tenían portada local; **180, 309 y 318** fallaban porque los servidores devolvían AVIF (formato que el script no admitía) y se descargaron pidiendo WebP/JPEG; **280** usa el fichero local `images/866410951_…_n.jpg` (el enlace de Facebook estaba caducado); **181** conserva su portada local y se le quitó el enlace roto de `share.google` en la imagen del texto. **Ya no queda ninguna imagen externa en noticias publicadas.** Copia previa en `tmp/hmb_backups/seo/content-images-5-20261122-151203.json`.
- **El importador actual no genera enlaces externos**: `com_hmbnews` (importador v2) ya descarga la imagen al importar (`FeedHelper::guardarImagen()`, cURL, valida imagen real, reduce a 1200 px, guarda en `images/noticias/AAAA-MM/`); si falla deja la imagen vacía. Los 76 enlaces venían de versiones anteriores. Se añadió un aviso en el panel cuando la descarga falla (commit `be7d8c7`, **no desplegado**: los ficheros de `com_hmbnews` del servidor difieren de los del repo y hay que compararlos antes de subir `AjaxController.php` y `js/admin.js`).
- La imagen de Rolling Stone (art. 310) se redujo de 1,9 MB a 93 KB (original en `tmp/hmb_backups/seo/310-1cf5eea1.webp.orig`).

## 8. Errores 404 de Search Console y limpieza (2026-11-22)

- **Análisis de los 46 «No se ha encontrado (404)»**: casi todos son URL de noticias que ya no existen (borradas o despublicadas a propósito: estados 0 y -2 en la BD) con prefijo `/index.php/` o dominio sin `www`, y fichas con rutas antiguas. Para las noticias eliminadas el 404 es correcto; Google las descartará solo. No se redirigen a otra noticia para no crear soft-404 (p. ej. la nota de Atenas de Metallica ya no existe; la actual es la de Berlín).
- **301 añadidos en `hmb_seo`** (`legacyRedirect`): `/promo/famosos?view=banda|musico&id=N`, `/?view=musico&id=N` y `/index.php?view=musico&id=N` → ficha actual del archivo; `/promo/famosos?view=fallecidos` → `/noticias/obituario?view=fallecidos`; `/portfolio/metal-quiz` y `/promo/metal-quiz` → `/metal-quiz`. El destino de las fichas se lee de las entradas de menú publicadas, no está escrito a mano.
- **Agenda**: `/agenda?view=concerts` y `/agenda/agenda-de-conciertos?view=concerts` tienen ahora la misma canónica (la segunda).
- **Imágenes**: las 19 de `images/noticias/ext/` más pesadas se recomprimieron (6,7 MB → 3,5 MB); originales en `tmp/hmb_backups/seo/ext-orig/`.
- **Páginas legales**: `/registro/aviso-legal` publicada el 23/11/2026 (artículo 312 + entrada de menú 3794 bajo «Registro»). Texto de proyecto personal sin ánimo de lucro, con nombre del titular y email, **sin NIF ni domicilio** por decisión del titular; si algún día hay ingresos (tienda, publicidad, patrocinios) habrá que añadirlos. Copia previa en `tmp/hmb_backups/seo/aviso-legal-20261123-090715.json`. `/registro/politica-de-imagenes` ya estaba publicada (aún muestra «[BORRADOR]» en su texto: lo decide la sesión legal).
- **Fichas de la categoría 19** (`/component/content/article/...-hmb-NN?catid=19`, unas 25 de artistas) siguen devolviendo 404 aunque están publicadas: necesitan una entrada de menú para la categoría o despublicarlas. Están excluidas del sitemap.

## Revisión de Search Console (23-nov-2026)
- Indexadas 1.254 / no indexadas 2.863. Mayor grupo: «Descubierta: sin indexar» (1.696) y «Rastreada: sin indexar» (540): es prioridad de rastreo de Google, se mueve con contenido nuevo y enlaces internos, no con código.
- 404 (46): URLs antiguas ya redirigidas (301) o noticias que ya no existen; se irán solas.
- «Duplicada sin canónica» (191): rastreos de octubre, antes de la canónica única. Nuevo: las categorías con `?layout=blog` apuntan a la ruta limpia.
- 5xx (3): `/promo/musicos-buscando-banda` responde 200 ahora.
- Categoría 19: 22 artículos publicados que daban 404 despublicados (copia `cat19-state-20261123-211050.json`).

## Repaso de Search Console (1-dic-2026)
- Rendimiento 28 días: 1,01 mil clics, 155 mil impresiones, CTR 0,7 %, posición media 8,9.
- Las fichas de músicos acaparan las impresiones (Izzy Stradlin 4.920, Tony Richards 3.210, Angus Young 2.589...) en posición 9-12 con CTR ~0 %: estamos al final de la primera página, detrás de Wikipedia y medios grandes. Subir de ahí es contenido (bio más completa que la competencia, enlaces internos desde noticias), no etiquetas.
- Cambio: el sufijo « | Heavy Metal Brothers» solo se añade si el título completo cabe en 65 caracteres (Google ya muestra el nombre del sitio y cortaba los títulos de las fichas).
- Indexadas 1.470 (eran 1.254 el 23-nov). Sitemap correcto: 2.432 URLs descubiertas.
- «Indexada aunque bloqueada por robots.txt» (36): son los `.ics` de la agenda (`task=display.ics`) y descargas de tarjetas; cosmético, se deja el Disallow para no gastar rastreo.
- Sin acciones manuales ni problemas de seguridad. Mejoras sin errores: rutas 525, eventos 102, vídeos 24. Core Web Vitals sin datos (poco tráfico de Chrome).
- Fichas ampliadas (1-dic): las 10 con más impresiones (Izzy Stradlin 41, Angus Young 81, Tony Richards 1346, Till Lindemann 95, Pete Best 831, Mick Thomson 64, Billie Joe Armstrong 484, Alissa White-Gluz 102, Tobias Sammet 555, Klaus Meine 76) pasan de ~500 a ~1.200-1.800 caracteres con apartados <h2>. Billie Joe (texto copiado de Wikipedia con enlaces) y Tobias Sammet (artículo con H1 y pie propios) reescritas. Copia previa: `tmp/hmb_backups/seo/musicos-bios-20261201-143300.json`. Medir posición/CTR de estas URLs hacia el 5-10 de enero.

## Seguimiento (18-dic-2026)
- 28 días (19-nov a 16-dic): 1,69 mil clics (+67 % frente a 1,01 mil), 486 mil impresiones (x3), CTR 0,3 %, posición 9,2. Indexadas 2,08 mil (1.254 el 23-nov; 1.470 el 1-dic). Sitemap: 2.882 URLs, ya incluye reseñas, colaboradores y 26 Eslabones.
- Las fichas ampliadas el 1-dic mejoran: Izzy Stradlin pasó de posición 9,5 a 5,3 (10 mil impresiones), Tobias Sammet de 7,6 a 6,6. El CTR sigue bajo (0,1 %) porque las búsquedas por nombre las dominan Wikipedia y el panel de Google.
- 2ª tanda de fichas ampliadas (18-dic, 15 fichas): Dimebag Darrell 46, Corey Taylor 63, Joey Jordison 687, James Hetfield 12, Bruce Dickinson 6, Chris Poland 640, Chester Bennington 66, Kirk Hammett 14, John Densmore 834, Axl Rose 39, Maynard James Keenan 106, Kerry King 23, Lemmy 1076, Max Cavalera 109, Shagrath 592. Copia previa `tmp/hmb_backups/seo/musicos-bios-20261218-225531.json`. Medir hacia el 15-20 de enero.
- «Excluida por noindex» (30): son las esperadas (filtros de bares y vídeos, registro, contraseña olvidada). Sin acciones manuales ni problemas de seguridad.
- 3ª tanda de fichas ampliadas (19-dic, 20 fichas): Randy Rhoads 42, Ronnie James Dio 5, Rob Halford 69, Danny Carey 108, Justin Chancellor 715, Eddie Van Halen 43, Tony Iommi 2, Geezer Butler 3, Kurt Cobain 50, Dave Grohl 51, Cliff Burton 16, Lars Ulrich 13, Dave Murray 8, Slash 38, Phil Anselmo 47, Vinnie Paul 49, Alice Cooper 1034 (enlaza a la noticia de Murcia), Jeff Hanneman 24, Ritchie Blackmore 73, Andi Deris 114. Copia previa `tmp/hmb_backups/seo/musicos-bios-20261218-230344.json`. Medir hacia el 20 de enero junto a la 2ª tanda.

## Repaso del 25-dic-2026

Search Console, 28 días: 2,04 mil clics (785 los 28 anteriores), 649 mil impresiones (107 mil), CTR 0,3 %, posición 9,3. Indexadas 5,59 mil; sin indexar 7,64 mil (4,21 mil son `noindex` puestos a propósito en filtros de vídeos). España 1.216 clics, México 200, Argentina 145, Chile 120. Noticias (612 clics) y agenda (419) rinden; fichas de músico 559 clics con 420 mil impresiones.

Cambios:
- Fichas de músicos vivos: 2,3 s → 0,45 s (`ConciertosHelper`: un solo conversor de acentos y resultados memorizados; traído de `claude/fichas-537b02`).
- `rel="nofollow"` en enlaces a login de Google, `.ics`, tarjetas y filtros de vídeos.
- Canónica de `/agenda?view=concert&id=N` → `/agenda/agenda-de-conciertos?view=concert&id=N` (las dos recibían impresiones por separado).

Pendiente de medir (mediados de enero): rastreo de filtros, «indexada aunque bloqueada» (954) y duplicadas (255 / 317).

## Página /festivales-2027 (25-dic-2026)

- Artículo 469 (cat. 2) + menú 3811 (`ocultos`, ruta `festivales-2027`). El marcador `{hmbfestivales 2027}` lo sustituye `hmb_seo` por los festivales de la agenda (`event_type = festival`, sin terminar), en España y resto, con `ItemList` JSON-LD.
- Enlace bajo el H1 de `/agenda/agenda-de-conciertos`; entra sola en el sitemap. Artículo y menú se insertaron por SQL (asset se crea al guardarlo desde el panel).
- Medir: posición para «festivales rock 2027» / «festivales metal 2027» a finales de enero. Indexación pedida en Search Console el 25-dic.
