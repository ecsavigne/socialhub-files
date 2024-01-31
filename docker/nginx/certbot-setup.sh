#!/bin/sh

certbot certonly --webroot \
  --webroot-path=/var/www/html \
  -d tu-dominio.com -d www.tu-dominio.com \
  --email tu-correo@dominio.com \
  --agree-tos -n
