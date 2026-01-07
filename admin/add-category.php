<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Insert category
if (isset($_POST['submit'])) {
    $category_name = trim($_POST['category_name']);
    $parent_id     = $_POST['parent_id'];

    // Check if category already exists
    $check_query = "SELECT * FROM categories WHERE category_name='$category_name' AND parent_id='$parent_id'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "Category already exists!";
    } else {
        // slug generate
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $category_name)));

        // Insert into DB
        $query = "INSERT INTO categories (category_name, slug, parent_id) 
                  VALUES ('$category_name', '$slug', '$parent_id')";

        if (mysqli_query($conn, $query)) {
            $success = "Category added successfully!";
        } else {
            $error = "Error: ".mysqli_error($conn);
        }
    }
}

// Fetch top-level categories (parent_id = 0)
$top_level = mysqli_query($conn, "SELECT * FROM categories WHERE parent_id = 0 ORDER BY category_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Category</title>
<style>
/* ===== Reset & base ===== */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f4f4;
    color: #333;
}

/* ===== Container ===== */
.container {
    max-width: 900px;
    margin: 50px auto;
    padding: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.05);
}

/* ===== Heading ===== */
.container h2 {
    text-align: center;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 30px;
}

/* ===== Alerts ===== */
.alert {
    padding: 12px 20px;
    margin-bottom: 20px;
    border-radius: 5px;
}
.alert-success { background: #d4edda; color: #155724; }
.alert-danger  { background: #f8d7da; color: #721c24; }

/* ===== Form Grid ===== */
form {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

/* Form Elements */
form label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
}

form input,
form select,
form textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

form textarea {
    resize: vertical;
    min-height: 80px;
}

/* ===== Buttons ===== */
form button, form a.btn {
    display: inline-block;
    padding: 10px 18px;
    border-radius: 5px;
    border: none;
    text-decoration: none;
    cursor: pointer;
    font-size: 14px;
    transition: background 0.3s;
}

form button {
    background-color: #007bff;
    color: #fff;
}
form button:hover {
    background-color: #0056b3;
}

form a.btn {
    background-color: #6c757d;
    color: #fff;
    margin-left: 10px;
}
form a.btn:hover {
    background-color: #5a6268;
}

/* Align last button row to bottom of grid item */
form .button-group {
    grid-column: 1 / -1;
    display: flex;
    justify-content: flex-start;
    gap: 10px;
}

/* ===== Responsive ===== */
@media (max-width: 1024px) {
    form {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    form {
        grid-template-columns: 1fr;
    }
    form .button-group {
        flex-direction: column;
    }
    form a.btn {
        margin-left: 0;
    }
}

</style>
</head>
<body>

<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<main class="main-content">
    <h2>Add Category</h2>

    <?php if(isset($success)) { ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php } ?>
    <?php if(isset($error)) { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post">
        <div>
            <label for="category_name">Category Name</label>
            <input type="text" id="category_name" name="category_name" placeholder="Enter category name" required>
        </div>

        <div>
            <label for="parent_id">Parent Category</label>
            <select id="parent_id" name="parent_id">
                <option value="0">-- Top-Level / No Parent --</option>
                <?php while($row = mysqli_fetch_assoc($top_level)) { 
                    echo "<option value='".$row['id']."'>".$row['category_name']."</option>";
                } ?>
            </select>
        </div>

       <div class="button-group" style="align-self: end;">
    <button type="submit" name="submit">Add Category</button>
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

    </form>
</main>

<script>
const menuBtn = document.getElementById("menuBtn");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");

menuBtn.onclick = () => {
    sidebar.classList.toggle("active");
    overlay.classList.toggle("active");
};

overlay.onclick = () => {
    sidebar.classList.remove("active");
    overlay.classList.remove("active");
};
</script>

</body>
</html>
