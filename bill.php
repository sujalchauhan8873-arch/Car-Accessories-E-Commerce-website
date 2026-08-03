<?php
session_start();
include 'connection.php';

// Fetch cart items
$query = "SELECT * FROM tbl_order WHERE status=0";
$result = mysqli_query($con, $query);
$cart = [];
$total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $cart[] = $row;
    $total += $row['price'] * $row['qty'];
}

$gst = $total * 0.18;
$grand_total = $total + $gst;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing - GearUp Garage</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }

        header {
            background: #2c3e50;
            color: #fff;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        header .logo {
            font-size: 24px;
            font-weight: bold;
        }

        header .logo span {
            color: #e74c3c;
        }

        .billing-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .billing-form,
        .order-summary {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .billing-form {
            flex: 2;
        }

        .order-summary {
            flex: 1;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .row .form-group {
            flex: 1;
        }

        .btn {
            background: #1cc88a;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
        }

        .btn:hover {
            background: #17a673;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .order-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 18px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #eee;
        }

        @media(max-width:768px) {
            .billing-container {
                flex-direction: column;
            }

            .row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="logo">GearUp<span>Garage</span></div>
            <p>Your One-Stop Car Accessories Shop</p>
        </header>

        <div class="billing-container">

            <!-- Billing Form -->
            <div class="billing-form">
                <h2>Billing Information</h2>
                <form id="billingForm" method="POST" action="billing.php">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" name="phone" id="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Shipping Address</label>
                        <input type="text" name="address" id="address" required>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" name="city" id="city" required>
                        </div>
                        <div class="form-group">
                            <label for="zip">ZIP</label>
                            <input type="text" name="zip" id="zip" required>
                        </div>
                    </div>

                    <h2>Payment Details</h2>
                    <div class="form-group">
                        <label for="cardName">Name on Card</label>
                        <input type="text" name="cardName" id="cardName" required>
                    </div>
                    <div class="form-group">
                        <label for="cardNumber">Card Number</label>
                        <input type="text" name="cardNumber" id="cardNumber" required>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="expiry">Expiry Date</label>
                            <input type="text" name="expiry" id="expiry" placeholder="MM/YY" required>
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" name="cvv" id="cvv" required>
                        </div>
                    </div>

                    <input type="submit" class="btn" value="Confirm & Pay">
                </form>
            </div>

            <!-- Order Summary -->
            <div class="order-summary">
                <h2>Order Summary</h2>
                <?php foreach ($cart as $item): ?>
                    <div class="order-item">
                        <span><?= $item['pname'] ?> (x<?= $item['qty'] ?>)</span>
                        <span>₹<?= $item['price'] * $item['qty'] ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="order-item"><span>Subtotal</span><span>₹<?= $total ?></span></div>
                <div class="order-item"><span>GST (18%)</span><span>₹<?= number_format($gst, 2) ?></span></div>
                <div class="order-total"><span>Grand Total</span><span>₹<?= number_format($grand_total, 2) ?></span>
                </div>
            </div>

        </div>
    </div>
</body>

</html>