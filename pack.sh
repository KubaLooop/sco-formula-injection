#!/usr/bin/env bash
#
# Zabalí relevantní soubory projektu k odevzdání do jednoho ZIP archivu.
#
# Použití:
#   ./pack.sh            -> SCO_odevzdani.zip
#   ./pack.sh xlogin00   -> xlogin00.zip
#

set -euo pipefail
cd "$(dirname "$0")"

NAME="${1:-SCO_odevzdani}"
STAGE="$(mktemp -d)"
DEST="$STAGE/$NAME"
mkdir -p "$DEST"
trap 'rm -rf "$STAGE"' EXIT

# Jádro – explicitní allowlist (bezpečnější než blacklist kvůli output/).
CORE=(
  data.php
  generate.php
  inspect_xlsx.php
  demo.php
  composer.json
  composer.lock
  Makefile
  README.md
  payloads
  generators
  sanitizer
  tests
  tools
  results
  presentation
)

# Kontrola, že povinné položky existují.
missing=0
for f in "${CORE[@]}"; do
  [ -e "$f" ] || { echo "CHYBÍ: $f" >&2; missing=1; }
done
[ "$missing" -eq 0 ] || { echo "Přerušeno: chybí povinné soubory." >&2; exit 1; }

# Kopie se zachováním adresářové struktury.
for f in "${CORE[@]}"; do
  cp -r --parents "$f" "$DEST"/
done

# Článek: jen zdroj a přeložené PDF (ne build logy).
mkdir -p "$DEST/paper"
for f in paper/main.tex paper/main.pdf; do
  if [ -e "$f" ]; then
    cp "$f" "$DEST/paper/"
  else
    echo "POZOR: chybí $f" >&2
  fi
done

if [ -e AI-LOG.md ]; then
  cp AI-LOG.md "$DEST/"
else
  echo "POZOR: AI-LOG.md neexistuje – kurz ho vyžaduje, nezapomeň doplnit." >&2
fi

# Prázdná složka output/ musí v balíčku existovat: generate.php/demo.php do ní
# zapisují a bez ní spadnou. Posíláme ji BEZ payloadů – jen s .gitkeep.
mkdir -p "$DEST/output"
touch "$DEST/output/.gitkeep"

# Pojistka: v output/ nesmí být nic kromě .gitkeep (žádné živé payloady).
if find "$DEST" -path '*/output/*' ! -name '.gitkeep' | grep -q .; then
  echo "CHYBA: v balíčku jsou soubory v output/ – živé payloady! Přerušeno." >&2
  exit 1
fi

OUT="$PWD/$NAME.zip"
rm -f "$OUT"
( cd "$STAGE" && zip -r -q "$OUT" "$NAME" )

echo "Hotovo: $OUT"
echo "--- obsah ---"
unzip -l "$OUT"
