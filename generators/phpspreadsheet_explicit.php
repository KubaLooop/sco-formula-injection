<?php

declare(strict_types=1);

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Export do XLSX knihovnou PhpSpreadsheet s explicitním typem buňky string (setCellValueExplicit).
 *
 * @param list<list<string>> $rows Řádky včetně hlavičky (první řádek).
 */
function export_phpspreadsheet_explicit(array $rows, string $path): void
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    foreach ($rows as $r => $row) {
        foreach ($row as $c => $value) {
            $sheet->setCellValueExplicit([$c + 1, $r + 1], $value, DataType::TYPE_STRING);
        }
    }

    (new Xlsx($spreadsheet))->save($path);
}
