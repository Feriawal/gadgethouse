<?php
session_start();

// Koneksi ke database
$con = new mysqli("localhost", "root", "", "backupdb");

if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

// Proses signup
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Cek apakah username atau email sudah ada
    $stmt = $con->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error_message = "Username atau email sudah terdaftar!";
    } else {
        // Insert ke tabel users
        $stmt = $con->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        if ($stmt->execute()) {
            $_SESSION['user_id'] = $con->insert_id; // simpan user_id di session
            header("Location: index.php"); // Arahkan ke beranda setelah signup berhasil
            exit();
        } else {
            $error_message = "Terjadi kesalahan. Coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Signup - Gadget House</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- <style>
        .container .wrapper-login {
            transition: transform 300ms ease-in-out, box-shadow 300ms ease-in-out;
        }

        .container .wrapper-login:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transform: scale(1.05);
            transition: ease-in-out;
        }
    </style> -->
</head>

<body style="background-color: #608BC1;">
    <div class="container-fluid">
        <div class="container">
            <div class="row mx-auto mt-5">
                <div class="col-6">
                    <div class="wrapper d-flex flex-column align-content-center align-items-center">
                        <img width="450px" src="img/logo 2.png" alt="" />
                        <p class="fw-bold">Solusi Belanja Teknologi Tanpa Batas</p>
                    </div>
                </div>
                <div class="col-5 mt-5">
                    <div class="wrapper-login bg-white rounded p-5">
                        <h3 class="m-4 pt-3 text-center">Signup</h3>
                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        <form action="" method="POST" class="items-center">
                            <div class="mb-4">
                                <input class="form-control" type="text" name="username" placeholder="Username" required>
                            </div>
                            <div class="mb-4">
                                <input class="form-control" type="email" name="email" placeholder="Email" required>
                            </div>
                            <div class="mb-4">
                                <input class="form-control" type="password" name="password" placeholder="Password"
                                    required>
                            </div>
                            <button style="background-color: #426BAF;"
                                class="px-5 py-2 mb-2 w-100 text-white border-0 rounded" type="submit">Sign Up</button>
                            <p class="text-center" style="font-size: small;">Sudah punya akun? <a
                                    href="login.php">Login</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>