<?php
session_start();
include "../config/db.php";

/* Pagination setup */
$limit = 5; // rows per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$start = ($page - 1) * $limit;

/* Total categories */
$totalResult = mysqli_query($conn,"SELECT COUNT(*) AS total FROM categories");
$totalRow = mysqli_fetch_assoc($totalResult);
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

/* Fetch paginated categories */
$categories = mysqli_query($conn,"
    SELECT c1.*, c2.category_name AS parent_name
    FROM categories c1
    LEFT JOIN categories c2 ON c1.parent_id = c2.id
    ORDER BY c1.id DESC
    LIMIT $start, $limit
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Categories</title>
<style>
/* ===== Reset & base ===== */
* { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
body { background: #f4f4f4; color: #333; }

/* ===== Container ===== */
.container {
    max-width: 1000px;
    margin: 140px auto;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.05);
}

/* Heading */
.container h2 {
    text-align: center;
    font-size: 28px;
    margin-bottom: 50px;
}

/* Alerts */
.alert { padding: 12px 20px; margin-bottom: 20px; border-radius: 5px; background: #d4edda; color: #155724; }

/* Table */
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 50px;
}
.table thead { background: #007bff; color: #fff; }
.table th, .table td { padding: 12px 15px; border: 1px solid #ddd; text-align: left; }
.table tbody tr:nth-child(even) { background: #f9f9f9; }
.table tbody tr:hover { background: #e9f5ff; }

/* Buttons */
.btn { padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 14px; cursor: pointer; transition: background 0.3s; }
.btn-primary { background: #007bff; color: #fff; }
.btn-primary:hover { background: #0056b3; }
.btn-danger { background: #dc3545; color: #fff; }
.btn-danger:hover { background: #a71d2a; }

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px;
    flex-wrap: wrap;
}
.pagination a { text-decoration: none; }
.pagination button {
    padding: 6px 12px;
    margin: 3px;
    border: none;
    background: #333;
    color: #fff;
    border-radius: 4px;
    cursor: pointer;
}
.pagination button.active { background: #28a745; }

/* Responsive for mobile */
@media (max-width: 768px) {
    .table thead { display: none; }
    .table, .table tbody, .table tr, .table td { display: block; width: 100%; }
    .table tr { margin-bottom: 15px; border-bottom: 2px solid #ddd; }
    .table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }
    .table td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: calc(50% - 30px);
        font-weight: 600;
        text-align: left;
    }
    .btn { display: inline-block; margin: 5px 5px 0 0; }
}
</style>
</head>
<body>

<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<div class="container">
    <h2>Manage Categories</h2>

    <?php if(isset($_GET['deleted'])) { ?>
        <div class="alert">Category Deleted</div>
    <?php } ?>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Parent</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = mysqli_fetch_assoc($categories)) { ?>
            <tr>
                <td data-label="ID"><?= $row['id'] ?></td>
                <td data-label="Category Name"><?= $row['category_name'] ?></td>
                <td data-label="Parent"><?= $row['parent_name'] ?? 'Top Level' ?></td>
                <td data-label="Status"><?= $row['status'] ? 'Active' : 'Inactive' ?></td>
                <td data-label="Action">
                    <a href="edit-category.php?id=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
                    <a href="delete-category.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this category?')" class="btn btn-danger">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="pagination">
        <?php
        for($i = 1; $i <= $totalPages; $i++){
            $active = ($i == $page) ? 'active' : '';
            echo "<a href='?page=$i'><button class='$active'>$i</button></a>";
        }
        ?>
    </div>
</div>

</body>
</html>
