Instrucciones de despliegue - paquete ralouphie/getallheaders

1) Crear ZIP del paquete en la máquina local (ya incluido en el repo por el script):
   Windows PowerShell:
     Compress-Archive -Path "vendor\ralouphie\getallheaders" -DestinationPath "vendor-ralouphie-getallheaders.zip"
   Linux/macOS:
     zip -r vendor-ralouphie-getallheaders.zip vendor/ralouphie/getallheaders

2) Subir y desplegar usando el script (reemplaza USER y HOST dentro de `deploy_vendor_package.sh`):
   sh scripts/deploy_vendor_package.sh

3) Alternativa manual (por si no quieres usar el script):
   scp vendor-ralouphie-getallheaders.zip user@server:/tmp/
   ssh user@server
   cd /home/devwebcamp-michaelacostadev/public_html
   unzip -o /tmp/vendor-ralouphie-getallheaders.zip -d vendor/
   # Si composer está disponible en servidor:
   composer dump-autoload -o
   # Reinicia php-fpm si es necesario (según permisos):
   # sudo systemctl reload php-fpm

Notas:
- El servidor en tu captura parece no permitir sudo; el script intenta no usar sudo. Si necesitas permisos, contacta con el administrador o ajusta la propiedad/propietario manualmente.
