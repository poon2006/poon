<?php
session_start();
require_once __DIR__ . '/../db_connect.php';

$error = '';
$isEmbed = !empty($_GET['embed']) || !empty($_POST['embed']);
$isPopup = !empty($_GET['popup']) || !empty($_POST['popup']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = '請輸入 Email 同密碼';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT UserID, UserName, Password, Email, Credit FROM user WHERE Email = ? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['Password'])) {
                $_SESSION['user_id']  = (int)$user['UserID'];
                $_SESSION['username'] = $user['UserName'];
                $_SESSION['user']     = $user['Email'];
                $_SESSION['credit']   = (int)$user['Credit'];

                $stmt = $pdo->prepare('SELECT TrackID FROM owner WHERE UserID = ?');
                $stmt->execute([$_SESSION['user_id']]);
                $_SESSION['owned_tracks'] = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN) ?: []);

                $isPopup = !empty($_GET['popup']) || !empty($_POST['popup']);
                $isEmbed = !empty($_GET['embed']) || !empty($_POST['embed']);

                if ($isPopup || $isEmbed) {
                    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>登入成功</title></head><body>';
                    echo '<p style="font-family:Inter,sans-serif;text-align:center;margin-top:48px;color:#333;">登入成功，正在返回…</p>';
                    echo '<script>
(function () {
    try {
        if (window.parent && window.parent !== window) {
            window.parent.postMessage({ type: "highnote-login-success" }, "*");
            return;
        }
        if (window.opener && !window.opener.closed) {
            window.opener.location.href = "../index.php";
            window.opener.focus();
            window.close();
            return;
        }
    } catch (e) {}
    window.location.href = "../index.php";
})();
</script></body></html>';
                    exit;
                }

                header('Location: ../index.php');
                exit;
            }

            $error = '帳號或密碼錯誤';
        } catch (Throwable $e) {
            $error = '系統錯誤，請稍後再試';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer-when-downgrade">
    <title>Sign in - HighNote</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --w: 420px;
            --h: 56px;
            --r: 999px;
            --black: #000;
            --gray: #f5f5f5;
            --muted: #999;
            --link: #0d99ff;
            --err: #b91c1c;
            --border: #e5e5e5;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 48px 24px;
            color: var(--black);
            -webkit-font-smoothing: antialiased;
        }

        .box {
            width: var(--w);
            max-width: 100%;
            text-align: center;
        }

        h1 {
            font-size: 42px;
            font-weight: 700;
            margin: 32px 0 40px;   /* 字體放大 + 向下移 */
            letter-spacing: -0.6px;
            line-height: 1.15;
        }

        /* Figma 風格 Google 按鈕 */
        .google-frame {
            position: relative;
            width: 100%;
            height: var(--h);
            border: 1px solid var(--border);
            border-radius: var(--r);
            background: #fff;
            overflow: hidden;
            cursor: pointer;
            transition: border-color 0.15s, background 0.15s;
        }

        .google-frame:hover {
            border-color: #ccc;
            background: #fafafa;
        }

        .google-frame-label {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 16px;
            font-weight: 500;
            color: #000;
            pointer-events: none;
            z-index: 1;
            user-select: none;
        }

        .google-frame-label img {
            width: 20px;
            height: 20px;
        }

        /* 官方按鈕透明覆蓋 */
        .google-frame .g_id_signin {
            position: absolute !important;
            inset: 0 !important;
            width: 100% !important;
            height: 100% !important;
            opacity: 0.011 !important;
            z-index: 2;
            overflow: hidden !important;
        }

        .google-frame .g_id_signin > div,
        .google-frame .g_id_signin iframe {
            width: 100% !important;
            height: 100% !important;
            min-width: 100% !important;
            max-width: none !important;
        }

        #g_id_onload { display: none; }

        #googleError {
            color: var(--err);
            font-size: 14px;
            margin-top: 10px;
            display: none;
        }

        .or {
            margin: 24px 0;
            font-size: 14px;
            color: var(--muted);
        }

        .field { margin-bottom: 14px; text-align: left; }

        .field input {
            width: 100%;
            height: var(--h);
            padding: 0 18px;
            border: none;
            border-radius: 10px;
            background: var(--gray);
            font-size: 16px;
            font-family: inherit;
            color: var(--black);
            outline: none;
            transition: background 0.15s, box-shadow 0.15s;
        }

        .field input::placeholder {
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .field input:focus {
            background: #eee;
            box-shadow: inset 0 0 0 2px var(--black);
        }

        .btn-login {
            width: 100%;
            height: var(--h);
            margin-top: 14px;
            border: none;
            border-radius: 10px;
            background: var(--black);
            color: #fff;
            font-size: 17px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.15s, transform 0.1s, opacity 0.15s;
        }

        .btn-login:hover { background: #222; }
        .btn-login:active { transform: scale(0.98); }
        .btn-login:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .links {
            margin-top: 28px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            align-items: center;
        }

        .links a {
            color: var(--link);
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
        }

        .links a:hover { text-decoration: underline; }

        .signup {
            margin-top: 18px;
            font-size: 15px;
            color: #666;
        }

        .signup a {
            color: var(--link);
            font-weight: 500;
            text-decoration: none;
        }

        .signup a:hover { text-decoration: underline; }

        .error {
            background: #fef2f2;
            color: var(--err);
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 14px;
            margin-bottom: 14px;
            text-align: left;
        }

        #resetBox {
            display: none;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #eee;
            text-align: left;
        }

        #resetBox p {
            font-size: 14px;
            color: #666;
            margin-bottom: 12px;
        }

        body.embed-mode {
            padding: 48px 28px 28px;
            min-height: auto;
            align-items: flex-start;
        }

        body.embed-mode .box {
            width: 100%;
            max-width: var(--w);
            margin: 0 auto;
        }

        @media (max-width: 480px) {
            h1 { font-size: 32px; margin: 20px 0 28px; }
            :root { --h: 52px; }
        }
    </style>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<body class="<?= ($isEmbed || $isPopup) ? 'embed-mode' : '' ?>">
