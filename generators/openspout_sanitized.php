<?php

declare(strict_types=1);

use OpenSpout\Common\Entity\Cell\StringCell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

/**
 * Export do XLSX knihovnou OpenSpout podle pravidla sanitizéru pro XLSX: každá buňka má typ string.
 * Místo Row::fromValues() (které z řetězce začínajícího "=" udělá vzorec) se buňky vytvoří explicitně.
 *
 * @param list<list<string>> $rows Řádky včetně hlavičky (první řádek).
 */
function export_openspout_sanitized(array $rows, string $path): void
{
    $writer = new Writer();
    $writer->openToFile($path);

    foreach ($rows as $row) {
        $writer->addRow(new Row(array_map(fn (string $value) => new StringCell($value), $row)));
    }

    $writer->close();
}
