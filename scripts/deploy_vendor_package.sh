#!/bin/sh
# Despliega el paquete ralouphie/getallheaders en el servidor remoto.
# Reemplaza USER y HOST y TARGET_DIR por tus valores.

USER=your_user
HOST=your.server.example
TARGET_DIR=/home/devwebcamp-michaelacostadev/public_html
ZIP_NAME=vendor-ralouphie-getallheaders.zip

echo "Subiendo $ZIP_NAME a $HOST..."
scp "$ZIP_NAME" "$USER@$HOST:/tmp/"

echo "Conectando por SSH para desplegar en $TARGET_DIR..."
ssh "$USER@$HOST" <<'EOF'
set -e
cd "$TARGET_DIR"
# Backup (opcional)
if [ -d vendor/ralouphie/getallheaders ]; then
  timestamp=$(date +%Y%m%d%H%M%S)
  mv vendor/ralouphie/getallheaders vendor/ralouphie/getallheaders.bak.$timestamp || true
fi
# Extraer zip en vendor/
unzip -o /tmp/$ZIP_NAME -d vendor/
# Ajustar permisos si es necesario (no usa sudo)
chown -R $(whoami):$(whoami) vendor/ralouphie/getallheaders || true
chmod -R 755 vendor/ralouphie/getallheaders || true
# Regenerar autoloader si composer está disponible
if command -v composer >/dev/null 2>&1; then
  composer dump-autoload -o
fi
EOF

echo "Despliegue finalizado. Revisa los logs y reinicia php-fpm si procede."
