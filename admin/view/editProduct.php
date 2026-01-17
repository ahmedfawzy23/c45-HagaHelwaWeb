<?php
session_start();
if (!isset($_GET['id']) || !array_key_exists($_GET['id'], $_SESSION['products'])) {
  header('location: products.php');
}
$id = $_GET['id'];

$product = $_SESSION['products'][$id];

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
          <h3 class="card-title text-left mb-3">Edit Product</h3>
          <?php
          print_r($_SESSION['products']);
          include '../../inc/success.php';
          include '../../inc/errors.php';
          ?>
          <form method="POST" action="../handle/handleEditProduct.php?id=<?= $id ?>" enctype="multipart/form-data">
            <div class="form-group">
              <label>Category</label>
              <select name="cat">
                <?php
                foreach ($_SESSION['categories'] as $category): ?>
                  <option value="<?= $category['name'] ?>"
                    <?php if ($category['name'] == $product['cat']) echo 'selected'; ?>
                  >
                    <?= $category['name']  ?> </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Title</label>
              <input type="text" value="<?= $product['title'] ?>" name="title" class="form-control p_input">
            </div>
            <div class="form-group">
              <label>Description</label>
              <input type="text" value="<?= $product['desc'] ?>" name="desc" class="form-control p_input">
            </div>
            <div class="form-group">
              <label>Price</label>
              <input type="number" value="<?= $product['price'] ?>" name="price" class="form-control p_input">
            </div>
            <div class="form-group">
              <label>Quantity</label>
              <input type="number" value="<?= $product['quantity'] ?>" name="quantity" class="form-control p_input">
            </div>
            <div class="form-group">
              <label>Image</label>
              <input type="file" name="img" class="form-control p_input">
              <img src="../upload/<?= $product['img'] ?>"  style="width: 50px" alt="<?= $product['title'] ?>">
            </div>
            <div class="text-center">
              <button type="submit" name="editProduct" class="btn btn-primary btn-block enter-btn">Edit</button>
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
