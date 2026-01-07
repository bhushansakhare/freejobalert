<?php
session_start();
include "../config/db.php";

// FUNCTION: CREATE SLUG
function createSlug($string) {
    return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
}

// Initialize variables for form fields
$category_id = $job_title = $organization = $state_id = $district_id = "";
$qualification = $total_posts = $age_limit = $application_fees = "";
$job_description = $application_process = $apply_last_date = $apply_link = "";

// INSERT JOB
if (isset($_POST['submit'])) {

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

    $query = "INSERT INTO jobs
    (category_id, job_title, slug, organization, state_id, district_id,
     qualification, total_posts, age_limit, application_fees,
     job_description, application_process, apply_last_date, apply_link)
    VALUES
    ('$category_id', '$job_title', '$slug', '$organization', '$state_id', " . 
    ($district_id === NULL ? "NULL" : "'$district_id'") . ",
     '$qualification', '$total_posts', '$age_limit', '$application_fees',
     '$job_description', '$application_process', '$apply_last_date', '$apply_link')";

    if (mysqli_query($conn, $query)) {
        // Redirect to avoid form resubmission
        header("Location: ".$_SERVER['PHP_SELF']."?success=1");
        exit;
    } else {
        $error = mysqli_error($conn);
    }
}

// JOB CATEGORIES
$categories = mysqli_query($conn,
    "SELECT * FROM categories WHERE parent_id = 0 AND category_name NOT LIKE '%state%' ORDER BY category_name ASC"
);

// STATES ONLY
$states = mysqli_query($conn,
    "SELECT * FROM categories WHERE parent_id = 0 AND category_name NOT IN ('Govt Jobs','Admit Card','Results') ORDER BY category_name ASC"
);

// Check for success message after redirect
if (isset($_GET['success'])) {
    $success = "Job added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Job</title>
<link rel="stylesheet" href="../css/addjob.css">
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

<main class="main-content">
    <div class="content-wrapper">

        <?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

        <div class="custom-card">
            <div class="card-body job-form">

                <h2>Add Job</h2>

                <form method="post">
                    <!-- Row 1: Category, Title, Organization -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Job Category</label>
                            <select name="category_id" required>
                                <option value="">Select Category</option>
                                <?php while($c = mysqli_fetch_assoc($categories)) { ?>
                                    <option value="<?= $c['id'] ?>" <?= ($c['id'] == $category_id) ? 'selected' : '' ?>>
                                        <?= $c['category_name'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Job Title</label>
                            <input type="text" name="job_title" value="<?= htmlspecialchars($job_title) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Organization</label>
                            <input type="text" name="organization" value="<?= htmlspecialchars($organization) ?>">
                        </div>
                    </div>

                    <!-- Row 2: State, District, Qualification -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>State</label>
<select name="state_id" onchange="loadDistricts(this.value)">
                                <option value="">Select State</option>
                                <?php while($s = mysqli_fetch_assoc($states)) { ?>
                                    <option value="<?= $s['id'] ?>" <?= ($s['id'] == $state_id) ? 'selected' : '' ?>>
                                        <?= $s['category_name'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>District (Optional)</label>
                            <select name="district_id" id="district">
                                <option value="">Select District</option>
                                <?php if($district_id) echo "<option value='$district_id' selected>Selected</option>"; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Qualification</label>
                            <input type="text" name="qualification" value="<?= htmlspecialchars($qualification) ?>">
                        </div>
                    </div>

                    <!-- Row 3: Total Posts, Age Limit, Apply Last Date -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Total Posts</label>
                            <input type="number" name="total_posts" value="<?= htmlspecialchars($total_posts) ?>">
                        </div>
                        <div class="form-group">
                            <label>Age Limit</label>
                            <input type="text" name="age_limit" value="<?= htmlspecialchars($age_limit) ?>">
                        </div>
                        <div class="form-group">
                            <label>Apply Last Date</label>
                            <input type="date" name="apply_last_date" value="<?= htmlspecialchars($apply_last_date) ?>">
                        </div>
                    </div>

                    <!-- Row 4: Apply Link (single field full width) -->
                    <div class="form-row">
                        <div class="form-group full">
                            <label>Apply Link</label>
                            <input type="text" name="apply_link" value="<?= htmlspecialchars($apply_link) ?>">
                        </div>
                    </div>

                    <!-- Row 5: Application Fees -->
                    <div class="form-row">
                        <div class="form-group full">
                            <label>Application Fees</label>
                            <textarea name="application_fees"><?= htmlspecialchars($application_fees) ?></textarea>
                        </div>
                    </div>

                    <!-- Row 6: Job Description -->
                    <div class="form-row">
                        <div class="form-group full">
                            <label>Job Description</label>
                            <textarea name="job_description"><?= htmlspecialchars($job_description) ?></textarea>
                        </div>
                    </div>

                    <!-- Row 7: Application Process -->
                    <div class="form-row">
                        <div class="form-group full">
                            <label>Application Process</label>
                            <textarea name="application_process"><?= htmlspecialchars($application_process) ?></textarea>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="submit">Add Job</button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</main>
<?php include 'footer.php'; ?>

</body>
</html>
