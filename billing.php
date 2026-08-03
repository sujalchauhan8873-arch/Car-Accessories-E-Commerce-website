<?php
include 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capture billing info from bill.php
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $zip = $_POST['zip'];
    $order_no='';
    // Fetch cart items
    $query = "SELECT * FROM tbl_order WHERE status=0";
    $result = mysqli_query($con, $query);
    $cart = [];
    $total = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $cart[] = $row;
        $total += $row['price'] * $row['qty'];
        $order_no=$row['ordernumb'];
    }
    $gst = $total * 0.18;
    $grand_total = $total + $gst;

    // Optionally, you can mark orders as completed
    mysqli_query($con, "UPDATE tbl_order SET status=1");
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Invoice - GearUp Garage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f7ff;
            margin: 0;
            padding: 0;
        }

        .invoice-container {
            width: 70%;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #4e73df;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            color: #4e73df;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th {
            background: #4e73df;
            color: #fff;
            padding: 12px;
        }

        .table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;

        }

        .totals {
            text-align: right;
            margin-top: 20px;
            font-size: 18px;
        }

        .print-btn {
            display: block;
            width: 200px;
            margin: 30px auto;
            padding: 12px;
            font-size: 18px;
            background: #1cc88a;
            color: #fff;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(28, 200, 138, 0.3);
        }

        .print-btn:hover {
            background: #17a673;
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <div class="header">
            <h1>Billing Invoice</h1>
            <p>GearUp Garage</p>
        </div>

        <h3>Customer Details</h3>
        <p><strong>Name:</strong> <?= $name ?></p>
        <p><strong>Email:</strong> <?= $email ?></p>
        <p><strong>Phone:</strong> <?= $phone ?></p>
        <p><strong>Address:</strong> <?= $address ?>, <?= $city ?> - <?= $zip ?></p>
        <p><strong>Order No.:</strong> <?= $order_no ?></p>

        <h3>Order Details</h3>
        <table class="table">
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
            </tr>
            <?php foreach ($cart as $item): ?>
                <tr class="text-center">
                    <td><?= $item['pname'] ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>₹<?= $item['price'] * $item['qty'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="totals">
            <p><strong>Subtotal:</strong> ₹<?= $total ?></p>
            <p><strong>GST (18%):</strong> ₹<?= number_format($gst, 2) ?></p>
            <h2><strong>Grand Total: ₹<?= number_format($grand_total, 2) ?></strong></h2>
        </div>

        <div style="text-align:center; margin-top:20px;">
            <button class="print-btn" onclick="window.print()">Print Invoice</button>
            <a href="uproduct.php" class="print-btn"
                style="background:#4e73df;  text-decoration:none; display:inline-block;">
                Continue Shopping
            </a>
        </div>
    </div>
</body>

</html>