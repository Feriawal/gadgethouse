<?php
session_start();
include('includes/db.php'); // Pastikan file db.php disertakan di sini

// Fungsi untuk mendapatkan IP pengguna
function getUserIp()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Anda harus login untuk menambahkan produk ke keranjang.'); window.location.href='login.php';</script>";
    exit(); // Hentikan eksekusi lebih lanjut
}

// Proses ketika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p_id = mysqli_real_escape_string($con, $_POST['product_id']);
    $qty = mysqli_real_escape_string($con, $_POST['quantity']);
    $type_product = mysqli_real_escape_string($con, $_POST['type_product']);
    $ip_add = getUserIp();

    // Cek apakah produk sudah ada di keranjang
    $check_cart = "SELECT * FROM cart WHERE p_id='$p_id' AND ip_add='$ip_add' AND type_product='$type_product'";
    $run_check = mysqli_query($con, $check_cart);

    if (mysqli_num_rows($run_check) > 0) {
        // Jika ada, update kuantitas
        $update_cart = "UPDATE cart SET qty = qty + '$qty' WHERE p_id='$p_id' AND ip_add='$ip_add' AND type_product='$type_product'";
        $run_update = mysqli_query($con, $update_cart);
        if ($run_update) {
            echo "<script>alert('Quantity updated in your cart');</script>";
        }
    } else {
        // Jika tidak ada, tambahkan ke keranjang
        $insert_cart = "INSERT INTO cart (p_id, ip_add, qty, type_product) VALUES ('$p_id', '$ip_add', '$qty', '$type_product')";
        $run_insert = mysqli_query($con, $insert_cart);
        if ($run_insert) {
            echo "<script>alert('Product added to your cart');</script>";
        }
    }

    // Redirect ke halaman cart setelah proses
    echo "<script>window.location.href='cart.php';</script>";
}
?>