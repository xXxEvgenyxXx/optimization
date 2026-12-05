# ЛР5 "Nginx"

Папка проекта "itstudentsworld" была добавлена в виртуальную машину

![alt text](image.png)

Далее для поднятия проекта был установлен Docker, а также nginx. nginx был поднят.

![alt text](image-1.png)

При помощи следующих команд был запущен проект:

```bash
docker compose -f docker-compose.prod.yml up -d --build

docker compose -f docker-compose.prod.yml exec backend composer install

docker compose -f docker-compose.prod.yml exec backend php artisan key:generate

docker compose -f docker-compose.prod.yml exec backend php artisan migrate

docker compose -f docker-compose.prod.yml exec backend php artisan db:seed
```

Результат:

![alt text](image-2.png)