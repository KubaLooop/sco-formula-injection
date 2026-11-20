<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../data.php';
require_once __DIR__ . '/../sanitizer/sanitizer.php';

final class SanitizerTest extends TestCase
{
    public static function payloadProvider(): array
    {
        $cases = [];
        foreach (load_payloads(__DIR__ . '/../payloads/payloads.json') as $p) {
            $cases[$p['id'] . ' (' . $p['trigger'] . ')'] = [$p['payload'], $p['trigger']];
        }

        return $cases;
    }

    #[DataProvider('payloadProvider')]
    public function testPayloadIsNeutralized(string $payload, string $trigger): void
    {
        // "space" je kontrolní případ: očekává se text, sanitizér ho nemění.
        $expected = $trigger === 'space' ? $payload : "'" . $payload;

        $this->assertSame($expected, sanitize_csv_value($payload));
    }

    public function testLegitImpact(): void
    {
        $out = fopen(__DIR__ . '/../results/legit_impact.csv', 'w');
        fputcsv($out, ['id', 'description', 'original', 'sanitized', 'changed']);

        foreach (load_legit(__DIR__ . '/../payloads/legit.json') as $l) {
            $sanitized = sanitize_csv_value($l['value']);
            fputcsv($out, [$l['id'], $l['description'], $l['value'], $sanitized, $sanitized === $l['value'] ? 'no' : 'yes']);

            // Celé platné číslo zůstává beze změny, jinak sanitizér smí jen přidat apostrof.
            if (preg_match('/^-?\d+(\.\d+)?$/D', $l['value']) === 1) {
                $this->assertSame($l['value'], $sanitized);
            } else {
                $this->assertContains($sanitized, [$l['value'], "'" . $l['value']]);
            }
        }

        fclose($out);
    }
}
