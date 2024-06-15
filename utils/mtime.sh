#!/bin/sh
 sudo find /var/www/html/sistema-online-files/public/external_files/messageFiles/ -type f -mtime +6 -exec rm -rf {} +
