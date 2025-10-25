<!DOCTYPE html>
<html>
<head>
    <title>Multi Upload Gambar dengan Ajax</title>
</head>
<body>
    <h2>Unggah Gambar</h2>
    <form id="upload-form" method="post" enctype="multipart/form-data">
        <input type="file" name="images[]" id="images" multiple accept="image/*">
        <input type="submit" name="submit" value="Unggah">
    </form>

    <div id="status"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="upload.js"></script>
</body>
</html>

