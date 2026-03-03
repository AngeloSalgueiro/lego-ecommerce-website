commandes :

1. cd CI4/

2. composer install
3. composer update

4. php spark migrate
5. php spark db:seed UserSeeder
6. php spark db:seed AdminSeeder
7. php spark db:seed TechnicProductSeeder

8. cd writable/
9. rm database.db
10. cd ../
11. php spark migrate
