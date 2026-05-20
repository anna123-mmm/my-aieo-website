<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$json_data = file_get_contents('data/products.json');
$products = json_decode($json_data, true);

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

function parse_price($price)
{
    return floatval(str_replace(['€', ' ', ','], ['', '', '.'], $price));
}

$totalAmount = 0;
foreach ($cart as $item) {
    $totalAmount += parse_price($item['price']) * $item['quantity'];
}

$orderSuccess = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $paymentMethod = isset($_POST['payment_method']) ? $_POST['payment_method'] : '';

    if ($fullName && $email && $phone && $address && $paymentMethod) {
        $orderSuccess = true;
        $_SESSION['last_order'] = [
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'payment_method' => $paymentMethod,
            'total' => $totalAmount,
            'items' => $cart,
        ];
        $_SESSION['cart'] = [];
        $cart = [];
    }
}

include 'components/header.php';
include 'components/navbar.php';
?>

<div class="checkout-page">
    <?php if ($orderSuccess): ?>
        <div class="checkout-success">
            <div class="success-icon">✓</div>
            <h1>Order Placed Successfully!</h1>
            <p class="success-message">Thank you for your purchase. Your order has been confirmed.</p>
            <div class="order-info">
                <p><strong>Order Total:</strong> €<?php echo number_format($totalAmount, 2); ?></p>
                <p><strong>Payment Method:</strong> <?php echo ucfirst(str_replace('_', ' ', $_SESSION['last_order']['payment_method'])); ?></p>
                <p><strong>Shipping Address:</strong> <?php echo htmlspecialchars($_SESSION['last_order']['address']); ?></p>
            </div>
            <a href="shop.php" class="btn-success">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="checkout-grid">
            <div class="checkout-form-section">
                <h1>Billing Information</h1>
                <form method="post" class="checkout-form">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label for="address">Shipping Address *</label>
                        <textarea id="address" name="address" rows="4" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="payment_method">Payment Method *</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="">Select a payment method</option>
                            <option value="credit_card">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">Complete Order</button>
                        <a href="cart.php" class="btn-cancel">Back to Cart</a>
                    </div>
                </form>
            </div>

            <div class="order-summary-section">
                <h2>Order Summary</h2>
                <div class="order-items">
                    <?php foreach ($cart as $item): ?>
                        <div class="order-item">
                            <div class="item-info">
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="item-thumbnail">
                                <div class="item-details">
                                    <p class="item-name"><?php echo $item['name']; ?></p>
                                    <p class="item-qty"><?php echo $item['quantity']; ?></p>
                                </div>
                            </div>
                            <p class="item-price"><?php echo $item['price']; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="order-total">
                    <p><strong>Total Items:</strong> <?php echo array_sum(array_column($cart, 'quantity')); ?></p>
                    <p class="final-total"><strong>Total Amount:</strong> <span>€<?php echo number_format($totalAmount, 2); ?></span></p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'components/footer.php'; ?>