FROM php:8.3-apache
WORKDIR /var/www
COPY app app
COPY public html
RUN mkdir data && chown www-data:www-data data
ENV DB_PATH=/var/www/data/portal.sqlite
