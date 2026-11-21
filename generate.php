<?php

declare(strict_types=1);

// Načte payloady, sestaví z nich realistickou tabulku a vyexportuje ji všemi generátory do output/.

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/data.php';
require __DIR__ . '/sanitizer/sanitizer.php';
require __DIR__ . '/generators/fputcsv.php';
require __DIR__ . '/generators/fputcsv_sanitized.php';
require __DIR__ . '/generators/league_csv.php';
require __DIR__ . '/generators/league_csv_escape.php';
require __DIR__ . '/generators/phpspreadsheet.php';
require __DIR__ . '/generators/phpspreadsheet_explicit.php';
require __DIR__ . '/generators/openspout.php';
require __DIR__ . '/generators/openspout_sanitized.php';

$payloads = load_payloads(__DIR__ . '/payloads/payloads.json');

$groups = [
    ''     => array_filter($payloads, fn ($p) => $p['category'] !== 'dde'),
    '_dde' => array_filter($payloads, fn ($p) => $p['category'] === 'dde'),
];

$generators = [
    'export_fputcsv'                 => ['fputcsv', 'csv'],
    'export_fputcsv_sanitized'       => ['fputcsv_sanitized', 'csv'],
    'export_league_csv'              => ['league_csv', 'csv'],
    'export_league_csv_escape'       => ['league_csv_escape', 'csv'],
    'export_phpspreadsheet'          => ['phpspreadsheet', 'xlsx'],
    'export_phpspreadsheet_explicit' => ['phpspreadsheet_explicit', 'xlsx'],
    'export_openspout'               => ['openspout', 'xlsx'],
    'export_openspout_sanitized'     => ['openspout_sanitized', 'xlsx'],
];

// Smazat staré výstupy, aby inspektor nečetl soubory z dřívějších běhů.
// Když soubor nejde smazat, je nejspíš otevřený v Excelu (Windows ho zamkl) — skončit se srozumitelnou hláškou.
foreach (glob(__DIR__ . '/output/*.{csv,xlsx}', GLOB_BRACE) as $old) {
    if (!@unlink($old) && file_exists($old)) {
        fwrite(STDERR, 'Nelze přepsat ' . basename($old) . " — je nejspíš otevřený v Excelu. Zavři ho a spusť znovu.\n");
        exit(1);
    }
}

foreach ($groups as $suffix => $group) {
    $rows = build_rows(array_map(fn ($p) => ['id' => $p['id'], 'value' => $p['payload']], $group));
    foreach ($generators as $function => [$name, $extension]) {
        $path = __DIR__ . "/output/{$name}{$suffix}.{$extension}";
        $function($rows, $path);
        echo "$path\n";
    }
}
