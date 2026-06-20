<?php
// استدعاء ملف API
$api_url = 'https://example.com/api/auth.php';
$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">تسجيل</h1>
        <form>
            <label for="username" class="block text-lg font-medium mb-2">اسم المستخدم:</label>
            <input type="text" id="username" class="block w-full p-2 mb-4 border border-gray-400 rounded">
            <label for="email" class="block text-lg font-medium mb-2">البريد الإلكتروني:</label>
            <input type="email" id="email" class="block w-full p-2 mb-4 border border-gray-400 rounded">
            <label for="password" class="block text-lg font-medium mb-2">كلمة المرور:</label>
            <input type="password" id="password" class="block w-full p-2 mb-4 border border-gray-400 rounded">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تسجيل</button>
        </form>
    </div>
    <script>
        // استدعاء وظيفة AJAX لجلب البيانات
        function register() {
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            fetch('https://example.com/api/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, email, password })
            })
                .then(response => response.json())
                .then(data => console.log(data));
        }
        document.querySelector('form').addEventListener('submit', (e) => {
            e.preventDefault();
            register();
        });
    </script>
</body>
</html>