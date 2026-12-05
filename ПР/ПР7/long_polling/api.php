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