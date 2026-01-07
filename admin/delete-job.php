<?php
session_start();
include "../config/db.php";

// OPTIONAL ADMIN AUTH CHECK
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: login.php");
//     exit;
// }

if (!isset($_GET['id'])) {
    header("Location: manage-job.php");
    exit;
}

$job_id = $_GET['id'];

// CHECK JOB EXISTS
$check = mysqli_query($conn, "SELECT id FROM jobs WHERE id='$job_id' LIMIT 1");

if (mysqli_num_rows($check) == 0) {
    header("Location: manage-job.php");
    exit;
}

// 🔴 HARD DELETE (Permanent)
mysqli_query($conn, "DELETE FROM jobs WHERE id='$job_id'");

// ✅ SUCCESS REDIRECT
header("Location: manage-job.php?deleted=1");
exit;
