<?php

declare(strict_types=1);

// Vlastní sanitizér proti formula injection. Formátově závislý:
// - CSV:  hodnotu začínající spouštěcím znakem prefixuje apostrofem; celé platné číslo nechá beze změny.
// - XLSX: hodnotu nemění, generátor ji zapíše s typem buňky string (viz generators/openspout_sanitized.php).

const CSV_FORMULA_TRIGGERS = ['=', '+', '-', '@', "\t", "\r"];

// Celé platné číslo: volitelné minus, číslice, volitelně desetinná tečka a číslice.
// Modifikátor D: $ nepřipustí koncový \n (bez něj by prošlo i "-150\n").
const CSV_NUMBER_PATTERN = '/^-?\d+(\.\d+)?$/D';

function sanitize_csv_value(string $value): string
{
    if (preg_match(CSV_NUMBER_PATTERN, $value) === 1) {
        return $value;
    }

    if ($value !== '' && in_array($value[0], CSV_FORMULA_TRIGGERS, true)) {
        return "'" . $value;
    }

    return $value;
}
