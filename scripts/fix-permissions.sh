#!/bin/sh
set -e

TARGET_PATH="${1:-/var/www/html/storage}"
TARGET_UID="${2:-1000}"
TARGET_GID="${3:-1000}"

chown -R "${TARGET_UID}:${TARGET_GID}" "${TARGET_PATH}" 2>/dev/null || true
chmod -R 775 "${TARGET_PATH}" 2>/dev/null || true
