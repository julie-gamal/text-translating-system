<?php
include 'config.php';
session_start();

$response = ['status' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Look up user in database
    $stmt = $conn->prepare("SELECT id, username, password, is_admin FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $username, $hashedPassword, $is_admin);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            if ($is_admin) {
                $_SESSION['admin_user'] = $username;
                $response['status'] = 'admin_success';
                $response['message'] = "Admin login successful! Welcome, $username.";
            } else {
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                $response['status'] = 'success';
                $response['message'] = "Login successful! Welcome, $username.";
            }
        } else {
            $response['status'] = 'error';
            $response['message'] = "Incorrect password!";
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = "Email not found!";
    }

    $stmt->close();
}

// ✅ Final Output
if ($response['status'] === 'admin_success') {
    echo 'admin_success';
} elseif ($response['status'] === 'success') {
    echo 'success';
} else {
    echo $response['message']; // error text like "Incorrect password"
}
exit;



?>
