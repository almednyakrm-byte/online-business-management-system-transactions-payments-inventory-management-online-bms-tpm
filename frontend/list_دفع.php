**list_دفع.php**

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
    <title>دفع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #2c3e50;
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
        .table-container {
            max-width: 800px;
            margin: 2rem auto;
        }
        .table-container table {
            border-collapse: collapse;
            width: 100%;
        }
        .table-container table th, .table-container table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table-container table th {
            background-color: #2c3e50;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="text-teal-500">مرحباً, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php">تسجيل خروج</a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>رقم الدفع</th>
                    <th>تاريخ الدفع</th>
                    <th>مبلغ الدفع</th>
                    <th>حالة الدفع</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <?php
                // Fetch data from backend
                $response = file_get_contents('../backend/دفع.php');
                $data = json_decode($response, true);
                foreach ($data as $row) {
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo $row['amount']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <a href="edit_دفع.php?id=<?php echo $row['id']; ?>">تعديل</a>
                            <button class="btn btn-danger" onclick="deleteRecord(<?php echo $row['id']; ?>)">حذف</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
    <div class="search-bar">
        <input type="search" id="search-input" placeholder="بحث...">
        <button class="btn btn-teal-500" onclick="searchRecords()">بحث</button>
    </div>
    <button class="btn btn-emerald-600" onclick="addNewRecord()">إضافة جديد</button>

    <script>
        function deleteRecord(id) {
            fetch('../backend/دفع.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم حذف السجل بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف السجل');
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function searchRecords() {
            const searchInput = document.getElementById('search-input').value;
            fetch('../backend/دفع.php', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                },
                params: {
                    search: searchInput
                }
            })
            .then(response => response.json())
            .then(data => {
                const tableBody = document.getElementById('table-body');
                tableBody.innerHTML = '';
                data.forEach(row => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${row.id}</td>
                        <td>${row.date}</td>
                        <td>${row.amount}</td>
                        <td>${row.status}</td>
                        <td>
                            <a href="edit_دفع.php?id=${row.id}">تعديل</a>
                            <button class="btn btn-danger" onclick="deleteRecord(${row.id})">حذف</button>
                        </td>
                    `;
                    tableBody.appendChild(tr);
                });
            })
            .catch(error => console.error('Error:', error));
        }

        function addNewRecord() {
            location.href = 'create_دفع.php';
        }
    </script>
</body>
</html>

This code includes the following features:

1. Session validation: Redirects to login.php if the user is not authenticated.
2. Header navigation: Links to index.php, displays the current user's info, and provides a logout link.
3. Table: Displays a list of records with actions (Edit and Delete).
4. Search bar: Filters elements in real-time using AJAX.
5. AJAX: Fetches list records from '../backend/دفع.php' (GET) and DELETE requests.

Note: This code assumes that the backend API is implemented in '../backend/دفع.php' and returns JSON data. The frontend code uses Fetch API to interact with the backend API.