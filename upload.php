<?php
$targetDir = "images/";
$jsonFile = "images.json";

$uploadSuccess = false;
$uploadedImagePath = "";
$errorMsg = "";

if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $originalName = basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . uniqid() . "_" . $originalName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $photos = [];
            if (file_exists($jsonFile)) {
                $photos = json_decode(file_get_contents($jsonFile), true);
            }
            $photos[] = $targetFile;
            file_put_contents($jsonFile, json_encode($photos, JSON_PRETTY_PRINT));

            $uploadSuccess = true;
            $uploadedImagePath = $targetFile;
        } else {
            $errorMsg = "Error moving uploaded file.";
        }
    } else {
        $errorMsg = "No file uploaded or upload error.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Upload Photo</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 500px;
            margin: 40px auto;
            padding: 20px;
            text-align: center;
            background-color: #f5f5f5;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        form {
            margin-bottom: 20px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        input[type="file"] {
            margin-bottom: 15px;
            font-size: 1em;
        }

        input[type="submit"] {
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 10px 18px;
            font-size: 1em;
            cursor: pointer;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .message {
            margin-top: 20px;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .preview {
            margin-top: 20px;
        }

        .preview img {
            max-width: 100%;
            max-height: 300px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .preview p {
            margin-bottom: 10px;
            color: #555;
        }
    </style>
</head>

<body>
    <h2>Upload Image</h2>
    <form action="upload.php" method="post" enctype="multipart/form-data">
        <input type="file" name="image" accept="image/*" required onchange="previewImage(event)">
        <br>
        <input type="submit" value="Upload">
    </form>

    <div class="preview" id="previewArea" style="display: none;">
        <p>Preview:</p>
        <img id="previewImg" src="" alt="Image Preview">
    </div>

    <?php if ($uploadSuccess): ?>
        <div class="message success"> Uploaded successfully.</div>
        <div class="preview">
            <p>Uploaded Image:</p>
            <img src="<?= htmlspecialchars($uploadedImagePath) ?>" alt="Uploaded Image">
        </div>
    <?php elseif (!empty($errorMsg)): ?>
        <div class="message error"><?= $errorMsg ?></div>
    <?php endif; ?>

    <script>
        function previewImage(event) {
            const preview = document.getElementById("previewImg");
            const previewArea = document.getElementById("previewArea");
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewArea.style.display = "block";
                };
                reader.readAsDataURL(file);
            } else {
                preview.src = "";
                previewArea.style.display = "none";
            }
        }
    </script>
</body>

</html>
