#!/bin/bash
# Laravel scheduler for the live server (cPanel cron, once per minute):
#   * * * * * /bin/bash /home/hdwebsol/public_html/api.hditsolutions.com/cron.sh
# Finds a PHP 8.3+ command-line binary, runs "artisan schedule:run" in this folder and writes
# the output to storage/logs/cron.log (trimmed when it grows past 1 MB).

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
LOG="$APP_DIR/storage/logs/cron.log"

PHP=""
for candidate in \
    /opt/cpanel/ea-php84/root/usr/bin/php \
    /opt/cpanel/ea-php83/root/usr/bin/php \
    /usr/local/bin/ea-php84 \
    /usr/local/bin/ea-php83 \
    /usr/local/bin/php \
    /usr/bin/php \
    "$(command -v php 2>/dev/null)"; do
    if [ -n "$candidate" ] && [ -x "$candidate" ] \
        && "$candidate" -r 'exit(version_compare(PHP_VERSION, "8.3.0", ">=") ? 0 : 1);' 2>/dev/null; then
        PHP="$candidate"
        break
    fi
done

# keep the log small
if [ -f "$LOG" ] && [ "$(wc -c < "$LOG")" -gt 1048576 ]; then
    tail -n 500 "$LOG" > "$LOG.tmp" && mv "$LOG.tmp" "$LOG"
fi

if [ -z "$PHP" ]; then
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] cron.sh: no PHP 8.3+ binary found" >> "$LOG"
    exit 1
fi

cd "$APP_DIR" && "$PHP" artisan schedule:run >> "$LOG" 2>&1
