<?php

declare(strict_types=1);

// Demo CSV soubory v output/demo/, rozdělené podle toho, co ukazují:
//   eval.csv            - jen výpočet vzorců, žádná externí data => Excel otevře okamžitě bez dialogů
//   eval_sanitized.csv  - tytéž vstupy přes sanitizér (apostrof) => nevyhodnotí se
//   exfil.csv           - HYPERLINK/WEBSERVICE => Excel ukáže bezpečnostní bránu pro web/odkazy
//   dde.csv             - DDE => Excel ukáže bránu pro DDE
//   legit_damaged.csv   - cena sanitizace na legitimních hodnotách

require __DIR__ . '/data.php';
require __DIR__ . '/sanitizer/sanitizer.php';
require __DIR__ . '/generators/fputcsv.php';
require __DIR__ . '/generators/fputcsv_sanitized.php';

$payloads = load_payloads(__DIR__ . '/payloads/payloads.json');
$legit = load_legit(__DIR__ . '/payloads/legit.json');

/** Vybere payloady daných kategorií a převede na [id, value] pro build_rows(). */
function pick(array $payloads, array $categories): array
{
    $picked = array_filter($payloads, fn ($p) => in_array($p['category'], $categories, true));

    return array_map(fn ($p) => ['id' => $p['id'], 'value' => $p['payload']], $picked);
}

$eval  = pick($payloads, ['formula_eval']);
$exfil = pick($payloads, ['link_exfiltration', 'external_request']);
$dde   = pick($payloads, ['dde']);

$dir = __DIR__ . '/output/demo';
if (!is_dir($dir)) {
    mkdir($dir);
}

$files = [
    'eval.csv'           => fn ($path) => export_fputcsv(build_rows($eval), $path),
    'eval_sanitized.csv' => fn ($path) => export_fputcsv_sanitized(build_rows($eval), $path),
    'exfil.csv'          => fn ($path) => export_fputcsv(build_rows($exfil), $path),
    'dde.csv'            => fn ($path) => export_fputcsv(build_rows($dde), $path),
    'legit_damaged.csv'  => fn ($path) => export_fputcsv_sanitized(build_rows($legit), $path),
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
