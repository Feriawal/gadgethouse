<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "backupdb");

// Ambil ID produk dari query string
if (isset($_GET['pro_id'])) {
  $pro_id = $_GET['pro_id'];
  $query = "SELECT * FROM products WHERE product_id = ?";
  $stmt = $con->prepare($query);
  $stmt->bind_param("i", $pro_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);
    // Ambil tipe produk
    $type1 = $product['type1'];
    $type2 = $product['type2'];
    $type3 = $product['type3'];
  } else {
    // Jika produk tidak ditemukan, arahkan kembali ke halaman utama
    header('Location: index.php');
    exit();
  }
}
// Tambahkan produk ke keranjang
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['p_id'])) {
  // Periksa apakah produk sudah ada dalam keranjang
  $product_id = $_POST['p_id'];
  $qty = $_POST['qty'];
  $size = $_POST['size'];

  // Jika keranjang belum ada, buat array baru
  if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
  }

  // Cek apakah produk sudah ada di keranjang
  $found = false;
  foreach ($_SESSION['cart'] as $key => $item) {
    if ($item['p_id'] == $product_id) {
      $_SESSION['cart'][$key]['qty'] += $qty; // Tambah jumlah produk
      $found = true;
      break;
    }
  }

  // Jika produk belum ada di keranjang, tambahkan produk baru
  if (!$found) {
    $_SESSION['cart'][] = array(
      'p_id' => $product_id,
      'qty' => $qty,
      'size' => $size
    );
  }

  // Redirect ke halaman keranjang setelah menambahkan produk
  header('Location: cart.php');
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Details</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <!-- owl carousel css file cdn link -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
  <style>
    #gambar-produk {
      width: 100%;
      height: auto;
      border: 1px solid #ddd;
    }

    .thumbnail-img {
      cursor: pointer;
      width: 60px;
      height: 60px;
      object-fit: cover;
      margin-right: 5px;
    }
  </style>
</head>

<body>
  <!-- header section starts -->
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
            <input class="w-100 p-2 rounded-1 border-0" type="search" name="user_query" placeholder="Search" id="search"
              required />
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
    <div class="container-fluid">
      <div id="produk-container" class="container bg-white rounded-1">
        <div class="row mt-5 p-3">
          <div class="col-4">
            <div class="imgProduct">
              <img id="gambar-produk" class="img-fluid w-100"
                src="admin/product_images/<?php echo $product['product_img1']; ?>"
                alt="<?php echo $product['product_title']; ?>" />
            </div>
            <div id="thumbnails" class="thumbnails mt-2 d-flex">
              <img class="thumbnail-img" src="admin/product_images/<?php echo $product['product_img1']; ?>"
                alt="Thumbnail 1"
                onclick="ubahGambar('admin/product_images/<?php echo $product['product_img1']; ?>')" />
              <img class="thumbnail-img" src="admin/product_images/<?php echo $product['product_img2']; ?>"
                alt="Thumbnail 2"
                onclick="ubahGambar('admin/product_images/<?php echo $product['product_img2']; ?>')" />
              <img class="thumbnail-img" src="admin/product_images/<?php echo $product['product_img3']; ?>"
                alt="Thumbnail 3"
                onclick="ubahGambar('admin/product_images/<?php echo $product['product_img3']; ?>')" />
            </div>
          </div>

          <div class="col-8">
            <div class="judul">
              <h5 id="nama-produk"><?php echo $product['product_title']; ?></h5>
              <p><span>⭐⭐⭐⭐⭐</span> <span>34 Terjual</span></p>
            </div>
            <div class="harga">
              <p id="harga-produk" class="fs-3 text-danger fw-bold">
                Rp. <?php echo number_format($product['product_price'], 0, ',', '.'); ?>
              </p>
            </div>
            <div class="proteksi d-flex gap-5 mb-2">
              <p>Proteksi</p>
              <p>Proteksi Elektronik</p>
              <p style="font-size: small;">Melindungi elektronikmu dari kerusakan hingga 12 bulan</p>
            </div>
            <div class="pengiriman d-flex gap-4 mb-2">
              <p>Pengiriman</p>
              <div class="kirim d-flex align-items-start gap-2">
                <img src="img/truck-loading-svgrepo-com.svg" width="30px" alt="truck pengiriman" />
                <p class="mt-1">Pengiriman ke Makassar</p>
              </div>
              <p class="fw-bold">Rp. 0 - 45.000</p>
            </div>
            <div class="beli d-flex gap-5 mb-5">
              <!-- Add to Cart Button -->
              <!-- Add to Cart Form -->
              <form method="POST" action="add_to_cart.php">
                <!-- Hidden Input for Product ID -->
                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

                <!-- Quantity Input -->
                <label for="quantity">Quantity:</label>
                <input type="number" name="quantity" value="1" min="1" class="form-control w-auto mb-3" required>

                <!-- Product Type Select -->
                <label for="type_product">Type:</label>
                <select name="type_product" class="form-select w-auto mb-3" required>
                  <option value="" disabled selected>Pilih Tipe</option>
                  <?php if (!empty($type1))
                    echo "<option value=\"$type1\">$type1</option>"; ?>
                  <?php if (!empty($type2))
                    echo "<option value=\"$type2\">$type2</option>"; ?>
                  <?php if (!empty($type3))
                    echo "<option value=\"$type3\">$type3</option>"; ?>
                </select>

                <!-- Add to Cart Button -->
                <button type="submit" class="btn btn-primary">Add to Cart</button>
              </form>


              <!-- Buy Now Button -->
              <a href="checkout.php?pro_id=<?php echo $product['product_id']; ?>" class="btn btn-success p-3 h-50">
                <i class="fa fa-credit-card"></i> Beli sekarang
              </a>
            </div>
          </div>
          <!-- Product Description -->
          <div class="deskripsi mt-4">
            <h5>Deskripsi Produk</h5>
            <p><?php echo nl2br($product['product_desc']); ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include('includes/footer.php'); ?>
  <script>
    function ubahGambar(url) {
      document.getElementById('gambar-produk').src = url;
    }
  </script>
</body>

</html>