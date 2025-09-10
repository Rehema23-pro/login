<?php
include "db.php";

if (isset($_POST['upload'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $targetDir = "posters/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["poster"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["poster"]["tmp_name"], $targetFile)) {
        $sql = "INSERT INTO posters (title, description, image) VALUES ('$title', '$description', '$fileName')";
        if (mysqli_query($conn, $sql)) {
            echo "Poster uploaded successfully! <a href='index.php'>Go back</a>";
        } else {
            echo "Database error: " . mysqli_error($conn);
        }
    } else {
        echo "Sorry, there was an error uploading your poster.";
    }
}
?>
