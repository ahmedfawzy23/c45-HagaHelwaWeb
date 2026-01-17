<?php
session_start();
print_r($_SESSION['categories']);
if(!isset($_GET['id']) || !array_key_exists($_GET['id'], $_SESSION['categories'])){
header('location: categories.php');
}
$id = $_GET['id'];

$category = $_SESSION['categories'][$id];

include "../inc/auth.php";


if (isset($_POST['editCategory'])) {
  $name = $_POST['name'];
  if (!isset($_SESSION['errors'])) {
    $_SESSION['errors'] = [];
  }
  if (empty($name)) {
    $_SESSION['errors'][] = "name is required.";
  } else if (strlen($name) < 3) {
    $_SESSION['errors'][] = "name must be at least 3 characters.";
  }

  if (!empty($_SESSION['errors'])) {
    header('location: editCategory.php?id=' . $id);
    exit();
  }


  $_SESSION['categories'][$id]['name'] = $name;
  $_SESSION['success'][] = "Category updated successfully.";
  header('location: editCategory.php?id=' . $id);
  exit();
}
include "../view/header.php";
include "../view/sidebar.php";
include "../view/navbar.php";
?>


      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="row w-100 m-0">
          <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
            <div class="card col-lg-4 mx-auto">

              <div class="card-body px-5 py-5">
                <h3 class="card-title text-left mb-3">Add Category</h3>
                <?php include '../../inc/success.php';
                include '../../inc/errors.php';
                ?>
                <form method="POST" action="editCategory.php?id=<?= $id ?>">
                  <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="name" value="<?= $category['name'] ?>" class="form-control p_input">
                  </div>
                  <div class="text-center">
                    <button type="submit" name="editCategory" class="btn btn-primary btn-block enter-btn">Edit</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
        </div>
        <!-- row ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>

<?php
include "../view/footer.php";
 ?>
