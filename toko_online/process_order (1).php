
<?php

session_start();
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Metode tidak diizinkan.");
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

$cart = json_decode($_POST['cart'] ?? '', true);

if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $phone === '' ||
    $address === '' ||
    !is_array($cart) ||
    count($cart) === 0 ||
    count($cart) > 50
) {
    exit("Data pesanan tidak valid.");
}

$conn->begin_transaction();

try {

    $total = 0;
    $items = [];

    $stmt = $conn->prepare(
        "SELECT id, price FROM products WHERE id = ?"
    );

    foreach ($cart as $item) {

        $id = filter_var(
            $item['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $qty = filter_var(
            $item['quantity'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || !$qty || $qty < 1 || $qty > 100) {
            throw new Exception("Jumlah produk tidak valid.");
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $product = $stmt->get_result()->fetch_assoc();

        if (!$product) {
            throw new Exception("Produk tidak ditemukan.");
        }

        $price = (float)$product['price'];

        $total += $price * $qty;

        $items[] = [
            'id' => $id,
            'quantity' => $qty,
            'price' => $price
        ];
    }

    $stmtOrder = $conn->prepare(
        "INSERT INTO orders
        (customer_name, email, phone, address, total)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmtOrder->bind_param(
        "ssssd",
        $name,
        $email,
        $phone,
        $address,
        $total
    );

    $stmtOrder->execute();

    $orderId = $conn->insert_id;

    $stmtItem = $conn->prepare(
        "INSERT INTO order_items
        (order_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)"
    );

    foreach ($items as $item) {

        $stmtItem->bind_param(
            "iiid",
            $orderId,
            $item['id'],
            $item['quantity'],
            $item['price']
        );

        $stmtItem->execute();
    }

    $conn->commit();

    echo "<!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1'>
        <title>Pesanan Berhasil</title>
        <link rel='stylesheet' href='css/style.css'>
    </head>
    <body>
        <div style='text-align:center;padding:80px 20px'>
            <h1>Pesanan Berhasil!</h1>
            <p>Terima kasih sudah berbelanja di NexaStore.</p>
            <h3>Nomor Pesanan: #"
            . (int)$orderId .
            "</h3>
            <a href='index.php' class='btn'>Kembali ke Beranda</a>
        </div>
    </body>
    </html>";

} catch (Throwable $e) {

    $conn->rollback();

    error_log("Order error: " . $e->getMessage());

    http_response_code(500);
    echo "Pesanan gagal diproses. Silakan coba kembali.";

}

?>
