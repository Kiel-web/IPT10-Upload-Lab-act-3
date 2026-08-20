<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #3</title>
    <link rel="icon" href="https://phpsandbox.io/assets/img/brand/phpsandbox.png">
    <link rel="stylesheet" href="https://assets.ubuntu.com/v1/vanilla-framework-version-4.15.0.min.css" />   
</head>

<body style="background-color: pink;">
<div class="u-fixed-width">
  <div class="p-logo-section">
    <div class="p-logo-section__items">
      <div class="p-logo-section__item">
        <img class="p-logo-section__logo" src="https://www.auf.edu.ph/home/images/logo2.png" alt="Angeles University Foundation">
      </div>
    </div>
  </div>
</div>

<div class="row--50-50 grid-demo">
  <div class="col">
    <h4>File Upload</h4>

    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <!-- Text File Input -->
        <div class="p-card">
            <h3>Text File</h3>
            <p class="p-card__content">
                <input type="file" name="text_file" accept=".txt" />
            </p>
        </div>

        <!-- PDF File Input (Step 1) -->
        <div class="p-card">
            <h3>PDF File</h3>
            <p class="p-card__content">
                <input type="file" name="pdf_file" accept=".pdf" />
            </p>
        </div>

        <!-- Audio File Input (Step 2) -->
        <div class="p-card">
            <h3>Audio File</h3>
            <p class="p-card__content">
                <input type="file" name="audio_file" accept=".mp3,audio/mpeg" />
            </p>
        </div>

        <!-- Image File Input (Step 3) -->
        <div class="p-card">
            <h3>Image File</h3>
            <p class="p-card__content">
                <input type="file" name="image_file" accept="image/*" />
            </p>
        </div>

        <!-- Video File Input (Step 4) -->
        <div class="p-card">
            <h3>Video File</h3>
            <p class="p-card__content">
                <input type="file" name="video_file" accept=".mp4,video/mp4" />
            </p>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="p-button--positive">
                Upload All Files
            </button>
        </div>
    </form>
  </div>
  
  <div class="col">
    <img class="p-logo-section__logo" src="https://www.auf.edu.ph/home/images/mascot/CCS.png" alt="College of Computing Studies">
  </div>
</div>

</body>
</html>