<?php
session_start();
include "../config/db.php";

// OPTIONAL ADMIN CHECK
// if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

if (!isset($_GET['id'])) {
    die("Job ID missing");
}
$job_id = $_GET['id'];

// SLUG FUNCTION
function createSlug($string) {
    return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
}

// FETCH JOB
$jobQ = mysqli_query($conn, "SELECT * FROM jobs WHERE id='$job_id' LIMIT 1");
if (mysqli_num_rows($jobQ) == 0) {
    die("Job not found");
}
$job = mysqli_fetch_assoc($jobQ);

// UPDATE JOB
if (isset($_POST['update'])) {

    $category_id = $_POST['category_id'];
    $job_title = $_POST['job_title'];
    $slug = createSlug($job_title);
    $organization = $_POST['organization'];

    $state_id = $_POST['state_id'];
    $district_id = !empty($_POST['district_id']) ? $_POST['district_id'] : NULL;

    $qualification = $_POST['qualification'];
    $total_posts = $_POST['total_posts'];
    $age_limit = $_POST['age_limit'];
    $application_fees = $_POST['application_fees'];

    $job_description = $_POST['job_description'];
    $application_process = $_POST['application_process'];

    $apply_last_date = $_POST['apply_last_date'];
    $apply_link = $_POST['apply_link'];
    $status = $_POST['status'];

    $update = "
        UPDATE jobs SET
            category_id='$category_id',
            job_title='$job_title',
            slug='$slug',
            organization='$organization',
            state_id='$state_id',
            district_id=" . ($district_id === NULL ? "NULL" : "'$district_id'") . ",
            qualification='$qualification',
            total_posts='$total_posts',
            age_limit='$age_limit',
            application_fees='$application_fees',
            job_description='$job_description',
            application_process='$application_process',
            apply_last_date='$apply_last_date',
            apply_link='$apply_link',
            status='$status'
        WHERE id='$job_id'
    ";

    if (mysqli_query($conn, $update)) {
        header("Location: manage-job.php");
        exit;
    } else {
        $error = mysqli_error($conn);
    }
}

// CATEGORIES (JOB TYPE)
$categories = mysqli_query($conn,
    "SELECT * FROM categories 
     WHERE parent_id=0 
       AND category_name NOT IN ('Maharashtra','Gujarat','Delhi') 
     ORDER BY category_name ASC"
);

// STATES (TOP LEVEL STATES ONLY)
$states = mysqli_query($conn,
    "SELECT * FROM categories 
     WHERE parent_id=0 
       AND category_name NOT IN ('Govt Jobs','Admit Card','Results') 
     ORDER BY category_name ASC"
);

// DISTRICTS OF CURRENT STATE
$districts = mysqli_query($conn,
    "SELECT * FROM categories WHERE parent_id='{$job['state_id']}' ORDER BY category_name ASC"
);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Job</title>

<style>
/* ---------- Container ---------- */
.container {
    max-width: 1000px;
    margin: 30px auto;
    padding: 20px;
    font-family: Arial, sans-serif;
    background: #f9f9f9;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* ---------- Form Grid ---------- */
.form-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 columns */
    gap: 20px;
}

/* ---------- Form Fields ---------- */
form label {
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
}

form input, 
form select, 
form textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 14px;
    resize: vertical;
}

/* Textareas span full width */
textarea {
    grid-column: 1 / -1;
}

/* ---------- Buttons ---------- */
.button-group {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    margin-top: 15px;
}

.button-group button,
.button-group a {
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-align: center;
}

.button-group button {
    background: #28a745;
    color: #fff;
}

.button-group a {
    background: #6c757d;
    color: #fff;
}

.button-group button:hover { opacity: 0.9; }
.button-group a:hover { opacity: 0.9; }

/* ---------- Responsive ---------- */
@media(max-width:992px){
    .form-grid {
        grid-template-columns: repeat(2, 1fr); /* 2 columns on tablet */
    }
}

@media(max-width:768px){
    .form-grid {
        grid-template-columns: 1fr; /* stack vertically on mobile */
    }
}
</style>

<script>
function loadDistricts(stateId) {
    if (stateId === "") {
        document.getElementById("district").innerHTML =
            "<option value=''>Select District (Optional)</option>";
        return;
    }
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "get-districts.php?state_id=" + stateId, true);
    xhr.onload = function () {
        document.getElementById("district").innerHTML = this.responseText;
    };
    xhr.send();
}
</script>
</head>
<body>

<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<div class="container">
<h2 style="text-align:center; margin-top:23px; margin-bottom:20px;">Edit Job</h2>


<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="post">
<div class="form-grid">
    <div>
        <label>Job Category</label>
        <select name="category_id" required>
        <?php while($c = mysqli_fetch_assoc($categories)) { ?>
            <option value="<?= $c['id']; ?>" <?= $c['id']==$job['category_id']?'selected':''; ?>>
                <?= $c['category_name']; ?>
            </option>
        <?php } ?>
        </select>
    </div>

    <div>
        <label>Job Title</label>
        <input type="text" name="job_title" value="<?= $job['job_title']; ?>" required>
    </div>

    <div>
        <label>Organization</label>
        <input type="text" name="organization" value="<?= $job['organization']; ?>">
    </div>

    <div>
        <label>State</label>
        <select name="state_id" onchange="loadDistricts(this.value)" required>
        <?php while($s = mysqli_fetch_assoc($states)) { ?>
            <option value="<?= $s['id']; ?>" <?= $s['id']==$job['state_id']?'selected':''; ?>>
                <?= $s['category_name']; ?>
            </option>
        <?php } ?>
        </select>
    </div>

    <div>
        <label>District (Optional)</label>
        <select name="district_id" id="district">
            <option value="">Select District</option>
        <?php while($d = mysqli_fetch_assoc($districts)) { ?>
            <option value="<?= $d['id']; ?>" <?= $d['id']==$job['district_id']?'selected':''; ?>>
                <?= $d['category_name']; ?>
            </option>
        <?php } ?>
        </select>
    </div>

    <div>
        <label>Qualification</label>
        <input type="text" name="qualification" value="<?= $job['qualification']; ?>">
    </div>

    <div>
        <label>Total Posts</label>
        <input type="number" name="total_posts" value="<?= $job['total_posts']; ?>">
    </div>

    <div>
        <label>Age Limit</label>
        <input type="text" name="age_limit" value="<?= $job['age_limit']; ?>">
    </div>

    <div>
        <label>Apply Last Date</label>
        <input type="date" name="apply_last_date" value="<?= $job['apply_last_date']; ?>">
    </div>

    <div>
        <label>Apply Link</label>
        <input type="text" name="apply_link" value="<?= $job['apply_link']; ?>">
    </div>

    <div>
        <label>Status</label>
        <select name="status">
            <option value="1" <?= $job['status']==1?'selected':''; ?>>Active</option>
            <option value="0" <?= $job['status']==0?'selected':''; ?>>Inactive</option>
        </select>
    </div>

    <div>
        <label>Application Fees</label>
        <textarea name="application_fees"><?= $job['application_fees']; ?></textarea>
    </div>

    <div>
        <label>Job Description</label>
        <textarea name="job_description"><?= $job['job_description']; ?></textarea>
    </div>

    <div>
        <label>Application Process</label>
        <textarea name="application_process"><?= $job['application_process']; ?></textarea>
    </div>
</div>

<div class="button-group">
    <button type="submit" name="update">Update Job</button>
    <a href="manage-job.php">Cancel</a>
</div>
</form>
</div>

</body>
</html>
