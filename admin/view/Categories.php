<?php
session_start();
include "../inc/auth.php";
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
          <table class="table">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if (isset($_SESSION['categories']) && !empty($_SESSION['categories'])):
                foreach ($_SESSION['categories'] as $index => $category) : ?>
                  <tr>
                    <th scope="row"><?= $index + 1; ?></th>
                    <td><?= $category['name']; ?></td>
                    <td>
                      <a href="editCategory.php?id=<?= $index; ?>" class="btn btn-primary">Edit</a>
                      <a href="deleteCategory.php?id=<?= $index; ?>" class="btn btn-danger">Delete</a>
                    </td>
                  </tr>
                <?php endforeach;
              else: ?>
                <tr>
                  <td colspan="3" class="text-center">No categories found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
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
