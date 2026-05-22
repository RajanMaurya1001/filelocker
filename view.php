<?php
include 'config.php';

// 1. Security Check: Kya user logged in hai?
if (!isset($_SESSION['user_id'])) {
    die("Access Denied!");
}

// Encryption Settings (Same as upload.php)
$encryption_key = "APKA_SECRET_KEY_YAHAN_LIKHO"; 
$ciphering = "AES-256-CBC";
$encryption_iv = '1234567891011121'; 

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $action = isset($_GET['action']) ? $_GET['action'] : 'view';

    // 2. Database se file ki details nikalna
    $res = mysqli_query($conn, "SELECT * FROM documents WHERE id = '$id'");
    $row = mysqli_fetch_assoc($res);

    if ($row) {
        $file_path = "uploads/" . $row['file_path'];
        $asli_naam = $row['doc_name'] . "." . $row['file_type'];

        if (file_exists($file_path)) {
            // 3. Decryption Process
            $encrypted_content = file_get_contents($file_path);
            $decrypted_content = openssl_decrypt($encrypted_content, $ciphering, $encryption_key, 0, $encryption_iv);

            // 4. Mime Type decide karna
            $mime_types = [
                'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png', 'pdf' => 'application/pdf',
                'webp' => 'image/webp'
            ];
            $content_type = isset($mime_types[$row['file_type']]) ? $mime_types[$row['file_type']] : 'application/octet-stream';

            // 5. Headers Set Karna
            header("Content-Type: " . $content_type);
            
            if ($action == 'download') {
                // Agar download button daba hai toh "Force Download"
                header('Content-Disposition: attachment; filename="' . $asli_naam . '"');
            } else {
                // Agar view button daba hai toh "Browser mein dikhao"
                header('Content-Disposition: inline; filename="' . $asli_naam . '"');
            }

            echo $decrypted_content;
            exit;
        }
    }
}
echo "File not found or access denied!";
?>