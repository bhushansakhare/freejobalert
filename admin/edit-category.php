<?php
session_start();
include "../config/db.php";

if (!isset($_GET['id'])) {
    header("Location: list-category.php");
    exit;
}

$id = $_GET['id'];

$category = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM categories WHERE id='$id'")
);

$parents = mysqli_query($conn, "
    SELECT * FROM categories
    WHERE parent_id = 0 AND id != '$id'
");

if (isset($_POST['update'])) {

    $name = $_POST['category_name'];
    $parent_id = $_POST['parent_id'];
    $status = $_POST['status'];

    mysqli_query($conn, "
        UPDATE categories SET
        category_name='$name',
        parent_id='$parent_id',
        status='$status'
        WHERE id='$id'
    ");

    header("Location: list-category.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Category</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* ===== RESET ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f6f9;
}

/* ===== MAIN WRAPPER ===== */
.main{
    margin-left:260px;              /* sidebar space */
    min-height:100vh;
    display:flex;
    justify-content:center;         /* CENTER horizontally */
    align-items:flex-start;
    padding:120px 20px 40px;        /* top space */
}

/* ===== CARD ===== */
.card{
    width:100%;
    max-width:520px;
    background:#fff;
    padding:30px 28px;
    border-radius:10px;
    box-shadow:0 6px 25px rgba(0,0,0,0.08);
}

.card h2{
    text-align:center;
    margin-bottom:25px;
    font-size:24px;
    color:#333;
}

/* ===== FORM ===== */
.form-group{
    margin-bottom:16px;
}

label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
    color:#444;
}

input, select{
    width:100%;
    padding:11px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:14px;
}

input:focus, select:focus{
    outline:none;
    border-color:#007bff;
}

/* ===== BUTTONS ===== */
.btn-group{
    display:flex;
    gap:12px;
    margin-top:22px;
}

.btn{
    flex:1;
    padding:11px;
    border:none;
    border-radius:6px;
    font-size:14px;
    cursor:pointer;
    text-decoration:none;
    text-align:center;
}

.btn-save{
    background:#28a745;
    color:#fff;
}

.btn-back{
    background:#6c757d;
    color:#fff;
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
    .main{
        margin-left:0;     /* sidebar removed */
        padding:90px 15px 30px;
    }

    .btn-group{
        flex-direction:column;
    }
}
</style>
</head>

<body>

<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<div class="main">
    <div class="card">
        <h2>Edit Category</h2>

        <form method="post">

            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="category_name"
                       value="<?= $category['category_name']; ?>" required>
            </div>

            <div class="form-group">
                <label>Parent Category</label>
                <select name="parent_id">
                    <option value="0">Top Level</option>
                    <?php while($p = mysqli_fetch_assoc($parents)) { ?>
                        <option value="<?= $p['id']; ?>"
                        <?= $category['parent_id']==$p['id']?'selected':''; ?>>
                            <?= $p['category_name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="1" <?= $category['status']==1?'selected':''; ?>>Active</option>
                    <option value="0" <?= $category['status']==0?'selected':''; ?>>Inactive</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" name="update" class="btn btn-save">Update</button>
                <a href="list-category.php" class="btn btn-back">Back</a>
            </div>

        </form>
    </div>
</div>

</body>
</html>
