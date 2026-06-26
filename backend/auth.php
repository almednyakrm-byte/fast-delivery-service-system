<?php
// Start the session to handle user authentication
session_start();

// Import the database connection
require_once 'db.php';

// Check if the request method is GET or POST
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check the current session status
    if (isset($_SESSION['user_id'])) {
        // User is logged in, return the user ID
        echo json_encode(['status' => 'logged_in', 'user_id' => $_SESSION['user_id']]);
    } else {
        // User is not logged in, return a not logged in status
        echo json_encode(['status' => 'not_logged_in']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check the action parameter
    if (isset($_POST['action'])) {
        // Handle login action
        if ($_POST['action'] === 'login') {
            // Check if the username and password fields are set
            if (isset($_POST['username']) && isset($_POST['password'])) {
                // Prepare the SQL query to select the user
                $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
                $stmt->bind_param('s', $_POST['username']);
                $stmt->execute();
                $result = $stmt->get_result();

                // Check if the user exists
                if ($result->num_rows > 0) {
                    // Get the user data
                    $user = $result->fetch_assoc();

                    // Verify the password using password_verify
                    if (password_verify($_POST['password'], $user['password'])) {
                        // Password is correct, start a new session
                        $_SESSION['user_id'] = $user['id'];
                        echo json_encode(['status' => 'login_success']);
                    } else {
                        // Password is incorrect, return an error
                        echo json_encode(['status' => 'login_error', 'message' => 'Invalid username or password']);
                    }
                } else {
                    // User does not exist, return an error
                    echo json_encode(['status' => 'login_error', 'message' => 'Invalid username or password']);
                }
            } else {
                // Username or password field is missing, return an error
                echo json_encode(['status' => 'login_error', 'message' => 'Please fill in all fields']);
            }
        } 
        // Handle register action
        elseif ($_POST['action'] === 'register') {
            // Check if the username, email, and password fields are set
            if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
                // Prepare the SQL query to insert the new user
                $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
                $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt->bind_param('sss', $_POST['username'], $_POST['email'], $password_hash);
                $stmt->execute();

                // Check if the query was successful
                if ($stmt->affected_rows > 0) {
                    // User was created successfully, return a success message
                    echo json_encode(['status' => 'register_success']);
                } else {
                    // User was not created, return an error
                    echo json_encode(['status' => 'register_error', 'message' => 'Failed to create user']);
                }
            } else {
                // Username, email, or password field is missing, return an error
                echo json_encode(['status' => 'register_error', 'message' => 'Please fill in all fields']);
            }
        } 
        // Handle logout action
        elseif ($_POST['action'] === 'logout') {
            // Unset the user ID from the session
            unset($_SESSION['user_id']);
            // Destroy the session
            session_destroy();
            echo json_encode(['status' => 'logout_success']);
        }
    } else {
        // Action parameter is missing, return an error
        echo json_encode(['status' => 'error', 'message' => 'Missing action parameter']);
    }
} else {
    // Invalid request method, return an error
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}