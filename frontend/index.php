<?php
session_start();

// Check if user is authenticated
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
    <title>نظام إدارة الأعمال التجارية عبر الإنترنت</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-emerald-600 text-white">
        <h1 class="text-3xl font-bold">نظام إدارة الأعمال التجارية عبر الإنترنت</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl font-bold mb-4">مرحباً <?php echo $_SESSION['username']; ?></h2>
            <p class="text-lg">من فضلك اختر أحد الخيارات أدناه:</p>
            <div class="flex justify-around items-center mb-4">
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='transactions.php'">تعاملات</button>
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='inventory.php'">إدارة المخزون</button>
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='payments.php'">دفع</button>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl font-bold mb-4">إحصائيات النظام</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <div class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded text-center">
                    <h3 class="text-lg">عدد المعاملات</h3>
                    <p id="transactions-count" class="text-xl"></p>
                </div>
                <div class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded text-center">
                    <h3 class="text-lg">المخزون الحالي</h3>
                    <p id="inventory-count" class="text-xl"></p>
                </div>
                <div class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded text-center">
                    <h3 class="text-lg">إجمالي الدفع</h3>
                    <p id="payments-total" class="text-xl"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('transactions-count').innerText = data.transactionsCount;
                document.getElementById('inventory-count').innerText = data.inventoryCount;
                document.getElementById('payments-total').innerText = data.paymentsTotal;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a JavaScript API call from the backend files.

Please note that you need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, make sure to update the backend files to return the stats data in the expected format.

Also, make sure to create the necessary backend files and API endpoints to handle the stats data. This code assumes that you have a PHP backend with an API endpoint that returns the stats data in JSON format.