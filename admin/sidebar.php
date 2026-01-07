<?php
// sidebar.php
?>
<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <a href="dashboard.php" class="active"><i class="fas fa-home"></i>Dashboard</a>
    <a href="manage-job.php"><i class="fas fa-briefcase"></i>Jobs</a>
    <a href="add-job.php"><i class="fas fa-plus-circle"></i>Add Job</a>

    <!-- Categories with toggle dropdown -->
    <div class="sidebar-menu">
        <a href="javascript:void(0);" class="dropdown-btn">
            <i class="fas fa-tags"></i> Categories
            <i class="fas fa-chevron-down dropdown-icon"></i>
        </a>
        <ul class="dropdown-container">
            <li><a href="list-category.php">List Categories</a></li>
            <li><a href="add-category.php">Add Category</a></li>
        </ul>
        <a href="subscribers.php">
        <i class="fas fa-users"></i> Subscribers
    </a>
    </div>

   
</aside>

<div class="overlay" id="overlay"></div>

<!-- JS to toggle dropdown -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropdownBtns = document.querySelectorAll('.dropdown-btn');
    dropdownBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const container = this.nextElementSibling;
            container.style.display = container.style.display === 'block' ? 'none' : 'block';
            // rotate arrow
            this.querySelector('.dropdown-icon').classList.toggle('rotate');
        });
    });
});
</script>
<style>
    /* Dropdown container hidden by default */
.dropdown-container {
    display: none;
    padding-left: 15px; /* indented */
}

/* Dropdown arrow rotate */
.dropdown-icon {
    float: right;
    transition: transform 0.3s;
}

.dropdown-icon.rotate {
    transform: rotate(180deg);
}

/* Optional: adjust list items */
.dropdown-container li {
    margin: 5px 0;
}

</style>