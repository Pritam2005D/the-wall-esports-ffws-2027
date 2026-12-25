FROM php:8.2-cli

RUN docker-php-ext-install pdo pdo_sqlite pdo_mysql

WORKDIR /app
COPY . /app

RUN mkdir -p /app && chmod 0777 /app /app/esports.sqlite

EXPOSE 8080

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD []
