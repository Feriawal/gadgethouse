

<?php
include("functions/functions.php");
// Koneksi database
$con = mysqli_connect("localhost", "root", "", "backupdb");

// Periksa apakah parameter diterima
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;

if (!$category_id) {
    echo "<script>alert('Kategori tidak valid'); window.location.href = 'index.php';</script>";
    exit();
}

// Ambil nama kategori
$cat_stmt = $con->prepare("SELECT cat_title FROM categories WHERE cat_id = ?");
$cat_stmt->bind_param("i", $category_id);
$cat_stmt->execute();
$cat_result = $cat_stmt->get_result();
$cat_row = $cat_result->fetch_assoc();
$cat_title = htmlspecialchars($cat_row['cat_title']);
$cat_stmt->close();

// Ambil produk berdasarkan kategori
$product_stmt = $con->prepare("SELECT * FROM products WHERE cat_id = ?");
$product_stmt->bind_param("i", $category_id);
$product_stmt->execute();
$result = $product_stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Produk Berdasarkan Kategori</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <style>
        .text-clamp {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            line-clamp: 2;
            line-height: 1.5;
            max-height: calc(1.5em * 2);
        }
    </style>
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
                                <span class="text-white">(<?php item(); ?>)</span>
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



    <div class="container mt-4">
        <h4 class="mb-3">Produk Kategori: <?php echo $cat_title; ?></h4>
        <div class="row">
            <?php
            if ($result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
                    ?>
                    <div class="col-md-3 mb-4">
                        <div class="card">
                            <img class="card-img-top"
                                src="admin_area/product_images/<?php echo htmlspecialchars($product['product_img1']); ?>"
                                alt="<?php echo htmlspecialchars($product['product_title']); ?>">
                            <div class="card-body align-center">
                                <h4 class="card-title text-clamp"><?php echo htmlspecialchars($product['product_title']); ?>
                                </h4>
                                <h4 class="card-text text-danger">Rp.
                                    <?php echo number_format($product['product_price'], 0, ',', '.'); ?>
                                </h4>
                                <a href="details.php?pro_id=<?php echo $product['product_id']; ?>" class="btn btn-primary">Lihat
                                    Detail</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='col-12 text-center'>Produk tidak ditemukan dalam kategori ini.</div>";
            }
            $product_stmt->close();
            ?>
        </div>
    </div>

    <!-- footer -->
    <?php include('includes/footer.php'); ?>


</body>

</html>