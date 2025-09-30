<?php
session_start();

// Koneksi ke database
$con = new mysqli("localhost", "root", "", "backupdb");

if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Arahkan ke halaman login jika belum login
    exit();
}

// Ambil informasi pengguna dari database
$user_id = $_SESSION['user_id'];
$stmt = $con->prepare("SELECT username, email, profile_picture FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Proses upload foto profil
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_picture'])) {
    $target_dir = "uploads/"; // Direktori untuk menyimpan gambar
    $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
    $uploadOk = 1;

    // Cek ekstensi gambar
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
        $_SESSION['error_message'] = "Hanya gambar JPG, JPEG, PNG & GIF yang diizinkan.";
        $uploadOk = 0;
    }

    // Cek ukuran gambar
    if ($_FILES["profile_picture"]["size"] > 1000000) { // Maksimal 1MB
        $_SESSION['error_message'] = "Maaf, ukuran file terlalu besar.";
        $uploadOk = 0;
    }

    // Upload gambar jika tidak ada kesalahan
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            // Update path gambar di database
            $stmt = $con->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
            $stmt->bind_param("si", $target_file, $user_id);

            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Foto profil berhasil diperbarui."; // Set session untuk pesan sukses
            } else {
                $_SESSION['error_message'] = "Gagal mengupdate gambar profil.";
            }
        } else {
            $_SESSION['error_message'] = "Maaf, terjadi kesalahan saat mengunggah gambar.";
        }
    } else {
        // Jika ada kesalahan pada upload, arahkan kembali tanpa upload
        header("Location: profil.php");
        exit();
    }

    // Setelah semua proses, arahan kembali ke halaman profil untuk menampilkan pesan
    header("Location: profil.php"); // Arahkan kembali ke halaman profil
    exit();
}

// Logout dan tampilkan popup
if (isset($_GET['logout'])) {
    session_destroy(); // Menghancurkan session
    echo "<script>
        alert('Berhasil logout!');
        window.location.href = 'index.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profil - Gadget House</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .container .wrapper {
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #426BAF;
        }

        .img-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .logout-btn {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }

        .modal-content {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class="container-fluid pt-3" style="background-color: #608BC1;">
        <div class="container">
            <div class="row align-items-center">
                <!-- Logo -->
                <div class="col-2">
                    <a href="index.php">
                        <img src="img/logo 2.png" class="w-75" alt="Logo image" />
                    </a>
                </div>

                <!-- Search bar and quick links -->
                <div class="col-7 me-4">
                    <form class="d-flex" method="get" action="result.php">
                        <input class="w-100 p-2 rounded-1 border-0" type="search" name="user_query" placeholder="Search"
                            id="search" required />
                        <button type="submit" class="btn btn-primary ms-2">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>
                    <ul class="d-flex list-unstyled gap-3 text-white justify-content-evenly mt-2">
                        <li><a class="text-decoration-none text-white" href="#">Samsung Galaxy Z Fold</a></li>
                        <li><a class="text-decoration-none text-white" href="#">MacBook Air M2</a></li>
                        <li><a class="text-decoration-none text-white" href="#">Printer murah</a></li>
                        <li><a class="text-decoration-none text-white" href="#">HP under 2 jt</a></li>
                        <li><a class="text-decoration-none text-white" href="#">Smartwatch</a></li>
                    </ul>
                </div>

                <!-- Icons and user account -->
                <div class="col-2">
                    <ul class="d-flex list-unstyled gap-4 justify-content-end">
                        <li>
                            <a href="#">
                                <img src="img/notification-12-svgrepo-com.svg" width="40px" alt="Notifications" />
                            </a>
                        </li>
                        <li>
                            <a
                                href="<?php echo isset($_SESSION['customer_email']) ? 'customer/my_account.php?my_order' : 'cart.php'; ?>">
                                <img src="img/trolley-cart-ui-svgrepo-com.svg" width="35px" alt="Cart" />
                            </a>
                        </li>
                        <li>
                            <a
                                href="<?php echo isset($_SESSION['customer_email']) ? 'customer/my_account.php?my_order' : 'profil.php'; ?>">
                                <img src="img/profile-circle-svgrepo-com.svg" width="35px" alt="User" />
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>


    <button onclick="history.back()" class="btn border border-2" style="margin: 10px;">
        <img src="img/left-arrow.png" width="30px" alt=""> Kembali
    </button>

    
    <div class="container mt-5">
        <h1>Profil Pengguna</h1>

        <div class="img-container">
            <?php if ($user['profile_picture']): ?>
                <img src="<?php echo $user['profile_picture']; ?>" alt="Foto Profil" class="profile-img mb-3">
            <?php else: ?>
                <img src="uploads/default-profile.png" alt="Foto Profil" class="profile-img mb-3">
            <?php endif; ?>
            <form action="profil.php" method="POST" enctype="multipart/form-data">
                <input type="file" class="form-control mb-3" name="profile_picture" accept="image/*" required>
                <button type="submit" class="btn btn-primary">Ganti Foto Profil</button>
            </form>
        </div>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success mt-3" role="alert">
                <?php echo $_SESSION['success_message'];
                unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger mt-3" role="alert">
                <?php echo $_SESSION['error_message'];
                unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <div class="wrapper">
            <h3>Informasi Akun</h3>
            <form action="update_profile.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                        value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Perbarui Profil</button>
            </form>
        </div>

        <div class="wrapper mt-4">
            <h3>Riwayat Pesanan</h3>
            <?php
            $order_stmt = $con->prepare("SELECT * FROM orders WHERE user_id = ?");
            $order_stmt->bind_param("i", $user_id);
            $order_stmt->execute();
            $orders = $order_stmt->get_result();
            ?>
            <?php if ($orders->num_rows > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                                <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                                <td>Rp. <?php echo number_format($order['total_price'], 0, ',', '.'); ?></td>
                                <td><?php echo htmlspecialchars($order['status']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Tidak ada riwayat pesanan.</p>
            <?php endif; ?>
        </div>

        <div class="logout-btn">
            <a href="profil.php?logout=1" class="btn btn-danger"
                onclick="return confirm('Anda yakin ingin logout?')">Logout</a>
        </div>
    </div>
    <!-- footer -->
    <?php include('includes/footer.php'); ?>

    <!-- JavaScript untuk Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>