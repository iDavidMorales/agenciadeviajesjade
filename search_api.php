<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, max-age=0');

function jade_search_json(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function jade_search_fetch(string $url): array
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 12,
            'ignore_errors' => true,
            'header' => "User-Agent: AgenciaJadeSearch/1.0\r\nAccept: application/json,text/plain,*/*\r\n",
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);
    $body = @file_get_contents($url, false, $context);
    if (!is_string($body) || trim($body) === '') {
        throw new RuntimeException('empty_response');
    }
    $json = json_decode($body, true);
    if (!is_array($json)) {
        throw new RuntimeException('invalid_json');
    }
    return $json;
}

function jade_search_circuit_url(string $viajeId): string
{
    $viajeId = preg_replace('/\D+/', '', $viajeId);
    if ($viajeId === '') {
        return 'https://www.megatravel.com.mx/';
    }
    return 'https://www.megatravel.com.mx/tools/circuito.php?' . http_build_query([
        'domi' => '',
        'domiviaja' => '',
        'viaje' => $viajeId,
        'txtColor' => '2b3e36',
        'thBG' => '2b3e36',
        'thTxColor' => 'ffffff',
        'ff' => '9',
    ], '', '&', PHP_QUERY_RFC3986);
}

function jade_search_fallback_image(string $text): string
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

function jade_search_extract_items(array $payload): array
{
    $collection = $payload['data']['collection'] ?? [];
    if (!is_array($collection)) {
        return [];
    }
    return array_values(array_filter((array)($collection['collection_search_travels'] ?? []), 'is_array'));
}

try {
    $q = trim((string)($_GET['q'] ?? ''));
    if (mb_strlen($q, 'UTF-8') < 2) {
        jade_search_json(['ok' => true, 'query' => $q, 'count' => 0, 'items' => []]);
    }
    $q = mb_substr($q, 0, 80, 'UTF-8');
    $url = 'https://www.megatravel.com.mx/api/search?q=' . rawurlencode($q);
    $payload = jade_search_fetch($url);
    $items = [];
    foreach (jade_search_extract_items($payload) as $travel) {
        $mt = preg_replace('/\D+/', '', (string)($travel['mt'] ?? $travel['id'] ?? ''));
        $name = trim((string)($travel['name'] ?? $travel['titulo'] ?? 'Viaje Jade'));
        $desc = trim((string)($travel['desc'] ?? $travel['descripcion'] ?? ''));
        $image = trim((string)($travel['img'] ?? $travel['image'] ?? $travel['imageUrl'] ?? $travel['cover'] ?? ''));
        $detail = $mt !== '' ? jade_search_circuit_url($mt) : trim((string)($travel['url'] ?? ''));
        $items[] = [
            'mt' => $mt,
            'name' => $name,
            'description' => $desc,
            'image' => $image !== '' ? $image : jade_search_fallback_image($name . ' ' . $desc),
            'detail_url' => $detail,
            'web_url' => trim((string)($travel['url'] ?? '')),
            'api_url' => $mt !== '' ? 'https://www.megatravel.com.mx/api/circuito?viaje=' . rawurlencode($mt) : '',
        ];
    }
    jade_search_json([
        'ok' => true,
        'query' => $q,
        'count' => count($items),
        'source_url' => $url,
        'items' => $items,
    ]);
} catch (Throwable $e) {
    jade_search_json([
        'ok' => false,
        'error' => $e->getMessage() !== '' ? $e->getMessage() : 'search_failed',
    ], 500);
}
