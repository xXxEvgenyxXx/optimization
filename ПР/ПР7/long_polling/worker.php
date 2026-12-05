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