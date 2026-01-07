<?php
include "config/db.php";

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
if(!$category_id) die("Category not found.");

// Get category info
$category = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM categories WHERE id=$category_id"));
if(!$category) die("Category not found.");

// Get subcategories
$subcats = mysqli_query($conn,"SELECT * FROM categories WHERE parent_id=$category_id AND status=1");

// Get jobs under this category or its subcategories
$job_sql = "
SELECT * FROM jobs 
WHERE status=1 
AND (category_id=$category_id OR category_id IN (SELECT id FROM categories WHERE parent_id=$category_id))
ORDER BY apply_last_date DESC
";
$jobs = mysqli_query($conn, $job_sql);
?>
<!DOCTYPE html>
<html>
<head>
<title><?= htmlspecialchars($category['category_name']) ?> Jobs</title>
<link rel="stylesheet" href="css/jobs.css">
</head>
<body>
<h1><?= htmlspecialchars($category['category_name']) ?> Jobs</h1>

<?php if(mysqli_num_rows($subcats) > 0): ?>
<h2>Subcategories</h2>
<ul>
<?php while($sub = mysqli_fetch_assoc($subcats)): ?>
<li><a href="category-view.php?category=<?= $sub['id'] ?>"><?= htmlspecialchars($sub['category_name']) ?></a></li>
<?php endwhile; ?>
</ul>
<?php endif; ?>

<h2>Jobs</h2>
<?php if(mysqli_num_rows($jobs) > 0): ?>
<?php while($job = mysqli_fetch_assoc($jobs)): ?>
<div class="job-card">
    <h3><a href="job-detail.php?job=<?= $job['id'] ?>"><?= htmlspecialchars($job['job_title']) ?></a></h3>
    <p><?= htmlspecialchars($job['organization']) ?></p>
    <p>Last Date: <?= date("d M Y", strtotime($job['apply_last_date'])) ?></p>
</div>
<?php endwhile; ?>
<?php else: ?>
<p>No jobs found in this category.</p>
<?php endif; ?>
</body>
</html>
