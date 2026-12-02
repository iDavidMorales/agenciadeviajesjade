<?php
declare(strict_types=1);

if (isset($_GET['url_iframe']) || isset($_GET['destId'])) {
    require __DIR__ . '/../jade.php';
    exit;
}

header('Content-Type: text/html; charset=UTF-8');

const JADE_PHONE = '998 618 0380';
const JADE_PHONE_WA = '529986180380';
const JADE_EMAIL = 'agenciadeviajesjade@gmail.com';

$jadePackages2027 = [
    [
        'title' => 'Europa Especial',
        'duration' => '17 días',
        'badges' => ['Salida especial', 'Salida grupal · 16 octubre 2027'],
        'image' => 'assets/paquetes-europa-2027/europa-madrid.jpg',
        'pdf' => 'assets/paquetes-europa-2027/europa-divina-17-dias.pdf',
        'alt' => 'Madrid, paquete Europa Divina 2027',
    ],
    [
        'title' => 'Gran Tour de Europa con Harry Potter',
        'duration' => '19 días',
        'image' => 'assets/paquetes-europa-2027/gran-tour-harry-potter.jpg',
        'pdf' => 'assets/paquetes-europa-2027/gran-tour-europa-harry-potter-19-dias.pdf',
        'alt' => 'Gran Tour de Europa con Harry Potter 2027',
    ],
    [
        'title' => 'Alemania',
        'duration' => '11 días',
        'badges' => ['Salida especial', 'Salida grupal · 01 agosto 2027'],
        'image' => 'assets/paquetes-europa-2027/alemania-munich.jpg',
        'pdf' => 'assets/paquetes-europa-2027/alemania-11-dias.pdf',
        'alt' => 'Múnich, paquete Alemania 2027',
    ],
];

// Logo editable desde el panel (rtk-site.json -> settings.logo), con respaldo.
const JADE_CONFIG_FILE = __DIR__ . '/rtk-site.json';
$jadeCfgLogo = '';
$jadeVideoSlider = [
    ['url' => 'https://i.imgur.com/CUWsH1t.mp4', 'post' => 'https://routicket.com/status.html?id_status=320042', 'title' => 'Inspiracion para tu proximo viaje'],
    ['url' => 'https://i.imgur.com/r0EuSrk.mp4', 'post' => 'https://routicket.com/status.html?id_status=320041', 'title' => 'Descubre nuevas experiencias'],
];
if (is_file(JADE_CONFIG_FILE)) {
    $jc = json_decode((string)@file_get_contents(JADE_CONFIG_FILE), true);
    if (is_array($jc)) {
        $jadeCfgLogo = trim((string)($jc['settings']['logo'] ?? ''));
        $configuredVideos = $jc['settings']['video_slider'] ?? [];
        if (is_array($configuredVideos)) {
            $jadeVideoSlider = [];
            foreach ($configuredVideos as $video) {
                if (!is_array($video)) continue;
                $url = trim((string)($video['url'] ?? ''));
                if ($url === '' || !preg_match('~^https?://~i', $url)) continue;
                $jadeVideoSlider[] = [
                    'url' => $url,
                    'post' => trim((string)($video['post'] ?? '')),
                    'title' => trim((string)($video['title'] ?? 'Video destacado de Jade')),
                ];
            }
        }
    }
}
if ($jadeCfgLogo === '') {
    $jadeCfgLogo = 'https://i.imgur.com/4AScgSD.png';
}
define('JADE_LOGO', $jadeCfgLogo);

const JADE_MT_STYLE = [
    'txtColor' => '2b3e36',
    'aColor' => '6b7a48',
    'ahColor' => '8b9c62',
    'thBG' => '2b3e36',
    'thTxColor' => 'ffffff',
    'ff' => '9',
];

const JADE_OFFER_STYLE = [
    'txtColor' => '2b3e36',
    'lblTPaq' => '2b3e36',
    'lblTRange' => '6b7a48',
    'lblNumRange' => '8b9c62',
    'itemBack' => 'ffffff',
    'ItemHov' => 'eef2e6',
    'txtColorHov' => '2b3e36',
    'aColor' => '6b7a48',
    'ahColor' => '8b9c62',
    'thBG' => '2b3e36',
    'thTxColor' => 'ffffff',
    'ff' => '9',
];

