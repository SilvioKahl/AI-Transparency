#!/usr/bin/env bash
# Build moodle.org-ready ZIP for local_zsk_ai_generated.
set -euo pipefail

PLUGIN_ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PLUGIN_NAME="$(basename "$PLUGIN_ROOT")"
DIST_DIR="$PLUGIN_ROOT/dist"
ZIP_PATH="$DIST_DIR/local_zsk_ai_generated.zip"
STAGING_DIR="$DIST_DIR/staging"
STAGING_PLUGIN="$STAGING_DIR/$PLUGIN_NAME"

if [[ "$PLUGIN_NAME" != "zsk_ai_generated" ]]; then
  echo "Expected plugin folder name 'zsk_ai_generated', got '$PLUGIN_NAME'." >&2
  exit 1
fi

rm -rf "$STAGING_DIR"
mkdir -p "$STAGING_PLUGIN"

rsync -a \
  --exclude 'dist' \
  --exclude 'tools' \
  --exclude '.git' \
  --exclude '.DS_Store' \
  "$PLUGIN_ROOT/" "$STAGING_PLUGIN/"

mkdir -p "$DIST_DIR"
rm -f "$ZIP_PATH"

(
  cd "$STAGING_DIR"
  zip -r "$ZIP_PATH" "$PLUGIN_NAME"
)

rm -rf "$STAGING_DIR"

echo "Created: $ZIP_PATH"
echo "Verify structure: unzip and check zsk_ai_generated/version.php exists."
