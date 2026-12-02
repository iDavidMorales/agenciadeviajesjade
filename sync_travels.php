<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    $key = (string)($_GET['key'] ?? '');
    if ($key === '' || $key !== rtk_negocios_sync_key()) {
        http_response_code(403);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['ok' => false, 'error' => 'forbidden'], JSON_UNESCAPED_SLASHES);
        exit;
    }
}

date_default_timezone_set('America/Cancun');

require_once __DIR__ . '/../_config/db.php';

const JADE_DB_HOST = 'localhost';
const JADE_DB_USER = 'root';
const JADE_DB_NAME = 'social';
const JADE_DETAIL_LIMIT = 24;

function jade_log(string $message, array $context = []): void
{
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $message;
    if ($context) {
        $line .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    if (defined('STDOUT')) {
        fwrite(STDOUT, $line . PHP_EOL);
    } else {
        error_log($line);
    }
}

function jade_fetch_json(string $url): array
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 24,
            'ignore_errors' => true,
            'header' => "User-Agent: Routicket-JadeSync/1.0\r\nAccept: application/json,text/plain,*/*\r\n",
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

function jade_ensure_table(mysqli $db): void
{
    $sql = "CREATE TABLE IF NOT EXISTS jade_iframe_snapshots (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        url_hash CHAR(64) NOT NULL,
        active_url TEXT NOT NULL,
        api_kind VARCHAR(48) NOT NULL DEFAULT '',
        api_label VARCHAR(255) NOT NULL DEFAULT '',
        item_count INT NOT NULL DEFAULT 0,
        viaje_id VARCHAR(32) NOT NULL DEFAULT '',
        trip_code VARCHAR(64) NOT NULL DEFAULT '',
        trip_name VARCHAR(255) NOT NULL DEFAULT '',
        trip_label VARCHAR(320) NOT NULL DEFAULT '',
        trip_price_from DECIMAL(12,2) NULL DEFAULT NULL,
        trip_taxes DECIMAL(12,2) NULL DEFAULT NULL,
        trip_days INT NULL DEFAULT NULL,
        trip_nights INT NULL DEFAULT NULL,
        trip_currency VARCHAR(12) NOT NULL DEFAULT '',
        source VARCHAR(32) NOT NULL DEFAULT 'cron',
        title VARCHAR(255) NOT NULL DEFAULT '',
        captured_at DATETIME NULL DEFAULT NULL,
        payload_hash CHAR(64) NOT NULL DEFAULT '',
        payload_json LONGTEXT NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_url_hash (url_hash)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    if (!$db->query($sql)) {
        throw new RuntimeException('create_table_failed: ' . $db->error);
    }
}

function jade_upsert_snapshot(mysqli $db, array $record): bool
{
    $activeUrl = (string)$record['active_url'];
    $payloadJson = json_encode($record['payload_json'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_string($payloadJson)) {
        throw new RuntimeException('payload_encode_failed');
    }
    $payloadHash = hash('sha256', $payloadJson);
    $urlHash = hash('sha256', $activeUrl);
    $capturedAt = date('Y-m-d H:i:s');
    $tripPrice = $record['trip_price_from'];
    $tripTaxes = $record['trip_taxes'];
    $tripDays = $record['trip_days'];
    $tripNights = $record['trip_nights'];

    $sql = "INSERT INTO jade_iframe_snapshots
        (url_hash, active_url, api_kind, api_label, item_count, viaje_id, trip_code, trip_name, trip_label,
         trip_price_from, trip_taxes, trip_days, trip_nights, trip_currency, source, title, captured_at, payload_hash, payload_json)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
          active_url=VALUES(active_url),
          api_kind=VALUES(api_kind),
          api_label=VALUES(api_label),
          item_count=VALUES(item_count),
          viaje_id=VALUES(viaje_id),
          trip_code=VALUES(trip_code),
          trip_name=VALUES(trip_name),
          trip_label=VALUES(trip_label),
          trip_price_from=VALUES(trip_price_from),
          trip_taxes=VALUES(trip_taxes),
          trip_days=VALUES(trip_days),
          trip_nights=VALUES(trip_nights),
          trip_currency=VALUES(trip_currency),
          source=VALUES(source),
          title=VALUES(title),
          captured_at=VALUES(captured_at),
          payload_json=IF(payload_hash <> VALUES(payload_hash), VALUES(payload_json), payload_json),
          payload_hash=VALUES(payload_hash)";

    $stmt = $db->prepare($sql);
    if (!$stmt) {
        throw new RuntimeException('prepare_failed: ' . $db->error);
    }

    $apiKind = (string)$record['api_kind'];
    $apiLabel = (string)$record['api_label'];
    $itemCount = (int)$record['item_count'];
    $viajeId = (string)$record['viaje_id'];
    $tripCode = (string)$record['trip_code'];
    $tripName = (string)$record['trip_name'];
    $tripLabel = (string)$record['trip_label'];
    $tripCurrency = (string)$record['trip_currency'];
    $source = (string)$record['source'];
    $title = (string)$record['title'];

    $stmt->bind_param(
        'ssssissssddiissssss',
        $urlHash,
        $activeUrl,
        $apiKind,
        $apiLabel,
        $itemCount,
        $viajeId,
        $tripCode,
        $tripName,
        $tripLabel,
        $tripPrice,
        $tripTaxes,
        $tripDays,
        $tripNights,
        $tripCurrency,
        $source,
        $title,
        $capturedAt,
        $payloadHash,
        $payloadJson
    );
    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        throw new RuntimeException('execute_failed: ' . $error);
    }
    $changed = $stmt->affected_rows > 0;
    $stmt->close();
    return $changed;
}

function jade_search_items(array $payload): array
{
    $collection = $payload['data']['collection'] ?? [];
    if (!is_array($collection)) {
        return [];
    }
    return array_values(array_filter((array)($collection['collection_search_travels'] ?? []), 'is_array'));
}

function jade_travels(array $payload): array
{
    $items = [];
    foreach (['travels', 'header', 'carousel'] as $key) {
        foreach ((array)($payload[$key] ?? []) as $item) {
            if (is_array($item)) {
                $items[] = $item;
            }
        }
    }
    return array_values($items);
}

function jade_trip_from_circuit(array $payload): array
{
    $travel = $payload['collectionTravel'] ?? $payload['travel'] ?? [];
    return is_array($travel) ? $travel : [];
}

function jade_record(string $url, string $kind, string $label, array $payload, array $items = [], array $trip = []): array
{
    $viajeId = preg_replace('/\D+/', '', (string)($trip['mt'] ?? $trip['id'] ?? ''));
    $tripName = trim((string)($trip['name'] ?? ''));
    $tripCode = $viajeId !== '' ? 'MT-' . $viajeId : '';
    $tripLabel = trim($tripCode . ' ' . $tripName);
    return [
        'active_url' => $url,
        'api_kind' => $kind,
        'api_label' => $label,
        'item_count' => count($items),
        'viaje_id' => $viajeId,
        'trip_code' => $tripCode,
        'trip_name' => $tripName,
        'trip_label' => $tripLabel,
        'trip_price_from' => isset($trip['price_from']) ? (float)$trip['price_from'] : null,
        'trip_taxes' => isset($trip['taxes']) ? (float)$trip['taxes'] : null,
        'trip_days' => isset($trip['days']) ? (int)$trip['days'] : null,
        'trip_nights' => isset($trip['nights']) ? (int)$trip['nights'] : null,
        'trip_currency' => trim((string)($trip['currency'] ?? '')),
        'source' => 'cron',
        'title' => $label,
        'payload_json' => [
            'activeUrl' => $url,
            'source' => 'cron',
            'title' => $label,
            'apiKind' => $kind,
            'apiLabel' => $label,
            'itemCount' => count($items),
            'capturedAt' => date(DATE_ATOM),
            'payload' => $payload,
            'items' => $items,
        ],
    ];
}

$lock = fopen('/tmp/jade-sync-travels.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    jade_log('sync_already_running');
    exit(0);
}

$summary = ['ok' => true, 'saved' => 0, 'errors' => []];

try {
    $dbConfig = rtk_negocios_db(JADE_DB_NAME);
    $db = @new mysqli($dbConfig['host'], $dbConfig['user'], $dbConfig['pass'], $dbConfig['name']);
    if ($db->connect_error) {
        throw new RuntimeException('db_connect_failed: ' . $db->connect_error);
    }
    $db->set_charset('utf8mb4');
    jade_ensure_table($db);

    $offersUrl = 'https://www.megatravel.com.mx/api/travels?Dest=ofertas';
    $offers = jade_fetch_json($offersUrl);
    $travels = jade_travels($offers);
    $detailIds = [];
    foreach ($travels as $travel) {
        $id = preg_replace('/\D+/', '', (string)($travel['mt'] ?? ''));
        if ($id !== '' && !isset($detailIds[$id])) {
            $detailIds[$id] = true;
        }
    }
    jade_upsert_snapshot($db, jade_record($offersUrl, 'travels', 'Ofertas', $offers, $travels));
    $summary['saved']++;
    jade_log('synced_offers', ['items' => count($travels), 'generated_at' => $offers['generated_at'] ?? null]);

    $destinationFeeds = [
        1 => 'Europa',
        2 => 'Medio Oriente',
        3 => 'Canada',
        4 => 'Asia',
        5 => 'Africa',
        6 => 'Pacifico',
        7 => 'Sudamerica',
        8 => 'Estados Unidos',
        9 => 'Centroamerica',
        10 => 'Cuba y Caribe',
        11 => 'Mexico',
        12 => 'Eventos especiales',
        13 => 'Cruceros',
    ];
    foreach ($destinationFeeds as $destId => $label) {
        $url = 'https://www.megatravel.com.mx/api/travels?Dest=' . rawurlencode((string)$destId);
        try {
            $payload = jade_fetch_json($url);
            $items = jade_travels($payload);
            jade_upsert_snapshot($db, jade_record($url, 'travels', $label, $payload, $items));
            $summary['saved']++;
            jade_log('synced_destination', ['dest' => $destId, 'label' => $label, 'items' => count($items), 'generated_at' => $payload['generated_at'] ?? null]);
            foreach ($items as $travel) {
                $id = preg_replace('/\D+/', '', (string)($travel['mt'] ?? ''));
                if ($id !== '' && !isset($detailIds[$id])) {
                    $detailIds[$id] = true;
                }
            }
        } catch (Throwable $e) {
            $summary['errors'][] = ['target' => 'Dest=' . $destId, 'error' => $e->getMessage()];
            jade_log('destination_failed', ['dest' => $destId, 'error' => $e->getMessage()]);
        }
        usleep(180000);
    }

    $queries = ['Europa', 'Asia', 'Japon', 'Crucero', 'Mexico', 'Caribe', 'Canada', 'Medio Oriente', 'Africa', 'Estados Unidos', 'Sudamerica', 'Playa', 'Disney', 'Peru', 'Turquia'];
    foreach ($queries as $query) {
        $url = 'https://www.megatravel.com.mx/api/search?q=' . rawurlencode($query);
        try {
            $payload = jade_fetch_json($url);
            $items = jade_search_items($payload);
            jade_upsert_snapshot($db, jade_record($url, 'search', $query, $payload, $items));
            $summary['saved']++;
            jade_log('synced_search', ['query' => $query, 'items' => count($items)]);
            foreach ($items as $travel) {
                $id = preg_replace('/\D+/', '', (string)($travel['mt'] ?? ''));
                if ($id !== '' && !isset($detailIds[$id])) {
                    $detailIds[$id] = true;
                }
            }
        } catch (Throwable $e) {
            $summary['errors'][] = ['target' => $query, 'error' => $e->getMessage()];
            jade_log('search_failed', ['query' => $query, 'error' => $e->getMessage()]);
        }
        usleep(180000);
    }

    foreach (array_slice(array_keys($detailIds), 0, JADE_DETAIL_LIMIT) as $viajeId) {
        $viajeId = (string)$viajeId;
        $url = 'https://www.megatravel.com.mx/api/circuito?viaje=' . rawurlencode($viajeId);
        try {
            $payload = jade_fetch_json($url);
            $trip = jade_trip_from_circuit($payload);
            $label = trim((string)($trip['name'] ?? 'Circuito ' . $viajeId));
            jade_upsert_snapshot($db, jade_record($url, 'circuito', $label, $payload, $trip ? [$trip] : [], $trip));
            $summary['saved']++;
            jade_log('synced_circuit', ['viaje' => $viajeId, 'name' => $label]);
        } catch (Throwable $e) {
            $summary['errors'][] = ['target' => $viajeId, 'error' => $e->getMessage()];
            jade_log('circuit_failed', ['viaje' => $viajeId, 'error' => $e->getMessage()]);
        }
        usleep(220000);
    }

    $db->close();
} catch (Throwable $e) {
    $summary['ok'] = false;
    $summary['errors'][] = ['target' => 'sync', 'error' => $e->getMessage()];
    jade_log('sync_failed', ['error' => $e->getMessage()]);
}

if (PHP_SAPI !== 'cli') {
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($summary, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

exit($summary['ok'] ? 0 : 1);
