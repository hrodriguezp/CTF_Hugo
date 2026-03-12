FROM php:7.4-apache

RUN apt-get update && apt-get install -y \
    openssl \
    iputils-ping \
    dos2unix \
    && rm -rf /var/lib/apt/lists/*

COPY html/ /var/www/html/
COPY src/ /usr/local/bin/

RUN dos2unix /usr/local/bin/prepare.sh /usr/local/bin/execute.sh
RUN chmod +x /usr/local/bin/prepare.sh /usr/local/bin/execute.sh

RUN /usr/local/bin/prepare.sh

CMD ["/usr/local/bin/execute.sh"]