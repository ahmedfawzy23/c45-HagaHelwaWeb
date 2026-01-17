<?php include 'inc/header.php';
include 'inc/auth.php';
echo "<pre>";
print_r($_SESSION['order']);
echo "</pre>";
if(isset($_POST['submit'])){
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $address = htmlspecialchars($_POST['address']);
    $city = htmlspecialchars($_POST['city']);
    $postalCode = htmlspecialchars($_POST['postalCode']);
    $phone = htmlspecialchars($_POST['phone']);
    $paymentType = htmlspecialchars($_POST['paymentType']);
$errors = [];
    if(empty($name) || empty($email) || empty($address) || empty($city) || empty($postalCode) || empty($phone) || empty($paymentType)){
        $errors[] = "All fields are required.";
    } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Invalid email address.";
    } else if(!is_numeric($postalCode)){
        $errors[] = "Postal code must be a number.";
    }  else if(!in_array($paymentType, ['Fawry', 'Cash_on_Delivery', 'Credit_Card'])) {
        $errors[] = "Invalid payment type.";
    }

    if(!empty($errors)){
        $_SESSION['errors'] = $errors;
        header('location: confirmOrder.php');
        exit();
    } else {
        if(!isset($_SEESION['order'])){
            $_SESSION['order'] = [];
        }
        $_SESSION['order'][] = [
            'name' => $name,
            'email' => $email,
            'address' => $address,
            'city' => $city,
            'postalCode' => $postalCode,
            'phone' => $phone,
            'paymentType' => $paymentType,
            'data' => $_SESSION['Cart']
        ];
        unset($_SESSION['Cart']);
        $_SESSION['success'][] = "Order placed successfully.";
        header('location: confirmOrder.php');
        exit();
    }
}
?>


<section id="cart-add" class="section-p1">
    <form>
        <div id="coupon">
            <h3>Coupon</h3>
            <input type="text" name="coupon" placeholder="Enter coupon code">
            <button class="normal" type="submit" >Apply</button>
        </div>
    </form>
        <div id="subTotal" class="col-6">
            <h3>Cart totals</h3>
            <?php include 'inc/errors.php';
            include 'inc/success.php';
             ?>
            <form class=" col-6" action="confirmOrder.php" method="post">
                name <input type="text" name="name"><br>
               email <input type="email" name="email"><br>
                address <input type="text" name="address"><br>
                city <input type="text" name="city"><br>
                postalCode <input type="number" name="postalCode"><br>
                phone <input type="text" name="phone"><br>
                paymentType<select name="paymentType">
                <option value="Cash_on_Delivery">Cash on Delivery</option>
                    <option value="Credit_Card">Credit Card</option>
                    <option value="Fawry">Fawry</option>
                </select><br>
                <button class="normal" name="submit" type="submit" >proceed to checkout</button>
            </form>

        </div>
</section>

<?php include 'inc/footer.php'; ?>


