#!/bin/sh
# Sync baked themes into the wp_data volume on every start.
# Portainer git stacks cannot use relative bind mounts (they resolve inside
# the Portainer container), so theme updates must arrive via the image.
set -e
mkdir -p /var/www/html/wp-content/themes
for t in kadence hanmac-tech; do
  if [ -d "/usr/src/wordpress/wp-content/themes/$t" ]; then
    rm -rf "/var/www/html/wp-content/themes/$t"
    cp -a "/usr/src/wordpress/wp-content/themes/$t" "/var/www/html/wp-content/themes/$t"
  fi
done
exec docker-entrypoint.sh "$@"
