# Dockerfile para CUBU SCREEN MANAGER
# Basado en Xibo CMS release-4.5
FROM xibosignage/xibo-cms:release-4.5

# Tu código brandeado ya está en el repo (theme CUBU, logos, etc.)
# Se copiará automáticamente al construir la imagen

# Permisos de caché y librería
RUN mkdir -p /var/www/cms/var/cache /var/www/cms/var/temp /var/www/cms/library/cache \
    && chown -R www-data:www-data /var/www/cms/var/cache /var/www/cms/var/temp /var/www/cms/library