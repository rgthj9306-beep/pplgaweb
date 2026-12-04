
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - NexaStore</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="checkout-container">

    <h2>Checkout Pesanan</h2>
    <p>Isi data pengiriman dengan benar.</p>

    <div id="summary"></div>

    <form action="process_order.php" method="POST"
          onsubmit="return prepareOrder()">

        <input type="text" name="name"
               placeholder="Nama Lengkap" required>

        <input type="email" name="email"
               placeholder="Email" required>

        <input type="text" name="phone"
               placeholder="Nomor Telepon" required>

        <textarea name="address"
                  placeholder="Alamat Lengkap"
                  required></textarea>

        <input type="hidden" name="cart" id="cart-data">

        <button type="submit" class="checkout-btn">
            Buat Pesanan
        </button>

    </form>

</div>

<script>
const cart = JSON.parse(
    localStorage.getItem('nexaCart') || '[]'
);

const summary = document.getElementById('summary');

let total = 0;

if (cart.length === 0) {
    summary.textContent = 'Keranjang belanja kosong.';
    document.querySelector('form button').disabled = true;
}

cart.forEach(item => {

    const subtotal = Number(item.price) * Number(item.quantity);
    total += subtotal;

    const row = document.createElement('p');
    row.textContent =
        item.name + ' x ' + item.quantity;

    summary.appendChild(row);

});

const totalElement = document.createElement('h3');

totalElement.textContent =
    'Total: Rp ' + total.toLocaleString('id-ID');

summary.appendChild(totalElement);

function prepareOrder() {

    if (!cart.length) {
        alert('Keranjang kosong!');
        return false;
    }

    document.getElementById('cart-data').value =
        JSON.stringify(cart);

    return true;
}
</script>

</body>
</html>
