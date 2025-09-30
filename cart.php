<?php

session_start();

// Pastikan keranjang sudah diinisialisasi
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = array();
}

$con = mysqli_connect("localhost", "root", "", "gadgethouse_db");

// Fungsi untuk mendapatkan detail produk dari database
function getProductDetails($product_id, $con)
{
  $query = "SELECT * FROM products WHERE product_id = ?";
  $stmt = $con->prepare($query);
  $stmt->bind_param("i", $product_id);
  $stmt->execute();
  $result = $stmt->get_result();
  return $result->fetch_assoc();
}

// Fungsi untuk mendapatkan cart items berdasarkan ip_add
function getCartItems($ip_add, $con)
{
  $query = "SELECT * FROM cart WHERE ip_add = ?";
  $stmt = $con->prepare($query);
  $stmt->bind_param("s", $ip_add);
  $stmt->execute();
  $result = $stmt->get_result();
  return $result->fetch_all(MYSQLI_ASSOC);
}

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

$ip_add = getUserIp(); // Dapatkan IP pengguna
$cart_items = getCartItems($ip_add, $con); // Ambil produk dari keranjang berdasarkan IP

// Memproses perubahan jumlah produk
if (isset($_POST['update_qty'])) {
  foreach ($_POST['qty'] as $key => $qty) {
    $p_id = $_POST['p_id'][$key];
    $new_qty = mysqli_real_escape_string($con, $qty);
    $update_query = "UPDATE cart SET qty = ? WHERE p_id = ? AND ip_add = ?";
    $stmt = $con->prepare($update_query);
    $stmt->bind_param("iis", $new_qty, $p_id, $ip_add);
    $stmt->execute();
  }
  header("Location: cart.php");
  exit();
}

// Hapus item dari keranjang
if (isset($_GET['remove'])) {
  $remove_id = $_GET['remove'];
  $delete_query = "DELETE FROM cart WHERE p_id = ? AND ip_add = ?";
  $stmt = $con->prepare($delete_query);
  $stmt->bind_param("is", $remove_id, $ip_add);
  $stmt->execute();
  header("Location: cart.php");
  exit();
}

// Kosongkan keranjang
if (isset($_GET['clear_cart'])) {
  $clear_query = "DELETE FROM cart WHERE ip_add = ?";
  $stmt = $con->prepare($clear_query);
  $stmt->bind_param("s", $ip_add);
  $stmt->execute();
  header("Location: cart.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cart</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

<!-- header section starts  -->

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
                            <a href="cart.php">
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

    <!-- header section ends -->
    
    <button onclick="history.back()" class="btn border border-2" style="margin: 10px;">
        <img src="img/left-arrow.png" width="30px" alt=""> Kembali
    </button>


  <div class="container mt-5">
    <h1 class="mb-4">Keranjang Belanja</h1>

    <?php if (!empty($cart_items)): ?>
      <form method="POST" action="cart.php">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Gambar</th>
              <th>Nama Produk</th>
              <th>Harga</th>
              <th>Jumlah</th>
              <th>Pilih untuk Checkout</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $total = 0;
            foreach ($cart_items as $item):
              $product = getProductDetails($item['p_id'], $con); // Ambil detail produk
              if (!$product) { // Jika produk tidak ditemukan
                  echo "<tr><td colspan='6'>Produk tidak ditemukan</td></tr>";
                  continue; // Lewati iterasi
              }
          ?>
              <tr>
                  <td><img src="admin_area/product_images/<?php echo $product['product_img1']; ?>" alt="Product Image" width="60"></td>
                  <td><?php echo $product['product_title']; ?></td>
                  <td>
                      <span class="product_price" data-price="<?php echo $product['product_price']; ?>">
                          Rp. <?php echo number_format($product['product_price'], 0, ',', '.'); ?>
                      </span>
                  </td>
                  <td>
                      <input type="number" name="qty[]" value="<?php echo $item['qty']; ?>" min="1" class="form-control w-auto">
                      <input type="hidden" name="p_id[]" value="<?php echo $item['p_id']; ?>">
                  </td>
                  <td>
                      <input type="checkbox" class="checkbox" name="selected_items[]" value="<?php echo $item['p_id']; ?>"
                          <?php echo (isset($_POST['selected_items']) && in_array($item['p_id'], $_POST['selected_items'])) ? 'checked' : ''; ?>>
                  </td>
                  <td>
                      <a href="cart.php?remove=<?php echo $item['p_id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
                  </td>
              </tr>
          <?php endforeach; ?>
          
          </tbody>
        </table>
        <div class="d-flex justify-content-between">
          <h3>Total: Rp. <span id="total_price">0</span></h3>
          <a href="cart.php?clear_cart=true" class="btn btn-warning">Kosongkan Keranjang</a>
          <button type="submit" name="update_qty" class="btn btn-primary">Update Keranjang</button>
          <button type="button" class="btn btn-success" id="checkout-button">Lanjutkan ke Checkout</button>
        </div>

      </form>
    <?php else: ?>
      <p class="text-center">Keranjang Anda kosong. <a href="index.php">Belanja sekarang!</a></p>
    <?php endif; ?>
  </div>

  <script>
    $(document).ready(function() {
    function calculateTotal() {
        var total = 0;
        $('input[type="checkbox"]:checked').each(function() {
            var row = $(this).closest('tr');
            var price = parseFloat(row.find('.product_price').data('price'));
            var qty = row.find('input[name="qty[]"]').val();
            total += price * qty;
        });
        $('#total_price').text(total.toLocaleString('id-ID'));
    }

    calculateTotal();

    $('input[type="checkbox"]').change(function() {
        calculateTotal();
    });

    $('input[name="qty[]"]').change(function() {
        calculateTotal();
    });

    $('#checkout-button').click(function() {
        var selectedItems = $('input[name="selected_items[]"]:checked').map(function() {
            return this.value;
        }).get();

        var selectedQuantities = $('input[name="qty[]"]').map(function() {
            return this.value;
        }).get();

        if (selectedItems.length > 0) {
            var queryString =
                selectedItems.map((item, index) => `item[]=${item}&qty[]=${selectedQuantities[index]}`).join('&');
            window.location.href = `checkout.php?${queryString}`;
        } else {
            alert('Silakan pilih produk untuk checkout');
        }
    });
});


    $(document).ready(function() {
      // Fungsi untuk menghitung total harga berdasarkan checkbox yang dicentang
      function calculateTotal() {
        var total = 0;
        // Loop untuk menghitung total harga dari item yang dicentang
        $('input[type="checkbox"]:checked').each(function() {
          var row = $(this).closest('tr');
          var price = parseFloat(row.find('.product_price').data('price'));
          var qty = row.find('input[name="qty[]"]').val();
          total += price * qty;
        });
        $('#total_price').text(total.toLocaleString('id-ID'));
      }

      // Hitung total saat halaman pertama kali dimuat
      calculateTotal();

      // Hitung total saat checkbox berubah
      $('input[type="checkbox"]').change(function() {
        calculateTotal();
      });

      // Perbarui total harga saat jumlah produk diubah
      $('input[name="qty[]"]').change(function() {
        calculateTotal();
      });
    });
  </script>

      <!-- footer -->
      <?php include('includes/footer.php'); ?>
      
</body>

</html>
