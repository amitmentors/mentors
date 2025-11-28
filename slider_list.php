<?php
session_start();
include_once('includes/config.php');

$limit = 10; // per page records
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Base query
$where = "WHERE 1";

if (!empty($search)) {
  $where .= " AND (caption LIKE '%$search%' OR Select_Category LIKE '%$search%')";
}

// total records count (search applied)
$total_sql = "SELECT COUNT(*) AS total FROM sliders $where";
$total_result = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_records = $total_row['total'];

$total_pages = ceil($total_records / $limit);

// Fetch data with limit & offset
$sql = "SELECT * FROM sliders $where ORDER BY display_order ASC LIMIT $offset, $limit";
$result = mysqli_query($conn, $sql);

?>


<!DOCTYPE html>
<html lang="en">

<head>

  <?php include_once('includes/header.php'); ?>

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
    <?php include_once('includes/sidebar.php'); ?>
    <!-- Sidebar End -->

    <!-- Content Start -->
    <div class="content">

      <!-- Navbar Start -->
      <?php include_once('includes/navbar.php'); ?>
      <!-- Navbar End -->



      <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">


          <!--search start--->
          <div class="container-fluid px-0">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">

              <!-- Left: Heading -->
              <h2 class="mb-0 text-center text-md-start flex-shrink-0">Manage Banner</h2>

              <!-- Right: Search + Add Button -->
              <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-end gap-2 w-100 w-md-auto">

                <!-- Search Form -->
                <form class="d-flex flex-grow-1 flex-sm-grow-0" method="get" action="">
                  <input
                    class="form-control me-2"
                    type="text"
                    name="search"
                    value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                    placeholder="Search by category or caption">
                  <button type="submit" class="btn btn-outline-success">Search</button>

                  <!-- <form class="d-flex flex-grow-1 flex-sm-grow-0" method="get" action="">
                    <input type="text" name="search" class="form-control me-2"
                      placeholder="Search by category or caption" value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-outline-success" type="submit">Search</button> -->

                  <?php if (!empty($search)) { ?>
                    <a href="slider_list.php" class="btn btn-secondary ms-2">Reset</a>
                  <?php } ?>
                </form>

                <!-- Add New Banner Button -->
                <a href="slider_add.php" class="btn btn-success text-nowrap">
                  Add New Banner
                </a>
              </div>
            </div>
          </div>
          <!--search end --->


          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
              <thead class="table-dark text-center">
                <tr>
                  <th scope="col">Caption</th>
                  <th scope="col">Select Category</th>
                  <th scope="col">Banner Image</th>
                  <th scope="col">Youtube Id</th>
                  <th scope="col">Order</th>

                  <th scope="col">Status</th>
                  <th scope="col">Description</th>
                  <th scope="col">Edit</th>
                  <th scope="col">Delete</th>
                </tr>
              </thead>
              <tbody>
                <!-- Your dynamic PHP rows will go here -->
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                  <tr>
                    <td><?= htmlspecialchars($row['caption']); ?></td>
                    <td><?= htmlspecialchars($row['select_category']); ?></td>

                    <td>
                      <?php if (!empty($row['banner_image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($row['banner_image']); ?>" width="100">
                      <?php else: ?>
                        <span class="text-muted">No image</span>
                      <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['youtube_id']); ?></td>

                    <td><?= $row['display_order']; ?></td>
                    <td><?= $row['status']; ?></td>
                    <td><?= $row['description']; ?></td>
                    <td><a href="slider_edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a></td>
                    <td><a href="slider_delete.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this slider?')">Delete</a></td>
                  </tr>
                <?php } ?>

              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Pagination Start -->
      <div class="mt-4">
        <nav aria-label="Page navigation">
          <ul class="pagination justify-content-center">
            <?php if ($page > 1) { ?>
              <li class="page-item">
                <a class="page-link" href="?page=<?= $page - 1; ?>">Previous</a>
              </li>
            <?php } ?>

            <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
              <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
              </li>
            <?php } ?>

            <?php if ($page < $total_pages) { ?>
              <li class="page-item">
                <a class="page-link" href="?page=<?= $page + 1; ?>">Next</a>
              </li>
            <?php } ?>
          </ul>
        </nav>
      </div>
      <!-- Pagination End -->

      <!-- Footer Start -->
      <?php include_once('includes/footer.php'); ?>
      <!-- Footer End -->



</body>

</html>