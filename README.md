# eduid.africa IdP Snapshot

This is a snapshot of the working Docker-based IdP environment.

Contents:
- container-app/                  -> /app from inside container "samli"
- container-etc-simplesamlphp/    -> /etc/simplesamlphp
- container-etc-nginx/            -> /etc/nginx
- container-etc-php7/, container-etc-php/ (if present)

This snapshot is meant so I can recreate or inspect the exact working
state of the IdP (app, nginx, SimpleSAMLphp configuration).
