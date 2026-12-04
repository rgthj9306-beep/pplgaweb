
<?php
session_start();
require_once 'database.php';

// Wajib login sebagai admin.
if (empty($_SESSION['admin_logged_in'])) {
    http_response_code(403);
    exit("Akses ditolak. Silakan login sebagai admin.");
}

$result = $conn->query(
    "SELECT * FROM orders ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin NexaStore</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div style="padding:30px;overflow-x:auto">

<h1>Dashboard Admin NexaStore</h1>

<table border="1" cellpadding="12" cellspacing="0"
       style="width:100%;margin-top:25px;background:white">

<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Telepon</th>
    <th>Alamat</th>
    <th>Total</th>
    <th>Tanggal</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>
    <td><?= (int)$row['id'] ?></td>

    <td>
        <?= htmlspecialchars($row['customer_name']) ?>
    </td>

    <td>
        <?= htmlspecialchars($row['email']) ?>
    </td>

    <td>
        <?= htmlspecialchars($row['phone']) ?>
    </td>

    <td>
        <?= htmlspecialchars($row['address']) ?>
    </td>

    <td>
        Rp <?= number_format($row['total'], 0, ',', '.') ?>
    </td>

    <td>
        <?= htmlspecialchars($row['created_at']) ?>
    </td>
</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>
