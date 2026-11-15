# CSV/Excel formula injection v PHP exportech

Školní projekt do předmětu Bezpečné kódování (SCO), FIT VUT.
Zkoumá, jak PHP exportní knihovny zachází s formula injection payloady, a porovnává je s vlastním sanitizérem.

## Struktura

```
payloads/     sada payloadů (payloads.json)
generators/   exportní metody (fputcsv, league/csv, PhpSpreadsheet, OpenSpout)
sanitizer/    vlastní sanitizér
output/       vygenerované soubory (neverzuje se)
results/      výsledky měření
```

## Požadavky

PHP 8.3 s `ext-gd`, Composer.

```
composer install
```

## Použití

TBD

## Upozornění

Soubory v `output/` obsahují funkční payloady. Otevírat jen lokálně, necommitovat.

Použití AI je popsané v [AI-LOG.md](AI-LOG.md).
