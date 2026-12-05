# ПР7. Long polling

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

        const res = await fetch(`${API}?action=start`);
        const data = await res.json();

        longPoll(data.taskId,0);
    };

    async function longPoll(taskId, lastUpdated){
        try {
            const res = await fetch(`$API}?action=poll&&taskId=${taskId}&last=${lastUpdated}`);
            const data = await res.json();

            //Обновляем UI

            bar.style.width = data.progress + '%';
            bar.textContent = data.progress + '%';

            status.textContent = data.message;

            if(data.status === 'completed'){
                status.textContent = 'Готово';
                return;
            }
            longPoll(taskId, data.updated);
        }
        catch(e) {
            status.textContent = 'Переподключение';
            setTimeout(()=>{
                longPoll(taskId, lastUpdated)
            }, 1000);
        }
    }
</script>
</body>
</html>
```

api.php:

```php
<?php

header('Content-Type: application/json');

$action = $_GET['action'??''];

// Запуск задачи

if($action === 'start'){
    $taskId = bin2hex(random_bytes(8));

    $file = __DIR__."/progress/{$taskId}.json";

    // Начальное состояние

    file_put_contents($file, json_encode([
        'progress' => 0,
        'status' => 'running',
        'message' => 'задача запущена',
        'update' => microtime(true),
    ]));

    // Запуск задачи в фоне
    $cmd = 'php'.escapeshellarg(__DIR__.'worker.php').' '.escapeshellarg($taskId).'>/dev/null 2>&1 &';

    exec($cmd);

    echo json_encode(['taskId'=> $taskId]);

    exit;
}

//Long polling: ждем изменений

if($action === 'poll'){
    var_dump($_GET['action']);
    $taskId = preg_replace('/[^a-f0-9]/', '',$_GET['taskId']??'');

    $last = (float)($_GET['action'] ?? 0);

    $file = __DIR__."/progress/{$taskId}.json";

    if(!$taskId || !file_exists($file)){
        http_response_code(404);
        exit;
    }

    $timeout = 25; //25 sec

    $startTime = time();

    //Цикл ожидания задачи

    while(true){
        clearstatcache(true, $file);
        $data = json_encode(file_get_contents($file), true);

        // Если у нас есть новое событие - отдаем результат

        if(($data['updated']??0) > $last || ($data['status']??'')!=='running'){
            echo json_encode($data);
            exit;
        } 

        //Таймаут - отдаем после

        if(time()-$startTime >= $timeout){
            echo json_encode($data);
            exit;
        }

        usleep(2000000); //sleep 0,2s
    }
}

http_response_code(400);

?>
```

worker.php:

```php
<?php

$taskId = $argc[1] ?? null;
if(!$taskId) exit;

$file = __DIR__."/progress/{$taskId}.json";
$totalSteps = 50;

for($i = 0; $i <= $totalSteps; $i++){
    //Наша работа

    usleep(2000000);

    $done = $i >= $totalSteps;

    file_put_contents($file, json_encode([
        'progress' => $done ? 100: round($i/$totalSteps*100),
        'status' => $done? 'completed': 'running',
        'message' => "Шаг {$i} из {$totalSteps}",
        'update' => microtime(true),
    ]), LOCK_EX);
}

?>
```