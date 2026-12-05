#!/bin/bash
set -euo pipefail
cd "$(dirname "$0")/.."
rm -rf release/kolaysms.zip
mkdir -p release
# PrestaShop requires a top-level folder named after the module.
zip -qr release/kolaysms.zip kolaysms
echo "PS ZIP $(wc -c < release/kolaysms.zip) bytes"
unzip -l release/kolaysms.zip | head -25
echo '...'
unzip -l release/kolaysms.zip | tail -8
