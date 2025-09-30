<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - Bitis Store</title>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/dmsanpham.css">
    <link rel="stylesheet" href="../css/lienhe.css">
    <link rel="stylesheet" href="../css/giohang.css">
    <link rel="stylesheet" href="../css/gioithieu.css">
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

    <!-- Thanh tiến trình -->
    <div class="checkout-steps">
            <div class="step active">Giỏ hàng</div>
            <div class="step">Đặt hàng</div>
            <div class="step">Thanh toán</div>
            <div class="step">Hoàn thành đơn</div>
        </div>

        <!-- Wrapper giỏ hàng (1200px căn giữa) -->
        <div class="cart-wrapper">

            <!-- Bên trái: danh sách sản phẩm (bảng) -->
            <div class="cart-left">
                <h2>Giỏ hàng của bạn</h2>

                <table class="cart-table" id="cart-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Ảnh</th>
                            <th>Thông tin</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- SẢN PHẨM 1 -->
                        <tr class="cart-row" data-id="p1">
                            <td class="cell-stt">1</td>
                            <td>
                                <img src="../images/products/list-product-1.jpg" alt="SP1" class="cart-img">
                            </td>
                            <td class="cell-info">
                                <div class="prod-name">Giày Thể Thao Nam A</div>
                                <div class="prod-meta">Màu: Đen • Size: 41</div>
                            </td>
                            <td class="cell-price" data-price="1200000">1.200.000đ</td>
                            <td class="cell-qty">
                                <div class="qty-control">
                                    <button class="btn-decrease" aria-label="Giảm">−</button>
                                    <input type="number" class="qty-input" value="1" min="1">
                                    <button class="btn-increase" aria-label="Tăng">+</button>
                                </div>
                            </td>
                            <td class="cell-line-total">1.200.000đ</td>
                            <td>
                                <button class="btn-delete" title="Xóa sản phẩm">🗑</button>
                            </td>
                        </tr>

                        <!-- SẢN PHẨM 2 -->
                        <tr class="cart-row" data-id="p2">
                            <td class="cell-stt">2</td>
                            <td>
                                <img src="../images/products/list-product-2.jpg" alt="SP2" class="cart-img">
                            </td>
                            <td class="cell-info">
                                <div class="prod-name">Giày Nữ Thời Trang B</div>
                                <div class="prod-meta">Màu: Trắng • Size: 38</div>
                            </td>
                            <td class="cell-price" data-price="950000">950.000đ</td>
                            <td class="cell-qty">
                                <div class="qty-control">
                                    <button class="btn-decrease" aria-label="Giảm">−</button>
                                    <input type="number" class="qty-input" value="2" min="1">
                                    <button class="btn-increase" aria-label="Tăng">+</button>
                                </div>
                            </td>
                            <td class="cell-line-total">1.900.000đ</td>
                            <td>
                                <button class="btn-delete" title="Xóa sản phẩm">🗑</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Bên phải: tóm tắt đơn hàng -->
            <aside class="cart-right" id="cart-summary">
                <h3>Tổng tiền giỏ hàng</h3>
                <ul class="summary-list">
                    <li> Tổng sản phẩm <span id="summary-count">2</span> </li>
                    <li> Tổng tiền gốc <span id="summary-subtotal">3.100.000đ</span> </li>
                    <li> Giảm giá <span id="summary-discount">-200.000đ</span> </li>
                    <li class="summary-line"> Thành tiền <span id="summary-total">2.900.000đ</span> </li>
                    <li> Phí vận chuyển <span id="summary-shipping">0đ</span> </li>
                </ul>

                <p class="free-ship">✅ Đơn hàng của bạn được miễn phí ship</p>

                <button class="btn-order">Đặt hàng</button>
            </aside>
        </div>

        <!-- Popup xác nhận xóa -->
        <div class="modal" id="confirm-modal" aria-hidden="true">
            <div class="modal-backdrop"></div>
            <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modal-title">
                <h4 id="modal-title">Xác nhận xóa</h4>
                <p>Bạn có chắc chắn muốn xóa sản phẩm này khỏi giỏ hàng?</p>
                <div class="modal-actions">
                    <button class="modal-btn modal-cancel">Hủy</button>
                    <button class="modal-btn modal-confirm">Xóa</button>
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
    <script src="giohang.js"></script>
</body>

</html>