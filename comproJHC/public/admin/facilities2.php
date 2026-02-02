<?php
require_once "../../config.php";
require_once 'layout/header.php';

$sql = "SELECT * FROM facilities2 ORDER BY display_order ASC";
$result = $mysqli->query($sql);
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center">
        <h3>Manage Facilities</h3>
        <a href="facility_edit2.php" class="btn btn-primary">Add New Facility</a>
    </div>
    <hr>
    <table class="table table-striped table-bordered">
        <thead class="thead-dark"><tr><th>Order</th><th>Image</th><th>Name</th><th>Actions</th></tr></thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['display_order']) . "</td>";
                    echo "<td><img src='../" . htmlspecialchars($row['image_path']) . "' width='100' class='img-thumbnail'></td>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td><a href='facility_edit2.php?id=" . $row['id'] . "' class='btn btn-sm btn-info'>Edit</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No facilities found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php require_once 'layout/footer.php'; ?>