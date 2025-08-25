<!DOCTYPE html>
<html>
<head>
    <title>Upload Lab</title>
</head>
<body>
    <h1>File Upload (Symlink Vulnerable)</h1>
    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="file">
        <button type="submit">Upload</button>
    </form>
</body>
</html>
