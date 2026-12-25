FROM php:8.2-cli

RUN apt-get update && apt-get install -y --no-install-recommends libsqlite3-dev && \
    docker-php-ext-configure pdo_sqlite && docker-php-ext-install pdo_sqlite && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /app
COPY . /app

RUN mkdir -p /app && chmod 0777 /app /app/esports.sqlite

EXPOSE 8080

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD []
