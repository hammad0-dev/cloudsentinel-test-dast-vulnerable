FROM php:8.3-cli-alpine
RUN apk upgrade --no-cache
WORKDIR /app
COPY src/ /app/
USER www-data
EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "-t", "/app", "/app/router.php"]
