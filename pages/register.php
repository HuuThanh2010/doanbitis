<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng ký - Biti's</title>
  <!-- <link rel="stylesheet" href="../css/auth.css"> -->
   <link rel="stylesheet" href="../css/login.css">
</head>
<body>
  <div class="auth-container">
    <div class="auth-box">
      <img src="../images/header/header-logo.png" alt="Bitis Logo" class="logo">

      <h2>Đăng ký</h2>

      <form action="" method="post">
        <div class="form-group">
          <label for="name">Họ và tên</label>
          <input type="text" id="name" name="name" placeholder="Nhập họ tên">
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Nhập email">
        </div>

        <div class="form-group">
          <label for="password">Mật khẩu</label>
          <input type="password" id="password" name="password" placeholder="Tạo mật khẩu">
        </div>

        <div class="form-group">
          <label for="confirm">Nhập lại mật khẩu</label>
          <input type="password" id="confirm" name="confirm" placeholder="Xác nhận mật khẩu">
        </div>

        <button type="submit" class="btn">Đăng ký</button>

        <p class="redirect">Đã có tài khoản? 
          <a href="./login.php" class="redirect-link">Đăng nhập</a>
        </p>

        <div style="text-align:center;margin-top:24px;">
          <a href="../index.php" class="home-link">
            &larr; Trở về trang chủ
          </a>
        </div>
      </form>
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
