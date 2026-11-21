<?php

declare(strict_types=1);

// Demo jedním příkazem: tři CSV v output/demo/ — bez ochrany, se sanitizérem a cena sanitizace na legitimních hodnotách.

require __DIR__ . '/data.php';
require __DIR__ . '/sanitizer/sanitizer.php';
require __DIR__ . '/generators/fputcsv.php';
require __DIR__ . '/generators/fputcsv_sanitized.php';

$payloads = array_map(
    fn ($p) => ['id' => $p['id'], 'value' => $p['payload']],
    load_payloads(__DIR__ . '/payloads/payloads.json'),
);
$legit = load_legit(__DIR__ . '/payloads/legit.json');

$dir = __DIR__ . '/output/demo';
if (!is_dir($dir)) {
    mkdir($dir);
}

$files = [
    '1_unprotected.csv'    => fn ($path) => export_fputcsv(build_rows($payloads), $path),
    '2_sanitized.csv'      => fn ($path) => export_fputcsv_sanitized(build_rows($payloads), $path),
    '3_legit_damaged.csv'  => fn ($path) => export_fputcsv_sanitized(build_rows($legit), $path),
];

foreach ($files as $name => $export) {
    $path = "$dir/$name";
    $export($path);

    // Jen pro demo: řádek "sep=," řekne Excelu, aby použil čárku jako oddělovač.
    // Bez něj český Excel vezme ";" a celý řádek skončí v jednom sloupci, takže se nic nevyhodnotí.
    // Měřené výstupy v generate.php tenhle řádek nemají, aby neovlivnil chování knihoven.
    file_put_contents($path, "sep=,\n" . file_get_contents($path));

    echo "$path\n";
}