const JADE_DESTINATIONS = [
    ['name' => 'Mejores ofertas', 'icon' => 'fa-star', 'url' => 'https://www.megatravel.com.mx/tools/ofertas-viaje.php', 'style' => 'offer'],
    ['name' => 'Promociones vigentes', 'icon' => 'fa-tags', 'url' => 'https://www.megatravel.com.mx/tools/vi.php'],
    ['name' => 'Europa', 'icon' => 'fa-landmark', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 1],
    ['name' => 'Medio Oriente', 'icon' => 'fa-mosque', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 2],
    ['name' => 'Canada', 'icon' => 'fa-tree', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 3],
    ['name' => 'Asia', 'icon' => 'fa-torii-gate', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 4],
    ['name' => 'Africa', 'icon' => 'fa-earth-africa', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 5],
    ['name' => 'Pacifico', 'icon' => 'fa-water', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 6],
    ['name' => 'Sudamerica', 'icon' => 'fa-mountain-sun', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 7],
    ['name' => 'Estados Unidos', 'icon' => 'fa-city', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 8],
    ['name' => 'Centroamerica', 'icon' => 'fa-leaf', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 9],
    ['name' => 'Cuba y Caribe', 'icon' => 'fa-umbrella-beach', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 10],
    ['name' => 'Nacionales', 'icon' => 'fa-location-dot', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 11],
    ['name' => 'Eventos especiales', 'icon' => 'fa-champagne-glasses', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 12],
    ['name' => 'Cruceros', 'icon' => 'fa-ship', 'url' => 'https://www.megatravel.com.mx/tools/vi.php', 'dest' => 13],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function jade_megatravel_url(array $destination): string
{
    $params = ($destination['style'] ?? '') === 'offer' ? JADE_OFFER_STYLE : JADE_MT_STYLE;
    if (isset($destination['dest'])) {
        $params = ['Dest' => (string)$destination['dest']] + $params;
    }
    return (string)$destination['url'] . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
}

function jade_circuit_url(string $viajeId): string
{
    $viajeId = preg_replace('/\D+/', '', $viajeId);
    if ($viajeId === '') {
        return 'https://www.megatravel.com.mx/';
    }
    $params = [
        'domi' => '',
        'domiviaja' => '',
        'viaje' => $viajeId,
        'txtColor' => JADE_MT_STYLE['txtColor'],
        'thBG' => JADE_MT_STYLE['thBG'],
        'thTxColor' => JADE_MT_STYLE['thTxColor'],
        'ff' => JADE_MT_STYLE['ff'],
    ];
    return 'https://www.megatravel.com.mx/tools/circuito.php?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
}

function jade_circuit_api_url(string $viajeId): string
{
    $viajeId = preg_replace('/\D+/', '', $viajeId);
    if ($viajeId === '') {
        return '';
    }
    return 'https://www.megatravel.com.mx/api/circuito?' . http_build_query(['viaje' => $viajeId], '', '&', PHP_QUERY_RFC3986);
}

function jade_fallback_image(string $text): string
{
    $text = strtolower($text);
    $map = [
        'japon' => 'https://images.unsplash.com/photo-1528164344705-47542687000d?auto=format&fit=crop&w=900&q=80',
        'tokio' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?auto=format&fit=crop&w=900&q=80',
        'europa' => 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=900&q=80',
        'paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=900&q=80',
        'italia' => 'https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?auto=format&fit=crop&w=900&q=80',
        'playa' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
        'caribe' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=900&q=80',
        'crucero' => 'https://images.unsplash.com/photo-1548574505-5e239809ee19?auto=format&fit=crop&w=900&q=80',
        'asia' => 'https://images.unsplash.com/photo-1508009603885-50cf7c579365?auto=format&fit=crop&w=900&q=80',
        'africa' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=900&q=80',
        'canada' => 'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?auto=format&fit=crop&w=900&q=80',
        'mexico' => 'https://images.unsplash.com/photo-1518638150340-f706e86654de?auto=format&fit=crop&w=900&q=80',
    ];
    foreach ($map as $needle => $url) {
        if (str_contains($text, $needle)) {
            return $url;
        }
    }
    return 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=900&q=80';
}

function fallback_travels(): array
{
    return [
        ['mt' => '16100', 'slug' => 'estrellas-de-europa', 'name' => 'Estrellas de Europa.', 'days' => 22, 'price_from' => 2699, 'currency' => 'USD', 'cities' => ['Madrid', 'Burdeos', 'Blois', 'Paris', 'Londres', 'Brujas', 'Bruselas', 'Frankfurt', 'Heidelberg', 'Munich', 'Innsbruck', 'Venecia', 'Roma', 'Florencia', 'Pisa', 'Niza', 'Barcelona', 'Zaragoza'], 'countries' => ['Espana', 'Francia', 'Inglaterra', 'Belgica', 'Alemania', 'Austria', 'Italia']],
        ['mt' => '30232', 'slug' => 'tailandia-naturaleza-cultura-y-playa', 'name' => 'Tailandia: Naturaleza, Cultura Y Playa.', 'days' => 17, 'price_from' => 1599, 'currency' => 'USD', 'cities' => ['Dubai', 'Bangkok', 'Ayutthaya', 'Lopburi', 'Phitsanuloke', 'Sukhothai', 'Chiang Rai', 'Chiang Mai', 'Phuket'], 'countries' => ['Emiratos Arabes Unidos', 'Tailandia']],
        ['mt' => '16117', 'slug' => 'viviendo-europa-by-exa', 'name' => 'Viviendo Europa By Exa.', 'days' => 17, 'price_from' => 1899, 'currency' => 'USD', 'cities' => ['Madrid', 'Burgos', 'Burdeos', 'Blois', 'Paris', 'Zurich', 'Venecia', 'Roma', 'Florencia', 'Pisa', 'Niza', 'Barcelona', 'Zaragoza'], 'countries' => ['Espana', 'Francia', 'Suiza', 'Italia']],
        ['mt' => '16107', 'slug' => 'estrellas-de-europa-smart', 'name' => 'Estrellas de Europa Smart.', 'days' => 22, 'price_from' => 2399, 'currency' => 'USD', 'cities' => ['Madrid', 'Burdeos', 'Blois', 'Paris', 'Londres', 'Brujas', 'Bruselas', 'Frankfurt', 'Heidelberg', 'Munich', 'Innsbruck', 'Venecia', 'Roma', 'Florencia', 'Pisa', 'Niza', 'Barcelona', 'Zaragoza'], 'countries' => ['Espana', 'Francia', 'Inglaterra', 'Belgica', 'Alemania', 'Austria', 'Italia']],
        ['mt' => '16106', 'slug' => 'europa-magnifica', 'name' => 'Europa Magnifica.', 'days' => 14, 'price_from' => 1999, 'currency' => 'USD', 'cities' => ['Madrid', 'Burgos', 'Burdeos', 'Blois', 'Paris', 'Londres', 'Brujas', 'Bruselas', 'Frankfurt', 'Munich'], 'countries' => ['Espana', 'Francia', 'Inglaterra', 'Belgica', 'Alemania']],
        ['mt' => '16020', 'slug' => 'capitales-con-glamour-by-exa', 'name' => 'Capitales con Glamour by Exa.', 'days' => 10, 'price_from' => 1399, 'currency' => 'USD', 'cities' => ['Madrid', 'Burdeos', 'Paris', 'Londres'], 'countries' => ['Espana', 'Francia', 'Inglaterra']],
        ['mt' => '16019', 'slug' => 'gran-tour-de-europa-by-exa', 'name' => 'Gran Tour de Europa by Exa.', 'days' => 19, 'price_from' => 1999, 'currency' => 'USD', 'cities' => ['Londres', 'Paris', 'Luxemburgo', 'Frankfurt', 'Heidelberg', 'Zurich', 'Innsbruck', 'Padua', 'Venecia', 'Roma', 'Florencia', 'Pisa', 'Niza', 'Barcelona', 'Zaragoza', 'Madrid'], 'countries' => ['Inglaterra', 'Francia', 'Luxemburgo', 'Alemania', 'Suiza', 'Austria', 'Italia', 'Espana']],
        ['mt' => '30213', 'slug' => 'asia-radiante-corea-y-japon', 'name' => 'Asia Radiante, Corea y Japon.', 'days' => 17, 'price_from' => 2799, 'currency' => 'USD', 'cities' => ['Seul', 'Gyeongju', 'Busan', 'Fukuoka', 'Hiroshima', 'Osaka', 'Nagoya', 'Tokio'], 'countries' => ['Corea del Sur', 'Japon']],
        ['mt' => '30023', 'slug' => 'mega-china', 'name' => 'Mega China.', 'days' => 10, 'price_from' => 1599, 'currency' => 'USD', 'cities' => ['Beijing', "Xi'an", 'Shanghai'], 'countries' => ['China']],
        ['mt' => '30208', 'slug' => 'japon-el-camino-del-samurai', 'name' => 'Japon, El Camino del Samurai.', 'days' => 12, 'price_from' => 1999, 'currency' => 'USD', 'cities' => ['Tokio', 'Hiroshima', 'Osaka', 'Kioto'], 'countries' => ['Japon']],
        ['mt' => '30269', 'slug' => 'japon-imperial-y-magico-invierno-en-sapporo', 'name' => 'Japon Imperial Y Magico Invierno en Sapporo.', 'days' => 12, 'price_from' => 1999, 'currency' => 'USD', 'cities' => ['Tokio', 'Kioto', 'Osaka', 'Sapporo'], 'countries' => ['Japon']],
        ['mt' => '12560', 'slug' => 'invierno-dorado-en-el-mediterraneo-e-italia', 'name' => 'Invierno Dorado en el Mediterraneo e Italia.', 'days' => 16, 'price_from' => 1699, 'currency' => 'USD', 'cities' => ['Roma', 'Bari', 'Atenas', 'Izmir', 'Estambul', 'Corfu', 'Santorini', 'Mykonos'], 'countries' => ['Italia', 'Grecia', 'Turquia']],
        ['mt' => '12457', 'slug' => 'corazon-de-italia-y-turquia-15', 'name' => 'Corazon de Italia y Turquia 15.', 'days' => 15, 'price_from' => 1199, 'currency' => 'USD', 'cities' => ['Roma', 'San Gimignano', 'Florencia', 'Venecia', 'Verona', 'Milan', 'Estambul'], 'countries' => ['Italia', 'Turquia']],
        ['mt' => '12498', 'slug' => 'espana-portugal-y-marruecos-inicio-desde-barcelona', 'name' => 'Espana, Portugal y Marruecos Inicio desde Barcelona.', 'days' => 17, 'price_from' => 1499, 'currency' => 'USD', 'cities' => ['Barcelona', 'Zaragoza', 'Madrid', 'Fatima', 'Lisboa', 'Caceres', 'Sevilla', 'Marrakech', 'Fez'], 'countries' => ['Espana', 'Portugal', 'Marruecos']],
        ['mt' => '12552', 'slug' => 'encantos-del-adriatico-italia-y-los-balcanes', 'name' => 'Encantos del Adriatico, Italia y Los Balcanes.', 'days' => 17, 'price_from' => 1599, 'currency' => 'USD', 'cities' => ['Roma', 'Florencia', 'Venecia', 'Ljubljana', 'Zagreb', 'Belgrado', 'Sarajevo', 'Dubrovnik'], 'countries' => ['Italia', 'Eslovenia', 'Croacia', 'Serbia', 'Bosnia']],
        ['mt' => '12459', 'slug' => 'escandinavia-un-sueno-vikingo', 'name' => 'Escandinavia, un Sueno Vikingo.', 'days' => 11, 'price_from' => 1799, 'currency' => 'USD', 'cities' => ['Estocolmo', 'Lillehammer', 'Flam', 'Voss', 'Eidfjord', 'Oslo', 'Copenhague'], 'countries' => ['Suecia', 'Noruega', 'Dinamarca']],
        ['mt' => '12540', 'slug' => 'misterios-de-marruecos-y-el-gran-sahara', 'name' => 'Misterios de Marruecos y el Gran Sahara.', 'days' => 10, 'price_from' => 899, 'currency' => 'USD', 'cities' => ['Tanger', 'Chefchaouen', 'Fez', 'Ifrane', 'Merzouga', 'Gargantas del Todra', 'Marrakech', 'Casablanca'], 'countries' => ['Marruecos']],
        ['mt' => '12494', 'slug' => 'mega-balcanes', 'name' => 'Mega Balcanes.', 'days' => 15, 'price_from' => 999, 'currency' => 'USD', 'cities' => ['Sofia', 'Monasterio de Rila', 'Tesalonica', 'Skopje', 'Ohrid', 'Tirana', 'Budva', 'Dubrovnik'], 'countries' => ['Bulgaria', 'Grecia', 'Macedonia', 'Albania', 'Montenegro', 'Croacia']],
        ['mt' => '12472', 'slug' => 'sinfonia-en-el-centro-de-europa', 'name' => 'Sinfonia en El Centro de Europa.', 'days' => 10, 'price_from' => 999, 'currency' => 'USD', 'cities' => ['Varsovia', 'Wroclaw', 'Berlin', 'Praga', 'Cracovia'], 'countries' => ['Polonia', 'Alemania', 'Republica Checa']],
        ['mt' => '12401', 'slug' => 'mega-bretana-e-irlanda-invierno', 'name' => 'Mega Bretana e Irlanda Invierno.', 'days' => 11, 'price_from' => 1399, 'currency' => 'USD', 'cities' => ['Londres', 'Cambridge', 'York', 'Durham', 'Alnwick', 'Edimburgo', 'Glasgow', 'Dublin'], 'countries' => ['Inglaterra', 'Escocia', 'Irlanda']],
        ['mt' => '12556', 'slug' => 'tesoros-de-escandinavia', 'name' => 'Tesoros de Escandinavia.', 'days' => 12, 'price_from' => 1799, 'currency' => 'USD', 'cities' => ['Copenhague', 'Gotemburgo', 'Oslo', 'Eidfjord', 'Voss', 'Flam', 'Bergen', 'Estocolmo'], 'countries' => ['Dinamarca', 'Suecia', 'Noruega']],
        ['mt' => '16300', 'slug' => 'europa-clasica', 'name' => 'Europa Clasica.', 'days' => 17, 'price_from' => 1999, 'currency' => 'USD', 'cities' => ['Madrid', 'Burgos', 'Burdeos', 'Blois', 'Paris', 'Zurich', 'Venecia', 'Roma', 'Florencia', 'Pisa', 'Niza', 'Barcelona', 'Zaragoza'], 'countries' => ['Espana', 'Francia', 'Suiza', 'Italia']],
        ['mt' => '30197', 'slug' => 'japon-al-completo', 'name' => 'Japon al Completo.', 'days' => 12, 'price_from' => 2599, 'currency' => 'USD', 'cities' => ['Tokio', 'Kioto', 'Osaka', 'Hakone'], 'countries' => ['Japon']],
        ['mt' => '30237', 'slug' => 'herencia-asiatica-china-y-tailandia', 'name' => 'Herencia Asiatica: China y Tailandia.', 'days' => 17, 'price_from' => 2299, 'currency' => 'USD', 'cities' => ['Beijing', "Xi'an", 'Bangkok', 'Ayutthaya', 'Lopburi', 'Phitsanuloke', 'Chiang Rai', 'Chiang Mai'], 'countries' => ['China', 'Tailandia']],
    ];
}

function normalize_travel(array $travel): array
{
    $media = is_array($travel['multimedia'] ?? null) ? $travel['multimedia'] : [];
    $image = (string)($travel['img'] ?? $travel['image'] ?? $travel['imageUrl'] ?? $travel['cover'] ?? $travel['coverUrl'] ?? '');
    foreach ($media as $item) {
        if ($image === '' && is_array($item) && !empty($item['url'])) {
            $image = (string)$item['url'];
        }
    }

    $mt = preg_replace('/\D+/', '', (string)($travel['mt'] ?? $travel['id'] ?? ''));
    $slug = trim((string)($travel['slug'] ?? ''));
    $webUrl = trim((string)($travel['url'] ?? ''));
    if ($webUrl === '' && $slug !== '' && $mt !== '') {
        $webUrl = 'https://www.megatravel.com.mx/viaje/' . rawurlencode($slug) . '-' . $mt . '.html';
    }
    $url = $mt !== '' ? jade_circuit_url($mt) : $webUrl;

    return [
        'mt' => $mt,
        'slug' => $slug,
        'name' => trim((string)($travel['name'] ?? $travel['title'] ?? 'Viaje Jade')),
        'days' => (int)($travel['days'] ?? $travel['dias_num'] ?? 0),
        'price_from' => (float)($travel['price_from'] ?? $travel['precio'] ?? $travel['precio_num'] ?? 0),
        'taxes' => isset($travel['taxes']) ? (float)$travel['taxes'] : null,
        'currency' => trim((string)($travel['currency'] ?? 'USD')),
        'cities' => array_values(array_filter(array_map('strval', (array)($travel['cities'] ?? [])))),
        'countries' => array_values(array_filter(array_map('strval', (array)($travel['countries'] ?? $travel['countries_list'] ?? [])))),
        'image' => $image !== '' ? $image : jade_fallback_image(trim((string)($travel['name'] ?? $travel['title'] ?? '')) . ' ' . implode(' ', (array)($travel['cities'] ?? [])) . ' ' . implode(' ', (array)($travel['countries'] ?? $travel['countries_list'] ?? []))),
        'url' => $url,
        'web_url' => $webUrl,
        'api_url' => $mt !== '' ? jade_circuit_api_url($mt) : '',
    ];
}

function load_snapshot_travels(): array
{
    $liveTravels = load_megatravel_offer_travels();
    if ($liveTravels) {
        return $liveTravels;
    }

    if (!class_exists('mysqli')) {
        return fallback_travels();
    }
    try {
        require_once __DIR__ . '/../_config/db.php';
        $dbConfig = rtk_negocios_db('social');
        $db = @new mysqli($dbConfig['host'], $dbConfig['user'], $dbConfig['pass'], $dbConfig['name']);
        if ($db->connect_error) {
            return fallback_travels();
        }
        $db->set_charset('utf8mb4');
        $sql = "SELECT payload_json
                FROM jade_iframe_snapshots
                WHERE api_kind='travels' OR api_label='Ofertas'
                ORDER BY updated_at DESC, id DESC
                LIMIT 1";
        $result = $db->query($sql);
        $row = $result ? $result->fetch_assoc() : null;
        $db->close();
        $payload = json_decode((string)($row['payload_json'] ?? ''), true);
        $travels = is_array($payload) ? ($payload['payload']['travels'] ?? []) : [];
        if (!is_array($travels) || !$travels) {
            return fallback_travels();
        }
        return $travels;
    } catch (Throwable $e) {
        return fallback_travels();
    }
}

function load_megatravel_offer_travels(): array
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 7,
            'ignore_errors' => true,
            'header' => "User-Agent: AgenciaJade/1.0\r\nAccept: application/json,text/plain,*/*\r\n",
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);
    $body = @file_get_contents('https://www.megatravel.com.mx/api/travels?Dest=ofertas', false, $context);
    if (!is_string($body) || trim($body) === '') {
        return [];
    }
    $payload = json_decode($body, true);
    $travels = is_array($payload) ? ($payload['travels'] ?? []) : [];
    return is_array($travels) ? $travels : [];
}

