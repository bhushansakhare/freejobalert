<?php
include "../config/db.php";

$state_id = $_GET['state_id'];

$query = "SELECT * FROM categories WHERE parent_id = '$state_id'";
$result = mysqli_query($conn, $query);

echo "<option value=''>Select District</option>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<option value='".$row['id']."'>".$row['category_name']."</option>";
}
