# ПР8. SSE

index.html:

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Уведомление</h1>
    <div id="status" class="disconnected">Подключение...</div>
    <div id="notification"></div>
    <script>
        const statusEl = document.getElementById('status');
        const notificationEl = document.getElementById('notification');

        function connect(){
            const evySourc = new EventSource('see.php');

            evySourc.onopen = () => {
                statusEl.textContent = 'Подключено';
                statusEl.className = 'connected';
            }

            evySourc.onerror = () => {
                statusEl.textcontent = 'Соединение прервано';
                statusEl.className = 'disconnected';

            }

            evySourc.addEventListener('notification', (event)=>{
                const data = JSON.parse(event.data);
                addNotification(data);
            })

            function addNotification(data){
                const div = document.createElement('div');

                div.className = `notification ${data.type}`;
                div.innerHTML = `
                    <div class="title">${data.title}</div>
                    <div class="message">${data.message}</div>
                    <div class="time">${data.time}</div>
                `;
                notificationEl.prepend(div);

                while(notificationEl.children, length>15){
                    notificationEl.lastChild.remove();
                }
            }
        }
    </script>
</body>
</html>
```

see.php:

```php
<?php

init_set('zlib.output_compression',off);

header('Content-Type: text/event-stream');
header('Cash-Control: no-cache');
header('X-Accel-Buffering: no');
header('Connection: keep-alive');

//Отключение буфера вывода

while(ob_get_level() > 0){
    ob_end_flush();
}

ob_implicit_flush(true);

//Убрать время выполнения

set_time_limit(0);
ignore_user_abort(false);

//Сообщение для рандома

$message = [
    "Привет, спишь?",
    "Система обновлена",
    "Новый заказ",
    "Сервер работает"
];

$types = [
    'info',
    'success',
    'warning',
    'error',
];

$counter = 0;

while(true){
    if(connection_aborted()){
        break;
    }

    $counter++;

    $data = [
        'id' => $counter,
        'type' => $types[array_rand($types)],
        'title' => 'Уведомление №'.$counter,
        'message' => $types[array_rand($message)],
        'time' => Date('H:i:s')
    ];
    echo "id: {$counter}\n";
    echo "event: notification \n";
    echo 'data: '. json_encode($data, JSON_UNESCAPED_UNICODE)."\n\n";

    flush();

    //Пауза
    sleep(2);
}

?>
```