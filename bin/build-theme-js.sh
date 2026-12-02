#!/usr/bin/env bash
# Build *.min.js from theme assets/js sources (main, consent).
set -euo pipefail
THEME_DIR="$(cd "$(dirname "$0")/.." && pwd)"
JS_DIR="$THEME_DIR/assets/js"
for name in main consent; do
  SRC="$JS_DIR/${name}.js"
  OUT="$JS_DIR/${name}.min.js"
  npx --yes terser "$SRC" -c -m -o "$OUT"
  echo "Wrote $OUT"
done