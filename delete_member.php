<?php
include 'config.php';

// Check karna ki ID aayi hai ya nahi
if (isset($_GET['id'])) {
    // ID ko secure karna
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Sirf 'Member' role wale ko hi delete karne dena (Security check)
    $sql = "DELETE FROM users WHERE id = '$id' AND role = 'Member'";

    if (mysqli_query($conn, $sql)) {
        // Delete hone ke baad wapas members list par bhej do
        header("Location: members.php?msg=deleted");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Agar bina ID ke koi is page par aaye toh wapas bhej do
    header("Location: members.php");
    exit();
}
