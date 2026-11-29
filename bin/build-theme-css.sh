#!/usr/bin/env bash
# Build style.min.css from style.css (preserves WP theme header block).
set -euo pipefail
THEME_DIR="$(cd "$(dirname "$0")/.." && pwd)"
SRC="$THEME_DIR/style.css"
OUT="$THEME_DIR/style.min.css"
HEADER="$(head -n 8 "$SRC")"
BODY="$(mktemp)"
TAIL="$(mktemp)"
tail -n +9 "$SRC" > "$BODY"
npx --yes clean-css-cli -O2 --format beautify:false "$BODY" -o "$TAIL"
{
	printf '%s\n\n' "$HEADER"
	cat "$TAIL"
} > "$OUT"
rm -f "$BODY" "$TAIL"
echo "Wrote $OUT"