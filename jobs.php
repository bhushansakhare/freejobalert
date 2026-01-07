<?php
include "config/db.php";

/* STATES */
$stateNames = [
    'Andhra Pradesh','Assam','Bihar','Chhattisgarh','Gujarat',
    'Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala',
    'Madhya Pradesh','Odisha','Punjab','Rajasthan','Tamil Nadu',
    'Telangana','Uttar Pradesh','Uttarakhand','West Bengal',
    'Delhi','Maharashtra'
];
$stateList = "'" . implode("','", $stateNames) . "'";

/* MENU DATA */
$jobCategories = mysqli_query($conn,"
    SELECT * FROM categories
    WHERE parent_id=0 AND status=1
    AND category_name NOT IN ($stateList)
    ORDER BY category_name ASC
");

$states = mysqli_query($conn,"
    SELECT * FROM categories
    WHERE parent_id=0 AND status=1
    AND category_name IN ($stateList)
    ORDER BY category_name ASC
");

$categoryIcons = [
    'Bank Jobs'=>'fa-building-columns',
    'Railway Jobs'=>'fa-train',
    'Defence Jobs'=>'fa-shield-halved',
    'Police Jobs'=>'fa-user-shield',
    'Teaching Jobs'=>'fa-chalkboard-teacher',
    'Engineering Jobs'=>'fa-gears',
    'Medical Jobs'=>'fa-user-doctor',
    'IT Jobs'=>'fa-laptop-code',
    'Private Jobs'=>'fa-briefcase',
    'Result'=>'fa-square-poll-vertical',
    'Admit Card'=>'fa-id-card',
    'Answer Key'=>'fa-file-lines',
    'Syllabus'=>'fa-book'
];

/* ===== SEARCH & PAGINATION ===== */
$search = '';
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $search_esc = mysqli_real_escape_string($conn, $search);
}

// Pagination variables
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$jobsPerPage = 5;
$offset = ($page - 1) * $jobsPerPage;

// Total jobs count
$totalJobsQuery = "SELECT COUNT(*) as total FROM jobs WHERE status=1";
if($search){
    $totalJobsQuery .= " AND (job_title LIKE '%$search_esc%' OR organization LIKE '%$search_esc%')";
}
$totalJobsResult = mysqli_query($conn, $totalJobsQuery);
$totalJobsRow = mysqli_fetch_assoc($totalJobsResult);
$totalJobs = $totalJobsRow['total'];
$totalPages = ceil($totalJobs / $jobsPerPage);

// Jobs fetch
if($search){
    $jobsQuery = "
        SELECT * FROM jobs
        WHERE status=1
        AND (job_title LIKE '%$search_esc%' OR organization LIKE '%$search_esc%')
        ORDER BY apply_last_date DESC
        LIMIT $offset, $jobsPerPage
    ";
}else{
    $jobsQuery = "
        SELECT * FROM jobs
        WHERE status=1
        ORDER BY apply_last_date DESC
        LIMIT $offset, $jobsPerPage
    ";
}

$jobs = mysqli_query($conn, $jobsQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FreeJobAlert – Latest Govt Jobs</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="css/jobs.css">
<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- PAGINATION CSS -->
<style>
.pagination {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 5px;
    margin-top: 20px;
}
.pagination a {
    padding: 6px 12px;
    text-decoration: none;
    border: 1px solid #ddd;
    color: #007bff;
    border-radius: 4px;
    min-width: 35px;
    text-align: center;
    font-size: 14px;
    transition: 0.3s;
}
.pagination a:hover {
    background-color: #007bff;
    color: #fff;
}
.pagination a.active {
    background-color: #007bff;
    color: #fff;
    border-color: #007bff;
}
@media (max-width: 480px) {
    .pagination a {
        padding: 5px 8px;
        font-size: 12px;
        min-width: 28px;
    }
}
</style>
</head>
<body>

<header>
<div class="top-bar">
<div class="container flex-between">
<a class="logo">FreeJobAlert</a>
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

<!-- AUTO SCROLL NAV -->
<div class="nav-marquee">
<nav class="main-nav" id="autoScrollNav">
<?php while($cat=mysqli_fetch_assoc($jobCategories)){
$icon=$categoryIcons[$cat['category_name']]??'fa-folder-open'; ?>
<a class="nav-item" href="job-detail.php?category=<?= $cat['id'] ?>">
<i class="fa-solid <?= $icon ?>"></i><?= $cat['category_name'] ?>
</a>
<?php } ?>
<?php while($st=mysqli_fetch_assoc($states)){ ?>
<a class="nav-item state" href="job-detail.php?state=<?= $st['id'] ?>">
<i class="fa-solid fa-location-dot"></i><?= strtoupper(substr($st['category_name'],0,2)) ?>
</a>
<?php } ?>
</nav>
</div>
</header>

<section class="hero">
<div class="container">
<h1>Latest Govt & Private Job Notifications</h1>
<p>All Jobs, Results, Admit Cards & Updates</p>
</div>
</section>

<main class="container main-grid">

<section>
<?php if(mysqli_num_rows($jobs) == 0){ ?>
<p>No jobs found for "<strong><?= htmlspecialchars($search) ?></strong>"</p>
<?php } ?>

<?php while($job=mysqli_fetch_assoc($jobs)){ ?>
<div class="job-card">
<h3><?= $job['job_title'] ?></h3>
<p><?= $job['organization'] ?></p>
<div class="job-meta">
<span>Last Date: <?= date("d M Y",strtotime($job['apply_last_date'])) ?></span>
<a class="btn" href="job-detail.php?slug=<?= $job['slug'] ?>">View</a>
</div>
</div>
<?php } ?>

<!-- RESPONSIVE PAGINATION -->
<?php
$maxPagesToShow = 5; // max 5 pages at a time
$startPage = max(1, $page - 2);
$endPage = min($totalPages, $startPage + $maxPagesToShow - 1);
?>
<div class="pagination">
    <!-- Previous -->
    <?php if($page > 1): ?>
        <a href="?search=<?= urlencode($search) ?>&page=<?= $page-1 ?>">&laquo; Prev</a>
    <?php endif; ?>

    <!-- Page Numbers -->
    <?php for($i=$startPage; $i<=$endPage; $i++): ?>
        <a href="?search=<?= urlencode($search) ?>&page=<?= $i ?>" class="<?= $i==$page?'active':'' ?>"><?= $i ?></a>
    <?php endfor; ?>

    <!-- Next -->
    <?php if($page < $totalPages): ?>
        <a href="?search=<?= urlencode($search) ?>&page=<?= $page+1 ?>">Next &raquo;</a>
    <?php endif; ?>
</div>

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
<a>About</a><a>Privacy</a><a>Terms</a><a>Contact</a>
</div>
<p>© <?= date("Y") ?> FreeJobAlert</p>
</footer>

<script>
const nav=document.getElementById("autoScrollNav");
let x=0,speed=0.35;
function scrollNav(){
x+=speed;
if(x>=nav.scrollWidth-window.innerWidth){x=0}
nav.parentElement.scrollLeft=x;
requestAnimationFrame(scrollNav);
}
scrollNav();
nav.addEventListener("mouseenter",()=>speed=0);
nav.addEventListener("mouseleave",()=>speed=0.35);
</script>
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
