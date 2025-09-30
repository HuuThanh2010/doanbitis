<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bitis Store</title>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/dmsanpham.css">
    <link rel="stylesheet" href="../css/chitietsanpham.css">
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
                        <li class="subnav-child"><a href="./pages/giaynu.php">Giày nữ</a></li>
                        <li class="subnav-child"><a href="./pages/giaytreem.php">Giày trẻ em</a></li>
                        <li class="subnav-child"><a href="./pages/phukien.php">Phụ kiện</a></li>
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
        <div class="product-detail">
            <div class="product-container">
                <!-- Hình ảnh sản phẩm -->
                <div class="product-image">
                    <img src="../images/products/list-product-1.jpg" alt="Áo bóng đá MU">
                </div>

                <!-- Thông tin chi tiết -->
                <div class="product-info">
                    <h2 class="product-title">Giày nam thể thao</h2>
                    <p class="product-price">
                        <span class="price-sale">350.000đ</span>
                        <span class="price-old">450.000đ</span>
                    </p>

                    <ul class="product-desc non-list">
                        <li>Chất liệu vải thun lạnh cao cấp</li>
                        <li>Thấm hút mồ hôi cực tốt</li>
                        <li>Logo thêu trực tiếp, bền đẹp</li>
                    </ul>

                    <p class="product-policy">
                        Cam kết bảo hành chính hãng 1 năm <br>
                        Hoàn trả trong 7 ngày <br>
                        Kiểm tra hàng trước khi thanh toán
                    </p>

                    <!-- Chọn màu -->
                    <div class="product-option">
                        <label>Màu sắc:</label>
                        <div class="color-options">
                            <span class="color-dot red"></span>
                            <span class="color-dot blue"></span>
                            <span class="color-dot green"></span>
                            <span class="color-dot black"></span>
                            <span class="color-dot white"></span>
                        </div>
                    </div>

                    <!-- Chọn size -->
                    <div class="product-option">
                        <label>Size:</label>
                        <div class="size-options">
                            <button>S</button>
                            <button>M</button>
                            <button>L</button>
                            <button>XL</button>
                        </div>
                    </div>

                    <!-- Số lượng -->
                    <div class="product-option">
                        <label>Số lượng:</label>
                        <input type="number" min="1" value="1" class="qty-input">
                    </div>

                    <!-- Nút -->
                    <div class="product-buttons">
                        <button class="btn-cart">Thêm vào giỏ hàng</button>
                        <button class="btn-buy">Mua ngay</button>
                    </div>

                    <!-- Thông tin khác -->
                    <div class="product-meta">
                        <p><strong>Số lượng:</strong> 88</p>
                        <p><strong>Mã sản phẩm:</strong> NHOM2-22</p>
                        <p><strong>Danh mục:</strong> Giày nam</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bình luận -->
        <div class="comment-section">
            <h2 class="comment-title">Bình luận:</h2>
            <div class="comment-box">
                <p>Bạn cần đăng nhập để có thể bình luận <span class="ti-close"></span></p>
            </div>
        </div>

        <!-- Sản phẩm liên quan -->
        <div class="related-section">
            <h2 class="related-title">5 sản phẩm liên quan</h2>
            <div class="related-grid">
                <div class="related-card">
                    <img src="../images/products/list-product-1.jpg" alt="Quần Áo Bóng Đá MU">
                    <h3 class="product-name">Giày nam mẫu 101</h3>
                    <p class="product-price">
                        <span class="new-price">500.000đ</span>
                        <span class="old-price">700.000đ</span>
                    </p>
                    <a href="#" class="btn-view">Xem chi tiết</a>
                </div>

                <div class="related-card">
                    <img src="../images/products/list-product-2.jpg" alt="Bộ quần áo bóng đá HAGL">
                    <h3 class="product-name">Giày nam mẫu 102</h3>
                    <p class="product-price">
                        <span class="new-price">100.000đ</span>
                        <span class="old-price">200.000đ</span>
                    </p>
                    <a href="#" class="btn-view">Xem chi tiết</a>
                </div>

                <div class="related-card">
                    <img src="../images/products/list-product-3.jpg" alt="Bộ quần áo bóng đá ManCity">
                    <h3 class="product-name">Giày nam mẫu 103</h3>
                    <p class="product-price">
                        <span class="new-price">500.000đ</span>
                        <span class="old-price">600.000đ</span>
                    </p>
                    <a href="#" class="btn-view">Xem chi tiết</a>
                </div>
            </div>
        </div>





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