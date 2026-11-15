<?php

declare(strict_types=1);

use League\Csv\Writer;

/**
 * Export do CSV knihovnou league/csv s výchozím nastavením (bez formatterů).
 *
 * @param list<list<string>> $rows Řádky včetně hlavičky (první řádek).
 */
function export_league_csv(array $rows, string $path): void
{
    $csv = Writer::createFromPath($path, 'w');
    $csv->insertAll($rows);
}
