<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    // $password = $_POST['password'];
    // Database se user uthao
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Direct password match (No hashing)
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'Head') {
                header("Location: index.php");
            } else {
                header("Location: user/index.php");
            }
            exit();
        } else {

            echo "<script>alert('Galat Password!');
             
             window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('User nahi mila!'); window.location='login.php';</script>";
    }
}
