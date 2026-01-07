<?php
include "config/db.php";

/* =======================
   GET FILTERS & SEARCH
======================= */
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) && is_numeric($_GET['category']) ? (int)$_GET['category'] : 0;
$state = isset($_GET['state']) && is_numeric($_GET['state']) ? (int)$_GET['state'] : 0;
$district = isset($_GET['district']) && is_numeric($_GET['district']) ? (int)$_GET['district'] : 0;
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

/* =======================
   JOB QUERY
======================= */
$where = " WHERE j.status = 1 ";

if ($slug) {
    // View single job by slug
    $where .= " AND j.slug = '" . mysqli_real_escape_string($conn, $slug) . "'";
} else {
    // Apply filters
    if ($category) $where .= " AND j.category_id = $category";
    if ($state) $where .= " AND j.state_id = $state";
    if ($district) $where .= " AND j.district_id = $district";
    if ($search) {
        $search_esc = mysqli_real_escape_string($conn, $search);
        $where .= " AND (j.job_title LIKE '%$search_esc%' OR j.organization LIKE '%$search_esc%')";
    }
}

$sql = "
SELECT j.*, 
       c.category_name AS category_name,
       s.category_name AS state_name,
       d.category_name AS district_name
FROM jobs j
LEFT JOIN categories c ON j.category_id = c.id
LEFT JOIN categories s ON j.state_id = s.id
LEFT JOIN categories d ON j.district_id = d.id
$where
ORDER BY j.apply_last_date DESC
";

$jobs = mysqli_query($conn, $sql);
if (!$jobs) die("SQL Error: " . mysqli_error($conn));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $slug ? 'Job Details' : 'Jobs' ?> – FreeJobAlert</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/job-details.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="<?= $slug ? 'view-detail' : 'view-list' ?>">


<header>
<div class="top-bar">
<div class="container flex-between">
<a class="logo" href="index.php">FreeJobAlert</a>
<span>Latest Govt & Private Job Notifications</span>
</div>
</div>

<div class="container">
<!-- SEARCH FORM -->
<form class="search-box" method="GET" action="">
<input type="text" name="search" placeholder="Search jobs by keyword or company" value="<?= htmlspecialchars($search) ?>">
<button type="submit"><i class="fa fa-search"></i></button>
</form>
</div>
</header>

<section class="hero">
<div class="container">
<h1><?= $slug ? 'Job Details' : 'Latest Govt & Private Job Notifications' ?></h1>
<p>All Jobs, Results, Admit Cards & Updates</p>
</div>
</section>

<main class="container main-grid">

<section>
<?php if(mysqli_num_rows($jobs) == 0): ?>
<p>No jobs found <?= $slug ? '' : 'for "<strong>'.htmlspecialchars($search).'</strong>"' ?>.</p>
<?php endif; ?>

<?php while($job = mysqli_fetch_assoc($jobs)): ?>
<div class="job-card">

    <?php if($slug): ?>
    <!-- JOB DETAILS PAGE -->
    <div class="job-header">
        <h2><?= htmlspecialchars($job['job_title']) ?></h2>
        <p class="organization"><?= htmlspecialchars($job['organization']) ?></p>
    </div>
    <div class="job-meta">
        <span><i class="fa-solid fa-list"></i> <?= $job['category_name'] ?? '-' ?></span>
        <span><i class="fa-solid fa-location-dot"></i> <?= $job['state_name'] ?? '-' ?></span>
        <span><i class="fa-solid fa-map-pin"></i> <?= $job['district_name'] ?? '-' ?></span>
        <span><i class="fa-solid fa-calendar"></i> Last Date: <?= $job['apply_last_date'] ? date("d M Y", strtotime($job['apply_last_date'])) : '-' ?></span>
    </div>

    <table class="job-table">
        <tr>
            <th>Post Name</th>
            <th>Qualification</th>
            <th>Total Posts</th>
            <th>Last Date</th>
        </tr>
        <tr>
            <td><?= htmlspecialchars($job['job_title']); ?></td>
            <td><?= htmlspecialchars($job['qualification']); ?></td>
            <td><?= htmlspecialchars($job['total_posts']); ?></td>
            <td><?= $job['apply_last_date'] ? date("d M Y", strtotime($job['apply_last_date'])) : '-' ?></td>
        </tr>
    </table>

    <div class="section">
        <h3>Job Description</h3>
        <p><?= nl2br(htmlspecialchars($job['job_description'])); ?></p>
    </div>

    <div class="section">
        <h3>Application Process</h3>
        <p><?= nl2br(htmlspecialchars($job['application_process'])); ?></p>
        <p><b>Application Fees:</b> <?= htmlspecialchars($job['application_fees']); ?></p>
        <p><b>Age Limit:</b> <?= htmlspecialchars($job['age_limit']); ?></p>

        <?php if(!empty($job['apply_link'])): ?>
        <a href="<?= htmlspecialchars($job['apply_link']); ?>" target="_blank" class="apply-btn">Apply Online</a>
        <?php endif; ?>
    </div>

    <?php else: ?>
    <!-- JOB LIST PAGE -->
    <h3><?= $job['job_title'] ?></h3>
    <p><?= $job['organization'] ?></p>
    <div class="job-meta">
        <span>Last Date: <?= date("d M Y", strtotime($job['apply_last_date'])) ?></span>
        <a class="btn" href="job-detail.php?slug=<?= $job['slug'] ?>">View</a>
    </div>
    <?php endif; ?>

</div>
<?php endwhile; ?>
</section>

<aside>
  <div class="widget">
    <h3>Get Job Alerts</h3>
    <form method="POST" id="jobAlertForm">
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="whatsapp" placeholder="WhatsApp" required>
      <button type="submit">Subscribe</button>
    </form>
    <p id="formMessage" style="color:green; margin-top:5px;"></p>
  </div>
  <div class="widget ad-box">Advertisement</div>
</aside>

</main>

<footer class="site-footer">
<div class="footer-links">
    <a href="#">About</a>
    <a href="#">Privacy</a>
    <a href="#">Terms</a>
    <a href="#">Contact</a>
</div>

<p>© <?= date("Y") ?> FreeJobAlert</p>
</footer>
<script>
document.getElementById('jobAlertForm').addEventListener('submit', function(e){
    e.preventDefault(); // page reload roko

    let formData = new FormData(this);
    fetch('subscribe.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById('formMessage').innerHTML = data;
        this.reset(); // form clear
    });
});
</script>
</body>
</html>
