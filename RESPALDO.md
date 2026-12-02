# Respaldo — Agencia de Viajes Jade — 2 dic 2026

Paquete preparado localmente. **Nada se empujó a GitHub y no se lanzó ninguna tarjeta de
aprobación.** El repo destino `iDavidMorales/agenciadeviajesjade` sigue vacío.

## 1. Estado del repo destino

- **Repo:** `iDavidMorales/agenciadeviajesjade` — **VACÍO**.
  Verificado 2 dic 2026 16:23 vía conector GitHub: `list_commits` y `get_file_contents`
  devuelven `409 Git Repository is empty`. Sin commits, sin rama main, sin archivos.
  El respaldo, cuando Kali lo apruebe, sería el primer push a ese repo.

## 2. Fecha del respaldo y fuentes

- **Fecha de preparación:** 2 dic 2026, 16:23–16:35 (America/Cancun).
- **Fuente principal — respaldo automático del servidor, repo `iDavidMorales/rtk-backup`:**
  commit `556ade5fd15e88593c7f7f843eeb65f4e14f4098`, "Respaldo automatico servidor
  Routicket 2026-12-02 16:00", autor Respaldo Routicket, 2026-12-02T21:00:44Z
  (16:00 America/Cancun). Es el HEAD actual de rtk-backup y el respaldo más reciente
  del servidor. Carpeta `backup-rtk-20261202-1600/` (37 archivos, 2.4 MB en total
  con el resto del paquete).
- **Fuente secundaria — copia local del 27/30 nov 2026:**
  `~/workspace/agencia-jade-copia-vercel/` (pagina-original.html + viajes.json +
  README.md), copiada tal cual a `copia-local-2026-11-30/` solo como referencia.
- **Fuente terciaria — sitio en vivo:** lectura de https://agenciadeviajesjade.com el
  2 dic 2026 16:24, resumida en `en-vivo-2026-12-02.md` (texto extraído de la página
  renderizada, no HTML crudo).

## 3. Contenido del paquete (`backup-rtk-20261202-1600/` = `negocios/jade/` del servidor)

Verificado archivo por archivo contra GitHub: los hashes SHA-1 de blob coinciden
(ej. index.php `80f22b2fbcc9`, 64,858 bytes; sync_travels.php `9e9dd021dce3`).

| Archivo | Tamaño | Qué es |
|---------|--------|--------|
| index.php | 64,858 | Página principal (PHP, CSS en línea, secciones + Europa 2027 + ofertas MegaTravel) |
| index.php.before-germany-departure-20261202 | 64,859 | Copia de seguridad de index.php hecha en el servidor hoy, antes del cambio de fecha (ver §4) |
| pantalla.php | 19,250 | Pantalla comercial de Jade (colores de la empresa) |
| search_api.php | 5,311 | Buscador (consulta MegaTravel / snapshot) |
| sync_travels.php | 13,508 | Sincroniza MegaTravel → tabla `jade_iframe_snapshots` (DB `social`) |
| tienda.php | 146 | Entrada que renderiza la plantilla `venta-de-viajes` |
| viaje.php | 66 | Entrada que delega a `../jade.php` (iframe de viaje) |
| rtk-site.json | 1,914 | Config del sitio (logo Imgur, WhatsApp 529986180380, video slider, colores) |
| rtk-notes.json | 1,458 | 3 notas de ago 2026 (videos del slider, colores de pantalla) — ya resueltas |
| rtk-site.webmanifest | 596 | Manifiesto PWA |
| favicon.png / icon-192.png / icon-512.png / apple-touch-icon*.png | 11–49 KB | Iconos (varios son el mismo archivo repetido) |
| assets/paquetes-europa-2027/ (6 archivos) | 91 KB–369 KB | 3 folletos PDF + 3 fotos: Europa Divina 17 días, Gran Tour Harry Potter 19 días, Alemania 11 días |
| entregables/ (2 PDF) | 173–186 KB | Servilleteros Jade 5x5 cm (A4 y unitario) |
| instrucciones/ (5 JPG) | 69–113 KB | Fotos de instrucciones (nombres UUID, sin descripción) |
| negocios/jade.php | 273 | Redirige `routicket.com/negocios/jade/viaje.php?...` a `agenciadeviajesjade.com/viaje.php?...` |
| jade-antiguo.php, jade_api_proxy.php, jade_proxy.php, jade_proxy_lib.php, jade_snapshot_store.php, lista.php, ver-viaje.php | 0 bytes | Archivos vacíos en el servidor (placeholders heredados, se incluyen tal cual) |

