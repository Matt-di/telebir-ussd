#!/usr/bin/env bash
set -e
if command -v php >/dev/null 2>&1; then
  find src tests -name '*.php' -print0 | xargs -0 -n1 php -l
else
  echo "PHP not installed; skipped PHP syntax validation."
fi
