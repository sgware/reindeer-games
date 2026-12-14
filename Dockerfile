FROM php:8.5-apache

RUN apt update
RUN apt install -y git

COPY app /var/www/html