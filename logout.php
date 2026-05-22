<?php
// Session start karna zaroori hai tabhi use destroy kar payenge
session_start();

// Saare session variables ko khali kar do
$_SESSION = array();

// Session ko puri tarah khatam (destroy) kar do
session_destroy();

// Redirect karke login page par bhej do
header("Location: login.php");
exit();
