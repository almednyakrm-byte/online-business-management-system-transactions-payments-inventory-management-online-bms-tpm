**create_دفع.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/database.php';

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get module slug
$mod_slug = 'دفع';

// Get form data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate form data
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    // Insert data into database
    $sql = "INSERT INTO دفع (name, amount, date) VALUES ('$name', '$amount', '$date')";
    if ($conn->query($sql) === TRUE) {
        // Redirect back to list page
        header('Location: list_' . $mod_slug . '.php');
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة دفع جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
        }
        .form-group input, .form-group select {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group input[type="submit"] {
            background-color: #4CAF50;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-group input[type="submit"]:hover {
            background-color: #3e8e41;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-2xl text-emerald-600 font-bold mb-4">إضافة دفع جديد</h2>
        <form id="create-form" method="POST">
            <div class="form-group">
                <label for="name">اسم الدفع:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="amount">مبلغ الدفع:</label>
                <input type="number" id="amount" name="amount" required>
            </div>
            <div class="form-group">
                <label for="date">تاريخ الدفع:</label>
                <input type="date" id="date" name="date" required>
            </div>
            <div class="form-group">
                <input type="submit" value="إضافة">
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/دفع.php',
                    data: $(this).serialize(),
                    success: function(data) {
                        window.location.href = 'list_' + '<?php echo $mod_slug; ?>' + '.php';
                    }
                });
            });
        });
    </script>
</body>
</html>

Note: This code assumes that you have a database connection established and a table named `دفع` with columns `name`, `amount`, and `date`. You should replace the database connection details and table name with your own. Additionally, this code uses a simple form validation, you may want to add more robust validation depending on your requirements.