## 4. Qué cambió desde el 30 nov 2026

Comparado el árbol `negocios/jade/` entre el respaldo completo del 30 nov 2026
(commit `7e9d966f`) y el HEAD del 2 dic 16:00 (`556ade5f`):

- **Solo 2 archivos cambiaron, y fue hoy 2 dic:**
  1. `index.php`: **un solo renglón** — en el paquete "Alemania" (11 días) la insignia
     de salida grupal pasó de "16 octubre 2027" a **"01 agosto 2027"** (línea 34).
     Todo lo demás idéntico (64,859 → 64,858 bytes).
  2. `index.php.before-germany-departure-20261202`: archivo **nuevo**, copia exacta del
     index.php anterior (SHA `42e49d46b5a1`, el mismo que tenía index.php el 30 nov).
     El nombre sugiere que el cambio se hizo antes de una salida a Alemania.
- **La sección "Europa 2027" NO es de hoy:** ya estaba en el index.php del 30 nov.
  Se agregó entre el 27 nov 19:52 (copia local, sin esa sección) y el 30 nov 20:25
  (respaldo completo). Trae 3 paquetes con sus PDF y fotos en
  `assets/paquetes-europa-2027/`.
- **Catálogo de ofertas:** sin cambio de conteo. La copia local del 27 nov ya decía
  "21 viajes disponibles" y hoy en vivo sigue en 21 (ver `en-vivo-2026-12-02.md`).
  Los 44 enlaces de `viajes.json` son el total de enlaces contando repeticiones por
  sección, no viajes únicos. La fecha del snapshot en vivo pasó de 28/11/2026 a
  **02/12/2026** (el snapshot se refresca solo; los 21 viajes son los mismos IDs).
- Todo lo demás (pantalla.php, search_api.php, sync_travels.php, iconos, entregables,
  instrucciones, configs) tiene el mismo SHA que el 30 nov: sin cambios.

## 5. Cómo funciona el sitio (para entender qué respalda qué)

- `index.php` primero intenta el API en vivo de MegaTravel
  (`megatravel.com.mx/api/travels?Dest=ofertas`); si falla, lee el snapshot de la
  tabla MySQL **`jade_iframe_snapshots`** en la base de datos **`social`**
  (vía `../_config/db.php`, función `rtk_negocios_db('social')`).
- `sync_travels.php` es el que llena esa tabla desde MegaTravel.
- **Los datos del catálogo (los 21 viajes) NO están en archivos: están en la base
  de datos.** El volcado más reciente está en rtk-backup en
  `db/rtk-dbs-20261201-2000.sql.gz` (respaldo del 1 dic 2026 20:00; las corridas
  del 2 dic no incluyeron volcado). Ese .sql.gz (31 bases de datos) **no se descargó
  en este paquete** por tamaño; si el respaldo debe incluir los datos, hay que
  extraer de ahí la tabla `jade_iframe_snapshots` de la base `social`.
- Dependencias fuera de `negocios/jade/` (no incluidas, son compartidas del servidor):
  `negocios/_config/db.php` (credenciales — nunca copiar), `vhost/render_site.php`
  (lo usa tienda.php), `negocios/jade.php` sí está incluido (está en
  `negocios/jade/negocios/jade.php`).
