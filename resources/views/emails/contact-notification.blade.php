<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новое сообщение</title>
</head>
<body style="font-family: sans-serif; color: #333;">
    <h1 style="color: #5e60ce;">Новое сообщение с сайта CafeHub</h1>
    <p>Вы получили новое сообщение через форму обратной связи.</p>
    <hr>
    <p><strong>Имя отправителя:</strong> {{ $data['name'] }}</p>
    <p><strong>Контактная информация:</strong> {{ $data['contact_info'] }}</p>
    <p><strong>Сообщение:</strong></p>
    <div style="padding: 10px; background-color: #f4f4f4; border-left: 3px solid #5e60ce;">
        <p style="margin: 0;">{{ $data['message'] }}</p>
    </div>
</body>
</html>