# ПР6. Short polling

index.html:

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .wrap {
        width: 400px;
        height: 28px;
        margin: 15px 0;
    }
    .bar {
        height: 100%;
        width: 0;
        background-color: red;
    }
</style>
<body>
    <button id="start">Запустить</button>

    <div class = "wrap"><div class = "bar" id="bar">0%</div></div>

    <p id = "status">Ожидайте</p>

<script>
    const API = 'api.php';
    const bar = document.getElementById('bar');
    const status = document.getElementById('status');

    document.getElementById('start').onclick = async() => {
        bar.style.width = '0%';
        bar.textContent = '0%';
        status.textContent = 'working....';

        await fetch (`${API}?action=reset`);

        while (true) {
            try {
                const res = await fetch(`${API}?action=step`);
                const data = await res.json();
                bar.style.width = data.progres + '%';
                bar.textContent = data.progres + '%';

                if (data.done) {
                    status.textContent = 'выполнено';
                    break;
                }


            } catch (e) {
                status.textContent = 'error' + e.message;
                break;
            }
        }
    }
</script>
</body>
</html>
```

api.php:

```php
<?php 

session_start();
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';


if ($action === 'reset') {
    unset($_SESSION['step'], $_SESSION['total']);
    echo json_encode(['ok'=>true]);
    exit;
}
if ($action === 'step') {
    if (!isset($_SESSION['step'])) {
        $_SESSION['step'] = 0;
        $_SESSION['total'] = 50;
    }
    usleep(100000);
    $_SESSION['step']++;

    $done = $_SESSION['step'] >= $_SESSION['total'];

    $result = [
       'progres' => $done ? 100 : round ($_SESSION['step']/ $_SESSION['total'] * 100),
       'done' => $done,


    ];

    if ($done) {
        unset($_SESSION['step'], $_SESSION['total']);
    }
    echo json_encode($result);
    exit;
}
http_response_code(400);
echo json_encode(['error' => 'UNL action']);
?>
```