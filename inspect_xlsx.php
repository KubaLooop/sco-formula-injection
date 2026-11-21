<?php

declare(strict_types=1);


require __DIR__ . '/data.php';

function cell_text(SimpleXMLElement $cell, array $sharedStrings): string
{
    return match ((string) $cell['t']) {
        's'         => $sharedStrings[(int) $cell->v],
        'inlineStr' => (string) $cell->is->t,
        default     => (string) $cell->v,
    };
}

$payloads = array_column(load_payloads(__DIR__ . '/payloads/payloads.json'), null, 'id');

$out = fopen(__DIR__ . '/results/cell_types.csv', 'w');
fputcsv($out, ['file', 'payload_id', 'trigger', 'cell_type']);

foreach (glob(__DIR__ . '/output/*.xlsx') as $xlsx) {
    if (str_starts_with(basename($xlsx), '~$')) {
        continue; // dočasný zámkový soubor Excelu, ne skutečný výstup
    }

    $zip = new ZipArchive();
    if ($zip->open($xlsx) !== true) {
        throw new RuntimeException("Cannot open $xlsx");
    }
    $sheet = simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'));
    $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
    $zip->close();

    $sharedStrings = [];
    if ($sharedXml !== false) {
        foreach (simplexml_load_string($sharedXml)->si as $si) {
            $sharedStrings[] = (string) $si->t;
        }
    }

    foreach ($sheet->sheetData->row as $row) {
        $cells = [];
        foreach ($row->c as $cell) {
            $column = preg_replace('/\d+/', '', (string) $cell['r']);
            $cells[$column] = $cell;
        }

        $id = isset($cells['A']) ? cell_text($cells['A'], $sharedStrings) : '';
        if (!isset($payloads[$id])) {
            continue; // hlavička
        }

        $note = $cells['D'] ?? null;
        $type = match (true) {
            $note === null     => 'missing',
            isset($note->f)    => 'formula',
            default            => 'string',
        };

        fputcsv($out, [basename($xlsx), $id, $payloads[$id]['trigger'], $type]);
    }
}

fclose($out);
echo "results/cell_types.csv\n";
