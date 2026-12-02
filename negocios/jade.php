<?php
declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
$target = 'https://agenciadeviajesjade.com/viaje.php';
if ($query !== '') {
    $target .= '?' . $query;
}

header('Location: ' . $target, true, 302);
header('X-Robots-Tag: noindex, nofollow');
exit;
