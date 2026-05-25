<?php

$qty = $_GET['qty'];
$total = $_GET['total'];

$price = 20000;

$subtotal = $price * $qty;

?>

<!DOCTYPE html>
<html>
<head>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cart</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="menu-title">
        ORDER DETAILS
    </div>

    <div class="checkout">

        <div style="display:flex; align-items:center;">

            <img src="img/butterscotch.webp"
            style="width:70px;height:70px;border-radius:10px;">

            <div style="margin-left:10px;color:black;">

                <h4>Butterscotch Sea Salt Latte</h4>

                <!-- HARGA SATUAN -->
                <p>
                    Harga :
                    Rp. <?= number_format($price,0,',','.') ?>
                </p>

                <!-- JUMLAH -->
                <p>
                    Qty :
                    <?= $qty ?>
                </p>

                <!-- SUBTOTAL -->
                <p style="font-weight:bold;color:purple;">

                    Subtotal :
                    Rp. <?= number_format($subtotal,0,',','.') ?>

                </p>

            </div>

        </div>

    </div>

    <!-- TOTAL -->
    <div style="padding:20px;color:white;">

        <h2>

            Total Harga :
            Rp. <?= number_format($total,0,',','.') ?>

        </h2>

    </div>

    <div style="text-align:center;">

        <a href="success.php" class="btn">

            CHECKOUT

        </a>

    </div>

</div>

</body>
</html>