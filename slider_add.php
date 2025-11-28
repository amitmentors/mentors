<?php
session_start();
include_once('includes/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    $category = mysqli_real_escape_string($conn, $_POST['select_category']);
    $youtube_id = mysqli_real_escape_string($conn, $_POST['youtube_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    // $description = mysqli_real_escape_string($conn, $_POST['description']);
    // $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : '';
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $display_order = (int)$_POST['display_order'];
    $created_at = date('Y-m-d H:i:s');

    //  Image Upload
    $uploadDir = "uploads/";
    $file_name = null;

    if (isset($_FILES["banner_image"]) && $_FILES["banner_image"]["error"] === 0) {
        $originalName = basename($_FILES["banner_image"]["name"]);
        // $file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $originalName);
        $file_name = basename($_FILES["banner_image"]["name"]);
        $target_file = $uploadDir . $file_name;

        if (move_uploaded_file($_FILES["banner_image"]["tmp_name"], $target_file)) {
            // success
        } else {
            echo "<script>alert('Image upload failed!');</script>";
            $file_name = null;
        }
    }

    //  Insert Query
    $sql = "INSERT INTO sliders (caption, select_category, banner_image, youtube_id, display_order, status, description, created_at) 
            VALUES ('$caption', '$category', '$file_name', '$youtube_id', '$display_order', '$status', '$description', '$created_at')";

    if (mysqli_query($conn, $sql)) {
        header("Location: slider_list.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
     <?php include_once('includes/header.php');?> 

</head>
<body>
    <div class="container-fluid position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <?php include_once('includes/sidebar.php');?>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <?php include_once('includes/navbar.php');?>
            <!-- Navbar End -->

             


<div class="container-fluid pt-4 px-4">
    <div class="row bg-light rounded align-items-start justify-content-center mx-0 py-4">
        <div class="col-md-7">
            <h3 class="mb-4">Add New Banner</h3>
            <!-- <form action="slider_save.php" method="post" enctype="multipart/form-data"> -->
                <form action="" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Select Category</label>
                    <select name="select_category" class="form-select" required>
                        <option value="">-- Select --</option>
                        <option value="Header Banner">Header Banner</option>
                        <option value="about meter">about meter</option>
                        <option value="jee main">jee</option>
                        <!-- <option value="jee adv">jee adv</option> -->
                        <option value="Neet">Neet</option>
                        <option value="Boards">Boards</option>
                        <option value="Olympaids">Olympaids</option>
                        <option value="success stories">success stories</option>
                        <option value="Most Awarded">Most Awarded</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Caption</label>
                    <input type="text" name="caption" class="form-control" placeholder="Enter slider caption" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Banner Image</label>
                    <input type="file" name="banner_image" class="form-control" accept="image/*" id="imageInput" required>
                    <div class="preview-box" id="previewBox"></div>
                </div>

                <div class="mb-3">
                  <label>YouTube ID (Optional)</label>
                    <input type="text" name="youtube_id" class="form-control">
                    </div>

                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <input type="number" name="display_order" class="form-control" value="0" min="0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Active" selected>Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>

                <!-- <div class="mb-3">
                  <label>Description</label>
                       <textarea name="description" class="form-control" rows="4"></textarea>
                      

                </div> -->

                <div class="mb-3">
                    <label>Description (with HTML formatting)</label>
                    <textarea name="description" id="description" class="form-control" rows="10" placeholder="Enter Description"></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success px-5">Save Changes</button>
                    <a href="slider_list.php" class="btn btn-secondary px-4 ms-2">Back</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
  // Image preview
  document.getElementById('imageInput').addEventListener('change', function(e) {
      const previewBox = document.getElementById('previewBox');
      previewBox.innerHTML = '';
      const file = e.target.files[0];
      if(file) {
          const img = document.createElement('img');
          img.src = URL.createObjectURL(file);
          img.style.width = '200px';
          img.style.borderRadius = '10px';
          img.style.border = '2px solid #ddd';
          previewBox.appendChild(img);
      }
  });
</script>




<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
ClassicEditor
    .create(document.querySelector('#description'))
    .catch(error => {
        console.error(error);
    });
</script>

<!-- Footer Start -->         
<?php include_once('includes/footer.php');?>
<!-- Footer End -->

</body>

</html>
