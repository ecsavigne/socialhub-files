#!/bin/bash

docker compose run  certbot renew --force-renewal
rm -r /var/www/html/sistema-online-files/certbot/conf
docker cp sistema-online-files-certbot-run-279596f9a0c8:/etc/letsencrypt /var/www/html/sistema-online-files/certbot/
mv /var/www/html/sistema-online-files/certbot/letsencrypt /var/www/html/sistema-online-files/certbot/conf
docker compose -f /var/www/html/sistema-online-files/docker-compose.yml stop
docker compose -f /var/www/html/sistema-online-files/docker-compose.yml up -d