$rawTravels = load_snapshot_travels();
$unique = [];
$travels = [];
foreach ($rawTravels as $travel) {
    if (!is_array($travel)) continue;
    $item = normalize_travel($travel);
    $key = $item['mt'] !== '' ? $item['mt'] : strtolower($item['name']);
    if ($key === '' || isset($unique[$key])) continue;
    $unique[$key] = true;
    $travels[] = $item;
}
if (!$travels) {
    $travels = array_map('normalize_travel', fallback_travels());
}

$featured = $travels[0];
$sliderTravels = array_slice(array_values(array_filter($travels, static fn(array $travel): bool => $travel['image'] !== '')), 0, 8);
if (!$sliderTravels) {
    $sliderTravels = array_slice($travels, 0, 8);
}
$minPrice = min(array_map(static fn(array $t): float => $t['price_from'] > 0 ? $t['price_from'] : 999999, $travels));
$maxDays = max(array_map(static fn(array $t): int => $t['days'], $travels));
$updatedAt = date('d/m/Y');
?>
<!doctype html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="/vhost/api/favicon.php?slug=jade">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- RTK iOS Install Icon -->
  <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon-180x180.png">
  <link rel="apple-touch-icon-precomposed" href="apple-touch-icon-precomposed.png">
  <link rel="apple-touch-icon" href="apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="192x192" href="favicon.png">
  <link rel="manifest" href="rtk-site.webmanifest">
  <title>Agencia de viajes Jade | Powered by Routicket</title>
  <meta name="description" content="Agencia de viajes Jade: circuitos, vuelos, paquetes nacionales e internacionales, viajes de graduacion, luna de miel y renta de autos.">
  <meta property="og:title" content="Agencia de viajes Jade">
  <meta property="og:description" content="Viajes a tu medida con JADE y Routicket. Cotiza circuitos internacionales, paquetes y servicios de viaje.">
  <meta property="og:image" content="<?= e(JADE_LOGO) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://agenciadeviajesjade.com/">
  <link rel="preconnect" href="https://cdnjs.cloudflare.com">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    :root{--primary:#2b3e36;--secondary:#6b7a48;--fresh:#8b9c62;--dark:#1f2f29;--light:#ffffff;--accent:#8b9c62;--sand:#f7f8f2;--foam:#eef2e6;--ink:#2b3e36;--muted:#4b5853;--line:#d8dfcf;--soft:#ffffff;--jade:#2b3e36}
    *{box-sizing:border-box}
    html{scroll-behavior:smooth}
    body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;color:var(--ink);background:linear-gradient(180deg,#fff 0%,var(--sand) 58%,#fff 100%)}
    body.preloading{overflow:hidden}
    a{color:inherit}
    .preloader{position:fixed;inset:0;z-index:1000;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:24px;padding:24px;text-align:center;background:radial-gradient(720px 520px at 18% 8%,rgba(139,156,98,.26),transparent 62%),linear-gradient(145deg,#17251f,#2b3e36 54%,#6b7a48);color:#fff;transition:opacity .45s ease,visibility .45s ease;overflow:hidden}
    .preloader:after{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 0 44%,rgba(255,255,255,.09) 50%,transparent 56%);transform:translateX(-120%);animation:preloadSheen 3.8s ease-in-out infinite;pointer-events:none}
    .preloader.is-hidden{opacity:0;visibility:hidden;pointer-events:none}
    .preloader>*{position:relative;z-index:1}
    .preloader-mark{width:92px;height:92px;border-radius:50%;background:#fff;display:grid;place-items:center;box-shadow:0 16px 40px rgba(0,0,0,.28);padding:10px;border:2px solid rgba(255,255,255,.5);animation:preloadFloat 2.6s ease-in-out infinite}
    .preloader-mark img{width:100%;height:100%;object-fit:contain}
    .preloader-text{display:grid;gap:6px;max-width:88vw}
    .preloader-kicker{margin:0;color:#e9f2d8;font-size:12px;font-weight:900;letter-spacing:.32em;text-transform:uppercase}
    .preloader-text strong{font-size:clamp(1.7rem,6vw,2.4rem);line-height:1.05;font-weight:950;letter-spacing:-.01em}
    .preloader-text span{color:rgba(255,255,255,.8);font-size:13px;line-height:1.45;font-weight:600;text-wrap:balance}
    .preloader-bar{width:min(16rem,64vw);height:6px;border-radius:999px;background:rgba(255,255,255,.22);overflow:hidden;box-shadow:inset 0 0 0 1px rgba(255,255,255,.18)}
    .preloader-bar i{display:block;width:100%;height:100%;border-radius:999px;background:linear-gradient(90deg,#d9e9a7,#fff);background-size:220% 100%;animation:preloadSlide 1.35s ease-in-out infinite}
    .preloader-hint{margin:0;color:rgba(255,255,255,.72);font-size:12px;letter-spacing:.04em}
    .preloader-skip{position:relative;z-index:2;border:1px solid rgba(255,255,255,.58);border-radius:999px;padding:11px 18px;background:rgba(255,255,255,.12);color:#fff;font:inherit;font-size:14px;font-weight:800;cursor:pointer;transition:background .2s ease,transform .2s ease}
    .preloader-skip:hover{background:rgba(255,255,255,.24);transform:translateY(-1px)}
    .preloader-skip:focus-visible{outline:3px solid #fff;outline-offset:3px}
    @keyframes preloadSlide{0%{background-position:0% 0}100%{background-position:100% 0}}
    @keyframes preloadFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
    @keyframes preloadSheen{0%,46%{transform:translateX(-120%)}100%{transform:translateX(120%)}}
    @media(max-width:620px){.preloader{padding:20px;gap:22px}.preloader-mark{width:84px;height:84px;padding:8px}.preloader-kicker{font-size:11px;letter-spacing:.24em}.preloader-bar{width:min(14rem,64vw)}}
    .topbar{position:sticky;top:0;z-index:20;background:rgba(255,255,255,.94);border-bottom:1px solid var(--line);backdrop-filter:blur(14px)}
    .topbar-inner{max-width:1180px;margin:0 auto;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;gap:14px}
    .brand{display:flex;align-items:center;gap:10px;min-width:0;text-decoration:none}
    .mark{width:52px;height:52px;border-radius:12px;background:#fff;display:grid;place-items:center;padding:6px;border:1px solid rgba(107,122,72,.22);box-shadow:0 8px 18px rgba(43,62,54,.08)}
    .mark img{width:100%;height:100%;object-fit:contain}
    .brand strong{display:block;font-size:15px;line-height:1.1}.brand span{display:block;color:var(--muted);font-size:12px;margin-top:2px}
    .nav-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap;justify-content:flex-end}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;border-radius:10px;border:1px solid transparent;padding:10px 14px;font-weight:800;text-decoration:none;cursor:pointer;white-space:nowrap}
    .btn-primary{background:var(--primary);color:#fff}.btn-dark{background:var(--dark);color:#fff}.btn-soft{background:#fff;border-color:var(--line);color:var(--ink)}.btn-wa{background:var(--secondary);color:#fff}.btn-mail{background:var(--fresh);color:#fff}
    .hero{min-height:calc(100vh - 68px);display:grid;align-items:center;background:linear-gradient(120deg,rgba(43,62,54,.20),rgba(139,156,98,.18)),url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1800&q=82') center/cover;padding:42px 18px 28px;position:relative}
    .hero:before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(255,255,255,.96),rgba(255,255,255,.82) 46%,rgba(255,255,255,.34))}
    .hero-inner{position:relative;max-width:1180px;margin:0 auto;width:100%;display:grid;grid-template-columns:minmax(0,1fr) 360px;gap:26px;align-items:end}
    .eyebrow{display:inline-flex;align-items:center;gap:8px;padding:8px 10px;border-radius:999px;background:rgba(107,122,72,.12);color:var(--jade);font-size:12px;font-weight:900;text-transform:uppercase}
    h1{font-size:clamp(2.4rem,7vw,5.5rem);line-height:.92;margin:14px 0 14px;letter-spacing:0;font-weight:950;max-width:850px}
    .hero-copy{font-size:clamp(1rem,2.2vw,1.3rem);line-height:1.55;max-width:680px;color:#334246;margin:0 0 20px}
    .hero-actions{display:flex;gap:10px;flex-wrap:wrap}
    .quick-card{background:rgba(255,255,255,.94);border:1px solid rgba(107,122,72,.28);border-radius:8px;padding:18px;display:grid;gap:12px;box-shadow:0 18px 44px rgba(43,62,54,.14)}
    .quick-card h2{font-size:20px;margin:0}.quick-card p{margin:0;color:var(--muted);line-height:1.45}
    .metrics{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
    .metric{background:#fff;border:1px solid var(--line);border-radius:8px;padding:12px}.metric strong{display:block;font-size:18px;color:var(--primary)}.metric span{display:block;font-size:11px;color:var(--muted);margin-top:3px}
    .section{padding:34px 18px}.wrap{max-width:1180px;margin:0 auto}.section-head{display:flex;justify-content:space-between;gap:16px;align-items:end;margin-bottom:18px}.section-head h2{font-size:clamp(1.8rem,4vw,3rem);line-height:1;margin:0}.section-head p{margin:8px 0 0;color:var(--muted);max-width:620px;line-height:1.55}
    .travel-slider-section{padding-top:24px;background:#fff}
    .jade-video-section{padding:28px 0 8px;background:var(--sand)}
    .jade-video-slider{display:grid;grid-auto-flow:column;grid-auto-columns:100%;gap:0;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;padding:2px 0 16px;scrollbar-width:thin}
    .jade-video-section .slider-shell{position:relative}
    .jade-video-section .slider-controls{position:absolute;z-index:3;left:8px;right:8px;top:50%;transform:translateY(-50%);display:flex;justify-content:space-between;pointer-events:none}
    .jade-video-section .slider-controls .icon-btn{pointer-events:auto;width:42px;height:42px;border:1px solid rgba(255,255,255,.72);background:rgba(16,22,20,.72);color:#fff;box-shadow:0 8px 20px rgba(0,0,0,.24)}
    .jade-video-card{position:relative;scroll-snap-align:center;width:100%;min-height:300px;aspect-ratio:16/9;border-radius:14px;overflow:hidden;background:#101614;border:1px solid rgba(43,62,54,.22);box-shadow:0 14px 30px rgba(43,62,54,.16);display:flex;align-items:center;justify-content:center}
    .jade-video-card video{display:block;width:100%;height:100%;max-width:100%;max-height:100%;object-fit:contain;background:#101614}
    .jade-video-card:after{content:"";position:absolute;inset:auto 0 0;height:38%;pointer-events:none;background:linear-gradient(transparent,rgba(0,0,0,.72))}
    .jade-video-caption{position:absolute;z-index:1;left:16px;right:16px;bottom:14px;display:flex;align-items:end;justify-content:space-between;gap:12px;color:#fff}
    .jade-video-caption strong{font-size:16px;line-height:1.2;text-shadow:0 2px 10px rgba(0,0,0,.45)}
    .jade-video-post{flex:0 0 auto;color:var(--primary);background:#fff;border-radius:9px;padding:9px 11px;font-size:12px;font-weight:900;text-decoration:none}
    .slider-shell{position:relative}
    .slider-bar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px}
    .slider-bar h2{margin:0;font-size:clamp(1.55rem,3.2vw,2.4rem);line-height:1}
    .slider-controls{display:flex;gap:8px}
    .icon-btn{width:42px;height:42px;border-radius:10px;border:1px solid var(--line);background:#fff;color:var(--primary);display:grid;place-items:center;cursor:pointer;box-shadow:0 8px 18px rgba(43,62,54,.08)}
    .travel-slider{display:grid;grid-auto-flow:column;grid-auto-columns:minmax(280px,380px);gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;padding:2px 2px 14px;scrollbar-width:thin}
    .package-carousel{position:relative;padding:0 48px}
    .travel-slider-section .travel-slider{grid-auto-columns:100%;gap:0;padding:2px 0 8px;scroll-padding-inline:0;overscroll-behavior-x:contain;scrollbar-width:none;-webkit-overflow-scrolling:touch}
    .travel-slider-section .travel-slider::-webkit-scrollbar{display:none}
    .package-carousel .package-arrow{position:absolute;z-index:4;top:50%;transform:translateY(-50%);width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,.94);border-color:rgba(43,62,54,.18)}
    .package-carousel .package-arrow:hover{background:#fff;box-shadow:0 8px 22px rgba(43,62,54,.18)}
    .package-carousel .package-arrow:disabled{opacity:.38;cursor:default;box-shadow:none}
    .package-carousel .package-arrow.prev{left:0}.package-carousel .package-arrow.next{right:0}
    .package-dots{display:flex;align-items:center;justify-content:center;gap:7px;padding:4px 0 0}
    .package-dot{width:8px;height:8px;padding:0;border:0;border-radius:99px;background:#cbd2c5;cursor:pointer;transition:width .2s ease,background .2s ease}
    .package-dot[aria-current="true"]{width:24px;background:var(--secondary)}
    .slide-card{height:auto;max-height:620px;aspect-ratio:16/9;min-height:0;border-radius:16px;overflow:hidden;position:relative;scroll-snap-align:start;scroll-snap-stop:always;background:#e9ede5;text-decoration:none;color:white;display:flex;align-items:flex-end;box-shadow:0 16px 40px rgba(43,62,54,.13);isolation:isolate}
    .slide-card img{position:absolute;inset:0;width:100%;height:100%;object-position:center;transition:filter .3s ease}
    .slide-card img.slide-blur{z-index:0;object-fit:cover;filter:blur(18px) brightness(.72) saturate(.78);opacity:.56}
    .slide-card img.slide-main{z-index:1;object-fit:contain;background:transparent}
    .slide-card:hover img.slide-main{filter:brightness(.97)}
    .slide-card:after{content:"";position:absolute;z-index:2;inset:auto 0 0;height:88px;background:linear-gradient(transparent,rgba(18,27,22,.48));pointer-events:none}
    .slide-info{position:absolute;z-index:3;left:16px;right:16px;bottom:14px;display:flex;align-items:end;justify-content:space-between;gap:12px;pointer-events:none}
    .slide-copy{min-width:0;display:grid;gap:6px}
    .slide-info h3{margin:0;font-size:clamp(19px,2.5vw,27px);line-height:1.12;text-wrap:balance;text-shadow:0 1px 8px rgba(0,0,0,.42)}
    .slide-meta{display:flex;gap:7px;flex-wrap:wrap}.slide-pill{background:rgba(255,255,255,.88);color:var(--primary);border-radius:999px;padding:6px 9px;font-size:12px;font-weight:850;backdrop-filter:blur(8px)}
    .slide-open{flex:0 0 auto;min-height:36px;border:1px solid rgba(255,255,255,.42);border-radius:999px;background:rgba(28,41,35,.58);backdrop-filter:blur(12px);color:#fff;display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:8px 12px;font-size:13px;font-weight:800;text-align:center}
    .catalog-tools{display:grid;grid-template-columns:minmax(240px,380px) 1fr;gap:12px;align-items:start;margin-bottom:18px}
    .searchbox{position:relative}
    .searchbox i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--secondary)}
    .searchbox input{width:100%;min-height:44px;border:1px solid var(--line);border-radius:10px;background:#fff;color:var(--ink);font:inherit;font-weight:700;padding:11px 14px 11px 40px;outline:none}
    .searchbox input:focus{border-color:var(--secondary);box-shadow:0 0 0 3px rgba(107,122,72,.14)}
    .filters{display:flex;gap:8px;overflow:auto;padding-bottom:8px}.chip{border:1px solid var(--line);background:#fff;border-radius:999px;padding:10px 13px;font-weight:800;white-space:nowrap;cursor:pointer;color:var(--primary)}.chip.active{background:var(--dark);color:#fff;border-color:var(--dark)}
    .catalog-count{font-size:13px;color:var(--muted);font-weight:800;margin:-8px 0 16px}
    .catalog-empty{display:none;border:1px dashed var(--line);border-radius:8px;background:#fff;padding:22px;text-align:center;color:var(--muted);font-weight:800}
    .api-status{display:none;margin:-8px 0 14px;color:var(--muted);font-size:13px;font-weight:800}
    .api-status.active{display:block}
    .api-grid{display:none;margin-bottom:16px}
    .api-grid.active{display:grid}
    .destination-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px}
    .destination-card{min-height:82px;border:1px solid var(--line);border-radius:8px;background:#fff;text-decoration:none;padding:13px;display:grid;align-content:center;gap:8px;box-shadow:0 8px 20px rgba(43,62,54,.06);transition:transform .16s ease,border-color .16s ease,background .16s ease}
    .destination-card:hover{transform:translateY(-2px);border-color:var(--secondary);background:var(--foam)}
    .destination-card i{color:var(--secondary);font-size:20px}
    .destination-card span{font-weight:900;font-size:13px;line-height:1.2}
    .grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.card{background:#fff;border:1px solid var(--line);border-radius:8px;overflow:hidden;display:flex;flex-direction:column;min-height:100%;box-shadow:0 10px 28px rgba(43,62,54,.08)}
    .cover{aspect-ratio:16/9;background:linear-gradient(135deg,rgba(43,62,54,.14),rgba(139,156,98,.16));display:grid;place-items:center;color:var(--jade);font-size:42px;position:relative;overflow:hidden}.cover img{width:100%;height:100%;object-fit:cover}.tag{position:absolute;top:10px;left:10px;background:rgba(255,255,255,.94);border-radius:999px;padding:7px 10px;font-size:12px;font-weight:900;color:var(--primary);border:1px solid rgba(107,122,72,.24)}
    .card-body{padding:15px;display:flex;flex-direction:column;gap:10px;flex:1}.card h3{font-size:18px;line-height:1.2;margin:0}.route{color:var(--muted);font-size:13px;line-height:1.45}.meta{display:flex;gap:8px;flex-wrap:wrap}.pill{border-radius:999px;background:var(--soft);border:1px solid var(--line);padding:7px 9px;font-size:12px;font-weight:800}.price{margin-top:auto;display:flex;align-items:end;justify-content:space-between;gap:10px}.price strong{font-size:22px}.price span{color:var(--muted);font-size:12px}.card-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:10px}
    .services{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}.service{background:#fff;border:1px solid var(--line);border-radius:8px;padding:16px;display:grid;gap:10px}.service i{color:var(--secondary);font-size:22px}.service strong{font-size:15px}
    .footer{padding:26px 18px;background:var(--dark);color:white}.footer .wrap{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:center}.footer a{color:white;text-decoration:none}.small{font-size:12px;color:rgba(255,255,255,.68);margin-top:4px}
    @media(max-width:900px){.hero-inner{grid-template-columns:1fr}.quick-card{max-width:520px}.catalog-tools{grid-template-columns:1fr}.destination-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.services{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:620px){.topbar-inner{align-items:flex-start}.nav-actions .btn-soft{display:none}.hero{min-height:auto;padding-top:34px}.hero:before{background:rgba(255,255,255,.86)}.hero-actions,.card-actions{grid-template-columns:1fr;display:grid}.metrics{grid-template-columns:1fr 1fr}.travel-slider-section{padding:22px 0 26px}.travel-slider-section .slider-shell{width:100%;max-width:none}.travel-slider-section .slider-bar{padding:0 16px;align-items:flex-start;margin-bottom:12px}.travel-slider-section .slider-bar p{font-size:13px;line-height:1.4;margin:6px 0 0}.package-carousel{padding:0}.travel-slider-section .travel-slider{grid-auto-columns:100%;padding:2px 0 10px}.slide-card{width:100%;height:auto;aspect-ratio:4/3;max-height:none;border-radius:0;box-shadow:none}.slide-card img.slide-blur{filter:blur(15px) brightness(.72) saturate(.78);opacity:.5}.slide-card:after{height:92px}.package-carousel .package-arrow{width:34px;height:34px;background:rgba(255,255,255,.86);backdrop-filter:blur(8px)}.package-carousel .package-arrow.prev{left:9px}.package-carousel .package-arrow.next{right:9px}.slide-info{left:12px;right:12px;bottom:11px;gap:7px;align-items:center}.slide-open{max-width:49%;min-height:34px;padding:7px 9px;font-size:12px;line-height:1.15}.slide-copy{gap:5px}.slide-info h3{font-size:19px}.slide-pill{font-size:11px;padding:5px 8px}.section-head{display:block}.destination-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.grid,.services{grid-template-columns:1fr}.btn{width:100%}.nav-actions{min-width:122px}.nav-actions .btn-wa{width:auto}.nav-actions .btn-mail{display:none}h1{font-size:3rem}}
    @media(min-width:621px){.slider-bar p{color:var(--muted);margin:8px 0 0;line-height:1.45}.travel-slider-section{padding-top:30px;padding-bottom:30px;background:linear-gradient(180deg,#fff 0%,#f8f9f5 100%)}.quick-card{border-radius:16px}.card,.service{border-radius:14px}}
    @media(max-width:620px){.jade-video-slider{grid-auto-columns:100%}.jade-video-card{min-height:0}.jade-video-caption{align-items:center}}
  </style>

</head>
<body class="preloading">
  <div class="preloader" id="jadePreloader" role="status" aria-live="polite">
    <div class="preloader-mark"><img src="<?= e(JADE_LOGO) ?>" alt="Agencia de viajes Jade"></div>
    <div class="preloader-text">
      <p class="preloader-kicker">Cargando sitio</p>
      <strong>Preparando tu viaje</strong>
      <span>Cargando ofertas, rutas y experiencias para Playa del Carmen.</span>
    </div>
    <div class="preloader-bar" aria-hidden="true"><i></i></div>
    <p class="preloader-hint">Un momento &hellip;</p>
    <button class="preloader-skip" id="jadeSkipIntro" type="button">Omitir intro y ver el sitio</button>
  </div>

  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="/">
        <div class="mark"><img src="<?= e(JADE_LOGO) ?>" alt="Agencia de viajes Jade"></div>
        <div><strong>Agencia de viajes Jade</strong><span>Powered by Routicket.com</span></div>
      </a>
      <nav class="nav-actions" aria-label="Contacto">
        <a class="btn btn-soft" href="#catalogos">Catalogos</a>
        <a class="btn btn-soft" href="#catalogo">Ver ofertas</a>
        <a class="btn btn-wa" href="https://wa.me/<?= JADE_PHONE_WA ?>?text=Hola%20Jade%2C%20quiero%20cotizar%20un%20viaje" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i>WhatsApp</a>
        <a class="btn btn-mail" href="mailto:<?= e(JADE_EMAIL) ?>"><i class="fa-solid fa-envelope"></i>Correo</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="section travel-slider-section" aria-label="Paquetes Europa 2027">
      <div class="wrap slider-shell">
        <div class="slider-bar">
          <div>
            <h2>Europa 2027</h2>
            <p>Explora los nuevos itinerarios. Selecciona un paquete para abrir su folleto en PDF.</p>
          </div>
        </div>
        <div class="package-carousel">
          <button class="icon-btn package-arrow prev" type="button" id="sliderPrev" aria-label="Paquete anterior"><i class="fa-solid fa-chevron-left"></i></button>
          <div class="travel-slider" id="travelSlider">
          <?php foreach ($jadePackages2027 as $packageIndex => $package): ?>
            <a class="slide-card" href="<?= e($package['pdf']) ?>" target="_blank" rel="noopener" role="group" aria-roledescription="diapositiva" aria-label="Abrir PDF: <?= e($package['title']) ?>, <?= e($package['duration']) ?>">
              <img class="slide-blur" src="<?= e($package['image']) ?>" alt="" aria-hidden="true" loading="<?= $packageIndex === 0 ? 'eager' : 'lazy' ?>" decoding="async">
              <img class="slide-main" src="<?= e($package['image']) ?>" alt="<?= e($package['alt']) ?>" loading="<?= $packageIndex === 0 ? 'eager' : 'lazy' ?>" decoding="async">
              <div class="slide-info">
                <div class="slide-copy">
                  <div class="slide-meta">
                    <?php foreach (($package['badges'] ?? ['Europa 2027']) as $badge): ?>
                      <span class="slide-pill"><?= e($badge) ?></span>
                    <?php endforeach; ?>
                    <span class="slide-pill"><?= e($package['duration']) ?></span>
                  </div>
                  <h3><?= e($package['title']) ?></h3>
                </div>
                <span class="slide-open">Ver más información · Da clic aquí <i class="fa-solid fa-file-pdf"></i></span>
              </div>
            </a>
          <?php endforeach; ?>
          </div>
          <button class="icon-btn package-arrow next" type="button" id="sliderNext" aria-label="Paquete siguiente"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
        <div class="package-dots" id="packageDots" role="group" aria-label="Seleccionar paquete">
          <?php foreach ($jadePackages2027 as $index => $package): ?>
            <button class="package-dot" type="button" data-package-index="<?= (int)$index ?>" aria-label="Ver <?= e($package['title']) ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="hero">
      <div class="hero-inner">
        <div>
          <div class="eyebrow"><i class="fa-solid fa-plane-departure"></i> Itinerario oficial</div>
          <h1>Viajes a tu medida con JADE</h1>
          <p class="hero-copy">Circuitos internacionales, paquetes nacionales, vuelos, graduaciones, luna de miel y experiencias listas para cotizar con atencion directa.</p>
          <div class="hero-actions">
            <a class="btn btn-dark" href="#catalogo"><i class="fa-solid fa-compass"></i> Explorar ofertas</a>
            <a class="btn btn-primary" href="tel:+529986180380"><i class="fa-solid fa-phone"></i> <?= e(JADE_PHONE) ?></a>
          </div>
        </div>
        <aside class="quick-card">
          <h2><?= e($featured['name']) ?></h2>
          <p>Oferta destacada: <?= (int)$featured['days'] ?> dias desde $<?= number_format((float)$featured['price_from'], 0) ?> <?= e($featured['currency']) ?>.</p>
          <div class="metrics">
            <div class="metric"><strong><?= count($travels) ?></strong><span>ofertas</span></div>
            <div class="metric"><strong>$<?= number_format($minPrice, 0) ?></strong><span>desde</span></div>
            <div class="metric"><strong><?= (int)$maxDays ?></strong><span>dias max.</span></div>
          </div>
          <a class="btn btn-wa" href="https://wa.me/<?= JADE_PHONE_WA ?>?text=Hola%20Jade%2C%20quiero%20informacion%20de%20<?= rawurlencode($featured['name']) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Cotizar destacado</a>
        </aside>
      </div>
    </section>

    <section class="section" id="catalogos">
      <div class="wrap">
        <div class="section-head">
          <div>
            <h2>Catalogos oficiales</h2>
            <p>Accesos directos con la paleta JADE a promociones, destinos y cruceros de MegaTravel.</p>
          </div>
        </div>
        <div class="destination-grid">
          <?php foreach (JADE_DESTINATIONS as $destination): ?>
            <a class="destination-card" href="https://agenciadeviajesjade.com/viaje.php?destId=<?= (int)($destination['dest'] ?? 13) ?>&amp;label=<?= rawurlencode($destination['name']) ?>&amp;url_iframe=<?= rawurlencode(jade_megatravel_url($destination)) ?>" target="_blank" rel="noopener">
              <i class="fa-solid <?= e($destination['icon']) ?>"></i>
              <span><?= e($destination['name']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="section" id="catalogo">
      <div class="wrap">
        <div class="section-head">
          <div>
            <h2>Ofertas</h2>
            <p>Catalogo recuperado desde el snapshot activo de JADE. Usa los filtros para encontrar rapido Europa, Asia, cruceros o viajes cortos.</p>
          </div>
          <div class="pill">Actualizado <?= e($updatedAt) ?></div>
        </div>

        <div class="catalog-tools">
          <label class="searchbox" for="catalogSearch">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input id="catalogSearch" type="search" placeholder="Buscar destino, ID, ciudad o precio..." autocomplete="off">
          </label>
          <div class="filters" role="tablist" aria-label="Filtros de catalogo">
            <button class="chip active" type="button" data-filter="all">Todos</button>
            <button class="chip" type="button" data-filter="europa">Europa</button>
            <button class="chip" type="button" data-filter="asia">Asia</button>
            <button class="chip" type="button" data-filter="japon">Japon</button>
            <button class="chip" type="button" data-filter="crucero">Cruceros</button>
            <button class="chip" type="button" data-filter="short">10-12 dias</button>
          </div>
        </div>
        <div class="catalog-count" id="catalogCount"><?= count($travels) ?> viajes disponibles</div>
        <div class="api-status" id="apiSearchStatus"></div>
        <div class="grid api-grid" id="apiSearchGrid"></div>
        <div class="catalog-empty" id="catalogEmpty">No encontramos viajes con ese filtro.</div>

        <div class="grid" id="travelGrid">
          <?php foreach ($travels as $travel): ?>
            <?php
              $haystack = strtolower($travel['name'] . ' ' . implode(' ', $travel['cities']) . ' ' . implode(' ', $travel['countries']));
              $filters = ['all'];
              foreach (['europa', 'asia', 'japon', 'crucero'] as $needle) {
                  if (str_contains($haystack, $needle)) $filters[] = $needle;
              }
              if ($travel['days'] >= 10 && $travel['days'] <= 12) $filters[] = 'short';
              $cities = implode(', ', array_slice($travel['cities'], 0, 7));
              if (count($travel['cities']) > 7) $cities .= '...';
              $detail = $travel['url'] !== '' ? $travel['url'] : 'https://www.megatravel.com.mx/';
              $detailRoute = 'https://agenciadeviajesjade.com/viaje.php?' . http_build_query([
                  'destId' => '13',
                  'label' => $travel['name'],
                  'url_iframe' => $detail,
              ], '', '&', PHP_QUERY_RFC3986);
              $quote = 'Hola Jade, quiero cotizar ' . $travel['name'] . ' ID ' . $travel['mt'];
            ?>
            <article class="card travel-card" data-filters="<?= e(implode(' ', array_unique($filters))) ?>" data-search="<?= e(strtolower($travel['mt'] . ' ' . $travel['name'] . ' ' . $cities . ' ' . implode(' ', $travel['countries']) . ' ' . $travel['days'] . ' dias ' . number_format((float)$travel['price_from'], 0, '', ''))) ?>" data-api-url="<?= e($travel['api_url']) ?>" data-web-url="<?= e($travel['web_url']) ?>">
              <div class="cover">
                <?php if ($travel['image'] !== ''): ?>
                  <img src="<?= e($travel['image']) ?>" alt="<?= e($travel['name']) ?>" loading="lazy">
                <?php else: ?>
                  <i class="fa-solid fa-earth-americas"></i>
                <?php endif; ?>
                <span class="tag">ID <?= e($travel['mt']) ?></span>
              </div>
              <div class="card-body">
                <h3><?= e($travel['name']) ?></h3>
                <div class="route"><?= e($cities !== '' ? $cities : implode(', ', $travel['countries'])) ?></div>
                <div class="meta">
                  <span class="pill"><i class="fa-regular fa-calendar"></i> <?= (int)$travel['days'] ?> dias</span>
                  <?php if ($travel['taxes'] !== null): ?><span class="pill">Imp. $<?= number_format((float)$travel['taxes'], 0) ?></span><?php endif; ?>
                </div>
                <div class="price">
                  <div><span>Precio desde</span><br><strong>$<?= number_format((float)$travel['price_from'], 0) ?></strong> <?= e($travel['currency']) ?></div>
                </div>
                <div class="card-actions">
                  <a class="btn btn-soft" href="<?= e($detailRoute) ?>" target="_blank" rel="noopener">Detalles</a>
                  <a class="btn btn-wa" href="https://wa.me/<?= JADE_PHONE_WA ?>?text=<?= rawurlencode($quote) ?>" target="_blank" rel="noopener">Cotizar</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="wrap">
        <div class="section-head">
          <div>
            <h2>Nuestros servicios</h2>
            <p>Todo lo basico para planear, reservar y acompanar tu viaje desde una sola agencia.</p>
          </div>
        </div>
        <div class="services">
          <div class="service"><i class="fa-solid fa-ticket"></i><strong>Boletos de avion</strong></div>
          <div class="service"><i class="fa-solid fa-suitcase-rolling"></i><strong>Paquetes nacionales e internacionales</strong></div>
          <div class="service"><i class="fa-solid fa-user-graduate"></i><strong>Viajes de graduacion y estudiantes</strong></div>
          <div class="service"><i class="fa-solid fa-bus"></i><strong>Autobuses y renta de autos</strong></div>
          <div class="service"><i class="fa-solid fa-heart"></i><strong>Luna de miel</strong></div>
          <div class="service"><i class="fa-solid fa-gift"></i><strong>Mesas de regalos</strong></div>
          <div class="service"><i class="fa-solid fa-briefcase"></i><strong>Juntas y convenciones</strong></div>
          <div class="service"><i class="fa-solid fa-map-location-dot"></i><strong>Itinerarios a tu medida</strong></div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="wrap">
      <div>
        <strong>Agencia de viajes Jade</strong>
        <div class="small">Operado por JADE | Powered by Routicket.com</div>
      </div>
      <div>
        <a href="tel:+529986180380"><?= e(JADE_PHONE) ?></a> · <a href="mailto:<?= e(JADE_EMAIL) ?>"><?= e(JADE_EMAIL) ?></a>
      </div>
    </div>
  </footer>

  <script>
    const preloader = document.getElementById('jadePreloader');
    const skipIntro = document.getElementById('jadeSkipIntro');
    const preloadStartedAt = Date.now();
    let preloaderTimer;
    function hidePreloader(skip = false) {
      if (preloader?.classList.contains('is-hidden')) return;
      clearTimeout(preloaderTimer);
      const remaining = skip ? 0 : Math.max(0, 6000 - (Date.now() - preloadStartedAt));
      preloaderTimer = setTimeout(() => {
        document.body.classList.remove('preloading');
        preloader?.classList.add('is-hidden');
      }, remaining);
    }
    skipIntro?.addEventListener('click', () => hidePreloader(true));
    if (document.readyState === 'complete') {
      hidePreloader();
    } else {
      window.addEventListener('load', hidePreloader, { once: true });
      setTimeout(hidePreloader, 6000);
    }

    const chips = document.querySelectorAll('.chip[data-filter]');
    const cards = Array.from(document.querySelectorAll('.travel-card'));
    const searchInput = document.getElementById('catalogSearch');
    const catalogCount = document.getElementById('catalogCount');
    const catalogEmpty = document.getElementById('catalogEmpty');
    const apiSearchGrid = document.getElementById('apiSearchGrid');
    const apiSearchStatus = document.getElementById('apiSearchStatus');
    let activeFilter = 'all';
    let searchTimer = 0;
    let searchController = null;

    function normalizeSearch(value) {
      return String(value || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    }

    function applyCatalogFilters() {
      const query = normalizeSearch(searchInput?.value || '');
      let visible = 0;
      cards.forEach((card) => {
        const filters = (card.dataset.filters || '').split(/\s+/);
        const text = normalizeSearch(card.dataset.search || '');
        const matchesChip = filters.includes(activeFilter);
        const matchesText = query === '' || text.includes(query);
        const show = matchesChip && matchesText;
        card.style.display = show ? '' : 'none';
        if (show) visible += 1;
      });
      if (catalogCount) {
        catalogCount.textContent = visible === 1 ? '1 viaje disponible' : `${visible} viajes disponibles`;
      }
      if (catalogEmpty) {
        catalogEmpty.style.display = visible === 0 ? 'block' : 'none';
      }
    }

    function escapeHtml(value) {
      return String(value || '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
      }[char]));
    }

    function buildDetailRoute(item) {
      const params = new URLSearchParams({
        destId: '100',
        label: item.name || 'Viaje Jade',
        url_iframe: item.detail_url || item.web_url || 'https://www.megatravel.com.mx/'
      });
      return 'https://agenciadeviajesjade.com/viaje.php?' + params.toString();
    }

    function renderApiResults(items, query) {
      if (!apiSearchGrid || !apiSearchStatus) return;
      if (!items.length) {
        apiSearchGrid.classList.remove('active');
        apiSearchGrid.innerHTML = '';
        apiSearchStatus.classList.add('active');
        apiSearchStatus.textContent = `Busqueda personalizada: sin resultados para "${query}".`;
        return;
      }
      apiSearchGrid.innerHTML = items.map((item) => {
        const title = item.name || 'Viaje Jade';
        const detailRoute = buildDetailRoute(item);
        const quote = 'Hola Jade, quiero cotizar ' + title + (item.mt ? ' ID ' + item.mt : '');
        return `
          <article class="card travel-card api-card">
            <div class="cover">
              ${item.image ? `<img src="${escapeHtml(item.image)}" alt="${escapeHtml(title)}" loading="lazy">` : '<i class="fa-solid fa-earth-americas"></i>'}
              ${item.mt ? `<span class="tag">ID ${escapeHtml(item.mt)}</span>` : '<span class="tag">MegaTravel</span>'}
            </div>
            <div class="card-body">
              <h3>${escapeHtml(title)}</h3>
              <div class="route">${escapeHtml(item.description || 'Resultado personalizado de MegaTravel.')}</div>
              <div class="meta">
                <span class="pill"><i class="fa-solid fa-magnifying-glass"></i> Busqueda</span>
              </div>
              <div class="card-actions">
                <a class="btn btn-soft" href="${escapeHtml(detailRoute)}" target="_blank" rel="noopener">Detalles</a>
                <a class="btn btn-wa" href="https://wa.me/<?= JADE_PHONE_WA ?>?text=${encodeURIComponent(quote)}" target="_blank" rel="noopener">Cotizar</a>
              </div>
            </div>
          </article>
        `;
      }).join('');
      apiSearchGrid.classList.add('active');
      apiSearchStatus.classList.add('active');
      apiSearchStatus.textContent = `Busqueda personalizada: ${items.length} resultado${items.length === 1 ? '' : 's'} para "${query}".`;
    }

    async function runApiSearch(query) {
      if (!apiSearchGrid || !apiSearchStatus) return;
      if (query.length < 3) {
        apiSearchGrid.classList.remove('active');
        apiSearchGrid.innerHTML = '';
        apiSearchStatus.classList.remove('active');
        apiSearchStatus.textContent = '';
        return;
      }
      if (searchController) searchController.abort();
      searchController = new AbortController();
      apiSearchStatus.classList.add('active');
      apiSearchStatus.textContent = `Buscando "${query}" en MegaTravel...`;
      try {
        const res = await fetch('/search_api.php?q=' + encodeURIComponent(query), {
          cache: 'no-store',
          signal: searchController.signal
        });
        const data = await res.json();
        if (!res.ok || !data || data.ok !== true) throw new Error(data?.error || 'search_failed');
        renderApiResults(Array.isArray(data.items) ? data.items : [], query);
      } catch (error) {
        if (error.name === 'AbortError') return;
        apiSearchGrid.classList.remove('active');
        apiSearchGrid.innerHTML = '';
        apiSearchStatus.classList.add('active');
        apiSearchStatus.textContent = 'Busqueda personalizada no disponible. Mostrando catalogo local.';
      }
    }

    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        activeFilter = chip.dataset.filter || 'all';
        chips.forEach((item) => item.classList.toggle('active', item === chip));
        applyCatalogFilters();
      });
    });
    searchInput?.addEventListener('input', () => {
      applyCatalogFilters();
      clearTimeout(searchTimer);
      const query = searchInput.value.trim();
      searchTimer = setTimeout(() => runApiSearch(query), 420);
    });

    const travelSlider = document.getElementById('travelSlider');
    const sliderPrev = document.getElementById('sliderPrev');
    const sliderNext = document.getElementById('sliderNext');
    const packageSlides = travelSlider ? Array.from(travelSlider.querySelectorAll('.slide-card')) : [];
    const packageDots = Array.from(document.querySelectorAll('.package-dot'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function currentPackageIndex() {
      if (!travelSlider || !packageSlides.length) return 0;
      const edge = travelSlider.getBoundingClientRect().left;
      let bestIndex = 0;
      let bestDistance = Infinity;
      packageSlides.forEach((slide, index) => {
        const distance = Math.abs(slide.getBoundingClientRect().left - edge);
        if (distance < bestDistance) {
          bestDistance = distance;
          bestIndex = index;
        }
      });
      return bestIndex;
    }
    function goToPackage(index) {
      if (!travelSlider || !packageSlides.length) return;
      const nextIndex = Math.max(0, Math.min(packageSlides.length - 1, index));
      const slide = packageSlides[nextIndex];
      const left = travelSlider.scrollLeft + slide.getBoundingClientRect().left - travelSlider.getBoundingClientRect().left;
      travelSlider.scrollTo({ left, behavior: reducedMotion ? 'auto' : 'smooth' });
    }
    function updatePackageControls() {
      const activeIndex = currentPackageIndex();
      if (sliderPrev) sliderPrev.disabled = activeIndex <= 0;
      if (sliderNext) sliderNext.disabled = activeIndex >= packageSlides.length - 1;
      packageDots.forEach((dot, index) => dot.setAttribute('aria-current', index === activeIndex ? 'true' : 'false'));
    }
    function moveSlider(direction) {
      goToPackage(Math.max(0, Math.min(packageSlides.length - 1, currentPackageIndex() + direction)));
    }
    sliderPrev?.addEventListener('click', () => moveSlider(-1));
    sliderNext?.addEventListener('click', () => moveSlider(1));
    packageDots.forEach((dot) => dot.addEventListener('click', () => goToPackage(Number(dot.dataset.packageIndex) || 0)));
    let packageScrollTimer;
    travelSlider?.addEventListener('scroll', () => {
      clearTimeout(packageScrollTimer);
      packageScrollTimer = setTimeout(updatePackageControls, 80);
    }, { passive: true });
    updatePackageControls();

    const jadeVideoSlider = document.getElementById('jadeVideoSlider');
    const jadeVideoPrev = document.getElementById('jadeVideoPrev');
    const jadeVideoNext = document.getElementById('jadeVideoNext');
    const jadeVideos = jadeVideoSlider ? Array.from(jadeVideoSlider.querySelectorAll('video')) : [];
    function playJadeVideoAt(index) {
      if (!jadeVideoSlider || !jadeVideos.length) return;
      const nextIndex = (index + jadeVideos.length) % jadeVideos.length;
      const nextVideo = jadeVideos[nextIndex];
      jadeVideos.forEach((video) => { if (video !== nextVideo) video.pause(); });
      jadeVideoSlider.scrollTo({ left: nextVideo.parentElement.offsetLeft, behavior: 'smooth' });
      window.setTimeout(() => { nextVideo.play().catch(() => {}); }, 260);
    }
    function moveJadeVideo(direction) {
      if (!jadeVideoSlider) return;
      jadeVideoSlider.scrollBy({ left: jadeVideoSlider.clientWidth * direction, behavior: 'smooth' });
    }
    jadeVideoPrev?.addEventListener('click', () => moveJadeVideo(-1));
    jadeVideoNext?.addEventListener('click', () => moveJadeVideo(1));
    jadeVideoSlider?.querySelectorAll('video').forEach((video, index) => {
      video.addEventListener('play', () => {
        jadeVideoSlider.querySelectorAll('video').forEach((other) => { if (other !== video) other.pause(); });
      });
      video.addEventListener('ended', () => {
        playJadeVideoAt(index + 1);
      });
    });
  </script>
<?php require __DIR__ . '/../../vhost/custom_site_widgets.php'; ?>
</body>
</html>
