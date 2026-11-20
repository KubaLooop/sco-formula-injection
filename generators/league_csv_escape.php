<?php

declare(strict_types=1);

use League\Csv\EscapeFormula;
use League\Csv\Writer;

/**
 * Export do CSV knihovnou league/csv s vestavěnou ochranou EscapeFormula (výchozí nastavení formatteru).
 *
 * @param list<list<string>> $rows Řádky včetně hlavičky (první řádek).
 */
function export_league_csv_escape(array $rows, string $path): void
{
    $csv = Writer::createFromPath($path, 'w');
    $csv->addFormatter((new EscapeFormula())->escapeRecord(...));
    $csv->insertAll($rows);
}
