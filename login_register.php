<?php
session_start();
require_once 'config.php';

if (!$conn) {
    die("Database connection failed.");
}

// ---------- REGISTER ----------
if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    // Check Email
    $checkEmail = $conn->query("SELECT email FROM users WHERE email='$email'");

    if ($checkEmail === false) {
        die("SQL Error: " . $conn->error);   // shows real error
    }

    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = "Email is already registered!";
        $_SESSION['active_form'] = "register";

    } else {

        $insert = $conn->query("
            INSERT INTO users (username, email, password, role)
            VALUES ('$username','$email','$password','$role')
        ");

        if ($insert === false) {
            die("Insert Error: " . $conn->error); // shows real SQL error
        }
    }

    header("Location: index.php");
    exit();
}


// ---------- LOGIN ----------
if (isset($_POST['login'])) {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($result === false) {
        die("SQL Error: " . $conn->error);   // shows SQL problem
    }

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['username'] = $user['username'];
            $_SESSION['email']    = $user['email'];

            if ($user['role'] === "admin") {
                header("Location: admin_page.php");
                exit();
            } else {
                header("Location: user_page.php");
                exit();
            }
        }
    }

    $_SESSION['login_error'] = "Incorrect email or password!";
    $_SESSION['active_form'] = "login";

    header("Location: index.php");
    exit();
}
?>
