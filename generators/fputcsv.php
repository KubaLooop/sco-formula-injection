<?php

declare(strict_types=1);

/**
 * Export do CSV nativní funkcí fputcsv() s výchozími parametry.
 *
 * @param list<list<string>> $rows Řádky včetně hlavičky (první řádek).
 */
function export_fputcsv(array $rows, string $path): void
{
    $handle = fopen($path, 'w');
    if ($handle === false) {
        throw new RuntimeException("Cannot open $path for writing");
    }

    foreach ($rows as $row) {
        fputcsv($handle, $row);
    }

    fclose($handle);
}
