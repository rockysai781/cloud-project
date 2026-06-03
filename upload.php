<?php
session_start();

$upload_dir = 'uploads/';
$max_size = 10 * 1024 * 1024; // 10MB

// Create upload directory if needed
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload'])) {
    
    if (!isset($_FILES['userfile']) || $_FILES['userfile']['error'] === UPLOAD_ERR_NO_FILE) {
        $_SESSION['message'] = "⚠️ No file selected. Please choose a file.";
        header("Location: index.php");
        exit;
    }
    
    $error = $_FILES['userfile']['error'];
    
    if ($error !== UPLOAD_ERR_OK) {
        switch ($error) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $_SESSION['message'] = "❌ File exceeds 10MB limit.";
                break;
            case UPLOAD_ERR_PARTIAL:
                $_SESSION['message'] = "❌ File was only partially uploaded.";
                break;
            default:
                $_SESSION['message'] = "❌ Upload failed. Error code: " . $error;
        }
        header("Location: index.php");
        exit;
    }
    
    $tmp_name = $_FILES['userfile']['tmp_name'];
    $original_name = basename($_FILES['userfile']['name']);
    $file_size = $_FILES['userfile']['size'];
    
    // Validate file size
    if ($file_size > $max_size) {
        $_SESSION['message'] = "❌ File too large! Maximum 10MB allowed.";
        header("Location: index.php");
        exit;
    }
    
    // Sanitize filename
    $safe_name = preg_replace("/[^a-zA-Z0-9\.\-_]/", "_", $original_name);
    if (empty($safe_name)) {
        $safe_name = "file_" . time();
    }
    
    $destination = $upload_dir . $safe_name;
    
    // Avoid overwriting
    $counter = 1;
    $path_parts = pathinfo($destination);
    $ext = isset($path_parts['extension']) ? '.' . $path_parts['extension'] : '';
    $basename_no_ext = $path_parts['filename'];
    
    while (file_exists($destination)) {
        $destination = $upload_dir . $basename_no_ext . '_' . $counter . $ext;
        $counter++;
    }
    
    // Move uploaded file
    if (move_uploaded_file($tmp_name, $destination)) {
        $_SESSION['message'] = "✅ Upload success! <strong>" . htmlspecialchars(basename($destination)) . "</strong> saved to your cloud.";
    } else {
        $_SESSION['message'] = "❌ Upload failed. Check folder permissions.";
    }
    
    header("Location: index.php");
    exit;
}

// If accessed directly without POST
header("Location: index.php");
exit;
?>