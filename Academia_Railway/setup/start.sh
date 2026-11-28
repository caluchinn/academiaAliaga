#!/bin/sh
set -eu
for var in MYSQLHOST MYSQLUSER MYSQLPASSWORD MYSQLDATABASE MYSQLPORT; do
    if [ -z "$(printenv "$var")" ]; then
        echo "Falta variable: $var" >&2
        exit 1
    fi
done
n=0
until php /opt/academia/init.php; do
    n=$((n+1))
    if [ "$n" -ge 30 ]; then exit 1; fi
    sleep 2
done
exec apache2-foreground
