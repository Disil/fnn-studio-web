#!/usr/bin/env bash
#
# One-time provisioning for a fresh Oracle Cloud Ubuntu 26.04 (Ampere ARM) instance.
# Run it ON THE SERVER as the default "ubuntu" user:
#
#   scp .github/scripts/setup-oracle-server.sh ubuntu@<SERVER_IP>:~
#   ssh ubuntu@<SERVER_IP>
#   DOMAIN=example.com bash setup-oracle-server.sh
#
set -euo pipefail

DOMAIN="${DOMAIN:?Set DOMAIN, e.g. DOMAIN=example.com bash setup-oracle-server.sh}"
PHP_VERSION="8.5"
DEPLOY_USER="fnn_studio"
APP_PATH="/var/www/fnn-studio"
DB_NAME="fnn_studio"
DB_USER="fnn_studio"
DB_PASS="$(openssl rand -hex 24)"

echo "==> Installing base packages"
sudo apt-get update
sudo apt-get install -y software-properties-common curl unzip rsync git ca-certificates

echo "==> Installing PHP ${PHP_VERSION} (ondrej/php PPA)"
sudo add-apt-repository -y ppa:ondrej/php
sudo apt-get update
sudo apt-get install -y \
  "php${PHP_VERSION}-fpm" "php${PHP_VERSION}-cli" "php${PHP_VERSION}-pgsql" \
  "php${PHP_VERSION}-mbstring" "php${PHP_VERSION}-xml" "php${PHP_VERSION}-curl" \
  "php${PHP_VERSION}-zip" "php${PHP_VERSION}-bcmath" "php${PHP_VERSION}-intl"

echo "==> Installing PostgreSQL 18 (official PGDG repo)"
sudo apt-get install -y postgresql-common
sudo /usr/share/postgresql-common/pgdg/apt.postgresql.org.sh -y
sudo apt-get install -y postgresql-18

sudo -u postgres psql -v ON_ERROR_STOP=1 <<SQL
CREATE ROLE ${DB_USER} WITH LOGIN PASSWORD '${DB_PASS}';
CREATE DATABASE ${DB_NAME} OWNER ${DB_USER} ENCODING 'UTF8';
SQL

echo "==> Installing Nginx and Certbot"
sudo apt-get install -y nginx certbot python3-certbot-nginx

echo "==> Creating deploy user and app directory"
if ! id "${DEPLOY_USER}" &>/dev/null; then
  sudo adduser --disabled-password --gecos "" "${DEPLOY_USER}"
fi
sudo usermod -aG www-data "${DEPLOY_USER}"
sudo install -d -m 700 -o "${DEPLOY_USER}" -g "${DEPLOY_USER}" "/home/${DEPLOY_USER}/.ssh"
sudo touch "/home/${DEPLOY_USER}/.ssh/authorized_keys"
sudo chown "${DEPLOY_USER}:${DEPLOY_USER}" "/home/${DEPLOY_USER}/.ssh/authorized_keys"
sudo chmod 600 "/home/${DEPLOY_USER}/.ssh/authorized_keys"
sudo install -d -m 755 -o "${DEPLOY_USER}" -g "${DEPLOY_USER}" "${APP_PATH}"

# Let the deploy user reload PHP-FPM (and nothing else) without a password.
echo "${DEPLOY_USER} ALL=(root) NOPASSWD: /usr/bin/systemctl reload php${PHP_VERSION}-fpm" \
  | sudo tee "/etc/sudoers.d/${DEPLOY_USER}" >/dev/null
sudo chmod 440 "/etc/sudoers.d/${DEPLOY_USER}"

echo "==> Running PHP-FPM as the deploy user (no storage/ permission fights)"
POOL="/etc/php/${PHP_VERSION}/fpm/pool.d/www.conf"
sudo sed -i "s/^user = .*/user = ${DEPLOY_USER}/; s/^group = .*/group = ${DEPLOY_USER}/" "${POOL}"
sudo systemctl restart "php${PHP_VERSION}-fpm"

echo "==> Configuring Nginx for ${DOMAIN}"
sudo tee /etc/nginx/sites-available/fnn-studio >/dev/null <<NGINX
server {
    listen 80;
    listen [::]:80;
    server_name ${DOMAIN} www.${DOMAIN};
    root ${APP_PATH}/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;
    client_max_body_size 20M;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ ^/index\.php(/|\$) {
        fastcgi_pass unix:/var/run/php/php${PHP_VERSION}-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
NGINX
sudo ln -sf /etc/nginx/sites-available/fnn-studio /etc/nginx/sites-enabled/fnn-studio
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx

echo "==> Opening ports 80/443 in the instance firewall"
# Oracle's Ubuntu images ship iptables rules that REJECT everything except SSH.
# Insert the ACCEPT rules right before the first REJECT rule.
REJECT_LINE="$(sudo iptables -L INPUT --line-numbers | awk '$2 == "REJECT" { print $1; exit }')"
REJECT_LINE="${REJECT_LINE:-1}"
sudo iptables -I INPUT "${REJECT_LINE}" -m state --state NEW -p tcp --dport 443 -j ACCEPT
sudo iptables -I INPUT "${REJECT_LINE}" -m state --state NEW -p tcp --dport 80 -j ACCEPT
sudo netfilter-persistent save

echo "==> Writing production .env"
APP_KEY="base64:$(openssl rand -base64 32)"
sudo -u "${DEPLOY_USER}" tee "${APP_PATH}/.env" >/dev/null <<ENV
APP_NAME="FNN Studio"
APP_ENV=production
APP_KEY=${APP_KEY}
APP_DEBUG=false
APP_URL=https://${DOMAIN}

APP_LOCALE=en
APP_FALLBACK_LOCALE=en

LOG_CHANNEL=daily
LOG_LEVEL=warning

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=${DB_NAME}
DB_USERNAME=${DB_USER}
DB_PASSWORD=${DB_PASS}

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_SECURE_COOKIE=true

CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
MAIL_MAILER=log
ENV
sudo chmod 640 "${APP_PATH}/.env"

cat <<DONE

============================================================
 Server is ready.

 1. Add the GitHub Actions PUBLIC key to:
      /home/${DEPLOY_USER}/.ssh/authorized_keys

 2. Point your domain's DNS A record to this server's public IP,
    then get HTTPS:
      sudo certbot --nginx -d ${DOMAIN} -d www.${DOMAIN}

 3. Database credentials were written to ${APP_PATH}/.env
    (DB password: ${DB_PASS} - keep it somewhere safe).
============================================================
DONE
