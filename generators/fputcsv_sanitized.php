<?php

declare(strict_types=1);

/**
 * Export do CSV: každá hodnota projde vlastním sanitizérem, pak beze změny export_fputcsv().
 *
 * @param list<list<string>> $rows Řádky včetně hlavičky (první řádek).
 */
function export_fputcsv_sanitized(array $rows, string $path): void
{
    $sanitized = array_map(fn (array $row) => array_map(sanitize_csv_value(...), $row), $rows);

    export_fputcsv($sanitized, $path);
}
