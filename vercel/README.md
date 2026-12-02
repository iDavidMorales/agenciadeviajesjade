# Agencia de Viajes Jade — versión estática (Vercel)

Versión desplegable del sitio https://agenciadeviajesjade.com, sin PHP ni MySQL. Misma mecánica que el sitio en vivo, con los datos en un snapshot local.

## Cómo desplegar

1. En Vercel: **Import Project** desde el repo `iDavidMorales/agenciadeviajesjade`.
2. **Root Directory: `vercel`**. Framework Preset: **Other**. Build Command: vacío. Output Directory: vacío.
3. No se necesita ninguna variable de entorno.
4. Deploy. El sitio sirve `index.html` en la raíz y `viaje.html` para el detalle de cada viaje.

## Qué carga (igual que en vivo)

- **Catálogo completo: los 21 viajes** con precio desde, impuestos, días, ciudades y países, portadas, botón Detalles y botón Cotizar por WhatsApp. Fuente: `data/viajes.json` (snapshot de la API pública de MegaTravel `https://www.megatravel.com.mx/api/travels?Dest=ofertas`, generada 2026-12-02 14:08:40 y verificada en vivo el 2 dic 2026 16:24).
- **Europa 2027:** los 3 paquetes con fotos y PDFs locales, en un carrusel con flechas y puntos. Fecha de Alemania: **01 agosto 2027** (cambio del servidor del 2 dic 2026).
- **Buscador y filtros:** la búsqueda de texto y los filtros por chips funcionan sobre los datos locales (`data/viajes.json`). La búsqueda personalizada que en vivo consulta `/search_api.php` (API de MegaTravel en vivo) aquí busca dentro de los 21 viajes del snapshot y lo dice así en el mensaje de estado ("Búsqueda en catálogo local").
- **Detalle de viaje (`viaje.html`):** replica la mecánica de `viaje.php` + `jade.php` del servidor: abre el itinerario de MegaTravel dentro de un marco (`iframe`), con el título del viaje, botón Cotizar por WhatsApp y enlace directo a MegaTravel. Los botones Detalles de las tarjetas enlazan a `viaje.html?destId=...&label=...&url_iframe=...`, igual que en vivo.
- El slider de videos se retiró por solicitud; queda el carrusel de paquetes Europa 2027.
- **Catálogos oficiales:** la parrilla de 14 destinos enlaza a las herramientas de MegaTravel (megatravel.com.mx), igual que en vivo. Las 21 portadas, el logo y la foto de portada están guardados en `assets/locales/` para evitar imágenes rotas por dependencias externas.
- **Comentarios del sitio:** al final de la página hay un acceso al Help Center de Routicket para enviar comentarios de Agencia Jade; requiere iniciar sesión en Routicket.
- **WhatsApp flotante** y pie de página con teléfono 998 618 0380 y correo agenciadeviajesjade@gmail.com.

## Datos

- `data/viajes.json`: 21 viajes completos, 3 paquetes Europa 2027, 14 destinos, configuración del negocio y los 44 enlaces del inventario anterior (27 nov 2026). Nada inventado: todo viene del servidor o de la API de MegaTravel.
- **Para actualizar el catálogo** hay que regenerar `data/viajes.json` con la API de MegaTravel (o con el snapshot de la BD) y volver a desplegar. El catálogo no se actualiza solo: es un snapshot del 2 dic 2026.

## Limitaciones (lo que de plano no se puede replicar en estático)

- **Tienda (`tienda.php`):** no se replica. En el servidor usa la plantilla compartida `venta-de-viajes` de Routicket (`vhost/render_site.php`), que no está en este repo y necesita PHP/MySQL. Además la tienda **no está enlazada desde la página principal** (no aparece ni en `index.php` ni en el render del 27 nov), así que su ausencia no cambia la navegación del sitio.
- **Búsqueda personalizada en vivo:** la búsqueda de texto en vivo consulta la API de MegaTravel en el momento (cualquier circuito, no solo los 21 de ofertas). En estático busca solo dentro de los 21 viajes del snapshot y lo indica en pantalla. Si se quiere búsqueda completa, habría que poner una función serverless que llame a la API de MegaTravel (fuera del alcance de este paquete).
- **Sincronización del catálogo:** en el servidor el snapshot se guarda en la BD (`social.jade_iframe_snapshots`) con `sync_travels.php`. En Vercel no hay BD: el snapshot es un archivo y se actualiza a mano.
- **Detalle de viaje (`jade.php`):** el marco exacto de `jade.php` no está en el respaldo del servidor (vive fuera de `negocios/jade/`), así que `viaje.html` es una réplica fiel de su mecánica (mismo iframe + mismos parámetros), no una copia literal del archivo.

## Archivos

| Archivo | Qué es |
|---|---|
| `index.html` | Página principal (generada desde el render del 27 nov 2026 + CSS y JS del `index.php` del servidor del 2 dic 2026). |
| `viaje.html` | Detalle de viaje (marco de MegaTravel). |
| `data/viajes.json` | Snapshot del catálogo (21 viajes) + paquetes + destinos + config. |
| `assets/paquetes-europa-2027/` | Fotos y PDFs locales de Europa 2027. |
| `assets/locales/` | Logo, portada y 21 imágenes locales del catálogo. |
| `favicon.png`, `icon-192.png`, `icon-512.png`, `apple-touch-icon*.png` | Iconos del sitio. |
| `rtk-site.json`, `rtk-site.webmanifest` | Configuración y manifiesto PWA. |
| `vercel.json` | Config mínima (cleanUrls). |
