#!/bin/sh
set -eu

ROOT="$(CDPATH= cd -- "$(dirname "$0")/.." && pwd)"
DOCROOT="/var/www/html"
BACKUP_DIR="/tmp/pixelpost-phase0-docroot-backup"

if [ ! -d "$DOCROOT" ]; then
    echo "Document root $DOCROOT does not exist." >&2
    exit 1
fi

if [ ! -w "$DOCROOT" ]; then
    echo "Document root $DOCROOT is not writable." >&2
    exit 1
fi

mkdir -p "$BACKUP_DIR"
if [ -f "$DOCROOT/index.html" ] && [ ! -f "$BACKUP_DIR/index.html" ]; then
    cp -a "$DOCROOT/index.html" "$BACKUP_DIR/index.html"
    echo "Backed up $DOCROOT/index.html to $BACKUP_DIR/index.html"
fi

if command -v rsync >/dev/null 2>&1; then
    rsync -a --delete --delete-excluded \
        --exclude '.git/' \
        --exclude '.claude/' \
        --exclude '.cursor/' \
        --exclude '.phpunit.cache/' \
        --exclude 'tests/local-config.php' \
        "$ROOT"/ "$DOCROOT"/
else
    echo "rsync is required for an exact document-root sync." >&2
    exit 1
fi

echo "Synced $ROOT to $DOCROOT"
