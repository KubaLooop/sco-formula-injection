<?php

declare(strict_types=1);

// Načtení a validace testovacích dat (payloads/payloads.json, payloads/legit.json).

/**
 * Načte JSON pole záznamů a ověří, že každý má všechna povinná pole jako neprázdný řetězec.
 */
function load_records(string $path, array $requiredFields): array
{
    $records = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

    foreach ($records as $i => $record) {
        foreach ($requiredFields as $field) {
            if (!isset($record[$field]) || !is_string($record[$field]) || $record[$field] === '') {
                throw new RuntimeException("$path: record #$i is missing field '$field'");
            }
        }
    }

    return $records;
}

/**
 * Načte payloady. Navíc ověří, že každá URL v payloadu míří jen na 127.0.0.1 nebo doménu *.invalid.
 */
function load_payloads(string $path): array
{
    $payloads = load_records($path, ['id', 'payload', 'trigger', 'category', 'description']);

    foreach ($payloads as $p) {
        preg_match_all('~[a-z][a-z0-9+.-]*://([^/:?#"\s]+)~i', $p['payload'], $matches);
        foreach ($matches[1] as $host) {
            if ($host !== '127.0.0.1' && !str_ends_with(strtolower($host), '.invalid')) {
                throw new RuntimeException("{$p['id']}: URL host '$host' is not 127.0.0.1 or *.invalid");
            }
        }
    }

    return $payloads;
}

function load_legit(string $path): array
{
    return load_records($path, ['id', 'value', 'description']);
}

/**
 * Realistická exportní tabulka: hodnota je v poli "note" (simuluje uložený uživatelský vstup).
 *
 * @param list<array{id: string, value: string}> $records
 */
function build_rows(array $records): array
{
    $rows = [['id', 'name', 'email', 'note']];
    foreach ($records as $r) {
        $rows[] = [$r['id'], 'Test User', strtolower($r['id']) . '@example.com', $r['value']];
    }

    return $rows;
}
