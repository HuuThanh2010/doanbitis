<?php
// Xử lý đăng nhập
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Thông tin mẫu (có thể thay bằng truy vấn DB)
    $username = 'admin';
    $password = '123456';

    $inputUser = $_POST['username'] ?? '';
    $inputPass = $_POST['password'] ?? '';

    if ($inputUser === $username && $inputPass === $password) {
        $message = 'Bạn đã đăng nhập thành công';
    } else {
        $message = 'Tên đăng nhập hoặc mật khẩu không đúng';
    }
}
?>
<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <title>Đăng nhập Bitis Store</title>
    <!-- <link rel="stylesheet" href="../css/qa.css"> -->
</head>
<body>
    <div class="section-container" style="max-width:400px;margin:60px auto;">
        <!-- Thêm logo Bitis vào phía trên tiêu đề đăng nhập -->
        <div style="text-align:center;margin-bottom:24px;">
            <img src="../images/header/header-logo.png" alt="Bitis Logo" style="height:60px;">
        </div>
        <h2 class="section-title" style="text-align:center;">Đăng nhập</h2>
        <?php if ($message): ?>
            <div style="margin-bottom:18px;color:<?= $message === 'Bạn đã đăng nhập thành công' ? 'green' : 'red' ?>;font-weight:bold;">
                <?= $message ?>
            </div>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Tên đăng nhập" required style="width:100%;margin-bottom:12px;padding:8px;border-radius:4px;border:1px solid #ccc;">
            <input type="password" name="password" placeholder="Mật khẩu" required style="width:100%;margin-bottom:12px;padding:8px;border-radius:4px;border:1px solid #ccc;">
            <button type="submit" style="background:#007bff;color:#fff;border:none;padding:10px 24px;border-radius:4px;cursor:pointer;">
                Đăng nhập
            </button>
        </form>
        <div class="login-links" style="text-align:center;margin-top:12px;">
            <span>Bạn chưa có tài khoản?</span>
            <a href="./register.php" style="color:#007bff;text-decoration:none;font-weight:bold;">
                Đăng ký
            </a>
        </div>
        <div style="text-align:center;margin-top:24px;">
            <a href="../index.php" style="color:#007bff;text-decoration:none;font-weight:bold;">
                &larr; Trở về trang chủ
            </a>
        </div>
    </div>
<!-- Code injected by live-server -->
<script>
	// <![CDATA[  <-- For SVG support
	if ('WebSocket' in window) {
		(function () {
			function refreshCSS() {
				var sheets = [].slice.call(document.getElementsByTagName("link"));
				var head = document.getElementsByTagName("head")[0];
				for (var i = 0; i < sheets.length; ++i) {
					var elem = sheets[i];
					var parent = elem.parentElement || head;
					parent.removeChild(elem);
					var rel = elem.rel;
					if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() == "stylesheet") {
						var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
						elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date().valueOf());
					}
					parent.appendChild(elem);
				}
			}
			var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
			var address = protocol + window.location.host + window.location.pathname + '/ws';
			var socket = new WebSocket(address);
			socket.onmessage = function (msg) {
				if (msg.data == 'reload') window.location.reload();
				else if (msg.data == 'refreshcss') refreshCSS();
			};
			if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
				console.log('Live reload enabled.');
				sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
			}
		})();
	}
	else {
		console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
	}
	// ]]>
</script>
</body>
</html>
