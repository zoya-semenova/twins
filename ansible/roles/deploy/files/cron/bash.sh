#!/bin/bash

if [ -f "/ssl/upd_crt.sh" ]; then
  echo "Start cert angels" >> /var/log/cron/cron.log
  /ssl/upd_crt.sh
fi

cron -f &
docker-php-entrypoint php-fpm
