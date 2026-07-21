<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة المكاتب والقاعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-white">
    <header class="py-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-bold">نظام إدارة المكاتب والقاعات</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
    </header>
    <main class="container mx-auto p-4">
        <section class="mb-4">
            <h2 class="text-2xl font-bold mb-2">مرحباً!</h2>
            <p class="text-lg">مرحباً بك في نظام إدارة المكاتب والقاعات.</p>
        </section>
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h3 class="text-lg font-bold mb-2">مكاتب</h3>
                <p class="text-lg" id="offices-count">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h3 class="text-lg font-bold mb-2">قاعات</h3>
                <p class="text-lg" id="halls-count">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h3 class="text-lg font-bold mb-2">موظفين</h3>
                <p class="text-lg" id="employees-count">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h3 class="text-lg font-bold mb-2">مواعيد</h3>
                <p class="text-lg" id="schedules-count">0</p>
            </div>
        </section>
        <section class="mt-4">
            <h2 class="text-2xl font-bold mb-2">روابط سريعة</h2>
            <div class="flex flex-wrap justify-center">
                <a href="offices.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mx-2 mb-2">إدارة المكاتب</a>
                <a href="halls.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mx-2 mb-2">إدارة القاعات</a>
                <a href="employees.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mx-2 mb-2">إدارة الموظفين</a>
            </div>
        </section>
    </main>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/offices.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('offices-count').innerText = data.count;
            });

        fetch('api/halls.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('halls-count').innerText = data.count;
            });

        fetch('api/employees.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('employees-count').innerText = data.count;
            });

        fetch('api/schedules.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('schedules-count').innerText = data.count;
            });

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php';
                    }
                });
        }
    </script>

    <style>
        .glassmorphism-card {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }
    </style>
</body>
</html>