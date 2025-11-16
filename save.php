<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values
    $name    = $_POST["name"];
    $phone   = $_POST["phone"];
    $purpose = $_POST["purpose"];
    $address = $_POST["address"];
    $photo   = $_POST["photo"];

    // Create uploads folder if not exists
    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    // Save Base64 image
    if ($photo) {
        $photo = str_replace("data:image/png;base64,", "", $photo);
        $photo = str_replace(" ", "+", $photo);
        $imageData = base64_decode($photo);

        $fileName = "uploads/visitor_" . time() . ".png";
        file_put_contents($fileName, $imageData);
    }

    // Save text data
    $data = "Name: $name\nPhone: $phone\nPurpose: $purpose\nAddress: $address\nImage: $fileName\n\n";
    file_put_contents("visitor_data.txt", $data, FILE_APPEND);

    echo "<h2>Visitor Entry Saved Successfully!</h2>";
    echo "<a href='index.html'>Go Back</a>";
}
?>
