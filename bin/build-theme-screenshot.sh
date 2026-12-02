#!/usr/bin/env bash
# Capture live homepage for WordPress Appearance → Themes preview (screenshot.png).
# Requires: curl, chromium or google-chrome in PATH (optional). Default: manual PNG at theme root.
set -euo pipefail
THEME_DIR="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$THEME_DIR/screenshot.png"
URL="${OVENTS_SCREENSHOT_URL:-https://ovents.co.uk/}"

if command -v chromium >/dev/null 2>&1; then
  BROWSER=chromium
elif command -v google-chrome >/dev/null 2>&1; then
  BROWSER=google-chrome
elif command -v "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" >/dev/null 2>&1; then
  BROWSER="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
else
  echo "Install Chrome/Chromium or place a 1200×900 screenshot at: $OUT" >&2
  exit 1
fi

"$BROWSER" --headless=new --disable-gpu --window-size=1200,900 --screenshot="$OUT" "$URL"
echo "Wrote $OUT (1200×900 for wp-admin theme preview)"