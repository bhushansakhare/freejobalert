<?php
session_start();
include "../config/db.php";

// ID CHECK
if (!isset($_GET['id'])) {
    header("Location: list-category.php");
    exit;
}

$category_id = $_GET['id'];

/* 1️⃣ CHECK CATEGORY EXISTS */
$check = mysqli_query($conn, "SELECT * FROM categories WHERE id='$category_id'");
if (mysqli_num_rows($check) == 0) {
    header("Location: list-category.php");
    exit;
}

/* 2️⃣ CHECK CHILD CATEGORIES (State → District case) */
$child = mysqli_query($conn,
    "SELECT id FROM categories WHERE parent_id='$category_id'"
);

if (mysqli_num_rows($child) > 0) {
    // child hai → delete allowed nahi
    header("Location: list-category.php?error=has_child");
    exit;
}

/* 3️⃣ CHECK JOBS USING THIS CATEGORY (IMPORTANT) */
$jobCheck = mysqli_query($conn,
    "SELECT id FROM jobs 
     WHERE category_id='$category_id'
        OR state_id='$category_id'
        OR district_id='$category_id'"
);

if (mysqli_num_rows($jobCheck) > 0) {
    // job linked hai → delete allowed nahi
    header("Location: list-category.php?error=job_exists");
    exit;
}

/* 4️⃣ SAFE DELETE */
mysqli_query($conn, "DELETE FROM categories WHERE id='$category_id'");

/* 5️⃣ REDIRECT */
header("Location: list-category.php?deleted=1");
exit;
