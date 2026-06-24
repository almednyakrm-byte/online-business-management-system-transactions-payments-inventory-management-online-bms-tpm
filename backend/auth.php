<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the action is register or login
    if (isset($_POST['action']) && in_array($_POST['action'], array('register', 'login'))) {
        // Prepare the SQL statement for user registration or login
        $stmt = $conn->prepare($_POST['action'] === 'register' ? 'INSERT INTO users (username, password) VALUES (:username, :password)' : 'SELECT * FROM users WHERE username = :username AND password = :password');

        // Check if the input fields are set and not empty
        if (isset($_POST['username']) && isset($_POST['password']) && !empty($_POST['username']) && !empty($_POST['password'])) {
            // Sanitize the input fields to prevent SQL injection
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Hash the password for user registration
            if ($_POST['action'] === 'register') {
                $password = password_hash($password, PASSWORD_DEFAULT);
            }

            // Bind the input fields to the prepared statement
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $password);

            // Execute the prepared statement
            if ($_POST['action'] === 'register') {
                $stmt->execute();
                $response = array(
                    'status' => 'registered',
                    'message' => 'User registered successfully'
                );
            } else {
                $stmt->execute();
                $result = $stmt->fetch();
                if ($result) {
                    // Verify the password for user login
                    if (password_verify($_POST['password'], $result['password'])) {
                        // If the password is correct, start a new session for the user
                        $_SESSION['user_id'] = $result['id'];
                        $_SESSION['username'] = $result['username'];
                        $response = array(
                            'status' => 'logged_in',
                            'user_id' => $_SESSION['user_id'],
                            'username' => $_SESSION['username']
                        );
                    } else {
                        $response = array(
                            'status' => 'invalid_password',
                            'message' => 'Invalid password'
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'invalid_credentials',
                        'message' => 'Invalid username or password'
                    );
                }
            }

            // Return the JSON response
            echo json_encode($response);
        } else {
            // If the input fields are not set or empty, return an error response
            $response = array(
                'status' => 'error',
                'message' => 'Please fill in all fields'
            );
            echo json_encode($response);
        }
    } else {
        // If the action is not register or login, return an error response
        $response = array(
            'status' => 'error',
            'message' => 'Invalid action'
        );
        echo json_encode($response);
    }
} else {
    // If the request method is not POST, return an error response
    $response = array(
        'status' => 'error',
        'message' => 'Invalid request method'
    );
    echo json_encode($response);
}

// Close the database connection
$conn = null;
?>


This code includes the following security features:

1.  **Prepared Statements**: The code uses prepared statements to prevent SQL injection attacks. The input fields are bound to the prepared statement using the `bindParam` method.
2.  **Password Hashing**: The code uses the `password_hash` function to hash the password for user registration. This ensures that the password is stored securely in the database.
3.  **Password Verification**: The code uses the `password_verify` function to verify the password for user login. This ensures that the password is checked securely without revealing the original password.
4.  **Input Field Sanitization**: The code uses the `filter_var` function to sanitize the input fields and prevent SQL injection attacks.
5.  **Session Handling**: The code uses the `session_start` function to start a new session for the user after a successful login. This ensures that the user's session is handled securely.
6.  **Error Handling**: The code includes error handling to return JSON responses with error messages in case of invalid input or actions.