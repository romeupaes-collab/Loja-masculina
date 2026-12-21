FROM php:8.3-apache

# Extensão necessária para o PDO conectar no MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Garante um único MPM (prefork) para o PHP, evitando o erro
# "AH00534: More than one MPM loaded"
RUN a2dismod mpm_event mpm_worker 2>/dev/null || true \
    && a2enmod mpm_prefork

# Corrige "AH00534: More than one MPM loaded": deixa só o prefork (o que o PHP usa)
RUN rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.* \
    && a2dismod mpm_event mpm_worker 2>/dev/null || true \
    && a2enmod mpm_prefork

# Evita aviso de ServerName no log do Apache
RUN echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

# Copia os arquivos do projeto (index.php, listar.php, salvar.php, conexao.php)
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# O Railway define a porta na variável PORT.
# No início, reforça o MPM único e faz o Apache escutar nessa porta (padrão 80).
CMD ["sh", "-c", "a2dismod mpm_event mpm_worker >/dev/null 2>&1 || true; a2enmod mpm_prefork >/dev/null 2>&1 || true; sed -i \"s/Listen 80/Listen ${PORT:-80}/\" /etc/apache2/ports.conf; sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf; apache2-foreground"]
