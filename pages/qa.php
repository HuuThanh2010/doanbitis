<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bitis Store</title>
    <link rel="stylesheet" href="../css/qsa.css">
    <link rel="stylesheet" href="../css/index.css">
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
                    <p class="icon-text"><a class="icon-text-a" href="./login.php">Tài khoản</a></p>
                </div>
            </div>
        </div>

        <!-- Banner -->
        <!-- <img class="banner banner-qa" src="./images/banner/ads_1.jpg" alt=""> -->
        <div class="section-container">
            <h2 class="section-title">Hỏi Đáp Bitis</h2>
            
            <!-- Form tìm kiếm nằm trên -->
            <form class="qa-form" style="margin-bottom:32px;">
                <h3 style="margin-bottom:16px;">Tìm kiếm câu hỏi</h3>
                <input type="text" placeholder="Nhập câu hỏi bạn muốn tìm..." required style="width:100%;margin-bottom:12px;padding:8px;border-radius:4px;border:1px solid #ccc;">
                <button type="submit" style="background:#007bff;color:#fff;border:none;padding:10px 24px;border-radius:4px;cursor:pointer;">
                    <i class="ti-search"></i> Tìm kiếm
                </button>
            </form>

            <div class="qa-list">
                <div class="qa-item">
                    <h3 class="qa-question">1. Làm sao để kiểm tra tình trạng đơn hàng?</h3>
                    <div class="qa-answer">Bạn có thể kiểm tra tình trạng đơn hàng bằng cách đăng nhập vào tài khoản Bitis, vào mục "Đơn hàng của tôi" để xem chi tiết trạng thái đơn hàng.</div>
                </div>
                <div class="qa-item">
                    <h3 class="qa-question">2. Tôi có thể đổi trả sản phẩm như thế nào?</h3>
                    <div class="qa-answer">Bitis hỗ trợ đổi trả sản phẩm trong vòng 30 ngày kể từ ngày nhận hàng. Vui lòng liên hệ bộ phận CSKH hoặc xem chi tiết tại trang "Chính sách đổi trả".</div>
                </div>
                <div class="qa-item">
                    <h3 class="qa-question">3. Phương thức thanh toán nào được chấp nhận?</h3>
                    <div class="qa-answer">Bitis chấp nhận thanh toán qua thẻ ngân hàng, ví điện tử, chuyển khoản và thanh toán khi nhận hàng (COD).</div>
                </div>
                <div class="qa-item">
                    <h3 class="qa-question">4. Làm sao để liên hệ hỗ trợ?</h3>
                    <div class="qa-answer">Bạn có thể liên hệ qua hotline, email hoặc gửi tin nhắn trực tiếp trên website Bitis. Bộ phận CSKH sẽ phản hồi trong thời gian sớm nhất.</div>
                </div>
                <div class="qa-item">
                    <h3 class="qa-question">5. Sản phẩm Bitis có bảo hành không?</h3>
                    <div class="qa-answer">Các sản phẩm Bitis đều được bảo hành theo chính sách của hãng. Vui lòng giữ hóa đơn và liên hệ CSKH khi cần bảo hành.</div>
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