#!/usr/bin/env bash
# Local WP bootstrap: core install + Kadence + hanmac-tech activation (seeds demo data).
set -euo pipefail
cd "$(dirname "$0")/.."

WP_URL="${WP_URL:-http://localhost:8090}"
ADMIN_USER="${WP_ADMIN_USER:-admin}"
ADMIN_PASS="${WP_ADMIN_PASS:-admin1234!}"
ADMIN_EMAIL="${WP_ADMIN_EMAIL:-admin@hanmac.test}"

docker compose up -d db wordpress

docker compose --profile tools run --rm --entrypoint sh cli -c "
  echo '[setup] waiting for wp-config.php...'
  for i in \$(seq 1 60); do
    [ -f wp-config.php ] && break
    sleep 2
  done
  [ -f wp-config.php ] || { echo '[setup] wp-config.php not found'; exit 1; }

  if ! wp core is-installed 2>/dev/null; then
    echo '[setup] wp core install...'
    wp core install \
      --url='$WP_URL' \
      --title='한맥테크놀로지 데모' \
      --admin_user='$ADMIN_USER' \
      --admin_password='$ADMIN_PASS' \
      --admin_email='$ADMIN_EMAIL' \
      --skip-email
  else
    echo '[setup] already installed, skip core install'
  fi

  wp theme is-installed kadence 2>/dev/null || wp theme install kadence
  wp theme is-active hanmac-tech 2>/dev/null || wp theme activate hanmac-tech
  echo '[setup] done: ' \$(wp theme get hanmac-tech --field=status 2>/dev/null)
"

echo "Local site: $WP_URL  (admin: $WP_URL/wp-admin  $ADMIN_USER / $ADMIN_PASS)"
