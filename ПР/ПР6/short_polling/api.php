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