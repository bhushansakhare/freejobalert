<?php
session_start();
include "../config/db.php";

// STATUS TOGGLE
if (isset($_GET['status']) && isset($_GET['id'])) {
    $job_id = $_GET['id'];
    $status = $_GET['status'] == 1 ? 0 : 1;
    mysqli_query($conn, "UPDATE jobs SET status='$status' WHERE id='$job_id'");
    header("Location: manage-job.php");
    exit;
}

// FETCH ALL JOBS
$jobs = mysqli_query($conn, "
    SELECT j.*, 
           c.category_name,
           s.category_name AS state_name
    FROM jobs j
    LEFT JOIN categories c ON j.category_id = c.id
    LEFT JOIN categories s ON j.state_id = s.id
    ORDER BY j.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Jobs</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
    /* General Table Styling */
    .jobs-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .jobs-table th, .jobs-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    .jobs-table th {
        background-color: #333;
        color: #fff;
    }

    .jobs-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    /* Badge Styling */
    .badge-expired { background: #dc3545; color: #fff; padding: 3px 7px; border-radius: 4px; font-size: 12px; }
    .badge-active { background: #28a745; color: #fff; padding: 3px 7px; border-radius: 4px; font-size: 12px; }
    .badge-inactive { background: #6c757d; color: #fff; padding: 3px 7px; border-radius: 4px; font-size: 12px; }

    /* Action Buttons */
    .action-btn {
        display: inline-block;
        padding: 5px 10px;
        font-size: 12px;
        margin-right: 5px;
        text-decoration: none;
        border-radius: 4px;
        color: #fff;
    }
    .btn-view { background: #17a2b8; }
    .btn-edit { background: #ffc107; color: #000; }
    .btn-toggle { background: #6c757d; }
    .btn-delete { background: #dc3545; }

    /* Pagination */
    .pagination {
        margin: 15px 0;
        text-align: center;
    }
    .pagination button {
        padding: 6px 12px;
        margin: 2px;
        border: none;
        background: #333;
        color: #fff;
        border-radius: 4px;
        cursor: pointer;
    }
    .pagination button.active {
        background: #28a745;
    }

    /* Responsive Table */
    @media (max-width: 768px) {
        .jobs-table, .jobs-table thead, .jobs-table tbody, .jobs-table th, .jobs-table td, .jobs-table tr {
            display: block;
        }
        .jobs-table tr {
            margin-bottom: 15px;
            border: 1px solid #ccc;
            padding: 10px;
        }
        .jobs-table td {
            border: none;
            position: relative;
            padding-left: 50%;
            text-align: left;
        }
        .jobs-table td::before {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 45%;
            white-space: nowrap;
            font-weight: bold;
        }
        .jobs-table td:nth-of-type(1)::before { content: "#"; }
        .jobs-table td:nth-of-type(2)::before { content: "Job Title"; }
        .jobs-table td:nth-of-type(3)::before { content: "Category"; }
        .jobs-table td:nth-of-type(4)::before { content: "State"; }
        .jobs-table td:nth-of-type(5)::before { content: "Last Date"; }
        .jobs-table td:nth-of-type(6)::before { content: "Status"; }
        .jobs-table td:nth-of-type(7)::before { content: "Actions"; }
    }
    </style>
</head>
<body>

<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<div class="main-content">
    <h2>Manage Jobs</h2>

    <table class="jobs-table" id="jobsTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Job Title</th>
                <th>Category</th>
                <th>State</th>
                <th>Last Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $i = 1;
        $today = date("Y-m-d");
        $allJobs = []; // Store jobs for JS pagination
        while ($job = mysqli_fetch_assoc($jobs)) {
            $expired = (!empty($job['apply_last_date']) && $job['apply_last_date'] < $today);
            $allJobs[] = $job;
        }
        ?>
        </tbody>
    </table>

    <div class="pagination" id="pagination"></div>
</div>

<script>
// ----- JS Pagination -----
const jobs = <?php echo json_encode($allJobs); ?>;
const rowsPerPage = 10;
const tbody = document.querySelector("#jobsTable tbody");
const paginationDiv = document.getElementById("pagination");

function renderPage(page) {
    tbody.innerHTML = "";
    const start = (page - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const today = new Date().toISOString().split('T')[0];

    for (let i = start; i < end && i < jobs.length; i++) {
        const job = jobs[i];
        const expired = job.apply_last_date && job.apply_last_date < today;
        const tr = document.createElement("tr");

        tr.innerHTML = `
            <td>${i+1}</td>
            <td>${job.job_title}${expired ? ' <span class="badge-expired">Expired</span>' : ''}</td>
            <td>${job.category_name}</td>
            <td>${job.state_name}</td>
            <td>${job.apply_last_date ? new Date(job.apply_last_date).toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' }) : '-'}</td>
            <td>${job.status == 1 ? '<span class="badge-active">Active</span>' : '<span class="badge-inactive">Inactive</span>'}</td>
            <td>
                <a href="view-job.php?id=${job.id}" class="action-btn btn-view">View</a>
                <a href="edit-job.php?id=${job.id}" class="action-btn btn-edit">Edit</a>
                <a href="manage-job.php?id=${job.id}&status=${job.status}" class="action-btn btn-toggle">${job.status==1?'Disable':'Enable'}</a>
                <a href="delete-job.php?id=${job.id}" class="action-btn btn-delete" onclick="return confirm('Are you sure you want to delete this job?');">Delete</a>
            </td>
        `;
        tbody.appendChild(tr);
    }

    // Pagination buttons
    paginationDiv.innerHTML = "";
    const totalPages = Math.ceil(jobs.length / rowsPerPage);
    for (let i = 1; i <= totalPages; i++) {
        const btn = document.createElement("button");
        btn.textContent = i;
        btn.classList.toggle("active", i === page);
        btn.addEventListener("click", () => renderPage(i));
        paginationDiv.appendChild(btn);
    }
}

// Render first page
if(jobs.length>0) renderPage(1);
</script>
<?php include 'footer.php'; ?>

</body>
</html>
