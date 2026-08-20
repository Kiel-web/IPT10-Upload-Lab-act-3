<?php

$upload_directory = __DIR__ . '/uploads/';
$relative_path = 'uploads/';

// Create uploads directory if it does not exist
if (!is_dir($upload_directory)) {
    mkdir($upload_directory, 0777, true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Uploaded Files Display</title>
    <link rel="stylesheet" href="https://assets.ubuntu.com/v1/vanilla-framework-version-4.15.0.min.css" />
</head>
<body style="padding: 2rem;">
    <div class="u-fixed-width">
        <h2>Uploaded Files Output</h2>
        <a href="index.php" class="p-button">Upload More Files</a>
        <hr />

        <?php
        // 1. Handle Text File
        if (!empty($_FILES['text_file']['name']) && $_FILES['text_file']['error'] === UPLOAD_ERR_OK) {
            $dest = $upload_directory . basename($_FILES['text_file']['name']);
            if (move_uploaded_file($_FILES['text_file']['tmp_name'], $dest)) {
                echo '<div class="p-card"><h3>Text File Content</h3>';
                echo '<textarea cols="70" rows="10" readonly>' . htmlspecialchars(file_get_contents($dest)) . '</textarea>';
                echo '</div><br />';
            }
        }

        // 2. Handle PDF File (Step 1)
        if (!empty($_FILES['pdf_file']['name']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
            $filename = basename($_FILES['pdf_file']['name']);
            $dest = $upload_directory . $filename;
            if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $dest)) {
                echo '<div class="p-card"><h3>PDF Preview</h3>';
                echo '<iframe src="' . $relative_path . urlencode($filename) . '" width="100%" height="500px"></iframe>';
                echo '</div><br />';
            }
        }

        // 3. Handle Audio File (Step 2)
        if (!empty($_FILES['audio_file']['name']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
            $filename = basename($_FILES['audio_file']['name']);
            $dest = $upload_directory . $filename;
            if (move_uploaded_file($_FILES['audio_file']['tmp_name'], $dest)) {
                echo '<div class="p-card"><h3>Audio Player</h3>';
                echo '<audio controls><source src="' . $relative_path . urlencode($filename) . '" type="audio/mpeg">Your browser does not support the audio element.</audio>';
                echo '</div><br />';
            }
        }

        // 4. Handle Image File (Step 3)
        if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $filename = basename($_FILES['image_file']['name']);
            $dest = $upload_directory . $filename;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $dest)) {
                echo '<div class="p-card"><h3>Image Preview</h3>';
                echo '<img src="' . $relative_path . urlencode($filename) . '" alt="Uploaded Image" style="max-width: 100%; height: auto;" />';
                echo '</div><br />';
            }
        }

        // 5. Handle Video File (Step 4)
        if (!empty($_FILES['video_file']['name']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
            $filename = basename($_FILES['video_file']['name']);
            $dest = $upload_directory . $filename;
            if (move_uploaded_file($_FILES['video_file']['tmp_name'], $dest)) {
                echo '<div class="p-card"><h3>Video Player</h3>';
                echo '<video width="640" height="360" controls><source src="' . $relative_path . urlencode($filename) . '" type="video/mp4">Your browser does not support the video tag.</video>';
                echo '</div><br />';
            }
        }
        ?>
    </div>
</body>
</html>