# Редиректы

index.html:

```html
<!doctype html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Магазин — каталог</title>
<link rel="canonical" href="http://shop.test/">
</head>
<body>
<h1>Учебный магазин</h1>
<p>Наш каталог товаров:</p>
<ul>
<li><a href="/catalog/electronics/smartphone-x">Смартфон X</a></li>
<li><a href="/catalog/electronics/laptop-pro">Ноутбук Pro</a></li>
</ul>
</body>
</html>
```

product-laptop.html:

```html
<!doctype html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ноутбук Pro — Учебный магазин</title>
<link rel="canonical" href="http://shop.test/catalog/electronics/laptoppro">
</head>
<body>
<nav><a href="/">На главную</a></nav>
<h1>Ноутбук Pro</h1>
<p>Категория: Электроника</p>
<p>Цена: 74 999 ₽</p>
</body>
</html>
```

product-smartphone.html:

```html
<!doctype html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Смартфон X — Учебный магазин</title>
<link rel="canonical" href="http://shop.test/catalog/electronics/smartphonex">
</head>
<body>
<nav><a href="/">На главную</a></nav>
<h1>Смартфон X</h1>
<p>Категория: Электроника</p>
<p>Цена: 29 999 ₽</p>
<p>Учебная карточка товара на чистом HTML.</p>
</body>
</html>
```

.htaccess

```
RewriteEngine On
# Красивые URL: внутренне отдаём обычные HTML-файлы.
RewriteRule ^catalog/electronics/smartphone-x/?$ product-smartphone.html [L]
RewriteRule ^catalog/electronics/laptop-pro/?$ product-laptop.html [L]
RewriteCond %{THE_REQUEST} \s/+product-smartphone\.html(?:[\s?]) [NC]
RewriteRule ^product-smartphone\.html$ /catalog/electronics/smartphone-x
[R=301,L]
RewriteCond %{THE_REQUEST} \s/+product-laptop\.html(?:[\s?]) [NC]
RewriteRule ^product-laptop\.html$ /catalog/electronics/laptop-pro [R=301,L]
```