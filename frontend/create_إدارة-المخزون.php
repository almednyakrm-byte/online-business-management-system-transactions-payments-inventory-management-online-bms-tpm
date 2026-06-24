**create_إدارة-المخزون.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Create form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $quantity = trim($_POST['quantity']);
    $price = trim($_POST['price']);

    if (!empty($name) && !empty($description) && !empty($quantity) && !empty($price)) {
        // Insert data into database
        $sql = "INSERT INTO إدارة_المخزون (name, description, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssds', $name, $description, $quantity, $price);
        $stmt->execute();

        // Redirect to list page
        header('Location: list_إدارة-المخزون.php');
        exit;
    } else {
        $error = 'Please fill in all fields';
    }
}

// Include header
require_once '../includes/header.php';

// Include Tailwind CSS
?>

<style>
    .emerald-600 {
        color: #008E77;
    }
    .teal-500 {
        color: #0097A7;
    }
</style>

<!-- Create form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold mb-4 text-emerald-600">إضافة إدارة المخزون</h2>
    <form id="create-form" method="POST">
        <div class="mb-4">
            <label for="name" class="block text-sm font-bold text-gray-700">اسم</label>
            <input type="text" id="name" name="name" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-300 focus:outline-none focus:ring focus:border focus:ring-gray-300 focus:border-gray-300" placeholder="اسم">
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-bold text-gray-700">وصف</label>
            <textarea id="description" name="description" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-300 focus:outline-none focus:ring focus:border focus:ring-gray-300 focus:border-gray-300"></textarea>
        </div>
        <div class="mb-4">
            <label for="quantity" class="block text-sm font-bold text-gray-700">كمية</label>
            <input type="number" id="quantity" name="quantity" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-300 focus:outline-none focus:ring focus:border focus:ring-gray-300 focus:border-gray-300" placeholder="كمية">
        </div>
        <div class="mb-4">
            <label for="price" class="block text-sm font-bold text-gray-700">سعر</label>
            <input type="number" id="price" name="price" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-300 focus:outline-none focus:ring focus:border focus:ring-gray-300 focus:border-gray-300" placeholder="سعر">
        </div>
        <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
        <?php if (isset($error)) : ?>
            <p class="text-red-500 mt-2"><?= $error ?></p>
        <?php endif; ?>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../includes/footer.php'; ?>


**create_إدارة-المخزون.js**
javascript
// Get form element
const form = document.getElementById('create-form');

// Add event listener to form submission
form.addEventListener('submit', (e) => {
    e.preventDefault();

    // Get form data
    const formData = new FormData(form);

    // Send AJAX request
    fetch('../backend/إدارة-المخزون.php', {
        method: 'POST',
        body: formData,
    })
    .then((response) => response.json())
    .then((data) => {
        if (data.success) {
            // Redirect to list page
            window.location.href = 'list_إدارة-المخزون.php';
        } else {
            // Display error message
            const errorElement = document.createElement('p');
            errorElement.textContent = data.message;
            errorElement.classList.add('text-red-500', 'mt-2');
            form.appendChild(errorElement);
        }
    })
    .catch((error) => console.error(error));
});


**../backend/إدارة-المخزون.php**

<?php
// Include database connection
require_once '../config/db.php';

// Check if form data is sent
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $quantity = trim($_POST['quantity']);
    $price = trim($_POST['price']);

    if (!empty($name) && !empty($description) && !empty($quantity) && !empty($price)) {
        // Insert data into database
        $sql = "INSERT INTO إدارة_المخزون (name, description, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssds', $name, $description, $quantity, $price);
        $stmt->execute();

        // Return success message
        echo json_encode(['success' => true, 'message' => 'إدارة المخزون added successfully']);
    } else {
        // Return error message
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields']);
    }
}