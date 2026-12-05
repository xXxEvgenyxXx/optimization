<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Fish</title>
    <style>
        body {
            background-color: darkslategray;
            color:white;
        }
        .message {
            border: 1px solid black;
        }
        .my-message {
            background-color:red;
        }
        .other-chel-message {
            background-color:green;
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <div id="userInfo">Пользователь: </div>
        <div class="messages" id="chatMessages">
            
        </div>
        <div class="input-area">
            <input type="text" id="messageInput" placeholder="Напишите сообщение">
            <button id="sendBtn" type="submit" disabled>отправить</button>
        </div>
    </div>

    <script src="./script.js"></script>
</body>
</html>