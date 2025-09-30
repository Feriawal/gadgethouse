<?php
session_start();
$con = new mysqli("localhost", "root", "", "backupdb");

if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) { // Asumsikan 'user_id' disimpan dalam session saat login
    header("Location: login.php"); // Arahkan ke halaman login jika belum login
    exit();
}

// Ambil informasi dari form checkout
$full_name = $_POST['name']; // Mengambil nama lengkap dari form
$email = $_POST['email'];
$address = $_POST['address'];
$payment_method = $_POST['payment_method'];
$items = $_POST['item']; // array id produk
$quantities = $_POST['qty']; // array quantity produk

// Memproses pemesanan
$total_price = 0;

// Cek apakah data pelanggan sudah ada di tabel customers
$stmt = $con->prepare("SELECT id FROM customers WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    // Data pelanggan belum ada, tambahkan ke tabel customers
    $stmt = $con->prepare("INSERT INTO customers (user_id, name, email, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $_SESSION['user_id'], $full_name, $email, $address);
    $stmt->execute();
}

// Buat query untuk memasukkan data pemesanan
foreach ($items as $index => $item_id) {
    $qty = $quantities[$index];

    // Ambil harga dari produk
    $stmt = $con->prepare("SELECT product_price FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product) {
        $price_per_item = $product['product_price']; // Ambil harga per produk
        $item_total_price = $price_per_item * $qty; // Hitung total harga untuk item ini
        $total_price += $item_total_price; // Tambahkan ke total keseluruhan

        // Insert ke tabel pemesanan dengan total_price dan status default 'Pending'
        $stmt = $con->prepare("INSERT INTO orders (user_id, full_name, product_id, qty, total_price, status, order_date, address, payment_method) VALUES (?, ?, ?, ?, ?, 'Pending', NOW(), ?, ?)");
        $stmt->bind_param("issiiss", $_SESSION['user_id'], $full_name, $item_id, $qty, $item_total_price, $address, $payment_method);
        $stmt->execute();
    }
}

// Beri notifikasi bahwa pembayaran berhasil
echo "<script>alert('Pembayaran berhasil! Total: Rp. " . number_format($total_price, 0, ',', '.') . "'); window.location.href = 'index.php';</script>";
exit();
?>