FROM php:8.3-apache

# Extensão necessária para o PDO conectar no MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Evita aviso de ServerName no log do Apache
RUN echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

# Copia os arquivos do projeto (index.php, listar.php, salvar.php, conexao.php)
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# O Railway define a porta na variável PORT.
# O Apache passa a escutar nela (padrão 80 se PORT não existir).
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-80}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]