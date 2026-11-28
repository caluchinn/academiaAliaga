FROM php:8.4-apache
RUN docker-php-ext-install mysqli
COPY *.html *.php /var/www/html/
COPY css/ /var/www/html/css/
COPY img/ /var/www/html/img/
COPY galeria/ /var/www/html/galeria/
COPY setup/ /opt/academia/
RUN chmod +x /opt/academia/start.sh
EXPOSE 80
CMD ["/opt/academia/start.sh"]
