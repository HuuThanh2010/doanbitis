<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bitis Store</title>
    <link rel="stylesheet" href="./css/index.css">
    <link rel="stylesheet" href="./lib/themify-icons/themify-icons.css">
</head>

<body>
    <div class="main">
        <!-- Header -->
        <div class="header">
            <img src="./images/header/header-logo.png" alt="" class="logo">

            <ul class="navbar non-list">
                <li class="navbar-child"><a href="./index.php">Trang chủ</a></li>
                <li class="navbar-child nav-far">
                    <a href="">Danh mục <i class="ti-angle-down"></i></a>
                    <ul class="subnav non-list">
                        <li class="subnav-child"><a href="./pages/giaynam.php">Giày nam</a></li>
                        <li class="subnav-child"><a href="./pages/giaynu.php">Giày nữ</a></li>
                        <li class="subnav-child"><a href="./pages/giaytreem.php">Giày trẻ em</a></li>
                        <li class="subnav-child"><a href="./pages/phukien.php">Phụ kiện</a></li>
                    </ul>
                </li>
                <li class="navbar-child"><a href="./pages/gioithieu.php">Giới thiệu</a></li>
                <li class="navbar-child"><a href="./pages/lienhe.php">Liên hệ</a></li>
                <li class="navbar-child"><a href="./pages/giohang.php">Đơn hàng của tôi</a></li>
                <li class="navbar-child"><a href="./pages/qa.php">Hỏi đáp</a></li>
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

        <!-- Banner -->
        <img class="banner" src="./images/banner/ads_1.jpg" alt="">
        <!-- Service -->
        <table class="service-table">
            <tr>
                <td class="service-cell">
                    <i class="ti-truck service-icon"></i>
                    <h4 class="service-title">Miễn phí giao hàng</h4>
                    <p class="service-desc">Toàn quốc</p>
                </td>
                <td class="service-cell">
                    <i class="ti-wallet service-icon"></i>
                    <h4 class="service-title">Hoàn tiền</h4>
                    <p class="service-desc">Hoàn tiền trong 30 ngày</p>
                </td>
                <td class="service-cell">
                    <i class="ti-headphone-alt service-icon"></i>
                    <h4 class="service-title">Hỗ trợ online 24/7</h4>
                    <p class="service-desc">Hỗ trợ khách hàng</p>
                </td>
                <td class="service-cell">
                    <i class="ti-credit-card service-icon"></i>
                    <h4 class="service-title">Bảo mật thanh toán</h4>
                    <p class="service-desc">Thanh toán an toàn</p>
                </td>
            </tr>
        </table>

        <!-- TOP 10 sản phẩm -->
        <div class="section-container">
            <h2 class="section-title">Top 10 sản phẩm yêu thích nhất</h2>

            <div class="product-list">

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Quần Áo Bóng Đá MU" class="product-img">
                    <h3 class="product-name">Quần Áo Bóng Đá Đội Bóng MU</h3>
                    <div class="product-price">
                        <span class="price-sale">500.000đ</span>
                        <span class="price-old">700.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Áo HAGL" class="product-img">
                    <h3 class="product-name">Bộ quần áo bóng đá HAGL Hoàng Anh Gia Lai</h3>
                    <div class="product-price">
                        <span class="price-sale">100.000đ</span>
                        <span class="price-old">200.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Áo ManCity" class="product-img">
                    <h3 class="product-name">Bộ quần áo bóng đá ManCity logo thêu</h3>
                    <div class="product-price">
                        <span class="price-sale">500.000đ</span>
                        <span class="price-old">600.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Áo ManCity" class="product-img">
                    <h3 class="product-name">Bộ quần áo bóng đá ManCity logo thêu</h3>
                    <div class="product-price">
                        <span class="price-sale">500.000đ</span>
                        <span class="price-old">600.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <!-- Thêm các sản phẩm khác tương tự -->
            </div>
        </div>


        <!-- Danh mục thẻ -->
        <div class="section-container">
            <div class="category-container">

                <!-- Khối bên trái -->
                <div class="category-left">
                    <h2 class="category-title">Giày thể thao</h2>
                    <ul class="team-list">
                        <li>Xuất xứ: Việt Nam</li>
                        <li>Thương hiệu: Biti’s Hunter</li>
                        <li>Chất liệu: Da tổng hợp & vải mesh</li>
                        <li>Loại sản phẩm: Giày thể thao nữ</li>
                        <li>Mã sản phẩm: HSW008601KEMl</li>
                        <li>Logo Hunter sắc nét – điểm nhấn thương hiệu.</li>
                    </ul>
                    <a href="#" class="more-link">Xem thêm...</a>
                    <img src="./images/products/list-product-1.jpg" alt="Áo đá bóng" class="category-img" style="float: right; top: 10%;">
                </div>

                <!-- Khối bên phải -->
                <div class="category-right">
                    <div class="category-box bg-blue">
                        <div class="category-info">
                            <h3 class="category-subtitle">Giày đá bóng</h3>
                            <p class="category-desc">
                                Giày Búp Bê Biti's Bé Gái Màu Đen.
                            </p>
                            <a href="#" class="more-link">Xem thêm...</a>
                        </div>
                        <img src="./images/products/list-product-2.jpg" alt="Giày đá bóng" class="category-img">
                    </div>

                    <div class="category-box bg-pink">
                        <div class="category-info">
                            <h3 class="category-subtitle">Găng tay bắt bóng</h3>
                            <p class="category-desc">
                                Giày Thể Thao Biti's Helio Teen Nữ Màu Kem.
                            </p>
                            <a href="#" class="more-link">Xem thêm...</a>
                        </div>
                        <img src="./images/products/list-product-3.jpg" alt="Găng tay" class="category-img">
                    </div>
                </div>

            </div>
        </div>

        <!-- Danh sách sản phẩm-->
        <div class="section-container">
            <h2 class="section-title">Danh sách sản phẩm</h2>

            <div class="product-list">

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Quần Áo Bóng Đá MU" class="product-img">
                    <h3 class="product-name">Quần Áo Bóng Đá Đội Bóng MU</h3>
                    <div class="product-price">
                        <span class="price-sale">500.000đ</span>
                        <span class="price-old">700.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Áo HAGL" class="product-img">
                    <h3 class="product-name">Bộ quần áo bóng đá HAGL Hoàng Anh Gia Lai</h3>
                    <div class="product-price">
                        <span class="price-sale">100.000đ</span>
                        <span class="price-old">200.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Áo ManCity" class="product-img">
                    <h3 class="product-name">Bộ quần áo bóng đá ManCity logo thêu</h3>
                    <div class="product-price">
                        <span class="price-sale">500.000đ</span>
                        <span class="price-old">600.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Áo ManCity" class="product-img">
                    <h3 class="product-name">Bộ quần áo bóng đá ManCity logo thêu</h3>
                    <div class="product-price">
                        <span class="price-sale">500.000đ</span>
                        <span class="price-old">600.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <!-- Thêm các sản phẩm khác tương tự -->
            </div>

            <div class="product-list">

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Quần Áo Bóng Đá MU" class="product-img">
                    <h3 class="product-name">Quần Áo Bóng Đá Đội Bóng MU</h3>
                    <div class="product-price">
                        <span class="price-sale">500.000đ</span>
                        <span class="price-old">700.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Áo HAGL" class="product-img">
                    <h3 class="product-name">Bộ quần áo bóng đá HAGL Hoàng Anh Gia Lai</h3>
                    <div class="product-price">
                        <span class="price-sale">100.000đ</span>
                        <span class="price-old">200.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Áo ManCity" class="product-img">
                    <h3 class="product-name">Bộ quần áo bóng đá ManCity logo thêu</h3>
                    <div class="product-price">
                        <span class="price-sale">500.000đ</span>
                        <span class="price-old">600.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>

                <div class="product-card">
                    <img src="./images/products/topten-product-1.jpg" alt="Áo ManCity" class="product-img">
                    <h3 class="product-name">Bộ quần áo bóng đá ManCity logo thêu</h3>
                    <div class="product-price">
                        <span class="price-sale">500.000đ</span>
                        <span class="price-old">600.000đ</span>
                    </div>
                    <button class="btn-detail">Xem chi tiết</button>
                </div>


                <!-- Thêm các sản phẩm khác tương tự -->
            </div>
            <!-- Button xem tất cả -->
            <div class="button-more">
                <p class="button-more-info">Xem tất cả</p>
            </div>

        </div>

        <!-- KHU VỰC SẢN PHẨM -->
        <section class="jersey-section">
            <!-- Hàng áo đấu -->
            <div class="jersey-list">
                <div class="jersey-item">
                    <img src="./images/products/ads-product-1.jpg" alt="Áo đấu CLB 1" class="jersey-img">
                </div>
                <div class="jersey-item">
                    <img src="./images/products/ads-product-2.jpg" alt="Áo đấu CLB 2" class="jersey-img">
                </div>
                <div class="jersey-item">
                    <img src="./images/products/ads-product-3.jpg" alt="Áo đấu CLB 3" class="jersey-img">
                </div>
            </div>
        </section>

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
    <script src="giohang.js"></script>

</body>

</html>