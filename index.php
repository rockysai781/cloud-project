<?php
session_start();
$upload_dir = 'uploads/';

// Create uploads directory if not exists
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Get all files from uploads directory
$files = [];
if (is_dir($upload_dir)) {
    $scanned = scandir($upload_dir);
    foreach ($scanned as $file) {
        if ($file !== '.' && $file !== '..' && is_file($upload_dir . $file)) {
            $filepath = $upload_dir . $file;
            $size = filesize($filepath);
            
            // Format file size
            if ($size >= 1048576) {
                $size_f = round($size / 1048576, 2) . ' MB';
            } elseif ($size >= 1024) {
                $size_f = round($size / 1024, 1) . ' KB';
            } else {
                $size_f = $size . ' B';
            }
            
            $files[] = [
                'name' => $file,
                'size' => $size_f,
                'size_bytes' => $size,
                'modified' => date('Y-m-d H:i:s', filemtime($filepath)),
                'url' => $upload_dir . urlencode($file)
            ];
        }
    }
    // Sort by newest first
    usort($files, function($a, $b) {
        return $b['modified'] <=> $a['modified'];
    });
}

// Get status message from session
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CloudDrive - Your Personal Cloud Storage</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-cloud-fill"></i> CloudDrive
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="bi bi-files"></i> My Drive
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bootstrap.html">
                        <i class="bi bi-bootstrap"></i> Components
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Container -->
<div class="container my-5">
    <!-- Hero Section -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-primary">
            <i class="bi bi-cloud-arrow-up"></i> Simple Cloud Storage
        </h1>
        <p class="lead text-secondary">Upload, manage, and access your files from anywhere</p>
        <div class="d-flex justify-content-center gap-3">
            <span class="badge bg-light text-dark p-2"><i class="bi bi-database"></i> Files: <?= count($files) ?></span>
            <span class="badge bg-light text-dark p-2"><i class="bi bi-hdd"></i> PHP Backend</span>
        </div>
    </div>

    <!-- Status Message -->
    <?php if ($message): ?>
        <div class="alert alert-dismissible fade show shadow-sm border-0 <?= strpos($message, '✅') !== false ? 'alert-success' : (strpos($message, '❌') !== false ? 'alert-danger' : 'alert-info') ?>" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i> <?= $message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Upload Section -->
    <div class="card shadow-lg border-0 rounded-4 mb-5">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h4 class="mb-0"><i class="bi bi-upload text-primary"></i> Upload New File</h4>
            <p class="text-muted small mt-1">Maximum file size: 10MB</p>
        </div>
        <div class="card-body px-4 pb-4">
            <form action="upload.php" method="POST" enctype="multipart/form-data" id="uploadForm">
                <div class="upload-zone text-center p-5 rounded-3" id="dropzone">
                    <i class="bi bi-cloud-upload-fill upload-icon"></i>
                    <p class="mt-3 mb-2 fw-semibold">Drag & drop your file here</p>
                    <p class="text-muted small">or</p>
                    <button type="button" class="btn btn-outline-primary rounded-pill px-4" id="browseBtn">
                        <i class="bi bi-folder2-open"></i> Browse Files
                    </button>
                    <input type="file" name="userfile" id="fileInput" class="d-none" accept="*/*">
                    <div id="selectedFileInfo" class="mt-3 small text-muted"></div>
                </div>
                <div class="text-end mt-4">
                    <button type="submit" name="upload" class="btn btn-primary rounded-pill px-5 py-2">
                        <i class="bi bi-cloud-arrow-up"></i> Upload to Cloud
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Files Gallery -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-archive"></i> Your Stored Files</h3>
        <button class="btn btn-sm btn-outline-secondary" onclick="location.reload()">
            <i class="bi bi-arrow-repeat"></i> Refresh
        </button>
    </div>

    <?php if (empty($files)): ?>
        <div class="empty-state text-center py-5 bg-light rounded-4">
            <i class="bi bi-inbox fs-1 text-secondary"></i>
            <h4 class="mt-3">Your cloud is empty</h4>
            <p class="text-muted">Upload your first file to get started</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($files as $file): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="file-card card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-3">
                            <?php
                            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                            $icon = 'bi-file-earmark';
                            if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) $icon = 'bi-file-image';
                            elseif ($ext == 'pdf') $icon = 'bi-file-pdf';
                            elseif (in_array($ext, ['zip','rar'])) $icon = 'bi-file-zip';
                            elseif (in_array($ext, ['mp3','wav'])) $icon = 'bi-file-music';
                            elseif (in_array($ext, ['mp4','mkv'])) $icon = 'bi-file-play';
                            elseif (in_array($ext, ['doc','docx'])) $icon = 'bi-file-word';
                            elseif ($ext == 'txt') $icon = 'bi-file-text';
                            ?>
                            <i class="bi <?= $icon ?> file-icon"></i>
                            <p class="file-name mt-2 mb-1" title="<?= htmlspecialchars($file['name']) ?>">
                                <?= htmlspecialchars(strlen($file['name']) > 22 ? substr($file['name'], 0, 19) . '...' : $file['name']) ?>
                            </p>
                            <div class="file-meta small text-muted">
                                <span><?= $file['size'] ?></span>
                                <span class="mx-1">•</span>
                                <span><?= date('m/d/y', strtotime($file['modified'])) ?></span>
                            </div>
                            <div class="btn-group mt-3 w-100" role="group">
                                <a href="<?= $file['url'] ?>" class="btn btn-sm btn-outline-primary rounded-start-pill" download>
                                    <i class="bi bi-download"></i> Get
                                </a>
                                <a href="delete.php?file=<?= urlencode($file['name']) ?>" class="btn btn-sm btn-outline-danger rounded-end-pill" onclick="return confirm('Delete this file permanently?')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="footer bg-dark text-white-50 py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">☁️ CloudDrive - Academic Project | HTML + CSS + PHP + Bootstrap</p>
        <small>Files stored locally in /uploads/ directory</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Drag & drop functionality
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('fileInput');
    const browseBtn = document.getElementById('browseBtn');
    const selectedInfo = document.getElementById('selectedFileInfo');

    browseBtn.addEventListener('click', () => fileInput.click());
    
    fileInput.addEventListener('change', (e) => {
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            selectedInfo.innerHTML = `<i class="bi bi-check-circle-fill text-success"></i> ${file.name} (${(file.size/1024).toFixed(1)} KB)`;
        } else {
            selectedInfo.innerHTML = '';
        }
    });

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(ev => {
        dropzone.addEventListener(ev, preventDefaults);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(ev => {
        dropzone.addEventListener(ev, () => dropzone.classList.add('drag-over'));
    });
    
    ['dragleave', 'drop'].forEach(ev => {
        dropzone.addEventListener(ev, () => dropzone.classList.remove('drag-over'));
    });
    
    dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length) {
            fileInput.files = files;
            const event = new Event('change');
            fileInput.dispatchEvent(event);
        }
    });
</script>
</body>
</html>