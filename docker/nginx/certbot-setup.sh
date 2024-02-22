#!/bin/sh

certbot certonly --webroot \
  --webroot-path=/var/www/html \
  -d under1.socialhub.pro -d www.under1.socialhub.pro \
  --email josergm86@gmail.com \
  --agree-tos -n
