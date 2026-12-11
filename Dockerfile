@'
FROM php:8.3-cli

WORKDIR /var/www/html

COPY . .

EXPOSE 10000

CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-10000} -t ."]
'@ | Set-Content -Path Dockerfile -Encoding ascii