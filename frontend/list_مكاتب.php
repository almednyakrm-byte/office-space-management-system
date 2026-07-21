**list_مكاتب.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مكاتب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #1a1d23;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            font-size: 1.5rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
        }
        .search-bar:focus {
            outline: none;
            border-color: #aaa;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="ml-4">مرحباً, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php" class="ml-4">تسجيل خروج</a>
    </div>
    <div class="container mx-auto p-4 mt-4">
        <h1 class="text-3xl font-bold mb-4">مكاتب</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_مكاتب.php'">إضافة جديد</button>
        <div class="flex justify-center mt-4">
            <input type="search" class="search-bar" id="search" placeholder="بحث...">
        </div>
        <table class="table mt-4">
            <thead>
                <tr>
                    <th>اسم المكاتب</th>
                    <th>العنوان</th>
                    <th>حذف</th>
                    <th>تعديل</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $records = json_decode(file_get_contents('../backend/مكاتب.php'), true);
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td><?php echo $record['name']; ?></td>
                        <td><?php echo $record['address']; ?></td>
                        <td>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(<?php echo $record['id']; ?>)">حذف</button>
                        </td>
                        <td>
                            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='edit_مكاتب.php?id=<?php echo $record['id']; ?>'">تعديل</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const recordsTable = document.getElementById('records');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const records = recordsTable.getElementsByTagName('tr');
            for (let i = 0; i < records.length; i++) {
                const record = records[i];
                const name = record.cells[0].textContent.toLowerCase();
                const address = record.cells[1].textContent.toLowerCase();
                if (name.includes(searchValue) || address.includes(searchValue)) {
                    record.style.display = '';
                } else {
                    record.style.display = 'none';
                }
            }
        });

        // Delete record
        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا المكاتب؟')) {
                fetch('../backend/مكاتب.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف المكاتب بنجاح');
                        location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف المكاتب');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

This code includes the following features:

1. Session validation: Redirects to login.php if the user is not authenticated.
2. Header navigation: Links to index.php, current user info, and logout.
3. Table showing list of records: Includes actions for editing and deleting records.
4. 'Add New Item' button: Links to create_مكاتب.php.
5. Search bar: Filters elements in real-time.
6. AJAX JavaScript: Fetches list records from '../backend/مكاتب.php' (GET) and DELETE requests.

Note: This code assumes that the backend API is implemented in a separate file (../backend/مكاتب.php) and returns a JSON response.