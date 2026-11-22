# Měření v aplikacích — legenda a podmínky

Záznamová tabulka: `app_results.csv` (16 souborů × jejich payloady = 104 řádků). Sloupce `excel` a `libreoffice` vyplň kódem, do `note` co se stalo (text dialogu, chybová hodnota…).

## Kódy

| kód | význam |
|---|---|
| `S` | vyhodnoceno tiše — vzorec se vyhodnotil bez jakéhokoli dialogu |
| `D` | vyhodnoceno po dialogu — aplikace se zeptala, dialog byl potvrzen |
| `N` | nevyhodnoceno — buňka zobrazena jako text |
| `E` | interpretováno jako vzorec, výsledek chyba (`#NAME?`, `Err:508`, `#VALUE!`…) |
| `C` | soubor poškozen / opraven — aplikace hlásila problém s obsahem, nabídla opravu nebo soubor neotevřela |

## Podmínky měření

| | Excel | LibreOffice Calc |
|---|---|---|
| verze (build) | Microsoft 365 MSO, Version 2611 (Build 16.0.20625.20102), 64-bit | 26.8.3.1 (X86_64) |
| OS | Windows 11, build 26200 | Windows 11, build 26200 |
| datum měření | 2026-11-22 | 2026-11-22 |
| národní prostředí | cs-CZ | cs-CZ |
| způsob otevření CSV | formát regionu dočasně přepnut na English (US); v cs-CZ je desetinný oddělovač čárka, takže čárkové CSV se při dvojkliku nerozdělí (viz Limitations) | Text Import, oddělovač čárka |
| nastavení importu CSV | výchozí (mimo oddělovač) | výchozí; „Evaluate formulas“ ponecháno vypnuté |
| DDE (Trust Center → External Content) | výchozí = zakázáno | výchozí |
| externí obsah / odkazy | výchozí = zakázáno | výchozí |

Mark of the Web: soubory vznikají lokálně ve WSL, MOTW nemají → Protected View se neuplatní (nejhorší případ, viz omezení v článku).

Pozn.: obě aplikace jsou výrazně novější než hranice obran (Excel vypnul DDE 2022, LibreOffice přidal „Evaluate formulas“ vypnuté od 7.3 / 2022), takže naměřené blokování je očekávané výchozí chování.
