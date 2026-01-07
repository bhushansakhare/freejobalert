<?php
session_start();
include "../config/db.php";

// JOB ID CHECK
if (!isset($_GET['id'])) {
    die("Job ID missing");
}

$job_id = $_GET['id'];

// FETCH JOB DETAILS
$query = mysqli_query($conn, "
    SELECT j.*, 
           c.category_name,
           s.category_name AS state_name,
           d.category_name AS district_name
    FROM jobs j
    LEFT JOIN categories c ON j.category_id = c.id
    LEFT JOIN categories s ON j.state_id = s.id
    LEFT JOIN categories d ON j.district_id = d.id
    WHERE j.id='$job_id'
    LIMIT 1
");

if (mysqli_num_rows($query) == 0) {
    die("Job not found");
}

$job = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Job – Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
/* ---------- Container ---------- */
.container {
    max-width: 900px;
    margin: 20px auto;
    padding: 0 15px;
    font-family: Arial, sans-serif;
    box-sizing: border-box;
}

/* ---------- Header Buttons ---------- */
.button-group {
    display: flex;
    justify-content: center; /* center horizontally */
    flex-wrap: wrap;         /* wrap on small screens */
    gap: 10px;               /* spacing between buttons */
    margin-bottom: 25px;
}

.btn {
    display: inline-block;
    padding: 8px 16px;
    text-decoration: none;
    border-radius: 4px;
    font-size: 14px;
    text-align: center;
    white-space: nowrap;
    transition: 0.3s;
}

.btn:hover {
    opacity: 0.9;
}

.btn-secondary { background: #6c757d; color: #fff; }
.btn-warning { background: #f0ad4e; color: #000; }

/* ---------- Section Box ---------- */
.section-box {
    border: 1px solid #ddd;
    padding: 20px;
    border-radius: 6px;
    margin-bottom: 20px;
    background: #fafafa;
    box-shadow: 0 0 8px rgba(0,0,0,0.05);
}

/* ---------- Section Title ---------- */
.section-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 15px;
    border-bottom: 2px solid #333;
    padding-bottom: 5px;
}

/* ---------- Table ---------- */
.table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    word-wrap: break-word;
}

.table th, .table td {
    border: 1px solid #ddd;
    padding: 12px 10px;
    text-align: left;
}

.table th {
    background: #333;
    color: #fff;
}

.table tr:nth-child(even) {
    background: #f9f9f9;
}

/* ---------- Badges ---------- */
.badge-active {
    background: #28a745;
    color: #fff;
    padding: 3px 7px;
    border-radius: 4px;
    font-size: 12px;
}
.badge-inactive {
    background: #6c757d;
    color: #fff;
    padding: 3px 7px;
    border-radius: 4px;
    font-size: 12px;
}

/* ---------- Links ---------- */
a {
    color: #007bff;
    text-decoration: none;
}
a:hover { text-decoration: underline; }

/* ---------- Responsive Tables ---------- */
@media (max-width: 768px) {
    .table, .table thead, .table tbody, .table th, .table td, .table tr {
        display: block;
        width: 100%;
    }
    .table tr {
        margin-bottom: 15px;
        border: 1px solid #ccc;
        padding: 12px;
        border-radius: 6px;
        background: #fff;
    }
    .table td {
        border: none;
        padding-left: 50%;
        position: relative;
        text-align: left;
    }
    .table td::before {
        position: absolute;
        top: 12px;
        left: 12px;
        width: 45%;
        white-space: nowrap;
        font-weight: bold;
        color: #333;
        content: attr(data-label); /* uses custom attribute for mobile label */
    }
}
</style>
</head>
<body>

<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<div class="container">

<h2 style="text-align:center; margin-bottom:25px;">View Job</h2>

<!-- Buttons -->
<div class="button-group">
    <a href="manage-job.php" class="btn btn-secondary">← Back to Manage Jobs</a>
    <a href="edit-job.php?id=<?= $job['id']; ?>" class="btn btn-warning">Edit Job</a>
</div>

<!-- BASIC INFO -->
<div class="section-box">
    <div class="section-title">Basic Information</div>
    <table class="table">
        <tr>
            <th>Job Title</th>
            <td data-label="Job Title"><?= htmlspecialchars($job['job_title']); ?></td>
        </tr>
        <tr>
            <th>Organization</th>
            <td data-label="Organization"><?= htmlspecialchars($job['organization']); ?></td>
        </tr>
        <tr>
            <th>Category</th>
            <td data-label="Category"><?= htmlspecialchars($job['category_name']); ?></td>
        </tr>
        <tr>
            <th>Location</th>
            <td data-label="Location">
                <?= htmlspecialchars($job['state_name']); ?>
                <?php if (!empty($job['district_name'])) { ?> – <?= htmlspecialchars($job['district_name']); ?><?php } ?>
            </td>
        </tr>
        <tr>
            <th>Status</th>
            <td data-label="Status"><?= $job['status']==1 ? '<span class="badge-active">Active</span>' : '<span class="badge-inactive">Inactive</span>'; ?></td>
        </tr>
        <tr>
            <th>Created At</th>
            <td data-label="Created At"><?= date("d M Y, h:i A", strtotime($job['created_at'])); ?></td>
        </tr>
    </table>
</div>

<!-- JOB DETAILS -->
<div class="section-box">
    <div class="section-title">Job Details</div>
    <table class="table">
        <tr>
            <th>Qualification</th>
            <td data-label="Qualification"><?= htmlspecialchars($job['qualification']); ?></td>
        </tr>
        <tr>
            <th>Total Posts</th>
            <td data-label="Total Posts"><?= htmlspecialchars($job['total_posts']); ?></td>
        </tr>
        <tr>
            <th>Age Limit</th>
            <td data-label="Age Limit"><?= htmlspecialchars($job['age_limit']); ?></td>
        </tr>
        <tr>
            <th>Application Fees</th>
            <td data-label="Application Fees"><?= nl2br(htmlspecialchars($job['application_fees'])); ?></td>
        </tr>
        <tr>
            <th>Apply Last Date</th>
            <td data-label="Apply Last Date"><?= $job['apply_last_date'] ? date("d M Y", strtotime($job['apply_last_date'])) : '-'; ?></td>
        </tr>
        <tr>
            <th>Apply Link</th>
            <td data-label="Apply Link">
                <?php if(!empty($job['apply_link'])) { ?>
                    <a href="<?= htmlspecialchars($job['apply_link']); ?>" target="_blank"><?= htmlspecialchars($job['apply_link']); ?></a>
                <?php } else { echo '-'; } ?>
            </td>
        </tr>
    </table>
</div>

<!-- DESCRIPTION -->
<div class="section-box">
    <div class="section-title">Job Description</div>
    <p><?= nl2br(htmlspecialchars($job['job_description'])); ?></p>
</div>

<!-- APPLICATION PROCESS -->
<div class="section-box">
    <div class="section-title">Application Process</div>
    <p><?= nl2br(htmlspecialchars($job['application_process'])); ?></p>
</div>

</div>
</body>
</html>
