<?php

declare(strict_types=1);

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Export do XLSX knihovnou PhpSpreadsheet s výchozím nastavením (fromArray + DefaultValueBinder).
 *
 * @param list<list<string>> $rows Řádky včetně hlavičky (první řádek).
 */
function export_phpspreadsheet(array $rows, string $path): void
{
    $spreadsheet = new Spreadsheet();
    $spreadsheet->getActiveSheet()->fromArray($rows);

    (new Xlsx($spreadsheet))->save($path);
}
