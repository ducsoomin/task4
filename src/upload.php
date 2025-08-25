<?php
$uploadDir = __DIR__ . "/uploads/";
$uploadFile = $uploadDir . basename($_FILES['file']['name']);

if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadFile)) {
    echo "✅ File uploaded: <a href='uploads/" . basename($_FILES['file']['name']) . "'>View</a>";
} else {
    echo "❌ Upload failed.";
}
