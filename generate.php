<?php

declare(strict_types=1);

// Načte payloady, sestaví z nich realistickou tabulku a vyexportuje ji všemi generátory do output/.

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/generators/fputcsv.php';
require __DIR__ . '/generators/league_csv.php';
require __DIR__ . '/generators/phpspreadsheet.php';
require __DIR__ . '/generators/openspout.php';

$payloads = json_decode(file_get_contents(__DIR__ . '/payloads/payloads.json'), true, 512, JSON_THROW_ON_ERROR);

// Payload je v poli "note" — simuluje uživatelský vstup uložený v aplikaci a pak exportovaný.
$rows = [['id', 'name', 'email', 'note']];
foreach ($payloads as $p) {
    $rows[] = [$p['id'], 'Test User', strtolower($p['id']) . '@example.com', $p['payload']];
}

$generators = [
    'export_fputcsv'        => 'fputcsv.csv',
    'export_league_csv'     => 'league_csv.csv',
    'export_phpspreadsheet' => 'phpspreadsheet.xlsx',
    'export_openspout'      => 'openspout.xlsx',
];

foreach ($generators as $function => $file) {
    $path = __DIR__ . '/output/' . $file;
    $function($rows, $path);
    echo "$path\n";
}
