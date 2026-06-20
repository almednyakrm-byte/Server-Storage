<?php
// استدعاء ملف API
$api_url = 'https://example.com/api/files.php';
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
    <title>قائمة الملفات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة الملفات</h1>
        <table class="w-full table-auto">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">اسم الملف</th>
                    <th class="px-4 py-2">حجم الملف</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $file) : ?>
                    <tr>
                        <td class="px-4 py-2"><?= $file['filename'] ?></td>
                        <td class="px-4 py-2"><?= $file['filesize'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script>
        // استدعاء وظيفة AJAX لجلب البيانات
        function loadData() {
            fetch('https://example.com/api/files.php')
                .then(response => response.json())
                .then(data => console.log(data));
        }
        loadData();
    </script>
</body>
</html>