- Recursos externos (no respaldables como archivos): portadas en one.cdnmega.com,
  logo y videos del slider en Imgur, iframes y API de MegaTravel.

## 6. Qué quedó fuera y por qué

- **Volcado de base de datos** (`db/rtk-dbs-20261201-2000.sql.gz`): fuera por tamaño
  (respaldo completo de 31 bases); solo se necesita la tabla `social.jade_iframe_snapshots`
  si se quiere respaldar el catálogo.
- **Configuración del vhost / DNS** de agenciadeviajesjade.com: no está en el repo de
  respaldo (es configuración de Apache/DNS del servidor).
- **HTML crudo en vivo:** la lectura en vivo fue por texto extraído, no se descargó el
  HTML crudo (la copia local del 27 nov cubre esa función como referencia).
- **Credenciales** (`_config/db.php` y similares): excluidas a propósito; el respaldo
  del 30 nov ya las redactó como `__RTK_REDACTED__`.

## 7. Pendiente por confirmar con Kali

1. **¿Empujo este paquete a `iDavidMorales/agenciadeviajesjade`?** El repo está vacío;
   sería el primer push (rama main, 37 archivos). Necesita su tarjeta de aprobación.
2. **¿Incluyo los datos del catálogo?** Extraer `social.jade_iframe_snapshots` del
   volcado `db/rtk-dbs-20261201-2000.sql.gz` (1 dic 20:00) como archivo .sql o .json
   dentro del repo, o el respaldo de archivos basta.
3. **¿Quién cambió la fecha de Alemania hoy y por qué "before-germany-departure"?**
   Confirmar que el cambio (16 oct → 1 ago 2027) es el correcto. El archivo
   `.before-...` se conserva en el respaldo del repo (raíz) pero fuera de la
   carpeta desplegable de Vercel (ver §8). Si Kali dice que no, se quita del push.
4. **¿Qué actualizaciones quiere la señorita de Jade?** Sigue pendiente desde el 30 nov
   (ver README de la copia local): sin esa lista no se edita nada de la copia.
5. **¿Se suben también los 7 archivos vacíos (0 bytes)?** Decisión del staging (§8):
   se excluyen del push. Están en el servidor y siguen en el paquete de respaldo
   (`backup-rtk-20261202-1600/`), pero no van al repo. Si alguno vuelve a tener
   contenido en el servidor, se agrega entonces.

## 8. Staging del primer push — preparado 2 dic 2026 (carpeta `push/`)

Nada empujado, nada creado en Vercel, ninguna tarjeta lanzada. Solo preparación.

**Estructura del staging (`push/` = raíz del repo):**

| Ruta en el repo | Qué es |
|---|---|
| 30 archivos del servidor en la raíz | Respaldo fiel de `negocios/jade/` (37 archivos menos los 7 de 0 bytes). Incluye `index.php` con la fecha de Alemania 01 agosto 2027, `index.php.before-germany-departure-20261202`, `pantalla.php`, `search_api.php`, `sync_travels.php`, `tienda.php`, `viaje.php`, configs, iconos, `assets/paquetes-europa-2027/`, `entregables/`, `instrucciones/`, `negocios/jade.php`. |
| `README.md` | Qué es el repo, de dónde salió cada cosa, que el catálogo vive en la BD. |
| `.gitignore` | Sin credenciales: `_config/`, `*.sql`, `*.sql.gz`, `.env*`, `.vercel/`, `node_modules/`. |
| `RESPALDO.md` | Este documento (copia en el repo). |
| `vercel/` | **Versión estática desplegable en Vercel** (Root Directory: `vercel`, Framework: Other, sin variables de entorno). |
| `vercel/index.html` | Página principal: render del 27 nov 2026 + CSS y JS del `index.php` de hoy + sección Europa 2027 (3 paquetes, fecha Alemania 01 agosto 2027) + "Actualizado 02/12/2026". |
| `vercel/viaje.html` | Detalle de viaje: réplica de la mecánica `viaje.php` + `jade.php` (marco de MegaTravel con los mismos parámetros `destId`, `label`, `url_iframe`). |
| `vercel/data/viajes.json` | Snapshot completo del catálogo: **21 viajes** (ID, slug, nombre, días, precio desde, impuestos, ciudades, países, portada, URLs de MegaTravel), 3 paquetes Europa 2027, 14 destinos, config y los 44 enlaces del inventario anterior. Fuente: API pública de MegaTravel generada 2026-12-02 14:08:40, verificada en vivo el 2 dic 2026 16:24 (mismos 21 IDs, precios, días e impuestos). |
| `vercel/assets/paquetes-europa-2027/` | Fotos y PDFs de Europa 2027 (copia del servidor). |
| `vercel/favicon.png`, `icon-*.png`, `apple-touch-icon*.png`, `rtk-site.json`, `rtk-site.webmanifest`, `vercel.json` | Iconos, config y manifiesto PWA; `vercel.json` mínimo (cleanUrls). |
| `vercel/README.md` | Cómo desplegar, qué carga y las limitaciones. |

