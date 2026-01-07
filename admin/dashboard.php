<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

// Fetch counts
$category_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM categories"))['total'];
$job_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs"))['total'];
$manage_job_count = $job_count; // For demonstration
?>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

/* Main container */
.main-content {
    max-width: 1000px;
    margin: 50px auto;
    padding: 20px;
}

/* Heading */
.main-content h2 {
    text-align: center;
    margin-bottom: 40px;
    font-size: 28px;
}

/* Dashboard cards grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

/* Card style */
.dashboard-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
}

.dashboard-card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Flex wrapper inside card */
.card-content {
    display: flex;
    align-items: center;
    gap: 15px; /* space between icon and text */
}

/* Icon styling */
.card-content i {
    font-size: 40px;
    color: #007bff;
    flex-shrink: 0;
    transition: transform 0.3s;
}

.dashboard-card:hover i {
    transform: rotate(15deg) scale(1.2);
}

/* Text area */
.card-text .title {
    font-size: 18px;
    font-weight: 600;
}

.card-text .count {
    font-size: 28px;
    font-weight: 700;
    color: #007bff;
}

.card-text .desc {
    font-size: 13px;
    color: #555;
    margin-top: 4px;
}

/* Responsive: wrap text below icon on small screens */
@media (max-width: 600px) {
    .card-content {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
}
</style>

<main class="main-content">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h2>

    <div class="dashboard-grid">
        <!-- Categories Card -->
        <div class="dashboard-card">
            <div class="card-content">
                <i class="fas fa-layer-group"></i>
                <div class="card-text">
                    <div class="title">Categories</div>
                    <div class="count" data-count="<?php echo $category_count; ?>">0</div>
                    <div class="desc">Total Categories</div>
                </div>
            </div>
        </div>

        <!-- Jobs Card -->
        <div class="dashboard-card">
            <div class="card-content">
                <i class="fas fa-briefcase"></i>
                <div class="card-text">
                    <div class="title">Jobs</div>
                    <div class="count" data-count="<?php echo $job_count; ?>">0</div>
                    <div class="desc">Total Jobs</div>
                </div>
            </div>
        </div>

        <!-- Manage Jobs Card -->
        <div class="dashboard-card">
            <div class="card-content">
                <i class="fas fa-tasks"></i>
                <div class="card-text">
                    <div class="title">Manage Jobs</div>
                    <div class="count" data-count="<?php echo $manage_job_count; ?>">0</div>
                    <div class="desc">Active Jobs</div>
                </div>
            </div>
        </div>

        <!-- Logout Card -->
       
    </div>
</main>

<!-- JS for animated counter -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
$(document).ready(function() {
    $('.count').each(function() {
        var $this = $(this),
            countTo = $this.attr('data-count');
        if(countTo){
            $({ countNum: 0 }).animate({ countNum: countTo }, {
                duration: 1500,
                easing: 'swing',
                step: function() { $this.text(Math.floor(this.countNum)); },
                complete: function() { $this.text(this.countNum); }
            });
        }
    });
});
</script>

<?php include 'footer.php'; ?>
