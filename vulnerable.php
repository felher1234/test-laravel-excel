<?php
include("db.php");

// KODE RENTAN! Tidak ada sanitasi input
$search = isset($_GET['search']) ? $_GET['search'] : '';

// vulnerable.php
$query = "SELECT id, product_name, price FROM products WHERE product_name LIKE '%$search%'";
$result = $conn->query($query);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Toko Buku (Rentan SQLi)</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { padding: 8px; border: 1px solid #ddd; }
    </style>
</head>

<body>
    <h1>Cari Buku</h1>
    <form method="GET">
        <input type="text" name="search" placeholder="Cari buku..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Cari</button>
    </form>
    
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr><th>ID</th><th>Nama Buku</th><th>Harga</th></tr>
            <?php while($row = $result->fetch_assoc()): ?><tr><td><?= $row['id'] ?></td><td><?= $row['product_name'] ?></td><td>Rp <?= number_format($row['price']) ?></td></tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Tidak ada hasil.</p>
    <?php endif; ?>
</body>
</html>