<div class="box">
    <h1>Sign in to HighNote</h1>

    <!-- Figma 風格：外框 + 標籤，官方按鈕透明覆蓋 -->
    <div class="google-frame" id="googleFrame">
        <div class="google-frame-label">
            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="">
            Continue with Google
        </div>
        <div id="g_id_onload"
             data-client_id="657310678905-jtppccjsb8gul4krc3oclre5ls591q7t.apps.googleusercontent.com"
             data-callback="handleGoogleLogin"
             data-auto_prompt="false"
             data-ux_mode="popup"></div>
        <div class="g_id_signin"
             data-type="standard"
             data-size="large"
             data-theme="outline"
             data-text="continue_with"
             data-shape="pill"
             data-logo_alignment="left"
             data-width="400"></div>
    </div>
    <p id="googleError"></p>

    <div class="or">or</div>

    <?php if ($error !== ''): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" id="loginForm">
        <?php if ($isPopup): ?><input type="hidden" name="popup" value="1"><?php endif; ?>
        <?php if ($isEmbed): ?><input type="hidden" name="embed" value="1"><?php endif; ?>

        <div class="field">
            <input type="email" name="email" placeholder="EMAIL" required
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autocomplete="email">
        </div>
        <div class="field">
            <input type="password" name="password" placeholder="PASSWORD" required autocomplete="current-password">
      <span onclick="togglePassword()" style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #999; font-size: 14px;" id="eyeIcon">👁️</span>
        </div>

        <button type="submit" class="btn-login" id="loginBtn">Log in</button>
    </form>

    <div class="links">
        <a href="#" onclick="document.getElementById('resetBox').style.display='block';return false;">Reset password</a>
    </div>

    <div id="resetBox">
        <p>輸入 Email，我們會寄送密碼重設連結</p>
        <div class="field">
            <input type="email" id="resetEmail" placeholder="EMAIL">
        </div>
        <button type="button" class="btn-login" onclick="sendResetLink()">Send reset link</button>
    </div>

    <p class="signup">No account? <a href="signin.php<?= ($isPopup || $isEmbed) ? '?popup=1&embed=1' : '' ?>">Create one</a></p>
</div>

<script>
function notifyParentLoginSuccess() {
    try {
        if (window.parent && window.parent !== window) {
            window.parent.postMessage({ type: 'highnote-login-success' }, '*');
            return true;
        }
        if (window.opener && !window.opener.closed) {
            window.opener.location.href = '../index.php';
            window.opener.focus();
            window.close();
            return true;
        }
    } catch (e) {}
    return false;
}

function setGoogleError(msg) {
    const el = document.getElementById('googleError');
    if (!el) return;
    if (!msg) {
        el.style.display = 'none';
        el.textContent = '';
        return;
    }
    el.style.display = 'block';
    el.textContent = msg;
}

function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = '🙈'; // 切換成閉眼
    } else {
        input.type = 'password';
        icon.textContent = '👁️'; // 切換成張眼
    }
}

function handleGoogleLogin(response) {
    setGoogleError('');
    if (!response || !response.credential) {
        setGoogleError('未收到 Google 憑證，請再試一次');
        return;
    }

    fetch('google_callback.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'credential=' + encodeURIComponent(response.credential)
    })
    .then(r => r.text())
    .then(result => {
        const msg = (result || '').trim();
        if (msg === 'success' || msg.includes('success')) {
            if (!notifyParentLoginSuccess()) {
                window.location.href = '../index.php';
            }
            return;
        }
        setGoogleError(msg.startsWith('fail:') ? msg.slice(5) : 'Google 登入失敗，請稍後再試');
    })
    .catch(() => setGoogleError('無法連線到伺服器'));
}

document.getElementById('loginForm').addEventListener('submit', function () {
    const btn = document.getElementById('loginBtn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Signing in…';
    }
});

function sendResetLink() {
    const email = document.getElementById('resetEmail').value.trim();
    if (!email) return alert('請輸入 Email');
    fetch('send_reset.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'email=' + encodeURIComponent(email)
    })
    .then(r => r.json())
    .then(data => {
        if (data.link) {
            if (confirm((data.message || '已產生重設連結') + '\n\n前往重設頁？')) {
                window.location.href = data.link;
            }
        } else {
            alert(data.message || '已送出');
        }
    })
    .catch(() => alert('送出失敗，請稍後再試'));
}
</script>
</body>
</html>
