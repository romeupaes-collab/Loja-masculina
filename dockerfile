FROM php:8.3-apache

# Extensão necessária para o PDO conectar no MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Copia os arquivos do projeto (index.php, listar.php, salvar.php, conexao.php)
COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

# O Railway define a porta na variável PORT; o Apache passa a escutar nela
CMD ["sh", "-c", "sed -i \"s/80/${PORT:-80}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
