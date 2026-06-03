<?php
session_start();

$upload_dir = 'uploads/';

if (isset($_GET['file']) && !empty($_GET['file'])) {
    $filename = basename($_GET['file']); // Security: prevent path traversal
    $filepath = $upload_dir . $filename;
    
    if (file_exists($filepath) && is_file($filepath)) {
        if (unlink($filepath)) {
            $_SESSION['message'] = "✅ File '$filename' deleted successfully.";
        } else {
            $_SESSION['message'] = "❌ Could not delete file. Permission denied.";
        }
    } else {
        $_SESSION['message'] = "⚠️ File not found.";
    }
} else {
    $_SESSION['message'] = "⚠️ No file specified.";
}

header("Location: index.php");
exit;
?>