<?php include 'inc/header.php';
include 'inc/auth.php';

if (isset($_POST['addToCart']) && array_key_exists($_POST['id'], $_SESSION['products'])) {
    if (!isset($_SESSION['Cart'])) {
        $_SESSION['Cart'] = [];
    }
    if(!isset($_SESSION['Cart'][$_POST['id']])){
    $_SESSION['Cart'][$_POST['id']] = $_SESSION['products'][$_POST['id']];
    }
    if(!isset($_SESSION['Cart'][$_POST['id']]['user_quantity'])){
        $_SESSION['Cart'][$_POST['id']]['user_quantity'] = $_POST['user_quantity'];
    } else {
        $_SESSION['Cart'][$_POST['id']]['user_quantity'] += $_POST['user_quantity'];
    }
    unset($_SESSION['Cart'][$_POST['id']]['quantity']);
    $_SESSION['success'][] = "Product added to cart successfully.";
    header('location: shop.php');
    exit();
}

echo "<pre>";
print_r($_SESSION['Cart']);
echo "</pre>";
?>

<!-- Start Hero -->

<section id="page-header">
    <h2>Super value deals</h2>
    <p>Save more woth coupons & up to 70% off!</p>
</section>

<!-- End Hero -->



<!-- Start New Arrival or productCard Features -->
<section id="product1" class="section-p1">
    <h2>Featured Products</h2>
    <p>Summer Collection New Modren Desgin</p>
    <?php include 'inc/success.php'; ?>
    <div class="pro-container">
        <?php if (isset($_SESSION['products']) && !empty($_SESSION['products'])):
            foreach ($_SESSION['products'] as $index => $product):
        ?>
                <div class="pro">
                    <img src="admin/upload/<?= $product['img'] ?>" alt="p1 ">
                    <div class="des ">
                        <span><?= $product['cat'] ?> </span>
                        <h5><?= $product['title'] ?></h5>
                        <div class="star ">
                            <i class="fas fa-star "></i>
                            <i class="fas fa-star "></i>
                            <i class="fas fa-star "></i>
                            <i class="fas fa-star "></i>
                            <i class="fas fa-star "></i>
                        </div>
                        <h4><?= $product['price'] ?></h4>
                        <form action="shop.php" method="post">
                            <input type="hidden" name="id" value="<?= $index ?>">
                            <input type="number" name="user_quantity" value="1">
                            <button type="submit" name="addToCart" class="cart "><i class="fas fa-shopping-cart "></i></button>
                        </form>
                    </div>
                </div>
            <?php endforeach;
        else: ?>
            <p>No products found</p>
        <?php endif; ?>
    </div>
</section>

<section id="pagenation" class="section-p1">

    <a href="# ">1</a>
    <a href="# ">2</a>
    <a href="# "><i class="fas fa-long-arrow-alt-right "></i></a>

</section>

<section id="newsletter" class="section-p1 section-m1">
    <div class="newstext ">
        <h4>Sign Up For Newletters</h4>
        <p>Get E-mail Updates about our latest shop and <span class="text-warning ">Special Offers.</span></p>
    </div>
    <div class="form ">
        <input type="text " placeholder="Enter Your E-mail... ">
        <button class="normal ">Sign Up</button>
    </div>
</section>

<?php include 'inc/footer.php'; ?>
