<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bitis Store</title>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/dmsanpham.css">
    <link rel="stylesheet" href="../lib/themify-icons/themify-icons.css">
</head>

<body>
    <div class="main">
        <!-- Header -->
        <div class="header">
            <img src="../images/header/header-logo.png" alt="" class="logo">

            <ul class="navbar non-list">
                <li class="navbar-child"><a href="../index.php">Trang chủ</a></li>
                <li class="navbar-child nav-far">
                    <a href="">Danh mục <i class="ti-angle-down"></i></a>
                    <ul class="subnav non-list">
                        <li class="subnav-child"><a href="./pages/giaynam.php">Giày nam</a></li>
                        <li class="subnav-child"><a href="./giaynu.php">Giày nữ</a></li>
                        <li class="subnav-child"><a href="./giaytreem.php">Giày trẻ em</a></li>
                        <li class="subnav-child"><a href="./phukien.php">Phụ kiện</a></li>
                    </ul>
                </li>
                <li class="navbar-child"><a href="./gioithieu.php">Giới thiệu</a></li>
                <li class="navbar-child"><a href="./lienhe.php">Liên hệ</a></li>
                <li class="navbar-child"><a href="./giohang.php">Đơn hàng của tôi</a></li>
                <li class="navbar-child"><a href="./qa.php">Hỏi đáp</a></li>
            </ul>

            <div class="header-right">
                <form class="frm-search">
                    <input class="search-nav" type="text" placeholder="Nhập tên sản phẩm">
                    <i class="ti-search search-icon"></i>
                </form>

                <i class="ti-shopping-cart spec-icon"></i>
                <div class="account-sign">
                    <i class="ti-user"></i>
                    <p class="icon-text">Tài khoản</p>
                </div>
            </div>
        </div>

        <!-- Content -->
        <main class="shoe-page">
            <h2 class="section-title">DANH SÁCH PHỤ KIỆN</h2>

            <div class="shoe-container">
                <!-- Sidebar bộ lọc -->
                <aside class="shoe-filter">
                    <div class="filter-group">
                        <p class="filter-title">Size giày</p>
                        <div class="filter-options">
                            <button>38</button>
                            <button>39</button>
                            <button>40</button>
                            <button>41</button>
                            <button>42</button>
                            <button>43</button>
                            <button>44</button>
                        </div>
                    </div>

                    <div class="filter-group">
                        <p class="filter-title">Màu sắc</p>
                        <div class="filter-colors">
                            <span class="color-dot red"></span>
                            <span class="color-dot black"></span>
                            <span class="color-dot white"></span>
                            <span class="color-dot blue"></span>
                            <span class="color-dot green"></span>
                        </div>
                    </div>

                    <div class="filter-group">
                        <p class="filter-title">Giá</p>
                        <input type="range" min="0" max="2000000" value="500000" class="price-range">
                        <div class="price-labels">
                            <span>0đ</span>
                            <span>2.000.000đ</span>
                        </div>
                    </div>
                </aside>

                <!-- Danh sách sản phẩm -->
                <section class="shoe-products">
                    <div class="shoe-card">
                        <img src="../images/products/list-product-1.jpg" alt="" class="shoe-img">
                        <h3 class="shoe-name">Giày thể thao Nike Air Zoom</h3>
                        <p class="shoe-price">
                            <span class="price-sale">1.200.000đ</span>
                            <span class="price-old">1.500.000đ</span>
                        </p>
                        <a href="./chitietsanpham_phukien.php" class="btn-detail">Xem chi tiết</a>
                    </div>

                    <div class="shoe-card">
                        <img src="../images/products/list-product-2.jpg" alt="" class="shoe-img">
                        <h3 class="shoe-name">Giày Adidas Ultraboost</h3>
                        <p class="shoe-price">
                            <span class="price-sale">2.000.000đ</span>
                            <span class="price-old">2.500.000đ</span>
                        </p>
                        <a href="./chitietsanpham_phukien.php" class="btn-detail">Xem chi tiết</a>
                    </div>

                    <div class="shoe-card">
                        <img src="../images/products/list-product-3.jpg" alt="" class="shoe-img">
                        <h3 class="shoe-name">Giày Puma Running</h3>
                        <p class="shoe-price">
                            <span class="price-sale">950.000đ</span>
                            <span class="price-old">1.200.000đ</span>
                        </p>
                        <a href="./chitietsanpham_phukien.php" class="btn-detail">Xem chi tiết</a>
                    </div>
                </section>
            </div>
        </main>



        <footer class="footer">
            <div class="footer-container">

                <!-- Cột 1: Thông tin liên hệ -->
                <div class="footer-col">
                    <h3 class="footer-title">THÔNG TIN LIÊN HỆ</h3>
                    <ul class="footer-contact">
                        <li><i class="ti-location-pin"></i> 390 Đ. Hoàng Văn Thụ, Phường 4, Tân Bình, Hồ Chí Minh</li>
                        <li><i class="ti-email"></i> info@sitename.com</li>
                        <li><i class="ti-mobile"></i> 028 3811 0521</li>
                    </ul>
                    <div class="footer-social">
                        <a href="#"><i class="ti-facebook"></i></a>
                        <a href="#"><i class="ti-instagram"></i></a>
                        <a href="#"><i class="ti-email"></i></a>
                        <a href="#"><i class="ti-music-alt"></i></a>
                        <a href="#"><i class="ti-twitter"></i></a>
                    </div>
                </div>

                <!-- Cột 2: Menu -->
                <div class="footer-col">
                    <h3 class="footer-title">MENU</h3>
                    <ul class="footer-links">
                        <li><a href="#">Trang chủ</a></li>
                        <li><a href="#">Danh sách mục</a></li>
                        <li><a href="#">Giới thiệu</a></li>
                        <li><a href="#">Liên hệ</a></li>
                        <li><a href="#">Đơn hàng của tôi</a></li>
                        <li><a href="#">Hỏi đáp</a></li>

                    </ul>
                </div>

                <!-- Cột 3: Dịch vụ -->
                <div class="footer-col">
                    <h3 class="footer-title">DỊCH VỤ</h3>
                    <ul class="footer-links">
                        <li><a href="#">Miễn phí vận chuyển</a></li>
                        <li><a href="#">Chính sách hoàn tiền</a></li>
                        <li><a href="#">Hỗ trợ 24/7</a></li>
                        <li><a href="#">Bảo mật thanh toán</a></li>
                    </ul>
                </div>

                <!-- Cột 4: Form nhập email -->
                <div class="footer-col">
                    <h3 class="footer-title">NHẬP EMAIL ĐỂ NHẬN NHIỀU ƯU ĐÃI</h3>
                    <p class="footer-desc">Nếu bạn muốn nhận email từ chúng tôi mỗi khi chúng tôi có ưu đãi đặc biệt mới, hãy đăng ký tại đây!</p>
                    <form class="footer-form">
                        <input type="email" placeholder="Nhập email của bạn vào đây" required>
                        <button type="submit"><i class="ti-email"></i></button>
                    </form>
                </div>

            </div>
        </footer>


    </div>
</body>

</html>