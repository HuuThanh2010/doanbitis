<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - Bitis Store</title>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/dmsanpham.css">
    <link rel="stylesheet" href="../css/lienhe.css">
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
                        <li class="subnav-child"><a href="./giaynam.php">Giày nam</a></li>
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

        <h2 id="lienhe" class="title">Liên hệ</h2>

    <!-- Google Map -->
    <div class="map-container">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.261126422734!2d106.679963!3d10.790908!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f35ad72037d%3A0xecdf3758dba5ea1!2zQ8O0bmcgVHkgVE5ISCBT4bqjbiBYdeG7kWMgSGFpIExhbmcgVGnhu4d1IER14buZbmc!5e0!3m2!1svi!2s!4v1700000000000" 
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
    </div>

    <div class="container">
        <!-- Form liên hệ -->
        <div class="form-left">
            <h3 class="subtitle">📩 Để lại lời nhắn cho chúng tôi</h3>
            <form>
                <input type="text" placeholder="Họ và Tên của bạn">
                <input type="email" placeholder="Email của bạn">
                <input type="text" placeholder="Số điện thoại của bạn">
                <textarea placeholder="Nội dung"></textarea>
                <button type="submit">GỬI LỜI NHẮN</button>
            </form>
        </div>

        <!-- Thông tin liên hệ -->
        <div class="info-right">
            <h3 class="subtitle">🏛 Thông tin liên hệ</h3>
            <div class="info-item">
                <strong>📍 Địa chỉ</strong>
                <p>390 Đ. Hoàng Văn Thụ, Phường 4, Tân Bình, Hồ Chí Minh</p>
            </div>
            <div class="info-item">
                <strong>📧 Email</strong>
                <p>info@sitename.com</p>
            </div>
            <div class="info-item">
                <strong>📞 Điện thoại</strong>
                <p>028 3811 0521</p>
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