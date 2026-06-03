<?php
$upload_dir = 'uploads/';

if (isset($_GET['file']) && !empty($_GET['file'])) {
    $filename = basename($_GET['file']);
    $filepath = $upload_dir . $filename;
    
    if (file_exists($filepath) && is_file($filepath)) {
        // Set headers to force download
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Expires: 0');
        
        // Clear output buffer and read file
        ob_clean();
        flush();
        readfile($filepath);
        exit;
    } else {
        die("❌ File not found.");
    }
} else {
    die("❌ No file specified.");
}
?>