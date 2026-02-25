<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Mowape Louvre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="gallery-container">
        <header>
            <h1>The Mowape Louvre</h1>
            <p class="subtitle">An Exhibition of Mathematical Perfection</p>
        </header>

        <main>
            <div class="curator-statement">
                <h3>The AI Curator</h3>
                <p>
                    "Trash does not belong in my gallery. My AI Curator strictly analyzes the structural integrity and Magic Bytes of every submission. Do not attempt to upload your pathetic '.php' scripts here. Only true, verified artwork will be displayed." <br><br>— Mowape
                </p>
            </div>

            <div class="upload-zone">
                <form action="upload.php" method="POST" enctype="multipart/form-data">
                    <label for="artwork" class="custom-file-upload">
                        Select Masterpiece
                    </label>
                    <input type="file" name="artwork" id="artwork" required>
                    <button type="submit" class="submit-btn">Submit to Curator</button>
                </form>
            </div>

            <?php
            if (isset($_GET['msg'])) {
                echo "<div class='msg'>" . htmlspecialchars($_GET['msg']) . "</div>";
            }
            if (isset($_GET['file'])) {
                echo "<div class='success-msg'>Artwork Accepted: <a href='uploads/" . htmlspecialchars($_GET['file']) . "' target='_blank'>View Here</a></div>";
            }
            ?>
        </main>
    </div>
</body>
</html>