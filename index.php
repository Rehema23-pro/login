<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Poster Upload</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f7fb;
            color: #333;
        }

        header {
            background: linear-gradient(90deg, #0f9d58, #4285f4);
            padding: 20px;
            text-align: center;
            color: white;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0px 3px 6px rgba(0,0,0,0.2);
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
        }

        h2 {
            color: #0f9d58;
            border-bottom: 2px solid #0f9d58;
            display: inline-block;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        form {
            margin-bottom: 40px;
        }

        input[type="text"], textarea, input[type="file"] {
            width: 90%;
            max-width: 500px;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }

        input[type="text"]:focus, textarea:focus {
            border-color: #4285f4;
            box-shadow: 0px 0px 5px rgba(66,133,244,0.5);
        }

        textarea {
            resize: none;
            height: 80px;
        }

        button {
            background: #4285f4;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background: #0f9d58;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .poster {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .poster:hover {
            transform: translateY(-5px);
            box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
        }

        .poster img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .poster h3 {
            margin: 5px 0;
            color: #0f9d58;
        }

        .poster p {
            font-size: 14px;
            color: #555;
        }

        .poster small {
            display: block;
            margin-top: 8px;
            font-size: 12px;
            color: #999;
        }
    </style>
</head>
<body>

    <header>
        🎨 Poster Upload & Gallery
    </header>

    <div class="container">
        <h2>Upload Your Poster</h2>
        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Poster Title" required><br>
            <textarea name="description" placeholder="Poster Description"></textarea><br>
            <input type="file" name="poster" required><br>
            <button type="submit" name="upload">Upload Poster</button>
        </form>

        <h2>Uploaded Posters</h2>
        <div class="gallery">
            <?php
            include "db.php";
            $result = mysqli_query($conn, "SELECT * FROM posters ORDER BY uploaded_at DESC");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='poster'>";
                echo "<img src='posters/" . $row['image'] . "' alt='Poster'>";
                echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
                echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                echo "<small>Uploaded on: " . $row['uploaded_at'] . "</small>";
                echo "</div>";
            }
            ?>
        </div>
    </div>

</body>
</html>
