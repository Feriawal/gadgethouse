<?php
session_start();

$con = new mysqli("localhost", "root", "", "backupdb");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Ambil produk dan qty dari query string
$items = isset($_GET['item']) ? $_GET['item'] : [];
$quantities = isset($_GET['qty']) ? $_GET['qty'] : [];

if (count($items) === 0 || count($quantities) === 0) {
    echo "<script>alert('Tidak ada produk untuk checkout'); window.location.href = 'cart.php';</script>";
    exit();
}

// Ambil detail produk untuk ditampilkan
$product_details = [];
foreach ($items as $index => $item_id) {
    $stmt = $con->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($product = $result->fetch_assoc()) {
        $product['qty'] = $quantities[$index]; // Tambahkan qty ke setiap produk
        $product_details[] = $product;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Gadget House</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container-fluid pt-3" style="background-color: #608BC1;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-2">
                    <a href="index.php">
                        <img src="img/logo 2.png" class="w-75" alt="Logo image" />
                    </a>
                </div>
                <div class="col-7 me-4">
                    <form class="d-flex" method="get" action="result.php">
                        <input class="w-100 p-2 rounded-1 border-0" type="search" name="user_query" placeholder="Search" id="search" required />
                        <button type="submit" class="btn btn-primary ms-2">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>
                </div>
                <div class="col-2">
                    <ul class="d-flex list-unstyled gap-4 justify-content-end">
                        <li>
                            <a href="#">
                                <img src="img/notification-12-svgrepo-com.svg" width="40px" alt="Notifications" />
                            </a>
                        </li>
                        <li>
                            <a href="cart.php">
                                <img src="img/trolley-cart-ui-svgrepo-com.svg" width="35px" alt="Cart" />
                            </a>
                        </li>
                        <li>
                            <a href="profil.php">
                                <img src="img/profile-circle-svgrepo-com.svg" width="35px" alt="User" />
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <h1>Checkout</h1>
        <div class="row">
            <!-- Product Details -->
            <div class="col-md-6">
                <h3>Detail Produk</h3>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $grand_total = 0;
                            foreach ($product_details as $product):
                                $total_price = $product['product_price'] * $product['qty'];
                                $grand_total += $total_price;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['product_title']); ?></td>
                                <td><?php echo htmlspecialchars($product['qty']); ?></td>
                                <td>Rp. <?php echo number_format($product['product_price'], 0, ',', '.'); ?></td>
                                <td>Rp. <?php echo number_format($total_price, 0, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <h3>Total: Rp. <?php echo number_format($grand_total, 0, ',', '.'); ?></h3>
                </div>
            </div>

            <!-- Billing Information -->
            <div class="col-md-6">
                <h3>Informasi Penagihan</h3>
                <form action="proses_checkout.php" method="POST">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Alamat Pengiriman</label>
                        <textarea class="form-control" id="address" name="address" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="payment_method">Metode Pembayaran</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <option value="COD">Cash on Delivery (COD)</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                        </select>
                    </div>

                    <!-- Hidden Inputs for Product Details -->
                    <?php foreach ($product_details as $product): ?>
                    <input type="hidden" name="item[]" value="<?php echo $product['product_id']; ?>">
                    <input type="hidden" name="qty[]" value="<?php echo $product['qty']; ?>">
                    <?php endforeach; ?>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-success btn-lg btn-block mt-5">Proses Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
    <?php include('includes/footer.php'); ?>
</body>
</html>
