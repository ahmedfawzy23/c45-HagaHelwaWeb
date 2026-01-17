<?php include 'inc/header.php';
include 'inc/auth.php';
if(isset($_POST['updateCart']) && array_key_exists($_POST['id'], $_SESSION['Cart'])){
    if($_POST['user_quantity'] <= 0){
        $_SESSION['errors'][] = "Quantity must be greater than 0";
    } else if($_POST['user_quantity'] > $_SESSION['products'][$_POST['id']]['quantity']){
        $_SESSION['errors'][] = "Quantity is greater than available quantity";
    } else{
    $_SESSION['Cart'][$_POST['id']]['user_quantity'] = $_POST['user_quantity'];
    $_SESSION['success'][] = "Cart updated successfully.";
    }
    header('location: cart.php');
    exit();
}
if(isset($_GET['id']) && array_key_exists($_GET['id'], $_SESSION['Cart'])){
    unset($_SESSION['Cart'][$_GET['id']]);
    $_SESSION['success'][] = "Product removed from cart successfully.";
    header('location: cart.php');
    exit();
}
?>
<div class="container mt-5">
<?php include 'inc/success.php'; ?>
<?php include 'inc/errors.php'; ?>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Price</th>
                <th scope="col">Quantity</th>
                <th scope="col">Image</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $subtotal = 0;
                $loop = 1;
            if (isset($_SESSION['Cart']) && !empty($_SESSION['Cart'])):
                foreach ($_SESSION['Cart'] as $index => $cart) : ?>
                    <tr>
                        <th scope="row"><?= $loop++; ?></th>
                        <td><?= $cart['title']; ?></td>
                        <td><?= $cart['price']; ?></td>
                        <form action="cart.php" method="post">

                            <td><input type="text" value="<?= $cart['user_quantity']; ?>" name="user_quantity"></td>
                            <td><img src="admin/upload/<?= $cart['img']; ?>" style="width: 50px;" alt="<?= $cart['img']; ?>"></td>
                            <td>
                                <input type="hidden" name="id" value="<?= $index; ?>">
                                <button type="submit" name="updateCart" class="btn btn-primary">Edit</button>
                            </form>
                            <a href="cart.php?id=<?= $index; ?>" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                    <?php $subtotal += $cart['price'] * $cart['user_quantity']; ?>
                <?php endforeach;
            else: ?>
                <tr>
                    <td colspan="6" class="text-center">No data found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<section id="cart-add" class="section-p1">
    <div id="coupon">
        <h3>Coupon</h3>
        <input type="text" placeholder="Enter coupon code">
        <button class="normal">Apply</button>
    </div>
    <div id="subTotal">
        <h3>Cart totals</h3>
        <table>
            <tr>
                <td>Subtotal</td>
                <td>$<?= $subtotal ?></td>
            </tr>
            <tr>
                <td>Shipping</td>
                <td>$10</td>
            </tr>
            <tr>
                <td>Tax</td>
                <td>$<?= $subtotal * 0.14 ?></td>
            </tr>
            <tr>
                <td><strong>Total</strong></td>
                <td><strong>$<?= $subtotal + $subtotal * 0.14 + 10 ?></strong></td>
            </tr>
        </table>
        <a  href="confirmOrder.php"class="normal">proceed to checkout</a>
    </div>
</section>

<?php include 'inc/footer.php'; ?>
