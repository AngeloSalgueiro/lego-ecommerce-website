docker cp data/. php:/var/www/html/
docker exec php chown -R www-data:www-data /var/www