<?php
require_once "../../config.php";
require_once 'layout/header.php';

$name = $icon_path = $icon_hover_path = "";
$display_order = 0;
$name_err = $icon_err = $icon_hover_err = "";
$page_title = "Add New Department";
$id = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $page_title = "Edit Department";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];

    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter a name.";
    } else {
        $name = trim($_POST["name"]);
    }
    $display_order = trim($_POST["display_order"]);

    $icon_path = $_POST['current_icon'];
    $icon_hover_path = $_POST['current_icon_hover'];

    // Handle icon upload
    if (isset($_FILES["icon"]) && $_FILES["icon"]["error"] == 0) {
        $new_filename = uniqid() . '-' . basename($_FILES["icon"]["name"]);
        $upload_dir = "../assets/img/icons/";
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $upload_path = $upload_dir . $new_filename;
        if (move_uploaded_file($_FILES["icon"]["tmp_name"], $upload_path)) {
            $icon_path = "assets/img/icons/" . $new_filename;
        } else {
            $icon_err = "Error uploading icon image.";
        }
    }

    // Handle hover icon upload
    if (isset($_FILES["icon_hover"]) && $_FILES["icon_hover"]["error"] == 0) {
        $new_filename = uniqid() . '-' . basename($_FILES["icon_hover"]["name"]);
        $upload_dir = "../assets/img/icons/";
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $upload_path = $upload_dir . $new_filename;
        if (move_uploaded_file($_FILES["icon_hover"]["tmp_name"], $upload_path)) {
            $icon_hover_path = "assets/img/icons/" . $new_filename;
        } else {
            $icon_hover_err = "Error uploading hover icon image.";
        }
    }

    if (empty($name_err)) {
        if (empty($id)) {
            $sql = "INSERT INTO departments2 (name, icon_path, icon_hover_path, display_order) VALUES (?, ?, ?, ?)";
        } else {
            $sql = "UPDATE departments2 SET name = ?, icon_path = ?, icon_hover_path = ?, display_order = ? WHERE id = ?";
        }

        if ($stmt = $mysqli->prepare($sql)) {
            if (empty($id)) {
                $stmt->bind_param("sssi", $name, $icon_path, $icon_hover_path, $display_order);
            } else {
                $stmt->bind_param("sssii", $name, $icon_path, $icon_hover_path, $display_order, $id);
            }
            
            if ($stmt->execute()) {
                header("location: departments2.php?saved=true");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
}

if (!empty($id)) {
    $sql = "SELECT name, icon_path, icon_hover_path, display_order FROM departments2 WHERE id = ?";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $stmt->store_result();
            $stmt->bind_result($name, $icon_path, $icon_hover_path, $display_order);
            $stmt->fetch();
        }
        $stmt->close();
    }
}
?>

<div class="container-fluid">
    <h3><?php echo $page_title; ?></h3>
    <hr>
    <form action="department_edit2.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="form-group">
            <label>Department Name</label>
            <input type="text" name="name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $name; ?>">
            <span class="invalid-feedback"><?php echo $name_err; ?></span>
        </div>
        <div class="form-group mt-3">
            <label>Display Order</label>
            <input type="number" name="display_order" class="form-control" value="<?php echo $display_order; ?>">
        </div>

        <div class="form-group mt-3">
            <label>Icon</label><br>
            <?php if($icon_path): ?><img src="../<?php echo $icon_path; ?>" width="50" class="img-thumbnail mb-2"><br><?php endif; ?>
            <input type="hidden" name="current_icon" value="<?php echo $icon_path; ?>">
            <input type="file" name="icon" class="form-control-file">
        </div>

        <div class="form-group mt-3">
            <label>Icon (on hover)</label><br>
            <?php if($icon_hover_path): ?><img src="../<?php echo $icon_hover_path; ?>" width="50" class="img-thumbnail mb-2"><br><?php endif; ?>
            <input type="hidden" name="current_icon_hover" value="<?php echo $icon_hover_path; ?>">
            <input type="file" name="icon_hover" class="form-control-file">
        </div>

        <div class="form-group mt-4">
            <input type="submit" class="btn btn-primary" value="Save">
            <a href="departments2.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php
$mysqli->close();
require_once 'layout/footer.php';
?>