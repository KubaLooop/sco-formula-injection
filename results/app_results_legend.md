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

## Podmínky měření (vyplnit před měřením)

| | Excel | LibreOffice Calc |
|---|---|---|
| verze (build) | | |
| OS | | |
| datum měření | | |
| způsob otevření CSV | | |
| nastavení importu CSV | | |
| DDE (Trust Center → External Content) | | — |
| externí obsah / odkazy | | |

Mark of the Web: soubory vznikají lokálně ve WSL, MOTW nemají → Protected View se neuplatní (nejhorší případ, viz omezení v článku).
