#!/bin/bash
# Throwaway lab. Run only in a disposable container. Not production.
set -u
LAB=$(cd "$(dirname "$0")" && pwd)
say(){ printf '\n\033[1m$ %s\033[0m\n' "$*"; eval "$*" 2>&1; }
export DEBIAN_FRONTEND=noninteractive
mkdir -p /var/www/lab /opt/lab /run/php; cp "$LAB/who.php" /var/www/lab/
cp /usr/sbin/php-fpm8.3 /opt/lab/php-fpm-legacy           # pre-"update" binary for the legacy pool
sed -i 's#^listen = .*#listen = /run/php/lab-new.sock#; s#^;\?env\[LAB_POOL\].*##' /etc/php/8.3/fpm/pool.d/www.conf
grep -q 'LAB_POOL' /etc/php/8.3/fpm/pool.d/www.conf || echo 'env[LAB_POOL] = new' >> /etc/php/8.3/fpm/pool.d/www.conf
sed -i 's#^pm = .*#pm = static#; s#^pm.max_children = .*#pm.max_children = 2#' /etc/php/8.3/fpm/pool.d/www.conf
rm -f /etc/nginx/sites-enabled/default; cp "$LAB/nginx-lab.conf" /etc/nginx/conf.d/lab.conf
cp "$LAB/legacy-fpm.conf" /opt/lab/legacy-fpm.conf
php-fpm8.3 -D; /opt/lab/php-fpm-legacy -y /opt/lab/legacy-fpm.conf; nginx; sleep 1
NEW=$(cat /run/php/php8.3-fpm.pid)
echo "================ BRANCH 1: package updated, old workers still running ================"
say "dpkg-query -W -f='\${Package} \${Version}\n' php8.3-fpm"
say "ps -o pid,lstart,cmd -p $NEW"
say "ls -l /proc/$NEW/exe"
say "ps -o pid= --ppid $NEW | tr '\n' ' '   # worker pids before the update"
say "apt-get install --reinstall -y -qq -o Dpkg::Options::=--force-confold php8.3-fpm 2>&1 | grep -E 'Setting up php8.3-fpm|policy-rc.d'"
say "ls -l /proc/$NEW/exe"
say "curl -s 127.0.0.1:8081/who-new.php   # served by pre-update workers"
say "ps -o pid,lstart,cmd -p $NEW   # master predates the package files"
echo "--- fix: graceful reload (what 'systemctl reload php8.3-fpm' sends: SIGUSR2)"
say "kill -USR2 $NEW; sleep 2; echo; true"
NEW2=$(cat /run/php/php8.3-fpm.pid)
say "echo old master $NEW -> new master $NEW2"
say "ls -l /proc/$NEW2/exe"
say "ps -o pid= --ppid $NEW2 | tr '\n' ' '   # worker pids after reload"
say "curl -s 127.0.0.1:8081/who-new.php   # served by post-reload workers"
echo
echo "================ BRANCH 2: site points at the wrong pool ================"
say "nginx -T 2>/dev/null | grep fastcgi_pass"
say "ss -xlp | grep -E 'lab-(old|new)' | sed -E 's/ +/ /g' | cut -c1-150"
say "curl -s 127.0.0.1:8081/who.php"
echo "--- 'fix' attempt on the WRONG service: reload the new pool"
say "kill -USR2 \$(cat /run/php/php8.3-fpm.pid); sleep 2; curl -s 127.0.0.1:8081/who.php"
echo "--- real fix: correct the handler, test, reload nginx"
sed -i 's#lab-old.sock#lab-new.sock#' /etc/nginx/conf.d/lab.conf
say "nginx -t"
say "nginx -s reload; sleep 1; nginx -T 2>/dev/null | grep fastcgi_pass"
say "curl -s 127.0.0.1:8081/who.php"
