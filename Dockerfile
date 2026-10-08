FROM wordpress:cli-php8.3 AS wpcli

FROM wordpress:7.1-php8.3-apache
COPY --from=wpcli /usr/local/bin/wp /usr/local/bin/wp

ARG KADENCE_VERSION=1.5.2
RUN php -r "copy('https://downloads.wordpress.org/theme/kadence.${KADENCE_VERSION}.zip', '/tmp/kadence.zip');" \
	&& php -r '$z=new ZipArchive;$z->open("/tmp/kadence.zip");$z->extractTo("/usr/src/wordpress/wp-content/themes/");$z->close();' \
	&& rm /tmp/kadence.zip

COPY wordpress/wp-content/themes/hanmac-tech /usr/src/wordpress/wp-content/themes/hanmac-tech
COPY docker/theme-init.sh /usr/local/bin/theme-init
RUN chmod +x /usr/local/bin/theme-init

ENTRYPOINT ["theme-init"]
CMD ["apache2-foreground"]
