<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="bottom-nav">
    <button onclick="goHome()">
        <i class="fa-solid fa-house"></i>
    </button>

    <button onclick="goFavorite()">
        <i class="fa-regular fa-heart"></i>
    </button>

    <button onclick="goCart()">
        <i class="fa-solid fa-cart-shopping"></i>
    </button>

    <button onclick="goNotif()">
        <i class="fa-solid fa-bell"></i>
    </button>
</div>

<div class="container">

    <img src="img/butterscotch.webp" class="detail-img">

    <div class="detail-content">

        <h2>Butterscotch Sea Salt Latte</h2>

        <p>
            Espresso creamy dengan manis butterscotch
            dan sea salt yang seimbang.
        </p>

        <br>

        <h3>Harga : Rp. 20.000</h3>

        <br>

        <!-- QUANTITY -->
        <div class="qty-box">

            <button onclick="minus()">-</button>

            <span id="qty">1</span>

            <button onclick="plus()">+</button>

        </div>

        <br>

        <h2>Total :</h2>

        <h1 id="total">Rp. 20.000</h1>

        <br>

        <form action="cart.php" method="GET">

            <input type="hidden" name="qty" id="qtyInput" value="1">

            <input type="hidden" name="total" id="totalInput" value="20000">

            <button class="btn">
                ADD TO CART
            </button>

        </form>

    </div>

</div>

<script>

let qty = 1;
let price = 20000;

function updateTotal(){

    let total = qty * price;

    document.getElementById("qty").innerHTML = qty;

    document.getElementById("total").innerHTML =
        "Rp. " + total.toLocaleString('id-ID');

    document.getElementById("qtyInput").value = qty;

    document.getElementById("totalInput").value = total;
}

function plus(){

    qty++;

    updateTotal();
}

function minus(){

    if(qty > 1){

        qty--;

        updateTotal();
    }
}

</script>

</body>
</html>