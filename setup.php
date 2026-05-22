<?php
include 'config.php';

// Ab hum hash nahi kar rahe, direct password use karenge
$admin_pass = 'admin123';
$member_pass = 'user123';

// 1. Family Head (Papa)
$sql1 = "INSERT INTO users (full_name, email, password, role, relation) 
         VALUES ('Rajesh Kumar', 'admin@mail.com', '$admin_pass', 'Head', 'Father')";

// 2. Family Member (Son)
$sql2 = "INSERT INTO users (full_name, email, password, role, relation) 
         VALUES ('Rahul Kumar', 'user@mail.com', '$member_pass', 'Member', 'Son')";

if ($conn->query($sql1) && $conn->query($sql2)) {
    echo "✅ Admin aur User create ho gaye (Plain Text)!<br>";
    echo "Admin: admin@mail.com | admin123<br>";
    echo "User: user@mail.com | user123";
} else {
    echo "❌ Error: " . $conn->error;
}
