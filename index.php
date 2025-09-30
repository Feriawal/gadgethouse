<?php
session_start();
include("includes/db.php");

include("functions/functions.php");
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gadget House</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- owl carousel css file cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />

    <!-- custom css file link  -->
    <!-- <link rel="stylesheet" href="style.css"> -->
    <style>
        .text-clamp {
			display: -webkit-box;           /* Mengaktifkan fleksibilitas untuk webkit */
			-webkit-box-orient: vertical;  /* Orientasi box secara vertikal */
			overflow: hidden;              /* Sembunyikan teks yang melampaui area */
			text-overflow: ellipsis;       /* Tambahkan ellipsis (...) */
			line-clamp: 2;         /* Membatasi teks hingga dua baris */
			line-height: 1.5;              /* Tinggi baris */
			max-height: calc(1.5em * 2);   /* Sesuaikan dengan jumlah baris */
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
                            <a href="<?php echo isset($_SESSION['customer_email']) ? 'customer/my_account.php?my_order' : 'cart.php'; ?>">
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

    <!-- home section starts  -->
    <div class="container-fluid">
        <div class="container">
            <div class="row mt-4">
                <div class="col-7">
                    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="img/carousel/4.jpg" style="height: 250px; object-fit: cover"
                                    class="d-block w-100" alt="..." />
                            </div>
                            <div class="carousel-item">
                                <img src="img/carousel/2.jpg" style="height: 250px; object-fit: cover"
                                    class="d-block w-100" alt="..." />
                            </div>
                            <div class="carousel-item">
                                <img src="img/carousel/1.jpg" style="height: 250px; object-fit: cover"
                                    class="d-block w-100" alt="..." />
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
                <div class="col-5">
                    <div class="wrapper d-flex flex-column gap-2">
                        <img src="img/carousel/6.jpg" style="height: 120px; object-fit: cover; object-position: center"
                            class="w-100" alt="img1" />
                        <img src="img/carousel/5.jpg" style="height: 120px; object-fit: cover; object-position: center"
                            class="w-100" alt="img1" />
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- home section ends -->
    <!-- kategori strat -->
    <div class="container-fluid mt-3">
        <div class="container">
            <div class="row">
                <div class="wrapper bg-white">
                    <h4 class="mt-2 fs-5">Kategori</h4>
                    <ul
                        class="d-flex flex-wrap list-unstyled justify-content-evenly align-items-center pt-3 text-black">
                        <?php
                        // Ambil data kategori dari database
                        $get_categories = "SELECT * FROM categories";
                        $result_categories = mysqli_query($con, $get_categories);

                        while ($row = mysqli_fetch_array($result_categories)) {
                            $cat_id = $row['cat_id'];
                            $cat_title = $row['cat_title'];
                            ?>
                            <li class="text-center">
                                <a class="text-decoration-none text-black fs-4"
                                    href="products_ktg.php?category=<?php echo $cat_id; ?>">
                                    <img class="mb-2" width="140px"
                                        src="img/kategori/<?php echo strtolower($cat_title); ?>.png" alt="" />
                                    <p><?php echo htmlspecialchars($cat_title); ?></p>
                                </a>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>


    <!-- kategori end -->



    <!-- flash sale Start  -->

    <div class="container-fluid mt-3">
        <div class="container">
            <div class="row">
                <div class="wrapper bg-white position-relative">
                    <h5 class="mt-2 mb-4">Flash Sale</h5>
                    <!-- Tombol Previous -->
                    <a class="prev-btn position-absolute start-0 top-50 z-1" href="#">
                        <img src="img/left-circle-svgrepo-com.svg" width="35px" alt="Previous" />
                    </a>
                    <!-- Slider -->
                    <div class="slider-container overflow-hidden">
                        <ul class="slider d-flex list-unstyled gap-3">
                            <li>
                                <a class="text-decoration-none" href="#">
                                    <div class="card p-1 text-center" style="width: 200px">
                                        <img width="180px" src="img/flash sale/produk1.webp" alt="produk1" />
                                        <p class="fs-4 text-danger fw-bold">Rp. 1.200.000</p>
                                        <div class="progress" role="progressbar" aria-label="Example with label"
                                            aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar fs-6" style="width: 35%">35% Terjual</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="text-decoration-none" href="#">
                                    <div class="card p-1 text-center" style="width: 200px">
                                        <img width="180px" src="img/flash sale/produk2.webp" alt="produk1" />
                                        <p class="fs-4 text-danger fw-bold">Rp. 230.000</p>
                                        <div class="progress" role="progressbar" aria-label="Example with label"
                                            aria-valuenow="76" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar bg-warning fs-6" style="width: 76%">76% Terjual</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="text-decoration-none" href="#">
                                    <div class="card p-1 text-center" style="width: 200px">
                                        <img width="180px" src="img/flash sale/produk3.webp" alt="produk1" />
                                        <p class="fs-4 text-danger fw-bold">Rp. 6.289.000</p>
                                        <div class="progress" role="progressbar" aria-label="Example with label"
                                            aria-valuenow="10" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar fs-6" style="width: 10%">10% Terjual</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="text-decoration-none" href="#">
                                    <div class="card p-1 text-center" style="width: 200px">
                                        <img width="180px" src="img/flash sale/produk4.webp" alt="produk1" />
                                        <p class="fs-4 text-danger fw-bold">Rp. 1.499.000</p>
                                        <div class="progress" role="progressbar" aria-label="Example with label"
                                            aria-valuenow="35" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar fs-6" style="width: 35%">35% Terjual</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="text-decoration-none" href="#">
                                    <div class="card p-1 text-center" style="width: 200px">
                                        <img width="180px" src="img/flash sale/produk5.webp" alt="produk1" />
                                        <p class="fs-4 text-danger fw-bold">Rp. 1.390.000</p>
                                        <div class="progress" role="progressbar" aria-label="Example with label"
                                            aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar bg-danger fs-6" style="width: 95%">95% Terjual</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="text-decoration-none" href="#">
                                    <div class="card p-1 text-center" style="width: 200px">
                                        <img width="180px" src="img/flash sale/produk6.webp" alt="produk1" />
                                        <p class="fs-4 text-danger fw-bold">Rp. 8.890.000</p>
                                        <div class="progress" role="progressbar" aria-label="Example with label"
                                            aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar fs-6" style="width: 45%">45% Terjual</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="text-decoration-none" href="#">
                                    <div class="card p-1 text-center" style="width: 200px">
                                        <img width="180px" src="img/flash sale/produk9.webp" alt="produk1" />
                                        <p class="fs-4 text-danger fw-bold">Rp. 389.000</p>
                                        <div class="progress" role="progressbar" aria-label="Example with label"
                                            aria-valuenow="93" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar bg-danger fs-6" style="width: 93%">93% Terjual</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="text-decoration-none" href="#">
                                    <div class="card p-1 text-center" style="width: 200px">
                                        <img width="180px" src="img/flash sale/produk7.webp" alt="produk1" />
                                        <p class="fs-4 text-danger fw-bold">Rp. 120.000</p>
                                        <div class="progress" role="progressbar" aria-label="Example with label"
                                            aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar bg-warning fs-6" style="width: 85%">85% Terjual</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="text-decoration-none" href="#">
                                    <div class="card p-1 text-center" style="width: 200px">
                                        <img width="180px" src="img/flash sale/produk8.webp" alt="produk1" />
                                        <p class="fs-4 text-danger fw-bold">Rp. 6.999.000</p>
                                        <div class="progress" role="progressbar" aria-label="Example with label"
                                            aria-valuenow="43" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar fs-6" style="width: 43%">43% Terjual</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="text-decoration-none opacity-50" href="#">
                                    <div class="card p-1 text-center" style="width: 200px">
                                        <img width="180px" src="img/flash sale/produk10.webp" alt="produk1" />
                                        <p class="fs-4 text-danger fw-bold">Rp. 129.000</p>
                                        <div class="progress" role="progressbar" aria-label="Example with label"
                                            aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar bg-danger fs-6" style="width: 100%">100% Habis Terjual
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- Tombol Next -->
                    <a class="next-btn position-absolute end-0 top-50 z-1" href="#">
                        <img src="img/right-circle-svgrepo-com.svg" width="35px" alt="Next" />
                    </a>
                </div>

            </div>
        </div>
    </div>
    <!-- flash sale end -->

    <!-- rekomendasi starts -->

    <section class="rekomendasi" id="rekomendasi">
        <h1 class="heading text-center mt-5"> <span>Rekomendasi</span> </h1>

        <?php
        $con = mysqli_connect("localhost", "root", "", "backupdb");
        $sql = "SELECT * FROM products";  // Menarik semua data produk
        $result = $con->query($sql);

        if ($result->num_rows > 0) {
            // Output data produk
            echo '<div class="container-fluid mt-3">
        <div class="container">
            <div class="row text-center bg-white">
            </div>
            <div class="row mt-2">
                <ul class="d-flex list-unstyled gap-3 flex-wrap">';

            // Loop untuk menampilkan produk
            while ($row = $result->fetch_assoc()) {
                $product_id = $row['product_id'];  // Pastikan product_id diambil dengan benar
                $product_title = $row['product_title'];
                $product_img1 = $row['product_img1'];  // Gambar pertama
                $product_price = $row['product_price'];

                echo '<div class="col d-flex">
                <div class="card justify-content-center" style="width: 15rem;">
                    <img src="admin/product_images/' . $product_img1 . '" class="card-img-top img-fluid" alt="' . $product_title . '" style="width: 238px;">
                    <div class="card-body">
                        <h4 class="card-title text-clamp">' . $product_title . '</h4>
                        <h3 class="card-text text-danger">Rp. ' . number_format($product_price, 0, ',', '.') . '</h3>
                        <a href="details.php?pro_id=' . $product_id . '" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>';
            }

            echo '</ul></div></div></div>';
        } else {
            echo "Tidak ada produk yang tersedia.";
        }

        $con->close();
        ?>

    </section>
    <!-- rekomendasi ends -->




    <!-- footer  starts  -->
    <?php include('includes/footer.php'); ?>

    <!-- footer section ends -->



    <!-- bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const slider = document.querySelector(".slider");
            const nextBtn = document.querySelector(".next-btn");
            const prevBtn = document.querySelector(".prev-btn");
            const sliderContainer = document.querySelector(".slider-container");

            const itemWidth = sliderContainer.offsetWidth; // Lebar area tampilan (satu halaman)
            const totalScrollWidth = slider.scrollWidth; // Total panjang konten slider
            let scrollPosition = 0; // Posisi scroll saat ini

            // Tombol Next
            nextBtn.addEventListener("click", function (e) {
                e.preventDefault();
                if (scrollPosition + itemWidth < totalScrollWidth) {
                    scrollPosition += itemWidth; // Geser satu halaman
                    slider.style.transform = `translateX(-${scrollPosition}px)`;
                }
            });

            // Tombol Previous
            prevBtn.addEventListener("click", function (e) {
                e.preventDefault();
                if (scrollPosition > 0) {
                    scrollPosition -= itemWidth; // Geser satu halaman ke kiri
                    slider.style.transform = `translateX(-${scrollPosition}px)`;
                }
            });
        });

    </script>
    <!-- jquery cdn link  -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <!-- owl carousel js file cdn link  -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <!-- custom js file link  -->
    <script src="main/js.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    

</body>

</html>