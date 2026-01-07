<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

/* DELETE SUBSCRIBER */
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM subscribe WHERE id=$delete_id");
    header("Location: subscribers.php");
    exit;
}

/* Pagination setup */
$limit = 5; // rows per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$start = ($page - 1) * $limit;

/* Total subscribers */
$totalResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM subscribe");
$totalRow = mysqli_fetch_assoc($totalResult);
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

/* Fetch paginated subscribers */
$subs = mysqli_query($conn, "SELECT * FROM subscribe ORDER BY id DESC LIMIT $start, $limit");
?>

<style>
/* Content wrapper */
.content {
    padding: 120px 40px 80px 40px;
    background: #f7f9fc;
    min-height: 100vh;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

/* Table wrapper */
.table-wrapper {
    width: 90%;
    max-width: 900px;
    margin: 20px 0 0 340px; /* desktop left shift */
    background: white;
    border-radius: 6px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    overflow-x: auto;
}

/* Table styling */
.responsive-table {
    width: 100%;
    border-collapse: collapse;
    font-family: Arial, sans-serif;
}

.responsive-table th, .responsive-table td {
    border: 1px solid #ddd;
    padding: 12px 15px;
    text-align: left;
}

.responsive-table th {
    background-color: #333;
    color: #fff;
    font-weight: 600;
}

.responsive-table tr:nth-child(even) {
    background-color: #f9f9f9;
}

.responsive-table tbody tr:hover {
    background-color: #e0f0ff;
}

/* Delete button */
.btn-delete {
    padding: 6px 10px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 13px;
    text-decoration: none;
}

.btn-delete:hover {
    background: #c82333;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px;
    flex-wrap: wrap;
}

.pagination button {
    padding: 6px 12px;
    margin: 3px;
    border: none;
    background: #333;
    color: #fff;
    border-radius: 4px;
    cursor: pointer;
}

.pagination button.active {
    background: #28a745;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .table-wrapper {
        width: 100%;
        margin: 20px auto 0 auto; /* center table */
    }

    .responsive-table {
        display: block;
    }

    .responsive-table thead {
        display: none; /* hide headers on mobile */
    }

    .responsive-table tbody, .responsive-table tr, .responsive-table td {
        display: block;
        width: 100%;
    }

    .responsive-table tr {
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 10px;
        background: #fff;
    }

    .responsive-table td {
        border: none;
        position: relative;
        padding-left: 40%;
        text-align: left;
        white-space: normal;
        word-wrap: break-word;
    }

    .responsive-table td::before {
        position: absolute;
        top: 10px;
        left: 10px;
        width: 35%;
        white-space: nowrap;
        font-weight: bold;
        color: #333;
    }

    .responsive-table td:nth-of-type(1)::before { content: "ID"; }
    .responsive-table td:nth-of-type(2)::before { content: "Email"; }
    .responsive-table td:nth-of-type(3)::before { content: "WhatsApp"; }
    .responsive-table td:nth-of-type(4)::before { content: "Date"; }
    .responsive-table td:nth-of-type(5)::before { content: "Actions"; }
}
</style>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<div class="content">
    <h2 class="page-title">Subscribers List</h2>

    <div class="table-wrapper">
        <table class="responsive-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>WhatsApp</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($subs) > 0){ 
                    while($row = mysqli_fetch_assoc($subs)){ ?>
                <tr>
                    <td data-label="ID"><?= $row['id'] ?></td>
                    <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
                    <td data-label="WhatsApp"><?= htmlspecialchars($row['whatsapp']) ?></td>
                    <td data-label="Date"><?= date("d M Y", strtotime($row['created_at'])) ?></td>
                    <td data-label="Actions">
                        <a class="btn-delete" href="subscribers.php?delete_id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this subscriber?')">Delete</a>
                    </td>
                </tr>
                <?php } } else { ?>
                <tr>
                    <td colspan="5" style="text-align:center;">No Subscribers Found</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
        <?php
        for($i=1; $i<=$totalPages; $i++){
            $active = ($i == $page) ? 'active' : '';
            echo "<a href='subscribers.php?page=$i'><button class='$active'>$i</button></a>";
        }
        ?>
        </div>
    </div>
</div>
