<?php

declare(strict_types=1);

use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

/**
 * Export do XLSX knihovnou OpenSpout s výchozím nastavením (Row::fromValues).
 *
 * @param list<list<string>> $rows Řádky včetně hlavičky (první řádek).
 */
function export_openspout(array $rows, string $path): void
{
    $writer = new Writer();
    $writer->openToFile($path);

    foreach ($rows as $row) {
        $writer->addRow(Row::fromValues($row));
    }

    $writer->close();
}