**Decisiones del staging (Kali puede cambiarlas antes del push):**
- **7 archivos de 0 bytes EXCLUIDOS del push** (`jade-antiguo.php`, `jade_api_proxy.php`, `jade_proxy.php`, `jade_proxy_lib.php`, `jade_snapshot_store.php`, `lista.php`, `ver-viaje.php`): son placeholders heredados sin contenido y **no los referencia ningún otro archivo** (buscado en todos los PHP/JSON del paquete). Siguen en el paquete de respaldo, no en el repo. Si alguno vuelve a tener contenido en el servidor, se agrega entonces.
- **`index.php.before-germany-departure-20261202` CONSERVADO en la raíz del repo** (respaldo de la fecha anterior), pero **fuera de `vercel/`** (no forma parte del sitio desplegable).
- **Vercel = misma mecánica, sin recortes:** el catálogo completo (21 viajes) carga desde `data/viajes.json`; buscador y filtros funcionan sobre los datos locales; la búsqueda personalizada que en vivo consulta `/search_api.php` aquí busca dentro de los 21 viajes y lo dice en pantalla ("Búsqueda en catálogo local"); el detalle de viaje se replica con `viaje.html` (mismo iframe de MegaTravel); la parrilla de 14 destinos, el video slider y el WhatsApp flotante quedan como en vivo.
- **Lo que de plano no se replica en estático:** la tienda (`tienda.php`) — usa la plantilla compartida `venta-de-viajes` de Routicket, que no está en este repo y necesita PHP/MySQL; además no está enlazada desde la página principal. La búsqueda personalizada en vivo (cualquier circuito de MegaTravel, no solo los 21 de ofertas) en estático solo busca los 21 del snapshot. El catálogo no se actualiza solo: `data/viajes.json` es un snapshot del 2 dic 2026 y hay que regenerarlo a mano.

**Verificación de credenciales (2 dic 2026):** se buscó en todo el staging (`push/`) patrones de contraseñas, claves, tokens y secretos. **No hay credenciales, claves ni datos personales en los archivos incluidos.** Lo único parecido son constantes de conexión en `sync_travels.php` (`JADE_DB_HOST=localhost`, `JADE_DB_USER=root`, `JADE_DB_NAME=social`) sin contraseña: la contraseña vive en `_config/db.php`, que no está en el paquete. El `WhatsApp` 998 618 0380 y el correo agenciadeviajesjade@gmail.com son datos públicos de contacto del negocio, ya publicados en el sitio en vivo.

**Generador:** `generar-vercel.py` (en la raíz del paquete) reproduce el staging: reconstruye `vercel/data/viajes.json` y `vercel/index.html` desde el respaldo del servidor y la copia local, y verifica que los 21 viajes coincidan con la tabla en vivo (días, impuestos, precio).
