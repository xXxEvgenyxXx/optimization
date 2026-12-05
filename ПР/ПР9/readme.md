# ПР9. WebSocket

index.php:

```php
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
```

script.js:

```script.js:
// Инициализируем все переменные

const chatMessages = document.getElementById("chatMessages");

const messageInput = document.getElementById("messageInput");

const sendBtn = document.getElementById('sendBtn');

const userInfo = document.getElementById('userInfo');

//генерация имени

const currentUserName = `Клиент ${Math.floor(Math.random()*1000)}`;

userInfo.textContent = `Вы: ${currentUserName}`;

//Инициализация канала связи

const chatChannel = new BroadcastChannel('multi_tab_chat');

function renderMessage(text,isMyMessage){
    if(!text){
        return;
    }
    const textIsMyMessage = isMyMessage? "Мое сообщение" : "Другой чел:";
    const isMyMessageClass = isMyMessage? "my-message" : "other-chel-message"
    chatMessages.innerHTML += `
        <div class="message ${isMyMessageClass}">
            <p>${textIsMyMessage}</p>
            <p class="user-message">${text}</p>
        </div>
    `
}

messageInput.addEventListener('input', ()=> {
    if(!messageInput.value){
        sendBtn.disabled = true;
    }
    else {
        sendBtn.disabled = false;
    }
})

sendBtn.addEventListener('click', ()=>{
    renderMessage(messageInput.value, true);
    messageInput.value = "";
    sendBtn.disabled = true;
})

renderMessage('1234',true);
renderMessage('5678',false);

```