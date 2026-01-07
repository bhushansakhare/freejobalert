<?php
include "config/db.php"; // database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $whatsapp = mysqli_real_escape_string($conn, $_POST['whatsapp']);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<span style='color:red;'>Invalid email address!</span>";
        exit;
    }

    // Check if already subscribed
    $check = mysqli_query($conn, "SELECT id FROM subscribe WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<span style='color:orange;'>You are already subscribed!</span>";
        exit;
    }

    // Insert into database
    $insert = mysqli_query($conn, "INSERT INTO subscribe (email, whatsapp) VALUES ('$email', '$whatsapp')");
    if ($insert) {
        echo "<span style='color:green;'>Subscribed successfully!</span>";
    } else {
        echo "<span style='color:red;'>Something went wrong!</span>";
    }
}
?>
