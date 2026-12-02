# Agencia de Viajes Jade

Respaldo del sitio web de **Agencia de Viajes Jade** (https://agenciadeviajesjade.com), hecho desde el servidor de Routicket.

## De dónde salió cada cosa

- **Respaldo del servidor:** 2 dic 2026, 16:00, del respaldo automático del servidor Routicket (repo `iDavidMorales/rtk-backup`, commit `556ade5f`). Carpeta en el servidor: `negocios/jade/` (el vhost `agenciadeviajesjade.com` sirve `routicket.com/negocios/jade/`).
- **Único cambio del servidor vs la copia del 30 nov 2026:** en `index.php` la insignia de salida grupal del paquete Alemania pasó de "16 octubre 2027" a **"01 agosto 2027"**. El archivo anterior se conserva como `index.php.before-germany-departure-20261202`.
- **Catálogo en vivo (21 viajes):** el sitio lo carga desde la API de MegaTravel (`https://www.megatravel.com.mx/api/travels?Dest=ofertas`) y, si falla, desde la tabla MySQL **`jade_iframe_snapshots`** de la base de datos **`social`**. Los datos del catálogo **no van en este repo** (solo el respaldo de la página y la versión estática con su snapshot). El último dump de esa base en el respaldo automático es del 1 dic 2026, 20:00 (`db/rtk-dbs-20261201-2000.sql.gz` en `iDavidMorales/rtk-backup`).

## Estructura

| Carpeta / archivo | Qué es |
|---|---|
| `index.php` | Página principal en vivo (PHP). Lee el catálogo de la API de MegaTravel o de MySQL. |
| `viaje.php` | Detalle de viaje: redirige a `jade.php` (marco con el itinerario de MegaTravel). |
| `tienda.php` | Entrada a la tienda (plantilla `venta-de-viajes` del servidor Routicket). No está enlazada desde la página principal. |
| `search_api.php` | Buscador en vivo: consulta la API de MegaTravel (`/api/search`). |
| `pantalla.php`, `sync_travels.php` | Utilidades del servidor (pantalla / sincronización del snapshot a la BD). |
| `negocios/jade.php` | Redirección 302 de `routicket.com/negocios/jade` a la web de Jade. |
| `assets/paquetes-europa-2027/` | Fotos y PDFs de los 3 paquetes Europa 2027 (Europa Especial 17 días, Gran Tour con Harry Potter 19 días, Alemania 11 días). |
| `entregables/`, `instrucciones/` | PDFs e imágenes de trabajo de Jade (servilleteros, instrucciones). |
| `rtk-site.json` | Configuración del negocio (logo, WhatsApp, video slider, colores). |
| `rtk-notes.json`, `rtk-site.webmanifest` | Notas y manifiesto PWA del sitio. |
| `vercel/` | **Versión estática desplegable en Vercel** (ver `vercel/README.md`). |
| `index.php.before-germany-departure-20261202` | Copia exacta del `index.php` anterior al cambio de fecha de Alemania. |

## Qué NO va en este repo (excluido a propósito)

- **Credenciales:** `_config/db.php` (conexión a MySQL) no está incluido y nunca debe subirse. Ver `.gitignore`.
- **7 archivos PHP de 0 bytes** heredados del servidor, sin contenido y sin referencias en ningún otro archivo: `jade-antiguo.php`, `jade_api_proxy.php`, `jade_proxy.php`, `jade_proxy_lib.php`, `jade_snapshot_store.php`, `lista.php`, `ver-viaje.php`. Se excluyen del push; si alguno vuelve a tener contenido en el servidor, se agrega entonces.
- **La base de datos** (tabla `jade_iframe_snapshots`): no se sube. La versión de Vercel usa su propio snapshot local (`vercel/data/viajes.json`).
- **Archivos fuera de `negocios/jade/`** que el sitio usa en el servidor pero no son de Jade: `vhost/render_site.php`, `jade.php` (marco del detalle de viaje) y `_config/db.php`.

## Contacto de Jade

WhatsApp **998 618 0380** · correo **agenciadeviajesjade@gmail.com** · cliente anual **$1,200 MXN**.

## Despliegue en Vercel

La versión estática vive en `vercel/` (ver `vercel/README.md`). En Vercel: crear el proyecto desde este repo con **Root Directory = `vercel`** (Framework Preset: Other). No se necesita ninguna variable de entorno.
