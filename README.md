# CSV/Excel formula injection v PHP exportech

Školní projekt do předmětu Bezpečné kódování (SCO), FIT VUT.
Zkoumá, jak PHP exportní knihovny zachází s formula injection payloady, a porovnává je s vlastním sanitizérem.

## Struktura

```
payloads/       payloads.json (útoky), legit.json (legitimní hodnoty)
generators/     exportní metody: výchozí, s vestavěnou ochranou, přes vlastní sanitizér
sanitizer/      vlastní sanitizér
tests/          PHPUnit testy sanitizéru
output/         vygenerované soubory (neverzuje se)
results/        výsledky měření
data.php        načtení a validace dat
generate.php    export všemi generátory do output/
inspect_xlsx.php  typ buňky (vzorec/text) v XLSX → results/cell_types.csv
demo.php        tři CSV pro demo → output/demo/
```

## Požadavky

PHP 8.3 s `ext-gd`, Composer.

```
composer install
```

## Použití

```
php generate.php                    # output/*.csv, output/*.xlsx (DDE payloady zvlášť v *_dde.*)
php inspect_xlsx.php                # results/cell_types.csv
vendor/bin/phpunit --testdox tests  # testy sanitizéru + results/legit_impact.csv
php demo.php                        # output/demo/: bez ochrany, se sanitizérem, legitimní hodnoty
```

Měření v aplikacích se zapisuje ručně do `results/app_results.csv`, kódy a podmínky v `results/app_results_legend.md`.

## Upozornění

Soubory v `output/` obsahují funkční payloady. Otevírat jen lokálně, necommitovat.

Použití AI je popsané v [AI-LOG.md](AI-LOG.md).
