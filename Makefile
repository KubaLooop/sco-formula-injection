# Demonstrace CSV/Excel formula injection. Spouštěj z WSL, Excel otevírá z Windows.
# Typické použití při prezentaci:
#   1. terminál A:  make listen     (necháš běžet, ukazuje přistávající data)
#   2. terminál B:  make attack     (vyrobí soubory a otevře zranitelný XLSX v Excelu)
#   3.              make safe        (otevře ošetřený XLSX — chyby jsou pryč)

OUTPUT   := output
# PhpSpreadsheet ukládá WEBSERVICE v moderním tvaru (_xlfn.), takže Excel nevyskočí
# s kompatibilní hláškou. Demo je pak plynulejší. Soubor je měřený, nic se v něm neupravuje.
VULN     := $(OUTPUT)/phpspreadsheet.xlsx
SAFE     := $(OUTPUT)/phpspreadsheet_explicit.xlsx
# DDE v XLSX: OpenSpout uloží DDE jako živý vzorec (PhpSpreadsheet ho degraduje na text).
DDE_XLSX := $(OUTPUT)/openspout_dde.xlsx
VULN_CSV := $(OUTPUT)/demo/eval.csv
SAFE_CSV := $(OUTPUT)/demo/eval_sanitized.csv
EXFIL_CSV := $(OUTPUT)/demo/exfil.csv
DDE_CSV  := $(OUTPUT)/demo/dde.csv
PORT     := 8000
# Cesta k souboru ve tvaru pro Windows (explorer.exe cestu z /mnt/c nepřečte).
WINPATH   = $$(wslpath -w $(1))
# LibreOffice na Windows. Když je jinde, přepiš: make lo-attack SOFFICE="/mnt/c/.../soffice.exe"
SOFFICE  := /mnt/c/Program Files/LibreOffice/program/soffice.exe
# Otevře soubor ($1) explicitně v LibreOffice Calc.
LO_OPEN   = nohup "$(SOFFICE)" --calc "$$(wslpath -w $(1))" >/dev/null 2>&1 &

.PHONY: open lo-open help install generate inspect test demo-files demo-csv listen attack safe attack-csv safe-csv exfil-csv dde-csv \
        attack-dde lo-attack lo-safe lo-attack-dde lo-attack-csv lo-safe-csv lo-exfil-csv lo-dde-csv clean kill-listener

help:
	@echo "Cíle:"
	@echo "  make install    - composer install"
	@echo "  make generate   - vyrobí všechny soubory do $(OUTPUT)/"
	@echo "  make inspect     - typ buňky (vzorec/text) -> results/cell_types.csv"
	@echo "  make test        - PHPUnit testy sanitizéru"
	@echo "  make listen      - spustí listener na 127.0.0.1:$(PORT) (Ctrl+C ukončí)"
	@echo "  make attack      - vyrobí soubory a otevře ZRANITELNÝ XLSX v Excelu"
	@echo "  make safe        - otevře OŠETŘENÝ XLSX (bez chyb)"
	@echo "  make attack-dde  - XLSX s DDE (OpenSpout, živý vzorec); calc jen po povolení DDE v Excelu"
	@echo "  make attack-csv  - CSV jen s vzorci: otevře se OKAMŽITĚ bez dialogů"
	@echo "  make safe-csv    - tytéž vstupy ošetřené sanitizérem (apostrofy)"
	@echo "  make exfil-csv   - CSV s HYPERLINK/WEBSERVICE: ukáže bezpečnostní bránu"
	@echo "  make dde-csv     - CSV s DDE: ukáže bránu pro DDE"
	@echo "  --- totéž v LibreOffice (prefix lo-): lo-attack, lo-safe, lo-attack-csv, lo-safe-csv, lo-exfil-csv, lo-dde-csv"
	@echo "  make clean       - smaže vygenerované soubory"

