# syntax=docker/dockerfile:1
FROM php:8.2-apache

# La version est figée dans l'image au moment du build :
# chaque tag (1.0.0, 1.1.0) affiche donc sa propre version, même sans variable externe.
ARG APP_VERSION=1.0.0
ENV APP_VERSION=${APP_VERSION}

LABEL org.opencontainers.image.title="tp-docker-php" \
      org.opencontainers.image.description="Application pédagogique PHP Apache" \
      org.opencontainers.image.version="${APP_VERSION}"

WORKDIR /var/www/html
COPY index.php info.php health.php ./
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
# curl est présent dans l'image php:8.2-apache (Debian)
HEALTHCHECK --interval=20s --timeout=3s --start-period=10s --retries=3 \
  CMD curl -fsS http://localhost/health.php || exit 1
