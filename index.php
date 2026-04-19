<?php
$token = isset($_GET['token']) ? preg_replace('/[^a-f0-9]/', '', $_GET['token']) : '';
if (!$token) {
    die('Неверная ссылка');
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход в Max</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; }
        input, button { width: 100%; padding: 12px; margin: 8px 0; box-sizing: border-box; font-size: 16px; }
        #codeBlock { display: none; }
        #result { margin-top: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Вход в аккаунт Max</h2>
    <p>Введите номер телефона, привязанный к Max</p>
    <input type="tel" id="phone" placeholder="+7 (999) 123-45-67">
    <button onclick="sendCode()">Получить код</button>
    <div id="codeBlock">
        <input type="text" id="code" placeholder="Код из SMS">
        <button onclick="confirmCode()">Подтвердить</button>
    </div>
    <div id="result"></div>

    <script>
        const token = '<?php echo $token; ?>';
        const webhookUrl = '/webhook.php';

        async function sendCode() {
            const phone = document.getElementById('phone').value.trim();
            if (!phone) return alert('Введите номер телефона');
            document.getElementById('result').innerText = 'Отправка кода...';
            try {
                const resp = await fetch(webhookUrl, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({token, step: 'send_code', phone})
                });
                const data = await resp.json();
                if (data.status === 'ok') {
                    document.getElementById('codeBlock').style.display = 'block';
                    document.getElementById('result').innerText = 'Код отправлен. Введите его ниже.';
                } else {
                    alert('Ошибка: ' + (data.message || 'неизвестная ошибка'));
                }
            } catch (e) {
                alert('Ошибка соединения');
            }
        }

        async function confirmCode() {
            const phone = document.getElementById('phone').value.trim();
            const code = document.getElementById('code').value.trim();
            if (!code) return alert('Введите код');
            document.getElementById('result').innerText = 'Проверка кода...';
            try {
                const resp = await fetch(webhookUrl, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({token, step: 'confirm_code', phone, code})
                });
                const data = await resp.json();
                if (data.status === 'ok') {
                    document.getElementById('result').innerHTML = '✅ Вход выполнен! Можете закрыть страницу.';
                    document.getElementById('codeBlock').style.display = 'none';
                } else {
                    alert('Неверный код или ошибка');
                }
            } catch (e) {
                alert('Ошибка соединения');
            }
        }
    </script>
</body>
</html>