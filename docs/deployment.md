# NexaERP - Guide de Déploiement VPS

## Prérequis Serveur
- Ubuntu 22.04 LTS (recommandé)
- 2 Go RAM minimum
- 20 Go stockage
- Accès root/sudo

## 1. Configuration du Serveur

### Connexion SSH
```bash
ssh root@votre-ip-serveur
```

### Mise à jour système
```bash
apt update && apt upgrade -y
```

### Installation des dépendances
```bash
apt install -y nginx mysql-server php8.2-fpm php8.2-cli php8.2-mysql \
    php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip php8.2-gd \
    php8.2-bcmath php8.2-intl git unzip curl
```

### Installation Composer
```bash
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
```

### Installation Node.js (pour Vite)
```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
apt install -y nodejs
```

## 2. Configuration MySQL

```bash
mysql_secure_installation
mysql -u root -p
```

```sql
CREATE DATABASE nexaerp;
CREATE USER 'nexaerp'@'localhost' IDENTIFIED BY 'votre_mot_de_passe_securise';
GRANT ALL PRIVILEGES ON nexaerp.* TO 'nexaerp'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## 3. Déploiement de l'Application

### Créer l'utilisateur web
```bash
adduser nexaerp
usermod -aG www-data nexaerp
```

### Cloner le projet
```bash
cd /var/www
git clone https://votre-repo-git.com/nexaerp.git nexaerp
chown -R nexaerp:www-data nexaerp
cd nexaerp
```

### Installation des dépendances
```bash
su - nexaerp
cd /var/www/nexaerp
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

### Configuration environnement
```bash
cp .env.example .env
php artisan key:generate
```

### Éditer .env pour la production
```env
APP_NAME=NexaERP
APP_ENV=production
APP_DEBUG=false
APP_URL=https://nexaerp.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nexaerp
DB_USERNAME=nexaerp
DB_PASSWORD=votre_mot_de_passe_securise

CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### Migrations et optimisations
```bash
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

### Permissions
```bash
chmod -R 775 storage bootstrap/cache
chown -R nexaerp:www-data storage bootstrap/cache
```

## 4. Configuration Nginx

### Créer le fichier de configuration
```bash
nano /etc/nginx/sites-available/nexaerp
```

```nginx
server {
    listen 80;
    server_name nexaerp.com www.nexaerp.com;
    root /var/www/nexaerp/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Activer le site
```bash
ln -s /etc/nginx/sites-available/nexaerp /etc/nginx/sites-enabled/
nginx -t
systemctl reload nginx
```

## 5. SSL avec Let's Encrypt

```bash
apt install certbot python3-certbot-nginx -y
certbot --nginx -d nexaerp.com -d www.nexaerp.com
```

## 6. Configuration Supervisor (pour les queues)

```bash
apt install supervisor -y
nano /etc/supervisor/conf.d/nexaerp-worker.conf
```

```ini
[program:nexaerp-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/nexaerp/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=nexaerp
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/nexaerp/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
supervisorctl reread
supervisorctl update
supervisorctl start nexaerp-worker:*
```

## 7. Cron pour les tâches planifiées

```bash
crontab -e -u nexaerp
```

Ajouter :
```
* * * * * cd /var/www/nexaerp && php artisan schedule:run >> /dev/null 2>&1
```

## 8. Firewall

```bash
ufw allow 22
ufw allow 80
ufw allow 443
ufw enable
```

## 9. Mise à jour de l'application

Script de déploiement (`/var/www/nexaerp/deploy.sh`) :
```bash
#!/bin/bash
cd /var/www/nexaerp

git pull origin main
composer install --no-dev --optimize-autoloader
npm install
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart

echo "Déploiement terminé !"
```

```bash
chmod +x deploy.sh
```

## Checklist de Production

- [ ] APP_DEBUG=false
- [ ] APP_ENV=production
- [ ] Clé APP_KEY générée
- [ ] Base de données configurée
- [ ] SSL activé (HTTPS)
- [ ] Caches activés
- [ ] Queues configurées
- [ ] Cron configuré
- [ ] Backups automatiques
- [ ] Monitoring (optionnel)

## Contact Support
- Email: contact@nexaerp.com
- Téléphone: +225 07 11 64 76 76
- Localisation: Abidjan - Côte d'Ivoire