# Otevře libovolný MĚŘENÝ soubor. Excel:  make open FILE=output/league_csv.csv
# LibreOffice:  make lo-open FILE=output/league_csv.csv
open:
	@explorer.exe "$$(wslpath -w $(FILE))" || true

lo-open:
	@"$(SOFFICE)" --calc "$$(wslpath -w $(FILE))" &

install:
	composer install

generate:
	php generate.php

inspect: generate
	php inspect_xlsx.php

test:
	vendor/bin/phpunit --testdox tests

# Uvolní port, kdyby po minulém běhu zůstal viset starý server.
kill-listener:
	@fuser -k $(PORT)/tcp 2>/dev/null || true

listen: kill-listener
	@echo "Listener na http://127.0.0.1:$(PORT) — každý řádek je důkaz odeslání dat. Ctrl+C ukončí."
	@php -S 127.0.0.1:$(PORT) tools/listener.php

# demo-files je závislost: před otevřením vždy čerstvé soubory.
demo-files: generate

attack: demo-files
	@echo ">> Otevírám ZRANITELNÝ soubor: $(VULN)"
	@explorer.exe $(call WINPATH,$(VULN)) || true

safe:
	@echo ">> Otevírám OŠETŘENÝ soubor: $(SAFE)"
	@explorer.exe $(call WINPATH,$(SAFE)) || true

attack-dde: demo-files
	@echo ">> Otevírám XLSX s DDE: $(DDE_XLSX)  (calc jen po povolení DDE v Centru zabezpečení)"
	@explorer.exe $(call WINPATH,$(DDE_XLSX)) || true

demo-csv:
	php demo.php

attack-csv: demo-csv
	@echo ">> Otevírám ZRANITELNÉ CSV: $(VULN_CSV)"
	@explorer.exe $(call WINPATH,$(VULN_CSV)) || true

safe-csv:
	@echo ">> Otevírám OŠETŘENÉ CSV: $(SAFE_CSV)"
	@explorer.exe $(call WINPATH,$(SAFE_CSV)) || true

exfil-csv: demo-csv
	@echo ">> Otevírám CSV s exfiltrací (čekej bezpečnostní bránu): $(EXFIL_CSV)"
	@explorer.exe $(call WINPATH,$(EXFIL_CSV)) || true

dde-csv: demo-csv
	@echo ">> Otevírám CSV s DDE (čekej bránu pro DDE): $(DDE_CSV)"
	@explorer.exe $(call WINPATH,$(DDE_CSV)) || true

# --- LibreOffice varianty (Windows soffice.exe) ---
lo-attack: demo-files
	@echo ">> LibreOffice, ZRANITELNÝ XLSX: $(VULN)"
	@$(call LO_OPEN,$(VULN))

lo-safe:
	@echo ">> LibreOffice, OŠETŘENÝ XLSX: $(SAFE)"
	@$(call LO_OPEN,$(SAFE))

lo-attack-dde: demo-files
	@echo ">> LibreOffice, XLSX s DDE: $(DDE_XLSX)"
	@$(call LO_OPEN,$(DDE_XLSX))

lo-attack-csv: demo-csv
	@echo ">> LibreOffice, ZRANITELNÉ CSV: $(VULN_CSV)"
	@$(call LO_OPEN,$(VULN_CSV))

lo-safe-csv: demo-csv
	@echo ">> LibreOffice, OŠETŘENÉ CSV: $(SAFE_CSV)"
	@$(call LO_OPEN,$(SAFE_CSV))

lo-exfil-csv: demo-csv
	@echo ">> LibreOffice, CSV s exfiltrací: $(EXFIL_CSV)"
	@$(call LO_OPEN,$(EXFIL_CSV))

lo-dde-csv: demo-csv
	@echo ">> LibreOffice, CSV s DDE: $(DDE_CSV)"
	@$(call LO_OPEN,$(DDE_CSV))

clean: kill-listener
	rm -f $(OUTPUT)/*.csv $(OUTPUT)/*.xlsx
	rm -rf $(OUTPUT)/demo
